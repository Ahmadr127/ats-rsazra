<?php

namespace App\Http\Controllers;

use App\Enums\ProgramCategory;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $request->user()->requirePermission(Permissions::PROGRAM_VIEW);

        $programs = Program::query()
            ->when($request->q, fn ($q, $search) => $q->whereRaw('LOWER(judul) LIKE ?', ['%'.strtolower(str_replace(['%', '_'], ['\%', '\_'], $search)).'%']))
            ->when($request->kategori, fn ($q, $kat) => $q->where('kategori', $kat))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        $categories = ProgramCategory::cases();

        return view('programs.index', compact('programs', 'categories'));
    }

    public function create(): View
    {
        auth()->user()->requirePermission(Permissions::PROGRAM_CREATE);

        $categories = ProgramCategory::cases();

        return view('programs.create', compact('categories'));
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['slug'] = $data['slug'] ?: Str::slug($data['judul']).'-'.Str::lower(Str::random(4));

        if ($request->hasFile('gambar')) {
            $data['gambar_path'] = $request->file('gambar')->store('landing/programs', 'public');
        }
        unset($data['gambar'], $data['hapus_gambar']);

        Program::create($data);

        return redirect()->route('program-admin.index')->with('status', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $programAdmin): View
    {
        auth()->user()->requirePermission(Permissions::PROGRAM_UPDATE);

        $categories = ProgramCategory::cases();

        return view('programs.edit', ['program' => $programAdmin, 'categories' => $categories]);
    }

    public function update(UpdateProgramRequest $request, Program $programAdmin): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['slug'] = $data['slug'] ?: $programAdmin->slug;

        if ($request->boolean('hapus_gambar') && $programAdmin->gambar_path) {
            Storage::disk('public')->delete($programAdmin->gambar_path);
            $data['gambar_path'] = null;
        }
        if ($request->hasFile('gambar')) {
            if ($programAdmin->gambar_path) {
                Storage::disk('public')->delete($programAdmin->gambar_path);
            }
            $data['gambar_path'] = $request->file('gambar')->store('landing/programs', 'public');
        }
        unset($data['gambar'], $data['hapus_gambar']);

        $programAdmin->update($data);

        return redirect()->route('program-admin.index')->with('status', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $programAdmin): RedirectResponse
    {
        auth()->user()->requirePermission(Permissions::PROGRAM_DELETE);

        if ($programAdmin->gambar_path) {
            Storage::disk('public')->delete($programAdmin->gambar_path);
        }
        $programAdmin->delete();

        return redirect()->route('program-admin.index')->with('status', 'Program berhasil dihapus.');
    }
}
