@extends('adminlte::page')

@section('title', 'Nomor Admin')

@section('content')
@if(session('success'))
  <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="row">
  <div class="col-md-8">
    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title mb-0">
          <i class="fab fa-whatsapp mr-2 text-success"></i>
          Pengaturan Nomor Admin WhatsApp
        </h3>
      </div>

      <form method="POST" action="{{ route('admin.settings.admin-phone.update') }}">
        @csrf
        @method('PUT')

        <div class="card-body">
          <div class="form-group">
            <label>Nomor WhatsApp Admin</label>

            <input type="text"
                   name="admin_whatsapp"
                   value="{{ old('admin_whatsapp', $adminWhatsapp ?? '') }}"
                   class="form-control @error('admin_whatsapp') is-invalid @enderror"
                   placeholder="Contoh: 6281226084807">

            @error('admin_whatsapp')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
              Gunakan format angka saja. Contoh: 6281226084807, bukan 0812xxxx.
            </small>
          </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
          <a href="{{ route('admin.ustadz.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>

          <button type="submit" class="btn btn-success">
            <i class="fas fa-save mr-1"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection