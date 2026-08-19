@extends('adminlte::page')

@section('title', 'Edit Produk')

@section('content')
<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  <div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0"><i class="fas fa-edit mr-2"></i>Edit Produk</h3>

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
      @include('admin.products._form', ['product' => $product])
    </div>
  </div>
</form>

@endsection
