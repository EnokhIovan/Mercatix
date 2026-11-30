<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\User;
use App\Models\Merchant;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function index()
  {
    $products = Product::with('merchant')->where('is_available', true)->get();

    return ProductResource::collection($products);
  }

  public function myProduct(Request $request)
  {
    if ($request->user()->role !== 'merchant') {
      return response()->json([
        'message' => 'User bukan merchant.',
      ], 403);
    }

    $products = Product::with('merchant')
      ->where('merchant_id', $request->user()->id)
      ->get();

    return ProductResource::collection($products);
  }

  public function createMyProduct(Request $request)
  {
    if ($request->user()->role !== 'merchant') {
      return response()->json([
        'message' => 'User bukan merchant.',
      ], 403);
    }

    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'description' => 'nullable|string',
      'category' => 'required|string',
      'price' => 'required|numeric|min:0',
      'image' => 'nullable|string',
      'is_available' => 'sometimes|boolean',
    ]);

    $product = Product::create([
      ...$validated,
      'merchant_id' => $request->user()->id,
      'is_available' => $validated['is_available'] ?? true,
    ]);

    return response()->json([
      'message' => 'Produk berhasil ditambahkan.',
      'data' => new ProductResource($product->load('merchant')),
    ], 201);
  }

  public function updateMyProduct(Request $request, $id)
  {
    if ($request->user()->role !== 'merchant') {
      return response()->json([
        'message' => 'User bukan merchant.',
      ], 403);
    }

    $validated = $request->validate([
      'name' => 'sometimes|required|string|max:255',
      'description' => 'sometimes|nullable|string',
      'category' => 'sometimes|required|string',
      'price' => 'sometimes|required|numeric|min:0',
      'image' => 'sometimes|nullable|string',
      'is_available' => 'sometimes|boolean',
    ]);

    $product = Product::where('id', $id)
      ->where('merchant_id', $request->user()->id)
      ->first();

    if (!$product) {
      return response()->json([
        'message' => 'Produk tidak ditemukan.',
      ], 404);
    }

    $product->update($validated);

    return new ProductResource($product->load('merchant'));
  }
}