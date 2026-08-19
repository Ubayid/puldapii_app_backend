@extends('adminlte::page')

@section('title', 'Ustadz')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <h3 class="card-title mb-0 grow">
            <i class="fas fa-user mr-2"></i> Daftar Ustadz
          </h3>

          <div class="ml-auto">
  <a href="{{ route('admin.settings.admin-phone.edit') }}" class="btn btn-success btn-sm mr-2">
    <i class="fab fa-whatsapp mr-2"></i> Nomor Admin
  </a>

  <a href="{{ route('admin.ustadz.create') }}" class="btn btn-primary btn-sm">
    <i class="fas fa-plus mr-2"></i> Tambah
  </a>
</div>
        </div>

        {{-- Filter: search + per_page --}}
        <form method="GET" action="{{ route('admin.ustadz.index') }}" class="mt-3">
          <div class="row">
            <div class="col-md-8 mb-2 mb-md-0">
              <div class="input-group">
                <input type="text"
                      name="q"
                      value="{{ $q ?? '' }}"
                      class="form-control"
                      placeholder="Cari nama / kode / tema...">
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="fas fa-search"></i>
                  </button>

                  @if(!empty($q))
                    <a class="btn btn-outline-danger"
                      href="{{ route('admin.ustadz.index', ['per_page' => $perPage ?? 10]) }}"
                      title="Reset">
                      <i class="fas fa-times"></i>
                    </a>
                  @endif
                </div>
              </div>
            </div>

            <div class="col-md-4">
              @php $pp = (int)($perPage ?? 10); @endphp
              <select name="per_page" class="form-control" onchange="this.form.submit()">
                @foreach([10,25,50,100] as $n)
                  <option value="{{ $n }}" {{ $pp === $n ? 'selected' : '' }}>
                    {{ $n }} / halaman
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </form>
      </div>

      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th style="width:60px">#</th>
              <th style="width:90px">Gambar</th>
              <th>Nama</th>
              <th>email</th>
              <th>Tema</th>
              <th style="width:120px">Status</th>
              <th style="width:180px">Aksi</th>
            </tr>
          </thead>

          <tbody class="align-middle">
          @forelse($ustadz as $i => $u)
            <tr>
              <td>{{ $ustadz->firstItem() + $i }}</td>

              <td>
                @if($u->image_url)
                  <img src="{{ $u->image_url }}"
                      style="height:40px;width:40px;object-fit:cover;border-radius:6px;">
                @else
                  -
                @endif
              </td>

              <td>{{ $u->name }} {{ $u->title}}</td>
              <td>{{ $u->email }}</td>
              <td>{{ $u->main_theme ?? '-' }}</td>
              <td>
                @php
                  $status = strtolower(trim($u->status ?? ''));
                @endphp

                @if($status === 'aktif')
                  <span class="badge badge-success">Aktif</span>
                @elseif($status === 'nonaktif')
                  <span class="badge badge-danger">Nonaktif</span>
                @else
                  -
                @endif
              </td>

              <td class="text-nowrap">
                <a href="{{ route('admin.ustadz.show', $u->id) }}" class="btn btn-info btn-sm" title="Detail">
                  <i class="fas fa-eye"></i>
                </a>

                <a href="{{ route('admin.ustadz.edit', $u->id) }}" class="btn btn-warning btn-sm" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>

                <form id="deleteForm-{{ $u->id }}"
                      action="{{ route('admin.ustadz.destroy', $u->id) }}"
                      method="POST"
                      class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="button"
                          class="btn btn-danger btn-sm btn-delete"
                          data-id="{{ $u->id }}"
                          data-name="{{ $u->name }}"
                          title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center p-3">Belum ada data</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted small mb-2 mb-md-0">
          @if($ustadz->total() > 0)
            Menampilkan {{ $ustadz->firstItem() }} - {{ $ustadz->lastItem() }} dari {{ $ustadz->total() }} data
          @endif
        </div>
        <div>
          {{ $ustadz->links() }}
        </div>
      </div>

      @include('admin.ustadz._delete_modal')
    </div>
  </div>
</div>
@endsection
