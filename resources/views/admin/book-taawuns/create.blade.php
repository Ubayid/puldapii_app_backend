@extends('adminlte::page')

@section('title', 'Tambah Taawun Buku')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <h3 class="card-title mb-0">
            <i class="fas fa-plus mr-2"></i> Tambah Taawun Buku
          </h3>

          <a href="{{ route('admin.book-taawuns.index') }}" class="btn btn-secondary btn-sm ml-auto">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
          </a>
        </div>
      </div>

      <form action="{{ route('admin.book-taawuns.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-body">
          @include('admin.book-taawuns._form')
        </div>

        <div class="card-footer d-flex justify-content-end">
          <a href="{{ route('admin.book-taawuns.index') }}" class="btn btn-secondary mr-2">
            Batal
          </a>

          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save mr-2"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection