<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IngredientController extends Controller
{
    /**
     * عرض كل المكونات.
     */
    public function index(): View
    {
        $ingredients = Ingredient::latest()->get();

        return view('admin.ingredients.index', compact('ingredients'));
    }

    /**
     * صفحة إضافة مكون.
     */
    public function create(): View
    {
        return view('admin.ingredients.create');
    }

    /**
     * حفظ مكون جديد.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'unit' => [
                'required',
                'string',
                'max:50',
            ],

            'quantity' => [
                'required',
                'numeric',
                'min:0',
            ],

            'minimum_quantity' => [
                'required',
                'numeric',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Ingredient::create($validated);

        return redirect()
            ->route('admin.ingredients.index')
            ->with('success', 'تم إضافة المكون بنجاح.');
    }

    /**
     * عرض تفاصيل مكون.
     */
    public function show(Ingredient $ingredient): View
    {
        $ingredient->load('products');

        return view('admin.ingredients.show', compact('ingredient'));
    }

    /**
     * صفحة تعديل المكون.
     */
    public function edit(Ingredient $ingredient): View
    {
        return view('admin.ingredients.edit', compact('ingredient'));
    }

    /**
     * تحديث المكون.
     */
    public function update(
        Request $request,
        Ingredient $ingredient
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'unit' => [
                'required',
                'string',
                'max:50',
            ],

            'quantity' => [
                'required',
                'numeric',
                'min:0',
            ],

            'minimum_quantity' => [
                'required',
                'numeric',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $ingredient->update($validated);

        return redirect()
            ->route('admin.ingredients.index')
            ->with('success', 'تم تعديل المكون بنجاح.');
    }

    /**
     * حذف المكون.
     */
    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        $ingredient->delete();

        return redirect()
            ->route('admin.ingredients.index')
            ->with('success', 'تم حذف المكون بنجاح.');
    }
}