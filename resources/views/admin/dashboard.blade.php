@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@endsection

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    $countTable = function ($table) {
        return Schema::hasTable($table) ? DB::table($table)->count() : 0;
    };

    $totalBooks = $countTable('books');
    $totalConsultations = $countTable('consultations');
    $totalDakwah = $countTable('dakwah');
    $totalPosterTemplates = $countTable('poster_templates');
    $totalProducts = $countTable('products');
    $totalUsers = $countTable('users');
    $totalUstadz = $countTable('ustadz');
@endphp

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalBooks }}</h3>
                <p>Total Buku</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
            <a href="{{ url('/admin/books') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalConsultations }}</h3>
                <p>Total Konsultasi</p>
            </div>
            <div class="icon">
                <i class="fas fa-comments"></i>
            </div>
            <a href="{{ url('/admin/consultations') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalDakwah }}</h3>
                <p>Total Dakwah</p>
            </div>
            <div class="icon">
                <i class="fas fa-mosque"></i>
            </div>
            <a href="{{ url('/admin/dakwah') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalPosterTemplates }}</h3>
                <p>Template Poster</p>
            </div>
            <div class="icon">
                <i class="fas fa-image"></i>
            </div>
            <a href="{{ url('/admin/poster-templates') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalProducts }}</h3>
                <p>Total Produk</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
            <a href="{{ url('/admin/products') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $totalUsers }}</h3>
                <p>Total User</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ url('/admin/users') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-teal">
            <div class="inner">
                <h3>{{ $totalUstadz }}</h3>
                <p>Total Ustadz</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <a href="{{ url('/admin/ustadz') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ringkasan Data</h3>
    </div>

    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="text-center">Jumlah Data</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><i class="fas fa-book mr-2 text-info"></i> Buku</td>
                    <td class="text-center">{{ $totalBooks }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/books') }}" class="btn btn-sm btn-info">Kelola</a>
                    </td>
                </tr>

                <tr>
                    <td><i class="fas fa-comments mr-2 text-success"></i> Konsultasi</td>
                    <td class="text-center">{{ $totalConsultations }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/consultations') }}" class="btn btn-sm btn-success">Kelola</a>
                    </td>
                </tr>

                <tr>
                    <td><i class="fas fa-mosque mr-2 text-warning"></i> Dakwah</td>
                    <td class="text-center">{{ $totalDakwah }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/dakwah') }}" class="btn btn-sm btn-warning">Kelola</a>
                    </td>
                </tr>

                <tr>
                    <td><i class="fas fa-image mr-2 text-danger"></i> Template Poster</td>
                    <td class="text-center">{{ $totalPosterTemplates }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/poster-templates') }}" class="btn btn-sm btn-danger">Kelola</a>
                    </td>
                </tr>

                <tr>
                    <td><i class="fas fa-box mr-2 text-primary"></i> Produk</td>
                    <td class="text-center">{{ $totalProducts }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/products') }}" class="btn btn-sm btn-primary">Kelola</a>
                    </td>
                </tr>

                <tr>
                    <td><i class="fas fa-users mr-2 text-secondary"></i> User</td>
                    <td class="text-center">{{ $totalUsers }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/users') }}" class="btn btn-sm btn-secondary">Kelola</a>
                    </td>
                </tr>

                <tr>
                    <td><i class="fas fa-user-tie mr-2 text-teal"></i> Ustadz</td>
                    <td class="text-center">{{ $totalUstadz }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/ustadz') }}" class="btn btn-sm bg-teal">Kelola</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

