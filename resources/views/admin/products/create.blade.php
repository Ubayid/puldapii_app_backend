@extends('adminlte::page')

@section('title', 'Tambah Produk')

@section('content')
<div class="card mt-3">
  <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h3 class="card-title mb-0"><i class="fas fa-plus-circle mr-2"></i>Tambah Produk</h3>

      <div class="d-flex ml-auto align-items-center">
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm mr-2">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
        <button type="submit" class="btn btn-success btn-sm">
            <i class="fas fa-save mr-2"></i> Simpan
        </button>
        </div>
    </div>

    <div class="card-body">
      @include('admin.products._form')
    </div>
  </form>
</div>
@endsection
