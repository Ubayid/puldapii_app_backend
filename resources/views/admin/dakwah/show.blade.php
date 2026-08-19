@extends('adminlte::page')

@section('title', 'Detail Dakwah')

@section('content')
@php
  \Carbon\Carbon::setLocale('id');

  $tanggalTampil = null;
  if (!empty($item->date)) {
    try {
      $tanggalTampil = \Carbon\Carbon::parse($item->date)->translatedFormat('l, d F');
    } catch (\Exception $e) {
      $tanggalTampil = $item->date;
    }
  }

  $ustadzName = $item->ustadz->name ?? '-';
  $ustadzId   = $item->ustadz_id ?? '-';
  $img        = $item->ustadz->image_url ?? null;
@endphp

<div class="row">
  <div class="col-12">
    <div class="card shadow-sm mt-3">
      <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-info-circle mr-2"></i> Detail Dakwah
        </h3>

        <div class="ml-auto">
          <a href="{{ route('admin.dakwah.index') }}" class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>
        </div>
      </div>

      <div class="card-body">
        <div class="row">

          {{-- Left: Ustadz Card --}}
          <div class="col-md-4 mb-3 mb-md-0">
            <div class="card shadow-none mb-0" style="border:1px solid #eee;border-radius:16px;">
              <div class="card-body text-center p-4">
                <div class="mb-3">
                  <img
                    src="{{ $img ?: 'https://via.placeholder.com/240?text=Ustadz' }}"
                    alt="Foto Ustadz"
                    class="img-circle elevation-2"
                    style="width:140px;height:140px;object-fit:cover;"
                  >
                </div>

                <div class="h5 font-weight-bold mb-1">{{ $ustadzName }}</div>

                <hr class="my-3">

                <div class="small text-muted">
                  <i class="fas fa-book-open mr-1"></i>
                  Pemateri kajian
                </div>

                @php $tags = $item->tags ?? collect(); @endphp

                <div class="my-3">
                  @forelse($tags as $t)
                    <span class="badge badge-primary mr-1 mb-1" style="border:1px solid #ddd; border-radius:999px; padding:.45rem .7rem; font-weight:600;">{{ $t->name }}</span>
                  @empty
                    <span class="text-muted">-</span>
                  @endforelse
                </div>
              </div>
            </div>
          </div>

          {{-- Right: Detail --}}
          <div class="col-md-8">
            <div class="d-flex align-items-start">
              <div class="grow">
                <h4 class="mb-1 font-weight-bold">{{ $item->title }}</h4>
                
              </div>

              <div class="ml-2">
                <span class="badge badge-light p-2" style="border:1px solid #eee;border-radius:10px;">
                  <i class="fas fa-check-circle text-success mr-1"></i> Detail
                </span>
              </div>
            </div>

            <hr>

            {{-- Info Boxes --}}
            <div class="row">
              <div class="col-lg-4 col-md-6">
                <div class="info-box shadow-sm" style="border-radius:14px;">
                  <span class="info-box-icon bg-primary" style="border-radius:14px;">
                    <i class="far fa-calendar"></i>
                  </span>
                  <div class="info-box-content">
                    <span class="info-box-text">Tanggal</span>
                    <span class="info-box-number" style="font-size:14px;">
                      {{ $tanggalTampil ?: '-' }}
                    </span>
                  </div>
                </div>
              </div>

              <div class="col-lg-4 col-md-6">
                <div class="info-box shadow-sm" style="border-radius:14px;">
                  <span class="info-box-icon bg-info" style="border-radius:14px;">
                    <i class="far fa-clock"></i>
                  </span>
                  <div class="info-box-content">
                    <span class="info-box-text">Jam</span>
                    <span class="info-box-number" style="font-size:14px;">
                      {{ $item->time ?: '-' }}
                    </span>
                  </div>
                </div>
              </div>

              <div class="col-lg-4 col-md-12">
                <div class="info-box shadow-sm" style="border-radius:14px;">
                  <span class="info-box-icon bg-success" style="border-radius:14px;">
                    <i class="fas fa-moon"></i>
                  </span>
                  <div class="info-box-content">
                    <span class="info-box-text">Tanggal Hijriah</span>
                    <span class="info-box-number" style="font-size:14px;">
                      {{ $item->islamic_date ?: '-' }}
                    </span>
                  </div>
                </div>
              </div>
            </div>

            {{-- DESKRIPSI --}}
            <div class="callout callout-info shadow-sm" style="border-radius:14px;">
              <div class="d-flex align-items-start">
                <div class="mr-3" style="font-size:22px;">
                  <i class="fas fa-align-left"></i>
                </div>
                <div style="flex:1;">
                  <div class="font-weight-bold mb-1">Deskripsi</div>
                  <div class="text-muted">
                    {!! !empty($item->description) ? nl2br(e($item->description)) : '-' !!}
                  </div>
                </div>
              </div>
            </div>

            @php
              $locationName = trim($item->location ?? '');
              $address = trim($item->location_address ?? '');

              $lat = $item->location_lat ?? null; // sesuaikan
              $lng = $item->location_lng ?? null; // sesuaikan

              // untuk embed map: prioritas koordinat, fallback gabungan nama+alamat
              $qText = trim(($locationName !== '' ? $locationName : '') . ' ' . ($address !== '' ? $address : ''));
              $q = (!empty($lat) && !empty($lng))
                  ? rawurlencode($lat . ',' . $lng)
                  : rawurlencode($qText);
            @endphp

            <div class="callout callout-warning shadow-sm" style="border-radius:14px;">
              <div class="d-flex align-items-start">
                <div class="mr-3" style="font-size:22px;">
                  <i class="fas fa-map-marker-alt"></i>
                </div>

                <div style="flex:1;">
                  <div class="font-weight-bold mb-1">Lokasi</div>

                  {{-- tampilkan location dulu --}}
                  <div>{{ $locationName !== '' ? $locationName : '-' }}</div>

                  {{-- lalu address --}}
                  <div class="text-muted">{{ $address !== '' ? $address : '-' }}</div>

                  {{-- MAP EMBED --}}
                  @if($q)
                    <div class="mt-2" style="border-radius:14px; overflow:hidden;">
                      <iframe
                        src="https://www.google.com/maps?q={{ $q }}&z=16&output=embed"
                        width="100%"
                        height="240"
                        style="border:0;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                      </iframe>
                    </div>
                  @endif
                </div>
              </div>
            </div>

            {{-- Actions --}}
            <div class="d-flex flex-wrap justify-content-end mt-4">
              <a href="{{ route('admin.dakwah.edit', $item->id) }}" class="btn btn-warning mr-2 mb-2">
                <i class="fas fa-edit mr-1"></i> Edit
              </a>

              <form action="{{ route('admin.dakwah.destroy', $item->id) }}" method="POST"
                    onsubmit="return confirm('Yakin hapus dakwah ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger mb-2" type="submit">
                  <i class="fas fa-trash mr-1"></i> Hapus
                </button>
              </form>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
