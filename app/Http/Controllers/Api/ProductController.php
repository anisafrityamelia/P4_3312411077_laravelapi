<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{

/**
 * Ambil semua produk.
 * 
 * Endpoint ini mengembalikan seluruh data produk yang tersedia.
 */

    public function index()
    {
        $products = Product::all();

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

    /**
     * Ambil detail produk.
     * 
     * Endpoint ini menampilkan satu data produk berdasarkan ID.
     */
    public function show($id)
    {
        $products = Product::find($id);

        if (!$products) {
            return response()->json([
                'status' => false,
                'message' => 'Product tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

    /**
     * Tambah produk baru.
     * 
     * Endpoint ini digunakan untuk menyimpan data produk baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric'
        ]);

        $products = Product::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Product berhasil ditambahkan',
            'data' => $products
        ]);
    }

    /**
     * Update data produk
     * 
     * Endpoin ini digunakan untuk mengubah data produk berdasarkan ID.
     */
    public function update(Request $request, $id)
    {
        $products = Product::find($id);
        if (!$products) {
            return response()->json([
                'status' => false,
                'message' => 'Product tidak ditemukan'
            ], 404);
        }
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric'
        ]);
        $products->update($request->all());
        return response()->json([
            'status' => true,
            'message' => 'Product berhasil diupdate',
            'data' => $products
        ]);
    }


    /**
     * Hapus data produk.
     * 
     * Endpoint ini digunakan untuk menghapus data produk berdasarkan ID.
     */
    public function destroy($id)
    {
        $products = Product::find($id);

        if (!$products) {
            return response()->json([
                'status' => false,
                'message' => 'Product tidak ditemukan'
            ], 404);
        }

        $products->delete();

        return response()->json([
            'status' => treu,
            'message' => 'Product berhasil dihapus'
        ]);           
    }
}
