{{-- resources/views/admin/institutions/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Edit Institution')

@section('content_header')
@endsection

@section('content')
@if(session('success'))
  <div class="alert alert-success mt-3">
    {{ session('success') }}
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger mt-3">
    {{ session('error') }}
  </div>
@endif

<div class="row">
  <div class="col-12">

    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title mb-0">
          <i class="fas fa-university mr-2"></i> Form Edit Institution
        </h3>
      </div>

      <form action="{{ route('admin.institutions.update', $institution->id) }}"
            method="POST"
            enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">
          @include('admin.institutions._form', ['institution' => $institution])
        </div>

        <div class="card-footer">
          <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>

          <a href="{{ route('admin.institutions.show', $institution->id) }}" class="btn btn-info">
            <i class="fas fa-eye mr-1"></i> Detail / Galeri
          </a>

          <button class="btn btn-primary" type="submit">
            <i class="fas fa-save mr-1"></i> Update
          </button>
        </div>
      </form>
    </div>

  </div>
</div>
@endsection

@section('js')
@stack('js')
@endsection