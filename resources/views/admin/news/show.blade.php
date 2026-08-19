@extends('adminlte::page')

@section('title', 'Detail Berita')

@section('content_header')
    <div class="d-flex align-items-center">
        <h1 class="m-0">
            Detail Berita
        </h1>

        <a
            href="{{ route('admin.news.index') }}"
            class="btn btn-secondary btn-sm ml-auto"
        >
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 mb-4 mb-md-0">
                    @if ($news->image)
                        <a
                            href="{{ asset('storage/' . $news->image) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Buka gambar"
                        >
                            <img
                                src="{{ asset('storage/' . $news->image) }}"
                                alt="{{ $news->title }}"
                                class="img-fluid"
                                style="
                                    width: 100%;
                                    max-height: 450px;
                                    object-fit: cover;
                                    border-radius: 12px;
                                "
                            >
                        </a>
                    @else
                        <div
                            class="bg-light text-muted d-flex flex-column align-items-center justify-content-center"
                            style="
                                height: 350px;
                                border-radius: 12px;
                            "
                        >
                            <i class="far fa-image fa-4x mb-3"></i>
                            <span>Tidak ada gambar</span>
                        </div>
                    @endif
                </div>

                <div class="col-md-7">
                    <h2 class="font-weight-bold mb-3">
                        {{ $news->title }}
                    </h2>

                    <div class="mb-3">
                        @if ($news->category === 'Berita')
                            <span class="badge badge-primary px-3 py-2">
                                <i class="fas fa-newspaper mr-1"></i>
                                Berita
                            </span>
                        @elseif ($news->category === 'Info')
                            <span class="badge badge-info px-3 py-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Info
                            </span>
                        @endif
                    </div>

                    <div class="text-muted mb-3">
                        <i class="far fa-calendar-alt mr-1"></i>

                        Dibuat pada
                        {{ $news->created_at->format('d-m-Y H:i') }}
                    </div>

                    <hr>

                    <h5 class="font-weight-bold">
                        Deskripsi
                    </h5>

                    <div
                        style="
                            white-space: pre-line;
                            line-height: 1.8;
                        "
                    >{{ $news->description }}</div>

                    <hr>

                    <div class="text-right">
                        <a
                            href="{{ route('admin.news.edit', $news) }}"
                            class="btn btn-warning"
                        >
                            <i class="fas fa-edit mr-1"></i>
                            Edit
                        </a>

                        <form
                            action="{{ route('admin.news.destroy', $news) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus berita ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger"
                            >
                                <i class="fas fa-trash mr-1"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection