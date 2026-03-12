@extends('layouts.master')

@section('content')
<section class="row">
    <div class="container">
        <h4>Edit Produk</h4>
        <form action="{{route('pesanan.update', $product->id)}}" method="POST" accept-charset="utf-8" class="justify-content-center" enctype= "multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="nama_pemenasan">Nama pemesanan</label>
                <input name="nama_pemenasan" type="text" class="form-control" id="title" aria-describedby="fet1" placeholder="" value="{{$product->nama_pemenasan}}">
                <span id="fet1" class="sr-only">masukan nama pelanggan</span>
            </div>
            <div class="form-group">
                <label for="nomor_wa">nomor_wa</label>
                <input name="nomor_wa" type="number" class="form-control" id="desc" aria-describedby="fet2" placeholder="" value="{{$product->nomor_wa}}">
                <span id="fet2" class="sr-only">nomor wahtup</span>
            </div>
            <div class="form-group">
                <label for="Email">Email</label>
                <input name="email" type="email" class="form-control" id="desc" aria-describedby="fet2" placeholder="" value="{{$product->Email}}">
                <span id="fet2" class="sr-only">email pelanggan</span>
            </div>
            <div class="form-group">
                <label for="produk">Nama_produk</label>
                <input name="nama_produk" type="text" class="form-control" id="desc" aria-describedby="fet2" placeholder="" value="{{$product->nama_produk}}">
                <span id="fet2" class="sr-only">nama produk yang dipesan</span>
            </div>
            <div class="form-group">
                <label for="jumlah">jumlah</label>
                <input name="jumlah" type="number" class="form-control" id="desc" aria-describedby="fet2" placeholder="" value="{{$product->jumlah}}">
                <span id="fet2" class="sr-only">jumlah produk</span>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="baru">baru</option>
                    <option value="diproses">diproses</option>
                    <option value="selesai">selesai</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{route('home')}}" class="btn btn-danger">
                Batal
            </a>
        </form>
    </div>
</section>
@endsection