<?php

namespace App\Http\Controllers;

use App\Models\Product;

use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
     public function index()
        {
            $products = Product::latest()->get();
            return view('products.index', compact('products'));
        }

        public function create()
        {
            return view('products.create');
        }

        public function store(Request $request, CloudinaryService $cloudinary)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'images' => 'required|array|min:1',
                'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            ]);

            $imageUrls = [];
            $publicIds = [];

            foreach ($request->file('images') as $image) {
                $uploaded = $cloudinary->uploadImage($image, 'products');

                $imageUrls[] = $uploaded['url'];
                $publicIds[] = $uploaded['public_id'];
            }

            Product::create([
                'name'        => $request->name,
                'description' => $request->description,
                'image_urls'  => $imageUrls,
                'public_ids'  => $publicIds,
            ]);

            return redirect()
                ->route('products.index')
                ->with('success', 'Produit créé avec succès');
        }
}
