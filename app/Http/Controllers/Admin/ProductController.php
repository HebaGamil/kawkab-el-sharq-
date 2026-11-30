<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with([
            'category',
            'ingredients',
        ])
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }


    public function create(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $ingredients = Ingredient::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact(
            'categories',
            'ingredients'
        ));
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'selling_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'is_available' => [
                'nullable',
                'boolean',
            ],

            'ingredients' => [
                'nullable',
                'array',
            ],

            'ingredients.*.ingredient_id' => [
                'required',
                'exists:ingredients,id',
                'distinct',
            ],

            'ingredients.*.quantity' => [
                'required',
                'numeric',
                'min:0.001',
            ],
        ]);


        $validated['is_available'] = $request->boolean('is_available');


        $product = DB::transaction(function () use (
            $validated,
            $request
        ) {

            if ($request->hasFile('image')) {

                $validated['image'] = $request
                    ->file('image')
                    ->store('products', 'public');
            }


            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'image' => $validated['image'] ?? null,
                'selling_price' => $validated['selling_price'],
                'is_available' => $validated['is_available'],
            ]);


            $this->syncIngredients(
                $product,
                $validated['ingredients'] ?? []
            );


            return $product;
        });


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم إضافة المنتج بنجاح.');
    }


    public function show(Product $product): View
    {
        $product->load([
            'category',
            'ingredients',
        ]);

        return view('admin.products.show', compact('product'));
    }


    public function edit(Product $product): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $ingredients = Ingredient::where('is_active', true)
            ->orderBy('name')
            ->get();

        $product->load('ingredients');

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'ingredients'
        ));
    }


    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {

        $validated = $request->validate([

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'selling_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'is_available' => [
                'nullable',
                'boolean',
            ],

            'ingredients' => [
                'nullable',
                'array',
            ],

            'ingredients.*.ingredient_id' => [
                'required',
                'exists:ingredients,id',
                'distinct',
            ],

            'ingredients.*.quantity' => [
                'required',
                'numeric',
                'min:0.001',
            ],
        ]);


        $validated['is_available'] = $request->boolean('is_available');


        DB::transaction(function () use (
            $validated,
            $request,
            $product
        ) {

            if ($request->hasFile('image')) {

                if ($product->image) {
                    Storage::disk('public')
                        ->delete($product->image);
                }

                $validated['image'] = $request
                    ->file('image')
                    ->store('products', 'public');
            }


            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'image' => $validated['image'] ?? $product->image,
                'selling_price' => $validated['selling_price'],
                'is_available' => $validated['is_available'],
            ]);


            $this->syncIngredients(
                $product,
                $validated['ingredients'] ?? []
            );
        });


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم تعديل المنتج بنجاح.');
    }


    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image) {
            Storage::disk('public')
                ->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح.');
    }


    /**
     * ربط المكونات بالمنتج
     */
    private function syncIngredients(
        Product $product,
        array $ingredients
    ): void {

        $ingredientData = [];

        foreach ($ingredients as $ingredient) {

            $ingredientData[$ingredient['ingredient_id']] = [
                'quantity' => $ingredient['quantity'],
            ];
        }

        $product->ingredients()->sync($ingredientData);
    }
}