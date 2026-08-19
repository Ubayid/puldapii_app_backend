@extends('adminlte::page')

@section('title', 'Institutions')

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
            <i class="fas fa-university mr-2"></i> Daftar Institutions
          </h3>

          <a href="{{ route('admin.institutions.create') }}" class="btn btn-primary btn-sm ml-auto">
            <i class="fas fa-plus mr-2"></i> Tambah
          </a>
        </div>

        <form method="GET" action="{{ route('admin.institutions.index') }}" class="mt-3">
          <div class="row">
            <div class="col-md-8 mb-2 mb-md-0">
              <div class="input-group">
                <input type="text"
                       name="q"
                       value="{{ $q ?? '' }}"
                       class="form-control"
                       placeholder="Cari nama / email / bidang / provinsi / kota...">

                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="fas fa-search"></i>
                  </button>

                  @if(!empty($q))
                    <a class="btn btn-outline-danger"
                       href="{{ route('admin.institutions.index', ['per_page' => $perPage ?? 10]) }}"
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
                @foreach([10, 25, 50, 100] as $n)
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
              <th style="width:90px">Logo</th>
              <th>Nama</th>
              <th>Jenis</th>
              <th>Bidang</th>
              <th>Lokasi</th>
              <th style="width:100px">Bergabung</th>
              <th style="width:120px">Verifikasi</th>
              <th style="width:100px">Status</th>
              <th style="width:180px">Aksi</th>
            </tr>
          </thead>

          <tbody class="align-middle">
          @forelse($institutions as $i => $institution)
            <tr>
              <td>{{ $institutions->firstItem() + $i }}</td>

              <td>
                @if($institution->logo_url)
                  <img src="{{ $institution->logo_url }}"
                       alt="{{ $institution->name }}"
                       style="height:40px;width:40px;object-fit:cover;border-radius:6px;">
                @else
                  -
                @endif
              </td>

              <td>
                <strong>{{ $institution->name }}</strong>

                @if($institution->email)
                  <div class="text-muted small">
                    {{ $institution->email }}
                  </div>
                @endif
              </td>

              <td>{{ $institution->institution_type ?? '-' }}</td>

              <td>{{ $institution->sector ?? '-' }}</td>

              <td>
                @php
                  $location = collect([
                    $institution->city,
                    $institution->province,
                  ])->filter()->implode(', ');
                @endphp

                {{ $location ?: '-' }}
              </td>

              <td>{{ $institution->joined_year ?? '-' }}</td>

              <td>
                @if($institution->verification_status === 'verified')
                  <span class="badge badge-success">Verified</span>
                @elseif($institution->verification_status === 'unverified')
                  <span class="badge badge-secondary">Unverified</span>
                @else
                  -
                @endif
              </td>

              <td>
                @if($institution->status === 'active')
                  <span class="badge badge-success">Active</span>
                @elseif($institution->status === 'inactive')
                  <span class="badge badge-danger">Inactive</span>
                @else
                  -
                @endif
              </td>

              <td class="text-nowrap">
                <a href="{{ route('admin.institutions.show', $institution->id) }}"
                   class="btn btn-info btn-sm"
                   title="Detail">
                  <i class="fas fa-eye"></i>
                </a>

                <a href="{{ route('admin.institutions.edit', $institution->id) }}"
                   class="btn btn-warning btn-sm"
                   title="Edit">
                  <i class="fas fa-edit"></i>
                </a>

                <form id="deleteForm-{{ $institution->id }}"
                      action="{{ route('admin.institutions.destroy', $institution->id) }}"
                      method="POST"
                      class="d-inline">
                  @csrf
                  @method('DELETE')

                  <button type="button"
                          class="btn btn-danger btn-sm btn-delete"
                          data-id="{{ $institution->id }}"
                          data-name="{{ $institution->name }}"
                          title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="10" class="text-center p-3">Belum ada data</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted small mb-2 mb-md-0">
          @if($institutions->total() > 0)
            Menampilkan {{ $institutions->firstItem() }} - {{ $institutions->lastItem() }} dari {{ $institutions->total() }} data
          @endif
        </div>

        <div>
          {{ $institutions->links() }}
        </div>
      </div>

      @include('admin.institutions._delete_modal')
    </div>
  </div>
</div>
@endsection

@section('js')
<script>
  $(function () {
    let deleteForm = null;

    $(document).on('click', '.btn-delete', function () {
      deleteForm = $(this).closest('form');

      const name = $(this).data('name') || '-';

      $('#deleteName').text(name);
      $('#deleteModal').modal('show');
    });

    $('#btnConfirmDelete').on('click', function () {
      if (deleteForm) {
        deleteForm.submit();
      }
    });
  });
</script>
@endsection