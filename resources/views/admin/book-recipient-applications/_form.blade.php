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
  $isEdit = isset($application) && $application;

  $institutionTypes = $institutionTypes ?? [
    'Masjid',
    'Pesantren',
    'Sekolah',
    'Komunitas',
    'Majelis Taklim',
    'TPA / TPQ',
    'Lainnya',
  ];

  $statuses = $statuses ?? [
    'pending' => 'Menunggu',
    'approved' => 'Disetujui',
    'rejected' => 'Ditolak',
    'processed' => 'Diproses',
    'completed' => 'Selesai',
  ];

  $photoPreview = $isEdit && $application->institution_photo
    ? asset('storage/' . $application->institution_photo)
    : null;

  $isConfirmed = old('is_confirmed', $isEdit ? (int) $application->is_confirmed : 0);

  $statusValue = old('status', $isEdit ? $application->status : 'pending');
  $adminNoteValue = old('admin_note', $isEdit ? $application->admin_note : '');
@endphp

@if(!$isEdit)
  <input type="hidden" name="status" value="pending">
@endif

<div class="recipient-mobile-form">
  <div class="recipient-info-box mb-3">
    <div class="recipient-info-icon">
      <i class="fas fa-users"></i>
    </div>
    <div>
      <div class="font-weight-bold">
        Ajukan buku untuk masjid, pesantren, sekolah, dan komunitas.
      </div>
      <small class="text-muted">
        Pastikan data lembaga dan kebutuhan buku diisi dengan benar.
      </small>
    </div>
  </div>

  <div class="recipient-form-card">

    {{-- Nama lembaga --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-user"></i>
      </div>

      <div class="form-field">
        <label>Nama lembaga / penerima <span class="text-danger">*</span></label>
        <input
          type="text"
          name="institution_name"
          class="form-control @error('institution_name') is-invalid @enderror"
          value="{{ old('institution_name', $isEdit ? $application->institution_name : '') }}"
          placeholder="Masjid Nurul Hidayah"
        >

        @error('institution_name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Penanggung jawab --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-user"></i>
      </div>

      <div class="form-field">
        <label>Nama penanggung jawab <span class="text-danger">*</span></label>
        <input
          type="text"
          name="responsible_name"
          class="form-control @error('responsible_name') is-invalid @enderror"
          value="{{ old('responsible_name', $isEdit ? $application->responsible_name : '') }}"
          placeholder="Ahmad Faizal"
        >

        @error('responsible_name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- WhatsApp --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fab fa-whatsapp"></i>
      </div>

      <div class="form-field">
        <label>No. WhatsApp <span class="text-danger">*</span></label>
        <input
          type="text"
          name="whatsapp_number"
          class="form-control @error('whatsapp_number') is-invalid @enderror"
          value="{{ old('whatsapp_number', $isEdit ? $application->whatsapp_number : '') }}"
          placeholder="0812 3456 7890"
        >

        @error('whatsapp_number')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Alamat --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-map-marker-alt"></i>
      </div>

      <div class="form-field">
        <label>Alamat lengkap <span class="text-danger">*</span></label>
        <textarea
          name="address"
          rows="3"
          class="form-control @error('address') is-invalid @enderror"
          placeholder="Jl. Melati No. 10, Kel. Gilingan, Kec. Banjarsari..."
        >{{ old('address', $isEdit ? $application->address : '') }}</textarea>

        @error('address')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Kota dan Provinsi --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-map-marker-alt"></i>
      </div>

      <div class="form-field">
        <div class="row">
          <div class="col-md-6">
            <label>Kota / Kabupaten <span class="text-danger">*</span></label>
            <input
              type="text"
              name="city"
              class="form-control @error('city') is-invalid @enderror"
              value="{{ old('city', $isEdit ? $application->city : '') }}"
              placeholder="Kota Surakarta"
            >

            @error('city')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6 mt-3 mt-md-0">
            <label>Provinsi <span class="text-danger">*</span></label>
            <input
              type="text"
              name="province"
              class="form-control @error('province') is-invalid @enderror"
              value="{{ old('province', $isEdit ? $application->province : '') }}"
              placeholder="Jawa Tengah"
            >

            @error('province')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    {{-- Jenis lembaga --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-university"></i>
      </div>

      <div class="form-field">
        <label>Jenis lembaga <span class="text-danger">*</span></label>
        <select
          name="institution_type"
          class="form-control @error('institution_type') is-invalid @enderror"
        >
          <option value="">Pilih jenis lembaga</option>

          @foreach($institutionTypes as $type)
            <option
              value="{{ $type }}"
              {{ old('institution_type', $isEdit ? $application->institution_type : '') === $type ? 'selected' : '' }}
            >
              {{ $type }}
            </option>
          @endforeach
        </select>

        @error('institution_type')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Buku --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-book-open"></i>
      </div>

      <div class="form-field">
        <label>Buku yang diajukan <span class="text-danger">*</span></label>
        <select
          name="book_id"
          class="form-control @error('book_id') is-invalid @enderror"
        >
          <option value="">Pilih buku</option>

          @foreach($books as $book)
            <option
              value="{{ $book->id }}"
              {{ (string) old('book_id', $isEdit ? $application->book_id : '') === (string) $book->id ? 'selected' : '' }}
            >
              {{ $book->title }}
            </option>
          @endforeach
        </select>

        @error('book_id')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Jumlah --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-layer-group"></i>
      </div>

      <div class="form-field">
        <div class="row">
          <div class="col-md-6">
            <label>Jumlah buku <span class="text-danger">*</span></label>
            <input
              type="number"
              name="requested_quantity"
              min="1"
              class="form-control @error('requested_quantity') is-invalid @enderror"
              value="{{ old('requested_quantity', $isEdit ? $application->requested_quantity : '') }}"
              placeholder="100"
            >

            @error('requested_quantity')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6 mt-3 mt-md-0">
            <label>Jumlah jamaah / santri</label>
            <input
              type="number"
              name="people_count"
              min="1"
              class="form-control @error('people_count') is-invalid @enderror"
              value="{{ old('people_count', $isEdit ? $application->people_count : '') }}"
              placeholder="250"
            >

            @error('people_count')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    {{-- Alasan --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-clipboard-list"></i>
      </div>

      <div class="form-field">
        <label>Alasan pengajuan</label>
        <textarea
          name="reason"
          rows="3"
          class="form-control @error('reason') is-invalid @enderror"
          placeholder="Untuk melengkapi koleksi buku di masjid..."
        >{{ old('reason', $isEdit ? $application->reason : '') }}</textarea>

        @error('reason')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Upload foto --}}
    <div class="form-icon-row">
      <div class="form-icon">
        <i class="fas fa-image"></i>
      </div>

      <div class="form-field">
        <label>Upload foto lembaga <span class="text-muted">(opsional)</span></label>

        <label for="institutionPhotoInput" class="upload-box">
          <input
            type="file"
            name="institution_photo"
            id="institutionPhotoInput"
            class="d-none @error('institution_photo') is-invalid @enderror"
            accept="image/png,image/jpeg,image/jpg"
          >

          <div class="upload-content">
            <i class="fas fa-cloud-upload-alt"></i>
            <div>
              <strong>Klik untuk upload foto</strong>
              <small>Format JPG/PNG, maks. 5MB</small>
            </div>
          </div>
        </label>

        @error('institution_photo')
          <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <div id="photoPreviewBox" class="photo-preview-box {{ $photoPreview ? '' : 'd-none' }}">
          <img id="photoPreview" src="{{ $photoPreview }}" alt="Preview Foto Lembaga">
        </div>
      </div>
    </div>

    @if($isEdit)
      {{-- Status --}}
      <div class="form-icon-row">
        <div class="form-icon">
          <i class="fas fa-tasks"></i>
        </div>

        <div class="form-field">
          <label>Status Pengajuan <span class="text-danger">*</span></label>

          <select
            name="status"
            class="form-control @error('status') is-invalid @enderror"
          >
            @foreach($statuses as $key => $label)
              <option value="{{ $key }}" {{ $statusValue === $key ? 'selected' : '' }}>
                {{ $label }}
              </option>
            @endforeach
          </select>

          @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror

          <small class="text-muted">
            Status hanya bisa diubah saat edit pengajuan.
          </small>
        </div>
      </div>

      {{-- Catatan Admin --}}
      <div class="form-icon-row">
        <div class="form-icon">
          <i class="fas fa-sticky-note"></i>
        </div>

        <div class="form-field">
          <label>Catatan Admin</label>

          <textarea
            name="admin_note"
            rows="3"
            class="form-control @error('admin_note') is-invalid @enderror"
            placeholder="Contoh: Pengajuan disetujui, akan diproses minggu ini..."
          >{{ $adminNoteValue }}</textarea>

          @error('admin_note')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
    @endif

    {{-- Konfirmasi --}}
    <div class="form-icon-row mb-0">
      <div class="form-icon">
        <i class="fas fa-check-square"></i>
      </div>

      <div class="form-field">
        <div class="custom-control custom-checkbox confirm-checkbox">
          <input type="hidden" name="is_confirmed" value="0">

          <input
            type="checkbox"
            class="custom-control-input @error('is_confirmed') is-invalid @enderror"
            id="is_confirmed"
            name="is_confirmed"
            value="1"
            {{ $isConfirmed ? 'checked' : '' }}
          >

          <label class="custom-control-label" for="is_confirmed">
            Saya memastikan data yang diisi benar
          </label>

          @error('is_confirmed')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>

  </div>
</div>

<style>
  .recipient-mobile-form {
    max-width: 960px;
    margin: 0 auto;
  }

  .recipient-info-box {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #fffaf0;
    border: 1px solid #fde7b0;
    border-radius: 16px;
    padding: 16px 18px;
  }

  .recipient-info-icon {
    width: 54px;
    height: 54px;
    min-width: 54px;
    border-radius: 50%;
    background: #ffc107;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
  }

  .recipient-form-card {
    background: #ffffff;
    border: 1px solid #e6eef0;
    border-radius: 18px;
    padding: 22px 22px 8px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
  }

  .form-icon-row {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 16px;
  }

  .form-icon {
    width: 34px;
    min-width: 34px;
    padding-top: 30px;
    color: #16b8a6;
    font-size: 24px;
    text-align: center;
  }

  .form-field {
    flex: 1;
  }

  .form-field label {
    font-weight: 700;
    color: #263238;
    margin-bottom: 6px;
  }

  .recipient-form-card .form-control {
    border-radius: 10px;
    border-color: #d9dee3;
    min-height: 44px;
    color: #263238;
  }

  .recipient-form-card textarea.form-control {
    min-height: 90px;
  }

  .recipient-form-card .form-control:focus {
    border-color: #16b8a6;
    box-shadow: 0 0 0 .15rem rgba(22, 184, 166, .15);
  }

  .upload-box {
    width: 100%;
    border: 2px dashed #23bdb0;
    border-radius: 14px;
    padding: 18px;
    cursor: pointer;
    background: #fbfffe;
    margin-bottom: 0;
  }

  .upload-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    color: #0f8f84;
    text-align: left;
  }

  .upload-content i {
    font-size: 34px;
  }

  .upload-content strong {
    display: block;
    font-size: 16px;
  }

  .upload-content small {
    display: block;
    color: #7b8794;
    font-size: 12px;
  }

  .photo-preview-box {
    margin-top: 12px;
    width: 180px;
    height: 120px;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
  }

  .photo-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .confirm-checkbox {
    padding-top: 8px;
    padding-bottom: 8px;
  }

  .confirm-checkbox .custom-control-label {
    font-weight: 600;
  }

  .confirm-checkbox .custom-control-input:checked ~ .custom-control-label::before {
    border-color: #16b8a6;
    background-color: #16b8a6;
  }

  @media (max-width: 767.98px) {
    .recipient-form-card {
      padding: 18px 14px 6px;
      border-radius: 16px;
    }

    .form-icon-row {
      gap: 10px;
    }

    .form-icon {
      width: 28px;
      min-width: 28px;
      font-size: 20px;
    }

    .recipient-info-box {
      padding: 14px;
    }

    .recipient-info-icon {
      width: 46px;
      height: 46px;
      min-width: 46px;
      font-size: 20px;
    }
  }
</style>

@push('js')
<script>
(function () {
  const input = document.getElementById('institutionPhotoInput');
  const previewBox = document.getElementById('photoPreviewBox');
  const preview = document.getElementById('photoPreview');

  if (!input || !previewBox || !preview) return;

  input.addEventListener('change', function () {
    const file = this.files && this.files[0];

    if (!file) {
      previewBox.classList.add('d-none');
      preview.removeAttribute('src');
      return;
    }

    preview.src = URL.createObjectURL(file);
    previewBox.classList.remove('d-none');
  });
})();
</script>
@endpush