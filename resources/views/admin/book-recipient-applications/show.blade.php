{{-- resources/views/admin/book-recipient-applications/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detail Pengajuan Penerima Buku')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

@php
  $imageUrl = function ($path) {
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

  $photo = $imageUrl($application->institution_photo ?? null);

  $placeholder = 'data:image/svg+xml;base64,' . base64_encode('
    <svg xmlns="http://www.w3.org/2000/svg" width="600" height="450" viewBox="0 0 600 450">
      <rect width="600" height="450" fill="#f8fafc"/>
      <rect x="55" y="55" width="490" height="340" rx="24" fill="#e2e8f0"/>
      <circle cx="300" cy="175" r="65" fill="#cbd5e1"/>
      <rect x="150" y="270" width="300" height="32" rx="10" fill="#cbd5e1"/>
      <rect x="200" y="320" width="200" height="24" rx="8" fill="#cbd5e1"/>
      <text x="300" y="405" text-anchor="middle" font-family="Arial, sans-serif" font-size="26" font-weight="700" fill="#64748b">
        Foto Lembaga
      </text>
    </svg>
  ');

  $statuses = [
    'pending' => 'Menunggu',
    'approved' => 'Disetujui',
    'rejected' => 'Ditolak',
    'processed' => 'Diproses',
    'completed' => 'Selesai',
  ];

  $statusBadges = [
    'pending' => 'badge-warning',
    'approved' => 'badge-success',
    'rejected' => 'badge-danger',
    'processed' => 'badge-info',
    'completed' => 'badge-primary',
  ];

  $status = $application->status ?? 'pending';
@endphp

<div class="row">
  <div class="col-12">
    <div class="card mt-3">

      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-hand-holding-heart mr-2"></i> Detail Pengajuan Penerima Buku
        </h3>

        <div class="d-flex ml-auto" style="gap:.5rem;">
          <a href="{{ route('admin.book-recipient-applications.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>

          <a href="{{ route('admin.book-recipient-applications.edit', $application->id) }}" class="btn btn-primary btn-sm">
            <i class="fas fa-edit mr-1"></i> Edit
          </a>

          <button
            type="button"
            class="btn btn-danger btn-sm"
            data-toggle="modal"
            data-target="#deleteApplicationModal"
          >
            <i class="fas fa-trash mr-1"></i> Hapus
          </button>
        </div>
      </div>

      <div class="card-body">
        <div class="row">

          {{-- KIRI: FOTO / RINGKASAN --}}
          <div class="col-md-4">
            <div class="application-preview-card text-center">
              <div class="application-preview-box">
                <img
                  src="{{ $photo ?: $placeholder }}"
                  alt="{{ $application->institution_name }}"
                  onerror="this.src='{{ $placeholder }}'"
                >
              </div>

              <h4 class="mt-3 mb-1">{{ $application->institution_name }}</h4>

              <small class="text-muted d-block">
                {{ $application->institution_type ?: 'Jenis lembaga belum diisi' }}
              </small>

              <div class="mt-3">
                <span class="badge {{ $statusBadges[$status] ?? 'badge-secondary' }} px-3 py-2">
                  {{ $statuses[$status] ?? ucfirst($status) }}
                </span>

                @if($application->is_confirmed)
                  <span class="badge badge-success px-3 py-2">
                    Terkonfirmasi
                  </span>
                @else
                  <span class="badge badge-secondary px-3 py-2">
                    Belum Terkonfirmasi
                  </span>
                @endif
              </div>
            </div>

            <div class="card mt-3 application-detail-card">
              <div class="card-header">
                <strong>Ringkasan Pengajuan</strong>
              </div>

              <div class="card-body">
                <div class="summary-item">
                  <span>Buku Diminta</span>
                  <strong>{{ number_format($application->requested_quantity ?? 0) }} buku</strong>
                </div>

                <div class="summary-item">
                  <span>Jumlah Jamaah / Santri</span>
                  <strong>
                    @if($application->people_count)
                      {{ number_format($application->people_count) }} orang
                    @else
                      -
                    @endif
                  </strong>
                </div>

                <div class="summary-item mb-0">
                  <span>Buku</span>
                  <strong>{{ optional($application->book)->title ?: '-' }}</strong>
                </div>
              </div>
            </div>
          </div>

          {{-- KANAN: DETAIL --}}
          <div class="col-md-8">
            <div class="card application-detail-card">
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tbody>
                    <tr>
                      <th style="width:230px;">Nama Lembaga / Penerima</th>
                      <td>{{ $application->institution_name }}</td>
                    </tr>

                    <tr>
                      <th>Jenis Lembaga</th>
                      <td>{{ $application->institution_type ?: '-' }}</td>
                    </tr>

                    <tr>
                      <th>Nama Penanggung Jawab</th>
                      <td>{{ $application->responsible_name }}</td>
                    </tr>

                    <tr>
                      <th>No. WhatsApp</th>
                      <td>
                        @if($application->whatsapp_number)
                          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $application->whatsapp_number) }}"
                             target="_blank">
                            <i class="fab fa-whatsapp mr-1"></i>
                            {{ $application->whatsapp_number }}
                          </a>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Alamat Lengkap</th>
                      <td>{!! $application->address ? nl2br(e($application->address)) : '-' !!}</td>
                    </tr>

                    <tr>
                      <th>Kota / Kabupaten</th>
                      <td>{{ $application->city ?: '-' }}</td>
                    </tr>

                    <tr>
                      <th>Provinsi</th>
                      <td>{{ $application->province ?: '-' }}</td>
                    </tr>

                    <tr>
                      <th>Buku yang Diajukan</th>
                      <td>
                        @if($application->book)
                          <div class="d-flex align-items-center flex-wrap" style="gap:.5rem;">
                            <span class="badge badge-light border px-2 py-1">
                              {{ $application->book->title }}
                            </span>

                            <a href="{{ route('admin.books.show', $application->book->id) }}"
                               class="btn btn-info btn-xs">
                              <i class="fas fa-eye mr-1"></i> Lihat Buku
                            </a>
                          </div>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Jumlah Buku</th>
                      <td>{{ number_format($application->requested_quantity ?? 0) }} buku</td>
                    </tr>

                    <tr>
                      <th>Jumlah Jamaah / Santri</th>
                      <td>
                        @if($application->people_count)
                          {{ number_format($application->people_count) }} orang
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Status</th>
                      <td>
                        <span class="badge {{ $statusBadges[$status] ?? 'badge-secondary' }}">
                          {{ $statuses[$status] ?? ucfirst($status) }}
                        </span>
                      </td>
                    </tr>

                    <tr>
                      <th>Konfirmasi Data</th>
                      <td>
                        @if($application->is_confirmed)
                          <span class="badge badge-success">
                            <i class="fas fa-check mr-1"></i> Sudah dikonfirmasi
                          </span>
                        @else
                          <span class="badge badge-secondary">
                            <i class="fas fa-times mr-1"></i> Belum dikonfirmasi
                          </span>
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Foto Lembaga</th>
                      <td>
                        @if($photo)
                          <a href="{{ $photo }}" target="_blank">
                            Lihat foto asli
                          </a>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Dibuat Pada</th>
                      <td>
                        @if($application->created_at)
                          {{ $application->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Terakhir Diubah</th>
                      <td>
                        @if($application->updated_at)
                          {{ $application->updated_at->locale('id')->translatedFormat('d M Y, H:i') }}
                        @else
                          -
                        @endif
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            {{-- ALASAN --}}
            <div class="card mt-3 application-detail-card">
              <div class="card-header">
                <strong>Alasan Pengajuan</strong>
              </div>

              <div class="card-body">
                @if($application->reason)
                  <p class="mb-0">{!! nl2br(e($application->reason)) !!}</p>
                @else
                  <span class="text-muted">Belum ada alasan pengajuan.</span>
                @endif
              </div>
            </div>

            {{-- CATATAN ADMIN --}}
            <div class="card mt-3 application-detail-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Catatan Admin</strong>

                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary ml-auto"
                  data-toggle="modal"
                  data-target="#updateStatusModal"
                >
                  <i class="fas fa-sync-alt mr-1"></i> Update Status
                </button>
              </div>

              <div class="card-body">
                @if($application->admin_note)
                  <p class="mb-0">{!! nl2br(e($application->admin_note)) !!}</p>
                @else
                  <span class="text-muted">Belum ada catatan admin.</span>
                @endif
              </div>
            </div>

          </div>
        </div>
      </div>

      {{-- FORM DELETE --}}
      <form
        id="deleteApplicationForm"
        action="{{ route('admin.book-recipient-applications.destroy', $application->id) }}"
        method="POST"
        class="d-none"
      >
        @csrf
        @method('DELETE')
      </form>

      {{-- MODAL DELETE --}}
      <div class="modal fade" id="deleteApplicationModal" tabindex="-1" role="dialog" aria-labelledby="deleteApplicationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header bg-danger">
              <h5 class="modal-title" id="deleteApplicationModalLabel">
                <i class="fas fa-trash mr-1"></i> Hapus Pengajuan
              </h5>

              <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <div class="modal-body">
              Yakin ingin menghapus pengajuan dari
              <strong>{{ $application->institution_name }}</strong>?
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
                onclick="document.getElementById('deleteApplicationForm').submit()"
              >
                Ya, Hapus
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- MODAL UPDATE STATUS --}}
      <div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <form
            action="{{ route('admin.book-recipient-applications.update-status', $application->id) }}"
            method="POST"
            class="modal-content"
          >
            @csrf
            @method('PATCH')

            <div class="modal-header bg-primary">
              <h5 class="modal-title" id="updateStatusModalLabel">
                <i class="fas fa-sync-alt mr-1"></i> Update Status Pengajuan
              </h5>

              <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <div class="modal-body">
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                  @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>
                      {{ $label }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="form-group mb-0">
                <label>Catatan Admin</label>
                <textarea
                  name="admin_note"
                  rows="4"
                  class="form-control"
                  placeholder="Tambahkan catatan admin..."
                >{{ old('admin_note', $application->admin_note) }}</textarea>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">
                Batal
              </button>

              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Simpan Status
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('css')
<style>
  .application-preview-card {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 1rem;
    background: #ffffff;
  }

  .application-preview-box {
    width: 100%;
    max-width: 360px;
    margin: 0 auto;
    aspect-ratio: 4 / 3;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: #f8fafc;
  }

  .application-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .application-detail-card {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    overflow: hidden;
  }

  .application-detail-card table th {
    vertical-align: middle;
    background: #f8fafc;
  }

  .application-detail-card table td {
    vertical-align: middle;
  }

  .summary-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    border-bottom: 1px solid #eef2f7;
    padding-bottom: .75rem;
    margin-bottom: .75rem;
  }

  .summary-item span {
    color: #6b7280;
  }

  .summary-item strong {
    text-align: right;
  }

  .btn-xs {
    padding: .125rem .35rem;
    font-size: .75rem;
    line-height: 1.4;
    border-radius: .2rem;
  }

  @media (max-width: 767.98px) {
    .application-preview-card {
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

    .application-detail-card table th {
      width: 145px !important;
    }

    .summary-item {
      flex-direction: column;
      gap: .25rem;
    }

    .summary-item strong {
      text-align: left;
    }
  }
</style>
@endpush