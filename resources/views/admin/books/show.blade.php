{{-- resources/views/admin/books/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detail Buku')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

@php
  $bookImageUrl = function ($path) {
    if (!$path) {
      return null;
    }

    if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', 'data:'])) {
      return $path;
    }

    if (\Illuminate\Support\Str::startsWith($path, ['storage/', 'uploads/'])) {
      return asset($path);
    }

    return asset('storage/' . $path);
  };

  $cover = $book->cover_image_url ?? $bookImageUrl($book->cover_image ?? null);

  $placeholder = 'data:image/svg+xml;base64,' . base64_encode('
    <svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800">
      <rect width="600" height="800" fill="#f8fafc"/>
      <rect x="60" y="60" width="480" height="680" rx="28" fill="#e2e8f0"/>
      <rect x="120" y="130" width="360" height="80" rx="12" fill="#cbd5e1"/>
      <rect x="120" y="250" width="360" height="26" rx="8" fill="#cbd5e1"/>
      <rect x="120" y="300" width="280" height="26" rx="8" fill="#cbd5e1"/>
      <circle cx="300" cy="470" r="85" fill="#cbd5e1"/>
      <text x="300" y="650" text-anchor="middle" font-family="Arial, sans-serif" font-size="34" font-weight="700" fill="#64748b">
        Cover Buku
      </text>
    </svg>
  ');

  $status = strtolower(trim($book->status ?? ''));

  $targetQuantity = (int) ($book->target_quantity ?? 0);
  $collectedQuantity = (int) ($book->collected_quantity ?? 0);

  $progress = $targetQuantity > 0
    ? min(100, round(($collectedQuantity / $targetQuantity) * 100))
    : 0;

  $benefits = $book->benefits ?? [];

  if (is_string($benefits)) {
    $decodedBenefits = json_decode($benefits, true);

    $benefits = is_array($decodedBenefits)
      ? $decodedBenefits
      : collect(preg_split('/\r\n|\r|\n/', $benefits))
          ->map(fn ($item) => trim($item))
          ->filter()
          ->values()
          ->toArray();
  }
@endphp

<div class="row">
  <div class="col-12">
    <div class="card mt-3">

      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-book mr-2"></i> Detail Buku
        </h3>

        <div class="d-flex ml-auto" style="gap:.5rem;">
          <a href="{{ route('admin.books.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>

          <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-primary btn-sm">
            <i class="fas fa-edit mr-1"></i> Edit
          </a>

          <button
            type="button"
            class="btn btn-danger btn-sm"
            data-toggle="modal"
            data-target="#deleteBookModal"
          >
            <i class="fas fa-trash mr-1"></i> Hapus
          </button>
        </div>
      </div>

      <div class="card-body">
        <div class="row">

          {{-- KIRI: COVER --}}
          <div class="col-md-4">
            <div class="book-preview-card text-center">
              <div class="book-preview-box">
                <img
                  src="{{ $cover ?: $placeholder }}"
                  alt="{{ $book->title }}"
                  onerror="this.src='{{ $placeholder }}'"
                >
              </div>

              <h4 class="mt-3 mb-0">{{ $book->title }}</h4>

              @if($book->author)
                <small class="text-muted d-block mt-1">
                  {{ $book->author }}
                </small>
              @endif
            </div>
          </div>

          {{-- KANAN: DETAIL --}}
          <div class="col-md-8">
            <div class="card book-detail-card">
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tbody>
                    <tr>
                      <th style="width:220px;">Judul Buku</th>
                      <td>{{ $book->title }}</td>
                    </tr>

                    <tr>
                      <th>Slug</th>
                      <td>{{ $book->slug ?: '-' }}</td>
                    </tr>

                    <tr>
                      <th>Penulis</th>
                      <td>{{ $book->author ?: '-' }}</td>
                    </tr>

                    <tr>
                      <th>Kategori</th>
                      <td>
                        @if($book->category)
                          <span class="badge badge-light border px-2 py-1">
                            {{ $book->category->name }}
                          </span>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Status</th>
                      <td>
                        @if($status === 'active')
                          <span class="badge badge-success">Active</span>
                        @elseif($status === 'draft')
                          <span class="badge badge-warning">Draft</span>
                        @elseif($status === 'inactive')
                          <span class="badge badge-danger">Inactive</span>
                        @else
                          <span class="badge badge-secondary">-</span>
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Featured</th>
                      <td>
                        @if($book->is_featured)
                          <span class="badge badge-warning">Ya</span>
                        @else
                          <span class="badge badge-secondary">Tidak</span>
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Jumlah Halaman</th>
                      <td>{{ number_format($book->total_pages ?? 0) }} halaman</td>
                    </tr>

                    <tr>
                      <th>Biaya Cetak</th>
                      <td>Rp {{ number_format($book->print_cost ?? 0, 0, ',', '.') }}</td>
                    </tr>

                    <tr>
                      <th>Target Buku</th>
                      <td>{{ number_format($targetQuantity) }} buku</td>
                    </tr>

                    <tr>
                      <th>Buku Terkumpul</th>
                      <td>
                        <div class="d-flex align-items-center flex-wrap" style="gap:.5rem;">
                          <strong>{{ number_format($collectedQuantity) }} buku</strong>
                          <span class="text-muted">/ {{ number_format($targetQuantity) }} buku</span>
                          <span class="badge badge-success">{{ $progress }}%</span>
                        </div>

                        <div class="progress mt-2" style="height: 8px; max-width: 360px;">
                          <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            style="width: {{ $progress }}%;"
                            aria-valuenow="{{ $progress }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                          ></div>
                        </div>
                      </td>
                    </tr>

                    <tr>
                      <th>Urutan</th>
                      <td>{{ $book->sort_order ?? 0 }}</td>
                    </tr>

                    <tr>
                      <th>Cover Buku</th>
                      <td>
                        @if($cover)
                          <a href="{{ $cover }}" target="_blank">
                            Lihat cover asli
                          </a>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Dibuat Pada</th>
                      <td>
                        @if($book->created_at)
                          {{ $book->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Terakhir Diubah</th>
                      <td>
                        @if($book->updated_at)
                          {{ $book->updated_at->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                          -
                        @endif
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            {{-- DESKRIPSI --}}
            <div class="card mt-3 book-detail-card">
              <div class="card-header">
                <strong>Deskripsi Buku</strong>
              </div>

              <div class="card-body">
                @if($book->description)
                  <p class="mb-0">{!! nl2br(e($book->description)) !!}</p>
                @else
                  <span class="text-muted">Belum ada deskripsi.</span>
                @endif
              </div>
            </div>

            {{-- MANFAAT --}}
            <div class="card mt-3 book-detail-card">
              <div class="card-header">
                <strong>Manfaat Buku</strong>
              </div>

              <div class="card-body">
                @if(!empty($benefits))
                  <ul class="mb-0 pl-3">
                    @foreach($benefits as $benefit)
                      <li>{{ $benefit }}</li>
                    @endforeach
                  </ul>
                @else
                  <span class="text-muted">Belum ada manfaat buku.</span>
                @endif
              </div>
            </div>

            {{-- PREVIEW GAMBAR --}}
            <div class="card mt-3 book-detail-card">
              <div class="card-header">
                <strong>Preview Gambar Buku</strong>
              </div>

              <div class="card-body">
                @if($book->previewImages && $book->previewImages->count())
                  <div class="row">
                    @foreach($book->previewImages as $previewImage)
                      @php
                        $previewUrl = $bookImageUrl($previewImage->image ?? null);
                      @endphp

                      <div class="col-lg-3 col-md-4 col-6 mb-3">
                        <a href="{{ $previewUrl ?: '#' }}" target="_blank" class="book-preview-image">
                          <img
                            src="{{ $previewUrl ?: $placeholder }}"
                            alt="Preview {{ $book->title }}"
                            onerror="this.src='{{ $placeholder }}'"
                          >
                        </a>
                      </div>
                    @endforeach
                  </div>
                @else
                  <span class="text-muted">Belum ada preview gambar.</span>
                @endif
              </div>
            </div>

          </div>
        </div>
      </div>

      {{-- FORM DELETE --}}
      <form
        id="deleteBookForm"
        action="{{ route('admin.books.destroy', $book->id) }}"
        method="POST"
        class="d-none"
      >
        @csrf
        @method('DELETE')
      </form>

      {{-- MODAL DELETE --}}
      <div class="modal fade" id="deleteBookModal" tabindex="-1" role="dialog" aria-labelledby="deleteBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header bg-danger">
              <h5 class="modal-title" id="deleteBookModalLabel">
                <i class="fas fa-trash mr-1"></i> Hapus Buku
              </h5>

              <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <div class="modal-body">
              Yakin ingin menghapus buku <strong>{{ $book->title }}</strong>?
              <br>
              <small class="text-muted">
                Data yang sudah dihapus tidak bisa dikembalikan.
              </small>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">
                Batal
              </button>

              <button
                type="button"
                class="btn btn-danger"
                onclick="document.getElementById('deleteBookForm').submit()"
              >
                Ya, Hapus
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('css')
<style>
  .book-preview-card {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 1rem;
    background: #ffffff;
  }

  .book-preview-box {
    width: 100%;
    max-width: 320px;
    margin: 0 auto;
    aspect-ratio: 3 / 4;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: #f8fafc;
  }

  .book-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .book-detail-card {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    overflow: hidden;
  }

  .book-detail-card table th {
    vertical-align: middle;
    background: #f8fafc;
  }

  .book-detail-card table td {
    vertical-align: middle;
  }

  .book-preview-image {
    display: block;
    width: 100%;
    aspect-ratio: 3 / 4;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: #f8fafc;
  }

  .book-preview-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  @media (max-width: 767.98px) {
    .book-preview-card {
      margin-bottom: 1rem;
    }

    .card-header {
      flex-direction: column;
      align-items: flex-start !important;
    }

    .card-header .d-flex {
      margin-left: 0 !important;
      margin-top: .75rem;
      flex-wrap: wrap;
    }

    .book-detail-card table th {
      width: 145px !important;
    }
  }
</style>
@endpush