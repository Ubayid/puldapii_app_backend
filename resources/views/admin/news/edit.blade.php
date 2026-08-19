@extends('adminlte::page')

@section('title', 'Edit Berita')

@section('content_header')
    <div class="d-flex align-items-center">
        <h1 class="m-0">
            Edit Berita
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
        <form
            action="{{ route('admin.news.update', $news) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="card-body">
                @include('admin.news._form', [
                    'news' => $news,
                ])
            </div>

            <div class="card-footer">
                <button
                    type="submit"
                    class="btn btn-warning"
                >
                    <i class="fas fa-save mr-1"></i>
                    Perbarui
                </button>

                <a
                    href="{{ route('admin.news.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection