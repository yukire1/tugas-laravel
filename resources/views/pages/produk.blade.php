@extends('layouts.master')

@section('konten')
<h1>dafutar puroduk kami</h1>
<hr>
<a href="/product/tambah" type="button" class="btn btn-primary mb-4">tambah data</a>
<div class="card">
    <div class="card-header">
        Produk Kami

        <div class="alert alert-primary">
            <b>{{ $data_toko['nama_toko'] }}</b>
            <br>
            {{ $data_toko['alamat'] }}
            <br>
            {{ $data_toko['telepon'] }}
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
    <tr>
      <th scope="row">1</th>
      <td>laptopu</td>
      <td>100</td>
      <td>1</td>
    </tr>
    <button type="button" class="btn btn-success">EDIT</button>
<button type="button" class="btn btn-danger">HAPUS</button>

  </tbody>
</table>
  </div>
</div>
@endsection