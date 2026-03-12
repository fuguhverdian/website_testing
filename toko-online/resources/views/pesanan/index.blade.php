@extends('layouts.master')

@section('content')
<section class="d-flex justify-content-center">
    <div class="p-4 ">
        <div class="p-2 pull-right">
            <a href="{{route('pesanan.add')}}" class="btn btn-lg btn-primary">
                <span>+ Tambah</span>
            </a>
        </div>
        <table class="table table-responsive table-hover table-stripped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama pelanggan</th>
                <th>nomor wahtapp pekanggan</th>
                <th>email pelanggan</th>
                <th>nama produk yang dipesan</th>
                <th>jumlah produk</th>
                <th>status</th>
            </tr>
        </thead>
        <tbody>
            @if (count($product) <= 0)
            <tr>
                <td colspan="4">data kosong</td>
            </tr>
            @endif
            @foreach ($product as $key => $item)
                <tr>
                    <th>{{$key+1}}</th>
                    <td>{{$item->nama_pemenasan}}</td>
                    <td>{{$item->nomor_wa}}</td>
                    <td>{{$item->Email}}</td>
                    <td>{{$item->nama_produk}}</td>
                    <td>{{$item->jumlah}}</td>
                    <td>{{$item->status}}</td>
                    <td>
                        <div class="d-flex align-content-between justify-content-between ">
                            <a href="{{route('pesanan.edit', $item->id)}}" class="btn btn-warning">Edit</a>
                            <form class="mx-2" action="{{ route('pesanan.delete', $item->id) }}" method="POST">
                                @method('DELETE')
                                @csrf
                                <input type="submit" class="btn btn-danger" value="Hapus" />
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</section>
@stop