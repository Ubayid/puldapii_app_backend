@extends('adminlte::page')

@section('title', 'Edit Dakwah')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-edit mr-2"></i> Edit Dakwah
        </h3>
        <a href="{{ route('admin.dakwah.index') }}" class="btn btn-secondary btn-sm ml-auto">
          <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
      </div>

      <form action="{{ route('admin.dakwah.update', $item->id) }}" method="POST">
        @method('PUT')
        <div class="card-body">
          @include('admin.dakwah._form')
        </div>
        <div class="card-footer">
          <button class="btn btn-warning">
            <i class="fas fa-save mr-1"></i> Update
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
