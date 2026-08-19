@extends('adminlte::page')

@section('title', 'Edit Taawun Buku')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <h3 class="card-title mb-0">
            <i class="fas fa-edit mr-2"></i> Edit Taawun Buku
          </h3>

          <div class="ml-auto">
            <a href="{{ route('admin.book-taawuns.show', $taawun->id) }}" class="btn btn-info btn-sm mr-1">
              <i class="fas fa-eye mr-2"></i> Detail
            </a>

            <a href="{{ route('admin.book-taawuns.index') }}" class="btn btn-secondary btn-sm">
              <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
          </div>
        </div>
      </div>

      <form action="{{ route('admin.book-taawuns.update', $taawun->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">
          @include('admin.book-taawuns._form')
        </div>

        <div class="card-footer d-flex justify-content-end">
          <a href="{{ route('admin.book-taawuns.index') }}" class="btn btn-secondary mr-2">
            Batal
          </a>

          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save mr-2"></i> Update
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection