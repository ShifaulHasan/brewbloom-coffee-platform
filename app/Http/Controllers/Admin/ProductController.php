<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Http\Requests\Admin\StockRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $products)
    {
    }

    public function index(): View
    {
        return view('admin.products.index', [
            // eager loading: category ek query-te ashe
            'products' => Product::with('category:id,name,slug')->orderBy('category_id')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => null,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = $this->products->create($request->productData(), $request->file('image'));

        return redirect()->route('admin.products.index')
            ->with('status', "{$product->name} was added to the menu.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->products->update(
            $product,
            $request->productData(),
            $request->file('image'),
            $request->boolean('remove_image'),
        );

        return redirect()->route('admin.products.index')
            ->with('status', "{$product->name} was updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $this->products->delete($product);

        return redirect()->route('admin.products.index')
            ->with('status', "{$name} was deleted.");
    }

  
    public function stock(StockRequest $request, Product $product): RedirectResponse
    {
        $this->products->setStock($product, $request->boolean('is_sold_out'), $request->input('stock_note'));

        $message = $request->boolean('is_sold_out')
            ? "{$product->name} is marked as sold out. Customers can see your note."
            : "{$product->name} is back in stock.";

        return back()->with('status', $message);
    }
}