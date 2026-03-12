<?php

namespace App\Http\Controllers\Api;


use App\Models\Order;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $product = Order::all();

        return response()->json([
            'status' => 'success',
            'data' => $product
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemenasan' => 'required|string',
            'nomor_wa'  => 'required|integer',
            'email' => 'required|email',
            'nama_produk'=> 'required|string',
            'jumlah'  => 'required|integer',
            'status' => 'required|in:baru,diproses,selesai'
        ]);

        $product = new Order();
        $product->id = Str::uuid();
        $product->nama_pemenasan = $request->nama_pemenasan;
        $product->nomor_wa = $request->nomor_wa;
        $product->Email = $request->email;
        $product->nama_produk = $request->nama_produk;
        $product->jumlah = $request->jumlah;
        $product->status = $request->status;
        $product->save();

        return response()->json([
            'message' => 'Order berhasil dibuat',
            'data' => $product
        ], 201);
    }

    public function show($id)
    {
        $product = Order::findOrFail($id);

        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pemenasan' => 'required|string',
            'nomor_wa'  => 'required|integer',
            'email' => 'required|email',
            'nama_produk'=> 'required|string',
            'jumlah'  => 'required|integer',
            'status' => 'required|in:baru,diproses,selesai'
        ]);

        $product = Order::findOrFail($id);

        $product->update([
            'nama_pemenasan' => $request->nama_pemenasan,
            'nomor_wa' => $request->nomor_wa,
            'Email' => $request->email,
            'nama_produk' => $request->nama_produk,
            'jumlah' => $request->jumlah,
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Order berhasil diupdate',
            'data' => $product
        ]);
    }

    public function destroy($id)
    {
        $product = Order::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Order berhasil dihapus'
        ]);
    }
}
