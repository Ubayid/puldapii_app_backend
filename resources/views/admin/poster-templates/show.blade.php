{{-- resources/views/admin/poster-templates/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detail Template Poster')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

@php
  $image = $posterTemplate->image_url ?? null;
  $thumbnail = $posterTemplate->thumbnail_url ?? null;

  $previewImage = $thumbnail ?: $image;

  $placeholder = 'https://via.placeholder.com/600x800?text=No+Poster';

  $status = strtolower(trim($posterTemplate->status ?? ''));

  function posterImageUrl($path) {
    if (!$path) {
      return null;
    }

    if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
      return $path;
    }

    return asset($path);
  }
@endphp

<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-image mr-2"></i> Detail Template Poster
        </h3>

        <div class="d-flex ml-auto" style="gap:.5rem;">
          <a href="{{ route('admin.poster-templates.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>

          <a href="{{ route('admin.poster-templates.edit', $posterTemplate->id) }}" class="btn btn-primary btn-sm">
            <i class="fas fa-edit mr-1"></i> Edit
          </a>
        </div>
      </div>

      <div class="card-body">
        <div class="row">

          {{-- KIRI: PREVIEW POSTER --}}
          <div class="col-md-4">
            <div class="poster-preview-card text-center">
              <div class="poster-preview-box">
                <img
                  src="{{ posterImageUrl($previewImage) ?: $placeholder }}"
                  alt="{{ $posterTemplate->title }}"
                >
              </div>

              <h4 class="mt-3 mb-1">{{ $posterTemplate->title }}</h4>

              <div class="mb-2">
                @if($status === 'published')
                  <span class="badge badge-success">Published</span>
                @elseif($status === 'draft')
                  <span class="badge badge-warning">Draft</span>
                @elseif($status === 'hidden')
                  <span class="badge badge-danger">Hidden</span>
                @else
                  <span class="badge badge-secondary">-</span>
                @endif
              </div>

              <div class="mt-2">
                @if($posterTemplate->is_banner)
                  <span class="badge badge-info mr-1 mb-1">Banner</span>
                @endif

                @if($posterTemplate->is_featured)
                  <span class="badge badge-warning mr-1 mb-1">Featured</span>
                @endif

                @if(!$posterTemplate->is_banner && !$posterTemplate->is_featured)
                  <span class="text-muted small">Tidak ditandai khusus</span>
                @endif
              </div>
            </div>

            {{-- KATEGORI --}}
            <div class="card mt-3 poster-side-card">
              <div class="card-header">
                <strong>Kategori</strong>
              </div>

              <div class="card-body">
                @forelse($posterTemplate->categories as $category)
                  <span class="badge badge-light border mr-1 mb-1 px-2 py-1">
                    {{ $category->name }}
                  </span>
                @empty
                  <span class="text-muted">Belum ada kategori.</span>
                @endforelse
              </div>
            </div>
          </div>

          {{-- KANAN: DETAIL INFORMASI --}}
          <div class="col-md-8">
            <div class="card poster-detail-card">
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tbody>
                    <tr>
                      <th style="width:220px;">Judul Template</th>
                      <td>{{ $posterTemplate->title }}</td>
                    </tr>

                    <tr>
                      <th>Status</th>
                      <td>
                        @if($status === 'published')
                          <span class="badge badge-success">Published</span>
                        @elseif($status === 'draft')
                          <span class="badge badge-warning">Draft</span>
                        @elseif($status === 'hidden')
                          <span class="badge badge-danger">Hidden</span>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Kategori</th>
                      <td>
                        @forelse($posterTemplate->categories as $category)
                          <span class="badge badge-light border mr-1 mb-1 px-2 py-1">
                            {{ $category->name }}
                          </span>
                        @empty
                          -
                        @endforelse
                      </td>
                    </tr>

                    <tr>
                      <th>Banner</th>
                      <td>
                        @if($posterTemplate->is_banner)
                          <span class="badge badge-info">Ya</span>
                        @else
                          <span class="badge badge-secondary">Tidak</span>
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Urutan Banner</th>
                      <td>{{ $posterTemplate->banner_order ?? 0 }}</td>
                    </tr>

                    <tr>
                      <th>Featured</th>
                      <td>
                        @if($posterTemplate->is_featured)
                          <span class="badge badge-warning">Ya</span>
                        @else
                          <span class="badge badge-secondary">Tidak</span>
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Jumlah View</th>
                      <td>{{ number_format($posterTemplate->view_count ?? 0) }}</td>
                    </tr>

                    <tr>
                      <th>File Gambar</th>
                      <td>
                        @if($image)
                          <a href="{{ posterImageUrl($image) }}" target="_blank">
                            Lihat gambar asli
                          </a>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Thumbnail</th>
                      <td>
                        @if($thumbnail)
                          <a href="{{ posterImageUrl($thumbnail) }}" target="_blank">
                            Lihat thumbnail
                          </a>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Dibuat Pada</th>
                      <td>
                        @if($posterTemplate->created_at)
                          {{ $posterTemplate->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Terakhir Diubah</th>
                      <td>
                        @if($posterTemplate->updated_at)
                          {{ $posterTemplate->updated_at->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                          -
                        @endif
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            {{-- AKSI --}}
            <div class="card mt-3 poster-detail-card">
              <div class="card-header">
                <strong>Aksi</strong>
              </div>

              <div class="card-body">
                <a href="{{ route('admin.poster-templates.edit', $posterTemplate->id) }}" class="btn btn-primary">
                  <i class="fas fa-edit mr-1"></i> Edit Template
                </a>

                <a href="{{ route('admin.poster-templates.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                </a>

                <form
                  id="deleteForm-{{ $posterTemplate->id }}"
                  action="{{ route('admin.poster-templates.destroy', $posterTemplate->id) }}"
                  method="POST"
                  class="d-inline"
                >
                  @csrf
                  @method('DELETE')

                  <button
                    type="button"
                    class="btn btn-danger btn-delete"
                    data-id="{{ $posterTemplate->id }}"
                    data-name="{{ $posterTemplate->title }}"
                  >
                    <i class="fas fa-trash mr-1"></i> Hapus
                  </button>
                </form>
              </div>
            </div>

          </div>
        </div>
      </div>

      @include('admin.poster-templates._delete_modal')
    </div>
  </div>
</div>
@endsection

@push('css')
<style>
  .poster-preview-card {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 1rem;
    background: #ffffff;
  }

  .poster-preview-box {
    width: 100%;
    max-width: 320px;
    margin: 0 auto;
    aspect-ratio: 3 / 4;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: #f8fafc;
  }

  .poster-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .poster-side-card,
  .poster-detail-card {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    overflow: hidden;
  }

  .poster-detail-card table th {
    vertical-align: middle;
    background: #f8fafc;
  }

  .poster-detail-card table td {
    vertical-align: middle;
  }

  @media (max-width: 767.98px) {
    .poster-preview-card {
      margin-bottom: 1rem;
    }

    .poster-detail-card table th {
      width: 150px !important;
    }
  }
</style>
@endpush