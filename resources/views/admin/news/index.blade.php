@extends('adminlte::page')

@section('title', 'Berita')

@section('content_header')
    <div class="d-flex align-items-center">
        <h1 class="m-0">
            Berita
        </h1>

        <a
            href="{{ route('admin.news.create') }}"
            class="btn btn-primary btn-sm ml-auto"
        >
            <i class="fas fa-plus mr-1"></i>
            Tambah Berita
        </a>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

            <button
                type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Tutup"
            >
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <form
                method="GET"
                action="{{ route('admin.news.index') }}"
            >
                <div class="row">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <div class="input-group">
                            <input
                                type="text"
                                name="q"
                                class="form-control"
                                value="{{ $q }}"
                                placeholder="Cari judul, deskripsi, atau kategori"
                            >

                            <div class="input-group-append">
                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    <i class="fas fa-search"></i>
                                    Cari
                                </button>

                                @if ($q !== '')
                                    <a
                                        href="{{ route('admin.news.index') }}"
                                        class="btn btn-secondary"
                                    >
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2 ml-auto">
                        <select
                            name="per_page"
                            class="form-control"
                            onchange="this.form.submit()"
                        >
                            @foreach ([10, 25, 50, 100] as $number)
                                <option
                                    value="{{ $number }}"
                                    {{ $perPage === $number ? 'selected' : '' }}
                                >
                                    {{ $number }} data
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;">
                                No.
                            </th>

                            <th style="width: 120px;">
                                Gambar
                            </th>

                            <th>
                                Judul
                            </th>

                            <th style="width: 130px;">
                                Kategori
                            </th>

                            <th>
                                Deskripsi
                            </th>

                            <th
                                class="text-center"
                                style="width: 150px;"
                            >
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($news as $index => $item)
                            <tr>
                                <td class="align-middle">
                                    {{ $news->firstItem() + $index }}
                                </td>

                                <td class="align-middle">
                                    @if ($item->image)
                                        <a
                                            href="{{ asset('storage/' . $item->image) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="Buka gambar"
                                        >
                                            <img
                                                src="{{ asset('storage/' . $item->image) }}"
                                                alt="{{ $item->title }}"
                                                style="
                                                    width: 90px;
                                                    height: 65px;
                                                    object-fit: cover;
                                                    border-radius: 8px;
                                                "
                                            >
                                        </a>
                                    @else
                                        <div
                                            class="bg-light text-muted d-flex align-items-center justify-content-center"
                                            style="
                                                width: 90px;
                                                height: 65px;
                                                border-radius: 8px;
                                            "
                                        >
                                            <i class="far fa-image"></i>
                                        </div>
                                    @endif
                                </td>

                                <td class="align-middle">
                                    <strong>
                                        {{ $item->title }}
                                    </strong>

                                    <div>
                                        <small class="text-muted">
                                            {{ $item->created_at->format('d-m-Y H:i') }}
                                        </small>
                                    </div>
                                </td>

                                <td class="align-middle">
                                    @if ($item->category === 'Berita')
                                        <span class="badge badge-primary px-2 py-1">
                                            <i class="fas fa-newspaper mr-1"></i>
                                            Berita
                                        </span>
                                    @elseif ($item->category === 'Info')
                                        <span class="badge badge-info px-2 py-1">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Info
                                        </span>
                                    @endif
                                </td>

                                <td class="align-middle">
                                    {{ \Illuminate\Support\Str::limit(
                                        strip_tags($item->description),
                                        100
                                    ) }}
                                </td>

                                <td class="text-center text-nowrap align-middle">
                                    <a
                                        href="{{ route('admin.news.show', $item) }}"
                                        class="btn btn-info btn-sm"
                                        title="Detail"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('admin.news.edit', $item) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Edit"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.news.destroy', $item) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus berita ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="6"
                                    class="text-center text-muted py-5"
                                >
                                    <i class="fas fa-inbox fa-3x mb-3"></i>

                                    <div>
                                        Belum ada data berita.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($news->hasPages())
            <div class="card-footer">
                {{ $news->links() }}
            </div>
        @endif
    </div>
@endsection