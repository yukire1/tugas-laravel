@extends('layouts.master')

@section('konten')
<h1>dafutar puroduk kami</h1>
<hr>
<a href="/produk/create" type="button" class="btn btn-primary mb-4">tambah data</a>
<div class="card">
    <div class="card-header">
        Produk Kami

        <div class="alert alert-primary">
            <b>nama toko :</b> {{$data_toko['nama_toko']}}
            <br>
            <b>alamat :</b> {{$data_toko['alamat']}}
            <br>
            
        </div>
</div>
  <div class="card-body">
    <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">nama produk</th>
      <th scope="col">harga</th>
      <th scope="col">stok</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($data_produk as $item)
    <tr>
      <th scope="row">{{$loop->iteration}}</th>
      <td>{{$item->nama_produk}}</td>
      <td>{{$item->harga}}</td>
      <td>{{$item->stok}}</td>
    </tr>
    <button type="button" class="btn btn-success">EDIT</button>
<button type="button" class="btn btn-danger">HAPUS</button>
@endforeach
    </tr>
  </tbody>
</table>
  </div>
</div>
@endsection