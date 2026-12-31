<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLandingHighlightRequest;
use App\Http\Requests\UpdateLandingHighlightRequest;
use App\Models\LandingHighlight;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LandingHighlightController extends Controller
{
    public function index(Request $request): View
    {
        $request->user()->requirePermission(Permissions::HIGHLIGHT_VIEW);

        $highlights = LandingHighlight::query()->ordered()->paginate(15)->withQueryString();

        return view('landing-highlights.index', compact('highlights'));
    }

    public function create(): View
    {
        auth()->user()->requirePermission(Permissions::HIGHLIGHT_CREATE);

        return view('landing-highlights.create');
    }

    public function store(StoreLandingHighlightRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['urutan'] = $data['urutan'] ?? 0;

        foreach ([1, 2, 3] as $i) {
            if ($request->hasFile("gambar_$i")) {
                $data["gambar_{$i}_path"] = $request->file("gambar_$i")->store('landing/highlights', 'public');
            }
            unset($data["gambar_$i"]);
        }

        LandingHighlight::create($data);

        return redirect()->route('landing-highlight.index')->with('status', 'Highlight berhasil ditambahkan.');
    }

    public function edit(LandingHighlight $landingHighlight): View
    {
        auth()->user()->requirePermission(Permissions::HIGHLIGHT_UPDATE);

        return view('landing-highlights.edit', ['highlight' => $landingHighlight]);
    }

    public function update(UpdateLandingHighlightRequest $request, LandingHighlight $landingHighlight): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['urutan'] = $data['urutan'] ?? 0;

        foreach ([1, 2, 3] as $i) {
            $field = "gambar_{$i}_path";
            if ($request->boolean("hapus_gambar_$i") && $landingHighlight->$field) {
                Storage::disk('public')->delete($landingHighlight->$field);
                $data[$field] = null;
            }
            if ($request->hasFile("gambar_$i")) {
                if ($landingHighlight->$field) {
                    Storage::disk('public')->delete($landingHighlight->$field);
                }
                $data[$field] = $request->file("gambar_$i")->store('landing/highlights', 'public');
            }
            unset($data["gambar_$i"], $data["hapus_gambar_$i"]);
        }

        $landingHighlight->update($data);

        return redirect()->route('landing-highlight.index')->with('status', 'Highlight berhasil diperbarui.');
    }

    public function destroy(LandingHighlight $landingHighlight): RedirectResponse
    {
        auth()->user()->requirePermission(Permissions::HIGHLIGHT_DELETE);

        foreach (['gambar_1_path', 'gambar_2_path', 'gambar_3_path'] as $field) {
            if ($landingHighlight->$field) {
                Storage::disk('public')->delete($landingHighlight->$field);
            }
        }
        $landingHighlight->delete();

        return redirect()->route('landing-highlight.index')->with('status', 'Highlight berhasil dihapus.');
    }
}
