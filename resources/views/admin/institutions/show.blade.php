{{-- resources/views/admin/institutions/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detail Institution')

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

@php
  $logoUrl = $institution->logo_url
    ?? ($institution->logo ? asset('storage/' . $institution->logo) : null);

  $coverUrl = $institution->cover_image_url
    ?? ($institution->cover_image ? asset('storage/' . $institution->cover_image) : null);

  $galleries = $institution->galleries ?? collect();
  $programs = $institution->programs ?? collect();
@endphp

<div class="card mt-3 institution-page-card">
  <div class="card-header pb-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
      <h3 class="card-title mb-2 mb-md-0">
        <i class="fas fa-university mr-2"></i> Detail Institution
      </h3>

      <a href="{{ route('admin.institutions.index') }}"
         class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
      </a>
    </div>

    <ul class="nav nav-tabs institution-tabs" id="institutionTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active"
           id="detail-tab"
           data-toggle="tab"
           href="#tabDetail"
           role="tab"
           aria-controls="tabDetail"
           aria-selected="true">
          <i class="fas fa-info-circle mr-1"></i> Detail
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link"
           id="gallery-tab"
           data-toggle="tab"
           href="#tabGallery"
           role="tab"
           aria-controls="tabGallery"
           aria-selected="false">
          <i class="fas fa-images mr-1"></i> Gallery
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link"
           id="program-tab"
           data-toggle="tab"
           href="#tabProgram"
           role="tab"
           aria-controls="tabProgram"
           aria-selected="false">
          <i class="fas fa-list-alt mr-1"></i> Program
        </a>
      </li>
    </ul>
  </div>

  <div class="card-body">
    <div class="tab-content" id="institutionTabsContent">

      {{-- TAB 1: DETAIL --}}
      <div class="tab-pane fade show active"
           id="tabDetail"
           role="tabpanel"
           aria-labelledby="detail-tab">

        <div class="row">
          <div class="col-lg-4">
            <div class="media-card text-center mb-3">
              <div class="section-label mb-2">
                <i class="fas fa-image mr-1"></i> Logo
              </div>

              @if($logoUrl)
                <img src="{{ $logoUrl }}"
                     alt="Logo {{ $institution->name }}"
                     class="img-fluid logo-preview">
              @else
                <div class="empty-media">
                  <i class="fas fa-image fa-3x mb-2"></i>
                  <div>Belum ada logo</div>
                </div>
              @endif
            </div>

            <div class="media-card text-center mb-3">
              <div class="section-label mb-2">
                <i class="fas fa-image mr-1"></i> Cover
              </div>

              @if($coverUrl)
                <img src="{{ $coverUrl }}"
                     alt="Cover {{ $institution->name }}"
                     class="img-fluid cover-preview">
              @else
                <div class="empty-media">
                  <i class="fas fa-image fa-3x mb-2"></i>
                  <div>Belum ada cover</div>
                </div>
              @endif
            </div>

            <div class="info-list">
              <div class="info-item {{ $institution->is_active ? 'active' : '' }}">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <b>Tampil di Aplikasi</b>
                    <div class="text-muted small">Status tampil data</div>
                  </div>

                  @if($institution->is_active)
                    <span class="badge badge-success">Ya</span>
                  @else
                    <span class="badge badge-secondary">Tidak</span>
                  @endif
                </div>
              </div>

              <div class="info-item">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <b>Status</b>
                    <div class="text-muted small">Status institution</div>
                  </div>

                  @if($institution->status === 'active')
                    <span class="badge badge-primary">Active</span>
                  @else
                    <span class="badge badge-secondary">Inactive</span>
                  @endif
                </div>
              </div>

              <div class="info-item">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <b>Verifikasi</b>
                    <div class="text-muted small">Status verifikasi</div>
                  </div>

                  @if($institution->verification_status === 'verified')
                    <span class="badge badge-success">Verified</span>
                  @else
                    <span class="badge badge-warning">Unverified</span>
                  @endif
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-8 mt-3 mt-lg-0">
            <div class="detail-box">
              <div class="detail-header">
                <h4 class="mb-1">{{ $institution->name ?? '-' }}</h4>
                <div class="text-muted">
                  {{ $institution->institution_type ?? 'Jenis institution belum diisi' }}
                </div>
              </div>

              <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped mb-0 detail-table">
                  <tr>
                    <th>Nama Institution</th>
                    <td>{{ $institution->name ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>Jenis Institution</th>
                    <td>{{ $institution->institution_type ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>Bidang</th>
                    <td>{{ $institution->sector ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>Tahun Bergabung</th>
                    <td>{{ $institution->joined_year ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>Provinsi</th>
                    <td>{{ $institution->province ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>Kota</th>
                    <td>{{ $institution->city ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>Alamat</th>
                    <td>{{ $institution->address ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>WhatsApp</th>
                    <td>
                      @if($institution->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $institution->whatsapp) }}"
                           target="_blank">
                          {{ $institution->whatsapp }}
                        </a>
                      @else
                        -
                      @endif
                    </td>
                  </tr>

                  <tr>
                    <th>Email</th>
                    <td>{{ $institution->email ?? '-' }}</td>
                  </tr>

                  <tr>
                    <th>Website</th>
                    <td>
                      @if($institution->website)
                        <a href="{{ $institution->website }}" target="_blank">
                          {{ $institution->website }}
                        </a>
                      @else
                        -
                      @endif
                    </td>
                  </tr>

                  <tr>
                    <th>URL Lokasi</th>
                    <td>
                      @if($institution->location_url)
                        <a href="{{ $institution->location_url }}" target="_blank">
                          Buka Lokasi
                        </a>
                      @else
                        -
                      @endif
                    </td>
                  </tr>

                  <tr>
                    <th>Deskripsi</th>
                    <td>{{ $institution->description ?? '-' }}</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- TAB 2: GALLERY --}}
      <div class="tab-pane fade"
           id="tabGallery"
           role="tabpanel"
           aria-labelledby="gallery-tab">

        <div class="section-toolbar">
          <div>
            <h4 class="mb-1">
              <i class="fas fa-images mr-1"></i> Gallery Institution
            </h4>
            <div class="text-muted small">
              Kelola foto atau dokumentasi institution.
            </div>
          </div>

          <button type="button"
                  class="btn btn-primary btn-sm mt-2 mt-md-0"
                  data-toggle="modal"
                  data-target="#modalAddGallery">
            <i class="fas fa-plus mr-1"></i> Tambah Gallery
          </button>
        </div>

        <div class="row">
          @forelse($galleries as $gallery)
            @php
              $galleryImage = $gallery->image_url
                ?? ($gallery->image ? asset('storage/' . $gallery->image) : null);
            @endphp

            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
              <div class="gallery-card">
                @if($galleryImage)
                  <img src="{{ $galleryImage }}"
                       alt="{{ $gallery->title ?? 'Gallery' }}"
                       class="gallery-img">
                @else
                  <div class="gallery-empty">
                    <i class="fas fa-image fa-2x"></i>
                    <div class="small mt-1">No Image</div>
                  </div>
                @endif

                <div class="p-3">
                  <div class="font-weight-bold text-truncate">
                    {{ $gallery->title ?? 'Gallery' }}
                  </div>

                  @if($gallery->description)
                    <div class="text-muted small mt-1">
                      {{ \Illuminate\Support\Str::limit($gallery->description, 70) }}
                    </div>
                  @endif

                  <div class="d-flex justify-content-between align-items-center mt-3">
                    @if($gallery->is_active)
                      <span class="badge badge-success">Aktif</span>
                    @else
                      <span class="badge badge-secondary">Nonaktif</span>
                    @endif

                    <div class="d-flex">
                      <button type="button"
                              class="btn btn-warning btn-xs mr-1"
                              data-toggle="modal"
                              data-target="#modalEditGallery{{ $gallery->id }}">
                        <i class="fas fa-edit"></i>
                      </button>

                      <form action="{{ route('admin.institution-galleries.destroy', $gallery->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin hapus gallery ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-xs">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- MODAL EDIT GALLERY --}}
            <div class="modal fade" id="modalEditGallery{{ $gallery->id }}" tabindex="-1" role="dialog">
              <div class="modal-dialog" role="document">
                <form action="{{ route('admin.institution-galleries.update', $gallery->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="modal-content">
                  @csrf
                  @method('PUT')

                  <div class="modal-header">
                    <h5 class="modal-title">
                      <i class="fas fa-edit mr-1"></i> Edit Gallery
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                      <span>&times;</span>
                    </button>
                  </div>

                  <div class="modal-body">
                    @if($galleryImage)
                      <div class="mb-3">
                        <label>Gambar Saat Ini</label>
                        <div>
                          <img src="{{ $galleryImage }}"
                               alt="{{ $gallery->title ?? 'Gallery' }}"
                               class="modal-preview-img">
                        </div>
                      </div>
                    @endif

                    <div class="form-group">
                      <label>Gambar</label>
                      <input type="file"
                             name="image"
                             class="form-control-file"
                             accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                      <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <div class="form-group">
                      <label>Judul</label>
                      <input type="text"
                             name="title"
                             class="form-control"
                             value="{{ old('title', $gallery->title) }}"
                             placeholder="Judul gallery">
                    </div>

                    <div class="form-group">
                      <label>Deskripsi</label>
                      <textarea name="description"
                                rows="3"
                                class="form-control"
                                placeholder="Deskripsi gallery">{{ old('description', $gallery->description) }}</textarea>
                    </div>

                    <div class="form-group">
                      <label>Urutan</label>
                      <input type="number"
                             name="sort_order"
                             class="form-control"
                             value="{{ old('sort_order', $gallery->sort_order) }}"
                             placeholder="0">
                    </div>

                    <div class="form-check">
                      <input type="checkbox"
                             name="is_active"
                             value="1"
                             class="form-check-input"
                             id="galleryActive{{ $gallery->id }}"
                             {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}>

                      <label class="form-check-label" for="galleryActive{{ $gallery->id }}">
                        Aktif
                      </label>
                    </div>
                  </div>

                  <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                      Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                      Simpan Perubahan
                    </button>
                  </div>
                </form>
              </div>
            </div>
          @empty
            <div class="col-12">
              <div class="empty-section">
                <i class="fas fa-images fa-2x mb-2"></i>
                <div>Belum ada gallery.</div>
              </div>
            </div>
          @endforelse
        </div>
      </div>

      {{-- TAB 3: PROGRAM --}}
      <div class="tab-pane fade"
           id="tabProgram"
           role="tabpanel"
           aria-labelledby="program-tab">

        <div class="section-toolbar">
          <div>
            <h4 class="mb-1">
              <i class="fas fa-list-alt mr-1"></i> Program Institution
            </h4>
            <div class="text-muted small">
              Kelola program yang dimiliki institution.
            </div>
          </div>

          <button type="button"
                  class="btn btn-primary btn-sm mt-2 mt-md-0"
                  data-toggle="modal"
                  data-target="#modalAddProgram">
            <i class="fas fa-plus mr-1"></i> Tambah Program
          </button>
        </div>

        <div class="row">
          @forelse($programs as $program)
            @php
              $programImage = $program->image_url
                ?? ($program->image ? asset('storage/' . $program->image) : null);
            @endphp

            <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
              <div class="program-card">
                @if($programImage)
                  <img src="{{ $programImage }}"
                       alt="{{ $program->title ?? 'Program' }}"
                       class="program-img">
                @else
                  <div class="program-empty-img">
                    <i class="fas fa-list-alt fa-2x"></i>
                  </div>
                @endif

                <div class="p-3">
                  <div class="d-flex justify-content-between align-items-start">
                    <h5 class="mb-1 program-title">
                      {{ $program->title ?? 'Program' }}
                    </h5>

                    @if($program->is_active)
                      <span class="badge badge-success">Aktif</span>
                    @else
                      <span class="badge badge-secondary">Nonaktif</span>
                    @endif
                  </div>

                  @if($program->description)
                    <div class="text-muted small mt-2">
                      {{ \Illuminate\Support\Str::limit($program->description, 120) }}
                    </div>
                  @else
                    <div class="text-muted small mt-2">
                      Belum ada deskripsi program.
                    </div>
                  @endif

                  <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="text-muted small">
                      Urutan: {{ $program->sort_order ?? 0 }}
                    </span>

                    <div class="d-flex">
                      <button type="button"
                              class="btn btn-warning btn-xs mr-1"
                              data-toggle="modal"
                              data-target="#modalEditProgram{{ $program->id }}">
                        <i class="fas fa-edit"></i>
                      </button>

                      <form action="{{ route('admin.institution-programs.destroy', $program->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin hapus program ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-xs">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- MODAL EDIT PROGRAM --}}
            <div class="modal fade" id="modalEditProgram{{ $program->id }}" tabindex="-1" role="dialog">
              <div class="modal-dialog" role="document">
                <form action="{{ route('admin.institution-programs.update', $program->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="modal-content">
                  @csrf
                  @method('PUT')

                  <div class="modal-header">
                    <h5 class="modal-title">
                      <i class="fas fa-edit mr-1"></i> Edit Program
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                      <span>&times;</span>
                    </button>
                  </div>

                  <div class="modal-body">
                    @if($programImage)
                      <div class="mb-3">
                        <label>Gambar Saat Ini</label>
                        <div>
                          <img src="{{ $programImage }}"
                               alt="{{ $program->title ?? 'Program' }}"
                               class="modal-preview-img">
                        </div>
                      </div>
                    @endif

                    <div class="form-group">
                      <label>Gambar</label>
                      <input type="file"
                             name="image"
                             class="form-control-file"
                             accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                      <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <div class="form-group">
                      <label>Judul Program <span class="text-danger">*</span></label>
                      <input type="text"
                             name="title"
                             class="form-control"
                             value="{{ old('title', $program->title) }}"
                             placeholder="Judul program"
                             required>
                    </div>

                    <div class="form-group">
                      <label>Deskripsi</label>
                      <textarea name="description"
                                rows="4"
                                class="form-control"
                                placeholder="Deskripsi program">{{ old('description', $program->description) }}</textarea>
                    </div>

                    <div class="form-group">
                      <label>Urutan</label>
                      <input type="number"
                             name="sort_order"
                             class="form-control"
                             value="{{ old('sort_order', $program->sort_order) }}"
                             placeholder="0">
                    </div>

                    <div class="form-check">
                      <input type="checkbox"
                             name="is_active"
                             value="1"
                             class="form-check-input"
                             id="programActive{{ $program->id }}"
                             {{ old('is_active', $program->is_active) ? 'checked' : '' }}>

                      <label class="form-check-label" for="programActive{{ $program->id }}">
                        Aktif
                      </label>
                    </div>
                  </div>

                  <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                      Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                      Simpan Perubahan
                    </button>
                  </div>
                </form>
              </div>
            </div>
          @empty
            <div class="col-12">
              <div class="empty-section">
                <i class="fas fa-list-alt fa-2x mb-2"></i>
                <div>Belum ada program.</div>
              </div>
            </div>
          @endforelse
        </div>
      </div>

    </div>
  </div>
</div>

{{-- MODAL TAMBAH GALLERY --}}
<div class="modal fade" id="modalAddGallery" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="{{ route('admin.institutions.galleries.store', $institution->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="modal-content">
      @csrf

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-plus mr-1"></i> Tambah Gallery
        </h5>

        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label>Gambar <span class="text-danger">*</span></label>
          <input type="file"
                 name="image"
                 class="form-control-file @error('image') is-invalid @enderror"
                 accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                 required>

          @error('image')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror

          <small class="text-muted">JPG/PNG/WebP. Maksimal 2MB.</small>
        </div>

        <div class="form-group">
          <label>Judul</label>
          <input type="text"
                 name="title"
                 class="form-control @error('title') is-invalid @enderror"
                 value="{{ old('title') }}"
                 placeholder="Caption gallery">

          @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="description"
                    rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Deskripsi gallery">{{ old('description') }}</textarea>

          @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Urutan</label>
          <input type="number"
                 name="sort_order"
                 class="form-control @error('sort_order') is-invalid @enderror"
                 value="{{ old('sort_order', 0) }}"
                 placeholder="0">

          @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-check">
          <input type="checkbox"
                 name="is_active"
                 value="1"
                 class="form-check-input"
                 id="galleryAddActive"
                 checked>

          <label class="form-check-label" for="galleryAddActive">
            Aktif
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button"
                class="btn btn-secondary"
                data-dismiss="modal">
          Batal
        </button>

        <button type="submit" class="btn btn-primary">
          Simpan Gallery
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL TAMBAH PROGRAM --}}
<div class="modal fade" id="modalAddProgram" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="{{ route('admin.institutions.programs.store', $institution->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="modal-content">
      @csrf

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-plus mr-1"></i> Tambah Program
        </h5>

        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label>Gambar</label>
          <input type="file"
                 name="image"
                 class="form-control-file @error('image') is-invalid @enderror"
                 accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

          @error('image')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror

          <small class="text-muted">JPG/PNG/WebP. Maksimal 2MB.</small>
        </div>

        <div class="form-group">
          <label>Judul Program <span class="text-danger">*</span></label>
          <input type="text"
                 name="title"
                 class="form-control @error('title') is-invalid @enderror"
                 value="{{ old('title') }}"
                 placeholder="Contoh: Tahfidz, Kajian, Pendidikan"
                 required>

          @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="description"
                    rows="4"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Deskripsi program">{{ old('description') }}</textarea>

          @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Urutan</label>
          <input type="number"
                 name="sort_order"
                 class="form-control @error('sort_order') is-invalid @enderror"
                 value="{{ old('sort_order', 0) }}"
                 placeholder="0">

          @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-check">
          <input type="checkbox"
                 name="is_active"
                 value="1"
                 class="form-check-input"
                 id="programAddActive"
                 checked>

          <label class="form-check-label" for="programAddActive">
            Aktif
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button"
                class="btn btn-secondary"
                data-dismiss="modal">
          Batal
        </button>

        <button type="submit" class="btn btn-primary">
          Simpan Program
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('css')
<style>
  .institution-page-card {
    border-radius: 14px;
    overflow: hidden;
  }

  .institution-tabs {
    border-bottom: 0;
  }

  .institution-tabs .nav-link {
    border-radius: 10px 10px 0 0;
    font-weight: 600;
    color: #64748b;
  }

  .institution-tabs .nav-link.active {
    color: #2563eb;
    background: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
  }

  .section-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    padding: 1rem;
    margin-bottom: 1rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
  }

  .section-label {
    font-weight: 700;
    color: #475569;
    text-align: left;
  }

  .media-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1rem;
    background: #f8fafc;
  }

  .logo-preview {
    max-height: 160px;
    object-fit: contain;
    border-radius: 12px;
  }

  .cover-preview {
    width: 100%;
    max-height: 210px;
    object-fit: cover;
    border-radius: 12px;
  }

  .empty-media {
    min-height: 150px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    background: #fff;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
  }

  .info-list {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: .5rem;
    background: #fff;
  }

  .info-item {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: .65rem .75rem;
    margin-bottom: .5rem;
    background: #f8fafc;
  }

  .info-item:last-child {
    margin-bottom: 0;
  }

  .info-item.active {
    border-color: rgba(59, 130, 246, .55);
    background: #eff6ff;
  }

  .detail-box {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1rem;
    background: #fff;
  }

  .detail-header {
    padding: 1rem;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
  }

  .detail-table th {
    width: 220px;
    background: #f8fafc;
    vertical-align: middle;
  }

  .detail-table td {
    vertical-align: middle;
  }

  .gallery-card,
  .program-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
    height: 100%;
    box-shadow: 0 4px 14px rgba(15, 23, 42, .04);
  }

  .gallery-img,
  .gallery-empty {
    width: 100%;
    height: 155px;
  }

  .gallery-img {
    object-fit: cover;
    display: block;
  }

  .gallery-empty {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: #f8fafc;
    color: #94a3b8;
  }

  .program-img,
  .program-empty-img {
    width: 100%;
    height: 165px;
  }

  .program-img {
    object-fit: cover;
    display: block;
  }

  .program-empty-img {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    color: #94a3b8;
  }

  .program-title {
    font-size: 1rem;
    font-weight: 700;
  }

  .empty-section {
    padding: 2.5rem 1rem;
    text-align: center;
    color: #94a3b8;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 14px;
  }

  .modal-preview-img {
    width: 100%;
    max-height: 180px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
  }

  .btn-xs {
    padding: .15rem .35rem;
    font-size: .75rem;
    line-height: 1.4;
    border-radius: .2rem;
  }

  @media (max-width: 575.98px) {
    .institution-tabs {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      overflow-y: hidden;
      white-space: nowrap;
    }

    .institution-tabs .nav-item {
      flex: 0 0 auto;
    }

    .detail-table th {
      width: 140px;
    }

    .section-toolbar {
      align-items: flex-start;
    }
  }
</style>
@endsection