<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::with('category')->paginate(10);

    return response()->json([
        'message' => 'Daftar product',
        'data'    => $products
    ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validateData=$request->validate([
       'name'=> 'required|string|max:255',
        'description'=>'required|string',
        'price'=> 'required|numeric',
        'stock'=>'required|integer',
        'category_id' => 'required|exists:categories,id',
    ],[
      '*.required' => 'Kolom :attribute wajib diisi.',
        '*.string' => 'Kolom :attribute harus berupa teks.',
        'price.numeric' => 'Kolom price harus berupa angka.',
        'category_id.exists' => 'Kategori yang dipilih tidak valid.',
    ]);
    $product = Product::create($validateData);
     return response()->json([
                'message' => 'Product berhasil ditambahkan',
                'data'    => $product->load('category')
            ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'message' => 'Detail product',
            'data'    => $product
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product tidak ditemukan'
            ], 404);
        }
          $validateData=$request->validate([
       'name'=> 'string|max:255|sometimes',
        'description'=>'string|sometimes',
        'price'=> 'numeric|sometimes',
        'stock'=>'integer|sometimes',
        'category_id' => 'sometimes|exists:categories,id',
    ],[
        '*.string' => 'Kolom :attribute harus berupa teks.',
        'price.numeric' => 'Kolom price harus berupa angka.',
        'category_id.exists' => 'Kategori yang dipilih tidak valid.',
    ]);
     $product->update($validateData);
     return response()->json([
                'message' => 'Product berhasil diupdate',
                'data'    => $product->load('category')
            ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
         $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product tidak ditemukan'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product berhasil dihapus'
        ], 200);
    }
}
