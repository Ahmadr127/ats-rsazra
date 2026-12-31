<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFaqRequest;
use App\Http\Requests\UpdateFaqRequest;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $request->user()->requirePermission(Permissions::FAQ_VIEW);

        $faqs = Faq::query()
            ->with('category')
            ->when($request->q, fn ($q, $search) => $q->whereRaw('LOWER(pertanyaan) LIKE ?', ['%'.strtolower(str_replace(['%', '_'], ['\%', '\_'], $search)).'%']))
            ->when($request->kategori, fn ($q, $kat) => $q->where('faq_category_id', $kat))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        $categories = FaqCategory::ordered()->get();

        return view('faqs.index', compact('faqs', 'categories'));
    }

    public function create(): View
    {
        auth()->user()->requirePermission(Permissions::FAQ_CREATE);

        $categories = FaqCategory::ordered()->get();

        return view('faqs.create', compact('categories'));
    }

    public function store(StoreFaqRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_popular'] = $request->boolean('is_popular');
        $data['urutan'] = $data['urutan'] ?? 0;
        Faq::create($data);

        return redirect()->route('faq.index')->with('status', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        auth()->user()->requirePermission(Permissions::FAQ_UPDATE);

        $categories = FaqCategory::ordered()->get();

        return view('faqs.edit', compact('faq', 'categories'));
    }

    public function update(UpdateFaqRequest $request, Faq $faq): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['is_popular'] = $request->boolean('is_popular');
        $data['urutan'] = $data['urutan'] ?? 0;
        $faq->update($data);

        return redirect()->route('faq.index')->with('status', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        auth()->user()->requirePermission(Permissions::FAQ_DELETE);

        $faq->delete();

        return redirect()->route('faq.index')->with('status', 'FAQ berhasil dihapus.');
    }
}
