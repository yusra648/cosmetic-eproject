<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // dashboard page with products
    public function index()
    {
        $products = Product::all();
        return view('dashboard.index', compact('products'));
    }

    // website products list (public page)
    public function showWebsiteProducts()
    {
        $products = Product::all();
        return view('website.project', compact('products'));
    }

    // insert product
    public function insertProduct(Request $req)
    {
        $req->validate([
            'proname' => 'required|string|max:255',
            'proprice' => 'required|numeric',
            'proimg' => 'required|image|max:4096',
        ]);

        $imgPath = null;
        if ($req->hasFile('proimg')) {
            $image = $req->file('proimg');
            $imgName = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
            $path = 'images/productimg';
            $image->move(public_path($path), $imgName);
            $imgPath = $path . '/' . $imgName;
        }

        Product::create([
            'proname' => $req->proname,
            'proprice' => $req->proprice,
            'proimg' => $imgPath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Product added.');
    }

    // update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'proname' => 'required|string|max:255',
            'proprice' => 'required|numeric',
            'proimg' => 'nullable|image|max:4096',
        ]);

        $product = Product::findOrFail($id);
        $product->proname = $request->proname;
        $product->proprice = $request->proprice;

        if ($request->hasFile('proimg')) {
            $image = $request->file('proimg');
            $imgName = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
            $path = 'images/productimg';
            $image->move(public_path($path), $imgName);
            // delete old image optionally
            if ($product->proimg && file_exists(public_path($product->proimg))) {
                @unlink(public_path($product->proimg));
            }
            $product->proimg = $path . '/' . $imgName;
        }

        $product->save();

        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    // delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->proimg && file_exists(public_path($product->proimg))) {
            @unlink(public_path($product->proimg));
        }
        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
    
}
