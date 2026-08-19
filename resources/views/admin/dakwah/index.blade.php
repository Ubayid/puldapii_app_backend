@extends('adminlte::page')

@section('title', 'Dakwah')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0 mr-3">
          <i class="fas fa-microphone-alt mr-2"></i> Daftar Dakwah
        </h3>

        <form class="ml-auto d-flex" method="GET" action="{{ route('admin.dakwah.index') }}">
          <input type="text" name="q" class="form-control form-control-sm"
                placeholder="Cari judul / ustadz / lokasi..." value="{{ $q ?? '' }}">
          <button class="btn btn-sm btn-outline-secondary mr-2" type="submit">
            <i class="fas fa-search"></i>
          </button>
          <select name="per_page" class="form-control form-control-sm ">
            @foreach([10,20,50,100] as $n)
              <option value="{{ $n }}" {{ (int)request('per_page',10)===$n ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
          </select>
        </form>

        <a href="{{ route('admin.dakwah.create') }}" class="btn btn-primary btn-sm ml-2">
          <i class="fas fa-plus mr-1"></i> Tambah
        </a>
      </div>

      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th style="width:60px">#</th>
              <th>Ustadz</th>
              <th>Judul</th>
              <th>Tanggal</th>
              <th>Jam</th>
              <th>Lokasi</th>
              <th style="width:150px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($dakwah as $i => $row)
              <tr>
                <td class="align-middle">{{ $dakwah->firstItem() + $i }}</td>

                <td class="align-middle">
                  <div class="d-flex align-items-center">
                    @php $img = $row->ustadz->image_url ?? null; @endphp
                    <img src="{{ $img ?: 'https://via.placeholder.com/40?text=U' }}"
                        style="width:40px;height:40px;border-radius:10px;object-fit:cover;"
                        class="mr-2" alt="ustadz">
                    <div>
                      <div class="font-weight-bold">{{ $row->ustadz->name ?? '-' }}</div>
                    </div>
                  </div>
                </td>

                <td class="align-middle">
                  <div class="font-weight-bold">{{ $row->title }}</div>
                </td>

                @php
                    \Carbon\Carbon::setLocale('id');

                    $tanggalTampil = '-';

                    if (!empty($row->date)) {
                      try {
                        // Kalau DB sudah YYYY-MM-DD / datetime, ini aman
                        $tanggalTampil = \Carbon\Carbon::parse($row->date)->translatedFormat('l, d F');
                      } catch (\Exception $e) {
                        // Kalau ternyata formatnya "Senin, 20 Mei" (atau variasinya), tampilkan apa adanya
                        $tanggalTampil = $row->date;
                      }
                    }
                @endphp
                <td>
                  <div>{{ $tanggalTampil }}</div>
                  @if($row->islamic_date)
                    <small class="text-muted">{{ $row->islamic_date }}</small>
                  @endif
                </td>
                <td class="align-middle">{{ $row->time ?? '-' }}</td>
                <td class="align-middle">{{ $row->location ?? '-' }}</td>

                <td class="text-nowrap align-middle">
                  <a href="{{ route('admin.dakwah.show', $row->id) }}" class="btn btn-info btn-sm">
                    <i class="fas fa-eye "></i> 
                  </a>
                  <a href="{{ route('admin.dakwah.edit', $row->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit "></i> 
                  </a>

                  <form action="{{ route('admin.dakwah.destroy', $row->id) }}" method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin hapus dakwah ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" type="submit">
                      <i class="fas fa-trash "></i> 
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  Belum ada data dakwah.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  @if($dakwah->hasPages())
    <div class="card-footer">
      {{ $dakwah->links() }}
    </div>
  @endif
</div>
@endsection
