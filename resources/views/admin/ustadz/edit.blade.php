{{-- resources/views/admin/ustadz/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Edit Ustadz')

@section('content_header')
  <h1>Edit Ustadz</h1>
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title mb-0">
      <i class="fas fa-user-edit mr-2"></i> Form Edit Ustadz
    </h3>
  </div>

  <form action="{{ route('admin.ustadz.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card-body">
      @include('admin.ustadz._form', ['item' => $item, 'roles' => $roles])
    </div>

    <div class="card-footer ">
      <a href="{{ route('admin.ustadz.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
      </a>
      <button class="btn btn-primary" type="submit">
        <i class="fas fa-save mr-1"></i> Update
      </button>
    </div>
  </form>
</div>
@endsection

@section('js')
  @stack('js')
@endsection
