<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\BundleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    // CATEGORIES CRUD
    public function categories()
    {
        $categories = Category::withCount('products')->paginate(15);
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk.');
        }

        $category->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }


    // PRODUCTS & BUNDLES CRUD
    public function products()
    {
        $products = Product::with('category', 'bundleItems.childProduct')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        $allProducts = Product::select('id', 'name', 'barcode', 'stock', 'is_service')
            ->whereDoesntHave('bundleItems')
            ->get(); // Fetch limited columns to optimize memory
        return view('admin.products.create', compact('categories', 'allProducts'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|required_without:is_service|string|unique:products,barcode',
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'nullable|required_without:is_service|integer|min:0',
            'min_stock_threshold' => 'nullable|required_without:is_service|integer|min:0',
            'is_bundle' => 'nullable|boolean',
            'is_service' => 'nullable|boolean',
            'is_internal_supply' => 'nullable|boolean',
            'bundle_items' => 'required_if:is_bundle,1|array',
            'bundle_items.*.child_id' => 'required_with:bundle_items|exists:products,id',
            'bundle_items.*.quantity' => 'required_with:bundle_items|integer|min:1',
        ]);

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'barcode' => $request->barcode,
            'buying_price' => $request->buying_price,
            'selling_price' => $request->selling_price,
            'stock' => $request->has('is_service') ? 0 : ($request->stock ?? 0),
            'min_stock_threshold' => $request->has('is_service') ? 0 : ($request->min_stock_threshold ?? 0),
            'is_internal_supply' => $request->has('is_internal_supply'),
            'is_service' => $request->has('is_service'),
        ]);

        if ($request->input('is_bundle') && $request->has('bundle_items')) {
            foreach ($request->input('bundle_items') as $item) {
                BundleItem::create([
                    'parent_bundle_product_id' => $product->id,
                    'child_product_id' => $item['child_id'],
                    'quantity' => $item['quantity'],
                ]);
            }
        }

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        // Exclude the current product from potential child products to prevent recursion
        $allProducts = Product::select('id', 'name', 'barcode', 'stock', 'is_service')
            ->where('id', '!=', $product->id)
            ->get(); // Fetch limited columns to optimize memory
        $product->load('bundleItems');
        
        return view('admin.products.edit', compact('product', 'categories', 'allProducts'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|required_without:is_service|string|unique:products,barcode,' . $product->id,
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'nullable|required_without:is_service|integer|min:0',
            'min_stock_threshold' => 'nullable|required_without:is_service|integer|min:0',
            'is_bundle' => 'nullable|boolean',
            'is_service' => 'nullable|boolean',
            'is_internal_supply' => 'nullable|boolean',
            'bundle_items' => 'required_if:is_bundle,1|array',
            'bundle_items.*.child_id' => 'required_with:bundle_items|exists:products,id',
            'bundle_items.*.quantity' => 'required_with:bundle_items|integer|min:1',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'barcode' => $request->barcode,
            'buying_price' => $request->buying_price,
            'selling_price' => $request->selling_price,
            'stock' => $request->has('is_service') ? 0 : ($request->stock ?? 0),
            'min_stock_threshold' => $request->has('is_service') ? 0 : ($request->min_stock_threshold ?? 0),
            'is_internal_supply' => $request->has('is_internal_supply'),
            'is_service' => $request->has('is_service'),
        ]);

        // Sync bundle items
        // Delete existing items
        BundleItem::where('parent_bundle_product_id', $product->id)->delete();

        if ($request->input('is_bundle') && $request->has('bundle_items')) {
            foreach ($request->input('bundle_items') as $item) {
                BundleItem::create([
                    'parent_bundle_product_id' => $product->id,
                    'child_product_id' => $item['child_id'],
                    'quantity' => $item['quantity'],
                ]);
            }
        }

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus!');
    }


    // LOW STOCK WARNING PAGE
    public function lowStockAlerts()
    {
        // Fetch all products where stock < min_stock_threshold
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<', 'min_stock_threshold')
            ->paginate(15);

        return view('admin.products.low_stock', compact('lowStockProducts'));
    }
}
