@extends('adminlte::page')

@section('title', 'Poster Dakwah')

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
            <i class="fas fa-images mr-2"></i> Daftar Template Poster Dakwah
          </h3>

          <a href="{{ route('admin.poster-templates.create') }}" class="btn btn-primary btn-sm ml-auto">
            <i class="fas fa-plus mr-2"></i> Tambah
          </a>
        </div>

        {{-- Filter: search + status + per_page --}}
        <form method="GET" action="{{ route('admin.poster-templates.index') }}" class="mt-3">
          <div class="row">
            <div class="col-md-5 mb-2 mb-md-0">
              <div class="input-group">
                <input type="text"
                       name="search"
                       value="{{ $search ?? request('search') }}"
                       class="form-control"
                       placeholder="Cari judul template...">

                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="fas fa-search"></i>
                  </button>

                  @if(request()->filled('search') || request()->filled('status') || request()->filled('type'))
                    <a class="btn btn-outline-danger"
                       href="{{ route('admin.poster-templates.index', ['per_page' => $perPage ?? 10]) }}"
                       title="Reset">
                      <i class="fas fa-times"></i>
                    </a>
                  @endif
                </div>
              </div>
            </div>

            <div class="col-md-3 mb-2 mb-md-0">
              <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>
                  Published
                </option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                  Draft
                </option>
                <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>
                  Hidden
                </option>
              </select>
            </div>

            <div class="col-md-2 mb-2 mb-md-0">
              <select name="type" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                <option value="banner" {{ request('type') === 'banner' ? 'selected' : '' }}>
                  Banner
                </option>
                <option value="featured" {{ request('type') === 'featured' ? 'selected' : '' }}>
                  Featured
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
              <th style="width:100px">Gambar</th>
              <th>Judul</th>
              <th style="width:180px">Kategori</th>
              <th style="width:120px">Banner</th>
              <th style="width:120px">Featured</th>
              <th style="width:120px">Views</th>
              <th style="width:120px">Status</th>
              <th style="width:180px">Aksi</th>
            </tr>
          </thead>

          <tbody class="align-middle">
          @forelse($templates as $i => $template)
            <tr>
              <td>{{ $templates->firstItem() + $i }}</td>

              <td>
                @php
                  $image = $template->thumbnail_url ?: $template->image_url;
                @endphp

                @if($image)
                  <img src="{{ $image }}"
                       alt="{{ $template->title }}"
                       style="height:55px;width:75px;object-fit:cover;border-radius:6px;">
                @else
                  -
                @endif
              </td>

              <td>
                <strong>{{ $template->title }}</strong>

                @if($template->is_banner)
                  <div class="small text-muted">
                    Urutan banner: {{ $template->banner_order ?? 0 }}
                  </div>
                @endif
              </td>

              <td>
                @forelse($template->categories as $category)
                  <span class="badge badge-light border mb-1">
                    {{ $category->name }}
                  </span>
                @empty
                  <span class="text-muted">-</span>
                @endforelse
              </td>

              <td>
                @if($template->is_banner)
                  <span class="badge badge-info">Ya</span>
                @else
                  <span class="badge badge-secondary">Tidak</span>
                @endif
              </td>

              <td>
                @if($template->is_featured)
                  <span class="badge badge-warning">Ya</span>
                @else
                  <span class="badge badge-secondary">Tidak</span>
                @endif
              </td>

              <td>
                {{ number_format($template->view_count ?? 0) }}
              </td>

              <td>
                @php
                  $status = strtolower(trim($template->status ?? ''));
                @endphp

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

              <td class="text-nowrap">
                <a href="{{ route('admin.poster-templates.show', $template->id) }}"
                   class="btn btn-info btn-sm"
                   title="Detail">
                  <i class="fas fa-eye"></i>
                </a>

                <a href="{{ route('admin.poster-templates.edit', $template->id) }}"
                   class="btn btn-warning btn-sm"
                   title="Edit">
                  <i class="fas fa-edit"></i>
                </a>

                <form id="deleteForm-{{ $template->id }}"
                      action="{{ route('admin.poster-templates.destroy', $template->id) }}"
                      method="POST"
                      class="d-inline">
                  @csrf
                  @method('DELETE')

                  <button type="button"
                          class="btn btn-danger btn-sm btn-delete"
                          data-id="{{ $template->id }}"
                          data-name="{{ $template->title }}"
                          title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center p-3">Belum ada data template poster</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted small mb-2 mb-md-0">
          @if($templates->total() > 0)
            Menampilkan {{ $templates->firstItem() }} - {{ $templates->lastItem() }} dari {{ $templates->total() }} data
          @endif
        </div>

        <div>
          {{ $templates->links() }}
        </div>
      </div>

      @include('admin.poster-templates._delete_modal')
    </div>
  </div>
</div>
@endsection