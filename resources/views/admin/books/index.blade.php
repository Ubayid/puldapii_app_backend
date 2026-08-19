@extends('adminlte::page')

@section('title', 'Books')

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
            <i class="fas fa-book-open mr-2"></i> Daftar Buku
          </h3>

          <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-sm ml-auto">
            <i class="fas fa-plus mr-2"></i> Tambah
          </a>
        </div>

        {{-- Filter: search + category + status + per_page --}}
        <form method="GET" action="{{ route('admin.books.index') }}" class="mt-3">
          <div class="row">
            <div class="col-md-4 mb-2 mb-md-0">
              <div class="input-group">
                <input type="text"
                       name="search"
                       value="{{ $search ?? request('search') }}"
                       class="form-control"
                       placeholder="Cari judul / penulis buku...">

                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="fas fa-search"></i>
                  </button>

                  @if(request()->filled('search') || request()->filled('status') || request()->filled('book_category_id'))
                    <a class="btn btn-outline-danger"
                       href="{{ route('admin.books.index', ['per_page' => $perPage ?? 10]) }}"
                       title="Reset">
                      <i class="fas fa-times"></i>
                    </a>
                  @endif
                </div>
              </div>
            </div>

            <div class="col-md-3 mb-2 mb-md-0">
              <select name="book_category_id" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>

                @foreach($categories as $category)
                  <option value="{{ $category->id }}"
                    {{ (string) request('book_category_id') === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3 mb-2 mb-md-0">
              <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                  Active
                </option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                  Draft
                </option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                  Inactive
                </option>
              </select>
            </div>

            <div class="col-md-2">
              @php $pp = (int)($perPage ?? request('per_page', 10)); @endphp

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
              <th style="width:100px">Cover</th>
              <th>Judul</th>
              <th style="width:160px">Kategori</th>
              <th style="width:130px">Halaman</th>
              <th style="width:160px">Biaya Cetak</th>
              <th style="width:160px">Progress</th>
              <th style="width:120px">Status</th>
              <th style="width:180px">Aksi</th>
            </tr>
          </thead>

          <tbody class="align-middle">
          @forelse($books as $i => $book)
            <tr>
              <td>{{ $books->firstItem() + $i }}</td>

              <td>
                @if($book->cover_image_url)
                  <img src="{{ $book->cover_image_url }}"
                       alt="{{ $book->title }}"
                       style="height:55px;width:75px;object-fit:cover;border-radius:6px;">
                @else
                  <div style="height:55px;width:75px;border-radius:6px;background:#f1f1f1;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-book text-muted"></i>
                  </div>
                @endif
              </td>

              <td>
                <strong>{{ $book->title }}</strong>

                @if($book->author)
                  <div class="small text-muted">
                    Penulis: {{ $book->author }}
                  </div>
                @endif

                @if($book->is_featured)
                  <span class="badge badge-warning mt-1">Featured</span>
                @endif
              </td>

              <td>
                @if($book->category)
                  <span class="badge badge-light border">
                    {{ $book->category->name }}
                  </span>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>

              <td>
                {{ number_format($book->total_pages ?? 0) }} halaman
              </td>

              <td>
                Rp {{ number_format($book->print_cost ?? 0, 0, ',', '.') }}
              </td>

              <td>
                @php
                  $progress = $book->progress ?? 0;
                @endphp

                <div class="small mb-1">
                  {{ number_format($book->collected_quantity ?? 0) }}
                  /
                  {{ number_format($book->target_quantity ?? 0) }}
                  buku
                </div>

                <div class="progress" style="height:8px;">
                  <div class="progress-bar bg-success"
                       role="progressbar"
                       style="width: {{ min($progress, 100) }}%">
                  </div>
                </div>

                <div class="small text-muted mt-1">
                  {{ $progress }}%
                </div>
              </td>

              <td>
                @php
                  $status = strtolower(trim($book->status ?? ''));
                @endphp

                @if($status === 'active')
                  <span class="badge badge-success">Active</span>
                @elseif($status === 'draft')
                  <span class="badge badge-warning">Draft</span>
                @elseif($status === 'inactive')
                  <span class="badge badge-danger">Inactive</span>
                @else
                  -
                @endif
              </td>

              <td class="text-nowrap">
                <a href="{{ route('admin.books.show', $book->id) }}"
                   class="btn btn-info btn-sm"
                   title="Detail">
                  <i class="fas fa-eye"></i>
                </a>

                <a href="{{ route('admin.books.edit', $book->id) }}"
                   class="btn btn-warning btn-sm"
                   title="Edit">
                  <i class="fas fa-edit"></i>
                </a>

                <form id="deleteForm-{{ $book->id }}"
                      action="{{ route('admin.books.destroy', $book->id) }}"
                      method="POST"
                      class="d-inline">
                  @csrf
                  @method('DELETE')

                  <button type="button"
                          class="btn btn-danger btn-sm btn-delete"
                          data-id="{{ $book->id }}"
                          data-name="{{ $book->title }}"
                          title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center p-3">Belum ada data buku</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted small mb-2 mb-md-0">
          @if($books->total() > 0)
            Menampilkan {{ $books->firstItem() }} - {{ $books->lastItem() }} dari {{ $books->total() }} data
          @endif
        </div>

        <div>
          {{ $books->links() }}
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
          <i class="fas fa-trash mr-2"></i> Hapus Buku
        </h5>

        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        Yakin ingin menghapus buku <strong id="deleteItemName"></strong>?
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