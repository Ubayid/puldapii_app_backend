@extends('adminlte::page')

@section('title', 'Pengajuan Penerima Buku')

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
            <i class="fas fa-hand-holding-heart mr-2"></i> Pengajuan Penerima Buku
          </h3>

          <a href="{{ route('admin.book-recipient-applications.create') }}"
             class="btn btn-primary btn-sm ml-auto">
            <i class="fas fa-plus mr-2"></i> Tambah
          </a>
        </div>

        {{-- Filter: search + book + status --}}
        <form method="GET"
              action="{{ route('admin.book-recipient-applications.index') }}"
              class="mt-3">
          <div class="row">
            <div class="col-md-4 mb-2 mb-md-0">
              <div class="input-group">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Cari lembaga / PJ / WA / kota / provinsi...">

                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="fas fa-search"></i>
                  </button>

                  @if(request()->filled('search') || request()->filled('status') || request()->filled('book_id'))
                    <a class="btn btn-outline-danger"
                       href="{{ route('admin.book-recipient-applications.index') }}"
                       title="Reset">
                      <i class="fas fa-times"></i>
                    </a>
                  @endif
                </div>
              </div>
            </div>

            <div class="col-md-4 mb-2 mb-md-0">
              <select name="book_id" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Buku</option>

                {{-- books ambil dari $books yang dikirim controller --}}
                @foreach($books as $book)
                  <option value="{{ $book->id }}"
                    {{ (string) request('book_id') === (string) $book->id ? 'selected' : '' }}>
                    {{ $book->title }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Status</option>

                @foreach($statuses as $key => $label)
                  <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                    {{ $label }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </form>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th style="width:60px">#</th>
                <th>Lembaga</th>
                <th style="width:180px">Penanggung Jawab</th>
                <th style="width:220px">Buku</th>
                <th style="width:180px">Lokasi</th>
                <th style="width:130px">Jumlah</th>
                <th style="width:130px">Status</th>
                <th style="width:130px">Konfirmasi</th>
                <th style="width:130px">Tanggal</th>
                <th style="width:170px">Aksi</th>
              </tr>
            </thead>

            <tbody class="align-middle">
              @forelse($applications as $i => $application)
                <tr>
                  <td>{{ $applications->firstItem() + $i }}</td>

                  <td>
                    <strong>{{ $application->institution_name }}</strong>

                    @if($application->institution_type)
                      <div class="small text-muted">
                        {{ $application->institution_type }}
                      </div>
                    @endif

                    @if($application->institution_photo)
                      <a href="{{ asset('storage/' . $application->institution_photo) }}"
                         target="_blank"
                         class="badge badge-light border mt-1">
                        <i class="fas fa-image mr-1"></i> Foto
                      </a>
                    @endif
                  </td>

                  <td>
                    <strong>{{ $application->responsible_name }}</strong>

                    @if($application->whatsapp_number)
                      <div class="small text-muted">
                        <i class="fab fa-whatsapp mr-1"></i>
                        {{ $application->whatsapp_number }}
                      </div>
                    @endif
                  </td>

                  <td>
                    @if($application->book)
                      <span class="badge badge-light border">
                        {{ $application->book->title }}
                      </span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>

                  <td>
                    {{ $application->city ?? '-' }}

                    @if($application->province)
                      <div class="small text-muted">
                        {{ $application->province }}
                      </div>
                    @endif
                  </td>

                  <td>
                    <strong>{{ number_format($application->requested_quantity ?? 0) }}</strong> buku

                    @if($application->people_count)
                      <div class="small text-muted">
                        {{ number_format($application->people_count) }} penerima
                      </div>
                    @endif
                  </td>

                  <td>
                    @php
                      $status = $application->status;

                      $statusBadges = [
                        'pending' => 'badge-warning',
                        'approved' => 'badge-success',
                        'rejected' => 'badge-danger',
                        'processed' => 'badge-info',
                        'completed' => 'badge-primary',
                      ];
                    @endphp

                    <span class="badge {{ $statusBadges[$status] ?? 'badge-secondary' }}">
                      {{ $statuses[$status] ?? ucfirst($status) }}
                    </span>
                  </td>

                  <td>
                    @if($application->is_confirmed)
                      <span class="badge badge-success">
                        <i class="fas fa-check mr-1"></i> Ya
                      </span>
                    @else
                      <span class="badge badge-secondary">
                        <i class="fas fa-times mr-1"></i> Belum
                      </span>
                    @endif
                  </td>

                  <td>
                    {{ optional($application->created_at)->format('d M Y') }}
                    <div class="small text-muted">
                      {{ optional($application->created_at)->format('H:i') }}
                    </div>
                  </td>

                  <td class="text-nowrap">
                    <a href="{{ route('admin.book-recipient-applications.show', $application->id) }}"
                       class="btn btn-info btn-sm"
                       title="Detail">
                      <i class="fas fa-eye"></i>
                    </a>

                    <a href="{{ route('admin.book-recipient-applications.edit', $application->id) }}"
                       class="btn btn-warning btn-sm"
                       title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>

                    <form id="deleteForm-{{ $application->id }}"
                          action="{{ route('admin.book-recipient-applications.destroy', $application->id) }}"
                          method="POST"
                          class="d-inline">
                      @csrf
                      @method('DELETE')

                      <button type="button"
                              class="btn btn-danger btn-sm btn-delete"
                              data-id="{{ $application->id }}"
                              data-name="{{ $application->institution_name }}"
                              title="Hapus">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="10" class="text-center p-3">
                    Belum ada data pengajuan penerima buku
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted small mb-2 mb-md-0">
          @if($applications->total() > 0)
            Menampilkan {{ $applications->firstItem() }} - {{ $applications->lastItem() }}
            dari {{ $applications->total() }} data
          @endif
        </div>

        <div>
          {{ $applications->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger">
        <h5 class="modal-title" id="deleteModalLabel">
          <i class="fas fa-trash mr-2"></i> Hapus Pengajuan
        </h5>

        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        Yakin ingin menghapus pengajuan dari <strong id="deleteItemName"></strong>?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
          Batal
        </button>

        <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">
          Hapus
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('js')
<script>
  let selectedDeleteId = null;

  $(document).on('click', '.btn-delete', function () {
    selectedDeleteId = $(this).data('id');
    const name = $(this).data('name');

    $('#deleteItemName').text(name);
    $('#deleteModal').modal('show');
  });

  $('#confirmDeleteBtn').on('click', function () {
    if (selectedDeleteId) {
      $('#deleteForm-' + selectedDeleteId).submit();
    }
  });
</script>
@endsection