<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Order::all();

        return view('pesanan.index', [
            'product' => $product
        ]);
    }
    function add() {
        return view('pesanan.add');
    }

    function save(Request $request) {
        $request->validate([
            'id' => Str::uuid(),
            'nama_pemenasan' => 'required|string',
            'nomor_wa'  => 'required|integer',
            'email' => 'required|email',
            'nama_produk'=> 'required|string',
            'jumlah'  => 'required|integer',
            'status' => 'required|in:baru,diproses,selesai'
        ]);


        $product = new Order();
        $product->nama_pemenasan = $request->input('nama_pemenasan');
        $product->nomor_wa = $request->input('nomor_wa');
        $product->Email = $request->input('email');
        $product->nama_produk = $request->input('nama_produk');
        $product->jumlah = $request->input('jumlah');
        $product->status = $request->input('status');
        
        // save a imgae
        
        $product->save();

        return redirect('/')->with('success', 'Produk berhasil disimpan.');
    }

    function edit($id) {
        $product = Order::findOrFail($id);
        return view('pesanan.edit', compact('product'));
    }

    function update(Request $request, $id) {
       $request->validate([
            'id' => Str::uuid(),
            'nama_pemenasan' => 'required|string',
            'nomor_wa'  => 'required|integer',
            'email' => 'required|email',
            'nama_produk'=> 'required|string',
            'jumlah'  => 'required|integer',
            'status' => 'required|in:baru,diproses,selesai'
        ]);

        $product = Order::findOrFail($id);
        $product->nama_pemenasan = $request->input('nama_pemenasan');
        $product->nomor_wa = $request->input('nomor_wa');
        $product->Email = $request->input('email');
        $product->nama_produk = $request->input('nama_produk');
        $product->jumlah = $request->input('jumlah');
        $product->status = $request->input('status');

        $product->update();

        return redirect('/')->with('success', 'Produk berhasil diedit.');
    }
    function delete(Request $request, $id) {
        $product = Order::findOrFail($id);
        $product->delete();
        return redirect('/')->with('success', 'Produk berhasil dihapus.');
    }
}
