{{-- resources/views/admin/institutions/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Tambah Institution')

@section('content_header')
@endsection

@section('content')
<div class="row">
  <div class="col-12">

    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title mb-0">
          <i class="fas fa-university mr-2"></i> Form Tambah Institution
        </h3>
      </div>

      <form action="{{ route('admin.institutions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-body">
          @include('admin.institutions._form')
        </div>

        <div class="card-footer">
          <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>

          <button class="btn btn-primary" type="submit">
            <i class="fas fa-save mr-1"></i> Simpan
          </button>
        </div>
      </form>
    </div>

  </div>
</div>
@endsection

{{-- penting untuk @push('js') di partial --}}
@section('js')
@stack('js')
@endsection