@extends('layouts.master')

@section('konten')
<div class="card">
    <div class="card-header">tambah data produk</div>
    <div class="card-body">
        <form action="/produk" method="POST">
            @csrf
            <div class="col-sm-6">
        <div class="mb-3">
    <label class="form-label">nama produk</label>
    <input type="email" class="form-control">
    {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
  </div>
</div>
       <div class="col-sm-6">
        <div class="mb-3">
    <label class="form-label">harga produk</label>
    <input type="email" class="form-control">
    {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
  </div>
</div>

  <div class="col-12">
    <div class="form-floating">
  <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
  <label for="floatingTextarea">deskripsi produk</label>
</div>
<div class="col-12 mt-3">
    <button type="submit" class="btn btn-primary">tambah data</button>
</div>
  </div>
</form>
    </div>
</div>
@endsection
