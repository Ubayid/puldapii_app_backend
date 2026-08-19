{{-- resources/views/admin/ustadz/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detail Ustadz')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-user mr-2"></i> Detail Ustadz
        </h3>

        <div class="d-flex ml-auto" style="gap:.5rem;">
          <a href="{{ route('admin.ustadz.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>
          <a href="{{ route('admin.ustadz.edit', $item->id) }}" class="btn btn-primary btn-sm">
            <i class="fas fa-edit mr-1"></i> Edit
          </a>
        </div>
      </div>

      <div class="card-body">
        <div class="row">

          {{-- KIRI: FOTO + RIWAYAT DAKWAH --}}
          <div class="col-md-4">
            {{-- FOTO + INFO SINGKAT --}}
            <div class="p-3 text-center" style="border:1px solid #eee;border-radius:14px;">
              @php $img = $item->image_url ?? null; @endphp
              <img
                src="{{ $img ?: 'https://via.placeholder.com/400x400?text=No+Image' }}"
                alt="Foto Ustadz"
                style="width:100%;max-width:260px;height:auto;border-radius:14px;object-fit:cover;"
              >

              <h4 class="mt-3 mb-1">{{ $item->name }}</h4>
              <div class="text-muted">{{ $item->title ?: '-' }}</div>

              <div class="mt-1">
                @forelse(($item->roles ?? []) as $r)
                  @php $avail = (int) optional($r->pivot)->is_available; @endphp

                  <span class="badge {{ $avail ? 'badge-success' : 'badge-danger' }} mr-1 mb-1">
                    {{ $r->name }}
                  </span>
                @empty
                  <span class="text-muted" style="font-size:12px;">-</span>
                @endforelse
              </div>
            </div>

            {{-- RIWAYAT DAKWAH (2 TERBARU) --}}
            @php
              $latestDakwah = collect($item->dakwah ?? [])
                ->sortByDesc(function($d){
                  return $d->date ? \Carbon\Carbon::parse($d->date)->timestamp : 0;
                })
                ->take(5)
                ->values();
            @endphp

            <div class="card mt-3" style="border:1px solid #eee;border-radius:14px;">
              <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Riwayat Dakwah</strong>
              </div>

              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <thead>
                    <tr>
                      <th style="width:60px;">#</th>
                      <th>Judul</th>
                      <th style="width:70px;" class="text-center">Detail</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($latestDakwah as $i => $d)
                      <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="font-weight-bold">{{ $d->title }}</td>
                        <td class="text-center">
                          @if(\Illuminate\Support\Facades\Route::has('admin.dakwah.show'))
                            <a class="btn btn-info btn-xs" href="{{ route('admin.dakwah.show', $d->id) }}" title="Detail">
                              <i class="fas fa-eye"></i>
                            </a>
                          @else
                            <span class="text-muted">-</span>
                          @endif
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="3" class="text-center text-muted p-3">
                          Belum ada data dakwah untuk ustadz ini.
                        </td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          {{-- KANAN: DETAIL INFORMASI --}}
          <div class="col-md-8">
            <div class="card" style="border:1px solid #eee;border-radius:14px;">
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tbody>
                    <tr>
                      <th style="width:220px;">Nama</th>
                      <td>{{ $item->name }}</td>
                    </tr>
                    <tr>
                      <th>Gelar / Title</th>
                      <td>{{ $item->title ?: '-' }}</td>
                    </tr>
                    <tr>
                      <th>Status</th>
                      <td>
                        @php
                          $status = strtolower(trim($item->status ?? ''));
                        @endphp

                        @if($status === 'aktif')
                          <span class="badge badge-success">Aktif</span>
                        @elseif($status === 'nonaktif')
                          <span class="badge badge-danger">Nonaktif</span>
                        @else
                          -
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <th>Gender</th>
                      <td>{{ $item->gender ?: '-' }}</td>
                    </tr>
                    <tr>
                      <th>Tempat, Tgl Lahir</th>
                      <td>
                        {{ $item->birth_place ?: '-' }}
                        @if($item->birth_date)
                          , {{ \Carbon\Carbon::parse($item->birth_date)->locale('id')->translatedFormat('d M Y') }}
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <th>Umur</th>
                      <td>{{ !is_null($item->age) ? (int)$item->age : '-' }}</td>
                    </tr>

                    <tr>
                      <th>No. Kontak</th>
                      <td>{{ $item->contact_number ?: '-' }}</td>
                    </tr>
                    <tr>
                      <th>Email</th>
                      <td>
                        @if($item->email)
                          <a href="mailto:{{ $item->email }}">{{ $item->email }}</a>
                        @else
                          -
                        @endif
                      </td>
                    </tr>

                    <tr>
                      <th>Alamat</th>
                      <td>{{ $item->address ?: '-' }}</td>
                    </tr>
                    <tr>
                      <th>Desa / Kelurahan</th>
                      <td>{{ $item->village ?: '-' }}</td>
                    </tr>
                    <tr>
                      <th>Kecamatan</th>
                      <td>{{ $item->district ?: '-' }}</td>
                    </tr>
                    <tr>
                      <th>Kota</th>
                      <td>{{ $item->city ?: '-' }}</td>
                    </tr>
                    
                    <tr>
  <th>Keahlian Utama</th>
  <td>
    @forelse($item->expertises as $expertise)
      <span class="badge badge-light border mr-1 mb-1 px-2 py-1">
        {{ $expertise->name }}
      </span>
    @empty
      -
    @endforelse
  </td>
</tr>
                    <tr>
                      <th>Bahasa</th>
                      <td>{{ $item->languages ?: '-' }}</td>
                    </tr>

                    <tr>
                      <th>Referensi Masjid</th>
                      <td>{{ $item->mosque_reference ?: '-' }}</td>
                    </tr>
                    <tr>
                      <th>Catatan Admin</th>
                      <td style="white-space:pre-line;">{{ $item->admin_note ?: '-' }}</td>
                    </tr>
                        @php
                      $videoUrl = $item->related_videos ?? null;
                      $embedUrl = null;
                      $videoMessage = 'Tidak ada video';

                      if ($videoUrl) {
                          if (preg_match('/youtube\.com\/watch\?v=([^\&]+)/', $videoUrl, $m)) {
                              $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                          } elseif (preg_match('/youtu\.be\/([^\?&]+)/', $videoUrl, $m)) {
                              $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                          } elseif (preg_match('/youtube\.com\/embed\/([^\?&]+)/', $videoUrl)) {
                              $embedUrl = $videoUrl;
                          } else {
                              $videoMessage = 'Link video tidak valid';
                          }
                      }
                    @endphp

                    @if($embedUrl)
                      <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:12px 12px 0px 0px;">
                        <iframe
                          src="{{ $embedUrl }}"
                          title="Video YouTube"
                          frameborder="0"
                          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                          allowfullscreen
                          style="position:absolute;top:0;left:0;width:100%;height:100%;border-radius:12px 12px 0 0;"
                        ></iframe>
                      </div>
                      @else
                        <div class="text-muted text-center py-4">
                          {{ $videoMessage }}
                        </div>
                      @endif
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div> {{-- row --}}
      </div>
    </div>
  </div>
</div>
@endsection
