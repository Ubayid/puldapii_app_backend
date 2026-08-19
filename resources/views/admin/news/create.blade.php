@extends('adminlte::page')

@section('title', 'Tambah Berita')

@section('content_header')
    <div class="d-flex align-items-center">
        <h1 class="m-0">
            Tambah Berita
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
            action="{{ route('admin.news.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="card-body">
                @include('admin.news._form')
            </div>

            <div class="card-footer">
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    <i class="fas fa-save mr-1"></i>
                    Simpan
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