{{-- resources/views/admin/institutions/_form.blade.php --}}

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@php
  $isEdit = isset($institution) && $institution;

  $logoCurrent = $isEdit
    ? ($institution->logo_url ?? ($institution->logo ? asset('storage/' . $institution->logo) : ''))
    : '';

  $coverCurrent = $isEdit
    ? ($institution->cover_image_url ?? ($institution->cover_image ? asset('storage/' . $institution->cover_image) : ''))
    : '';

  $isActiveValue = old('is_active', $isEdit ? $institution->is_active : 1);
  $statusValue = old('status', $isEdit ? $institution->status : 'active');
  $verificationValue = old('verification_status', $isEdit ? $institution->verification_status : 'unverified');
@endphp

<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <x-image-upload-widget
        name="logo"
        :current="$logoCurrent"
        removeName="remove_logo"
        aspect="1/1"
        maxWidth="260px"
        hint="Logo JPG/PNG/WebP"
      />

      @error('logo')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>

    <div class="form-group">
      <x-image-upload-widget
        name="cover_image"
        :current="$coverCurrent"
        removeName="remove_cover_image"
        aspect="16/9"
        maxWidth="520px"
        hint="Cover JPG/PNG/WebP"
      />

      @error('cover_image')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>

    <div class="form-group">
      <label class="d-flex justify-content-between align-items-center">
        <span>Status Institution</span>
        <small class="text-muted">Pengaturan</small>
      </label>

      <div class="setting-list">
        <div class="setting-item active">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <b>Tampil di Aplikasi</b>
              <div class="text-muted small">Aktifkan jika ingin ditampilkan</div>
            </div>

            <input type="hidden" name="is_active" value="0">

            <div class="custom-control custom-switch mb-0">
              <input type="checkbox"
                     class="custom-control-input"
                     id="is_active"
                     name="is_active"
                     value="1"
                     {{ (int) $isActiveValue === 1 ? 'checked' : '' }}>
              <label class="custom-control-label" for="is_active"></label>
            </div>
          </div>

          @error('is_active')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="setting-item">
          <div class="mb-2">
            <b>Status</b>
            <div class="text-muted small">Status aktif/nonaktif institution</div>
          </div>

          <div class="d-flex flex-wrap" style="gap:.5rem;">
            <div>
              <input type="radio"
                     class="d-none option-check"
                     id="status_active"
                     name="status"
                     value="active"
                     {{ $statusValue === 'active' ? 'checked' : '' }}>
              <label class="badge badge-light border px-3 py-2 mb-0"
                     for="status_active"
                     style="cursor:pointer;">
                Active
              </label>
            </div>

            <div>
              <input type="radio"
                     class="d-none option-check"
                     id="status_inactive"
                     name="status"
                     value="inactive"
                     {{ $statusValue === 'inactive' ? 'checked' : '' }}>
              <label class="badge badge-light border px-3 py-2 mb-0"
                     for="status_inactive"
                     style="cursor:pointer;">
                Inactive
              </label>
            </div>
          </div>

          @error('status')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="setting-item">
          <div class="mb-2">
            <b>Verifikasi</b>
            <div class="text-muted small">Status verifikasi institution</div>
          </div>

          <div class="d-flex flex-wrap" style="gap:.5rem;">
            <div>
              <input type="radio"
                     class="d-none option-check"
                     id="verification_unverified"
                     name="verification_status"
                     value="unverified"
                     {{ $verificationValue === 'unverified' ? 'checked' : '' }}>
              <label class="badge badge-light border px-3 py-2 mb-0"
                     for="verification_unverified"
                     style="cursor:pointer;">
                Unverified
              </label>
            </div>

            <div>
              <input type="radio"
                     class="d-none option-check"
                     id="verification_verified"
                     name="verification_status"
                     value="verified"
                     {{ $verificationValue === 'verified' ? 'checked' : '' }}>
              <label class="badge badge-light border px-3 py-2 mb-0"
                     for="verification_verified"
                     style="cursor:pointer;">
                Verified
              </label>
            </div>
          </div>

          @error('verification_status')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="row">
      <div class="col-md-8">
        <div class="form-group">
          <label>Nama Institution <span class="text-danger">*</span></label>
          <input type="text"
                 name="name"
                 class="form-control @error('name') is-invalid @enderror"
                 value="{{ old('name', $isEdit ? $institution->name : '') }}"
                 placeholder="Nama institution">
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label>Tahun Bergabung</label>
          <input type="number"
                 name="joined_year"
                 class="form-control @error('joined_year') is-invalid @enderror"
                 value="{{ old('joined_year', $isEdit ? $institution->joined_year : '') }}"
                 min="1900"
                 max="{{ date('Y') }}"
                 placeholder="{{ date('Y') }}">
          @error('joined_year')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
          <label>Jenis Institution</label>
          <input type="text"
                 name="institution_type"
                 class="form-control @error('institution_type') is-invalid @enderror"
                 value="{{ old('institution_type', $isEdit ? $institution->institution_type : '') }}"
                 placeholder="Masjid, Pesantren, Sekolah, dll">
          @error('institution_type')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
          <label>Bidang</label>
          <input type="text"
                 name="sector"
                 class="form-control @error('sector') is-invalid @enderror"
                 value="{{ old('sector', $isEdit ? $institution->sector : '') }}"
                 placeholder="Pendidikan, Dakwah, Sosial, dll">
          @error('sector')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
          <label>Provinsi</label>
          <input type="text"
                 name="province"
                 class="form-control @error('province') is-invalid @enderror"
                 value="{{ old('province', $isEdit ? $institution->province : '') }}">
          @error('province')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
          <label>Kota</label>
          <input type="text"
                 name="city"
                 class="form-control @error('city') is-invalid @enderror"
                 value="{{ old('city', $isEdit ? $institution->city : '') }}">
          @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-12">
        <div class="form-group">
          <label>Alamat</label>
          <input type="text"
                 name="address"
                 class="form-control @error('address') is-invalid @enderror"
                 value="{{ old('address', $isEdit ? $institution->address : '') }}"
                 placeholder="Alamat lengkap">
          @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label>WhatsApp</label>
          <input type="text"
                 name="whatsapp"
                 class="form-control @error('whatsapp') is-invalid @enderror"
                 value="{{ old('whatsapp', $isEdit ? $institution->whatsapp : '') }}"
                 placeholder="628xxxxxxxxxx">
          @error('whatsapp')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label>Email</label>
          <input type="email"
                 name="email"
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email', $isEdit ? $institution->email : '') }}"
                 placeholder="email@example.com">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label>Website</label>
          <input type="text"
                 name="website"
                 class="form-control @error('website') is-invalid @enderror"
                 value="{{ old('website', $isEdit ? $institution->website : '') }}"
                 placeholder="https://example.com">
          @error('website')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-12">
        <div class="form-group">
          <label>URL Lokasi</label>
          <input type="text"
                 name="location_url"
                 class="form-control @error('location_url') is-invalid @enderror"
                 value="{{ old('location_url', $isEdit ? $institution->location_url : '') }}"
                 placeholder="Link Google Maps">
          @error('location_url')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="col-md-12">
        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="description"
                    rows="4"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Deskripsi singkat institution">{{ old('description', $isEdit ? $institution->description : '') }}</textarea>
          @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .setting-list {
    max-height: 360px;
    overflow: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: .5rem;
    background: #fff;
  }

  .setting-item {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: .6rem .75rem;
    margin-bottom: .5rem;
    background: #f8fafc;
  }

  .setting-item:last-child {
    margin-bottom: 0;
  }

  .setting-item.active {
    border-color: rgba(59, 130, 246, .55);
    background: #eff6ff;
  }

  .option-check:checked + label {
    background: #e8f1ff !important;
    border-color: #0d6efd !important;
    color: #0d6efd !important;
  }
</style>