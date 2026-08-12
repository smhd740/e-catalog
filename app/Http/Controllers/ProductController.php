<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductsRequest;
use App\Jobs\SendNewProductAlert;
use App\Mail\AddNewProductMail;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Tags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Messenger\SendEmailMessage;

class ProductController extends Controller
{
    public function index()
{
    $products = Product::with('tags')->paginate(10);
    return view('Products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        $tags = Tags::all();
        return view('Products.create', compact('categories', 'brands', 'tags'));
    }

    public function store(ProductsRequest $request)
    {
        $path = '';
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        $product = Product::create([
            'brand_id' => $request->brand_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $request->slug ? Str::slug($request->slug) : Str::slug($request->name),
            'regular_price' => $request->regular_price,
            'sale_price' => $request->sale_price,
            'sku' => $request->sku,
            'stock_quantity' => $request->stock_quantity,
            'stock_status' => $request->stock_status,
            'featured' => $request->featured,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'status' => $request->status,
            'thumbnail' => $path,
            'created_by' => 1,
        ]);

        $product->tags()->sync($request->input('tags', []));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('products/gallery', 'public');
                $product->images()->create([
                    'path' => $imagePath,
                ]);
            }
        }

        SendNewProductAlert::dispatch();

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        Gate::authorize('update', $product);
        $categories = Category::all();
        $brands = Brand::all();
        $tags = Tag::all();
        return view('Products.edit', compact('product', 'categories', 'brands', 'tags'));
    }

    public function update(Request $request, Product $product)
    {
        Gate::authorize('update', $product);
        // $path = $product->thumbnail;
        // if ($request->hasFile('thumbnail')) {
        //     if ($product->thumbnail) {
        //         Storage::disk('public')->delete($product->thumbnail);
        //     }
        //     $path = $request->file('thumbnail')->store('products', 'public');
        // }

        $product->update([
            'brand_id' => $request->brand_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $request->slug ? Str::slug($request->slug) : Str::slug($request->name),
            'regular_price' => $request->regular_price,
            'sale_price' => $request->sale_price,
            'sku' => $request->sku,
            'stock_quantity' => $request->stock_quantity,
            'stock_status' => $request->stock_status,
            'featured' => $request->featured,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'status' => $request->status,
            // 'thumbnail' => $path,
        ]);

        $product->tags()->sync($request->input('tags', []));

        if ($request->hasFile('thumbnail')) {
            $product->thumbnail = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products/gallery', 'public');
                $product->images()->create([
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);

        if ($product->thumbnail) {
            Storage::disk('public')->delete($product->thumbnail);
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function show()
    {
        $item = Brand::query()
            ->whereDoesntHave('products', function ($query) {
                return $query->where('stock_status', 'instock');
            })
            ->with(['products' => function ($query) {
                return $query->where('stock_status', '!=', 'instock');
            }])
            ->get();
        return $item;
    }
}
