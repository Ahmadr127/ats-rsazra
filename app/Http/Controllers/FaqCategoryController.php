<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFaqCategoryRequest;
use App\Http\Requests\UpdateFaqCategoryRequest;
use App\Models\FaqCategory;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $request->user()->requirePermission(Permissions::FAQ_CATEGORY_VIEW);

        $categories = FaqCategory::query()->withCount('faqs')->ordered()->paginate(15)->withQueryString();

        return view('faq-categories.index', compact('categories'));
    }

    public function create(): View
    {
        auth()->user()->requirePermission(Permissions::FAQ_CATEGORY_CREATE);

        return view('faq-categories.create');
    }

    public function store(StoreFaqCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['urutan'] = $data['urutan'] ?? 0;
        FaqCategory::create($data);

        return redirect()->route('faq-category.index')->with('status', 'Kategori FAQ berhasil ditambahkan.');
    }

    public function edit(FaqCategory $faqCategory): View
    {
        auth()->user()->requirePermission(Permissions::FAQ_CATEGORY_UPDATE);

        return view('faq-categories.edit', ['category' => $faqCategory]);
    }

    public function update(UpdateFaqCategoryRequest $request, FaqCategory $faqCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['urutan'] = $data['urutan'] ?? 0;
        $faqCategory->update($data);

        return redirect()->route('faq-category.index')->with('status', 'Kategori FAQ berhasil diperbarui.');
    }

    public function destroy(FaqCategory $faqCategory): RedirectResponse
    {
        auth()->user()->requirePermission(Permissions::FAQ_CATEGORY_DELETE);

        $faqCategory->delete();

        return redirect()->route('faq-category.index')->with('status', 'Kategori FAQ berhasil dihapus.');
    }
}
