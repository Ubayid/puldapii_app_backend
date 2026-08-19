@extends('adminlte::page')

@section('title', 'Tambah Dakwah')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-plus mr-2"></i> Tambah Dakwah
        </h3>
        <a href="{{ route('admin.dakwah.index') }}" class="btn btn-secondary btn-sm ml-auto">
          <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
      </div>

      <form action="{{ route('admin.dakwah.store') }}" method="POST">
        <div class="card-body">
          @include('admin.dakwah._form', ['item' => null])
        </div>
        <div class="card-footer">
          <button class="btn btn-primary">
            <i class="fas fa-save mr-1"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
