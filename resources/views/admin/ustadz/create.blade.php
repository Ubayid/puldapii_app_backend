{{-- resources/views/admin/ustadz/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Tambah Ustadz')

@section('content_header')
@endsection

@section('content')
<div class="row">
  <div class="col-12">

    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title mb-0">
          <i class="fas fa-user-plus mr-2"></i> Form Tambah Ustadz
    </h3>
  </div>

  <form action="{{ route('admin.ustadz.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="card-body">
      @include('admin.ustadz._form', ['roles' => $roles])
    </div>
    
    <div class="card-footer">
      <a href="{{ route('admin.ustadz.index') }}" class="btn btn-secondary">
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
