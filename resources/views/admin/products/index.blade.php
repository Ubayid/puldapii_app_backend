@extends('adminlte::page')

@section('title', 'Produk')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mt-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0 grow">
      <i class="fas fa-box-open mr-2"></i> Daftar Produk
    </h3> 
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm ml-auto">
        <i class="fas fa-plus mr-2"></i> Tambah
    </a>
  </div>

  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Gambar</th>
          <th>Nama</th>
          <th>Harga</th>
          <th style="width:180px">Aksi</th>
        </tr>
      </thead>
      <tbody class="align-middle">
      @forelse($products as $i => $p)
        <tr>
        {{-- nomor urut (rapih walau id lompat) --}}
        <td>{{ $products->firstItem() + $i }}</td>

        <td>
            @if($p->image_url)
            <img src="{{ $p->image_url }}" style="height:40px;width:40px;object-fit:cover;border-radius:6px;">
            @else
            -
            @endif
        </td>

        <td>{{ $p->name }}</td>
        <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>

        <td class="text-nowrap">
            <a href="{{ route('admin.products.show', $p->id) }}" class="btn btn-info btn-sm" title="Detail">
            <i class="fas fa-eye"></i>
            </a>

            <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-warning btn-sm" title="Edit">
            <i class="fas fa-edit"></i>
            </a>

            <form id="deleteForm-{{ $p->id }}"
                action="{{ route('admin.products.destroy', $p->id) }}"
                method="POST"
                class="d-inline">
            @csrf
            @method('DELETE')
            <button type="button"
                    class="btn btn-danger btn-sm btn-delete"
                    data-id="{{ $p->id }}"
                    data-name="{{ $p->name }}"
                    title="Hapus">
                <i class="fas fa-trash"></i>
            </button>
            </form>
        </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center p-3">Belum ada data</td></tr>
        @endforelse

      </tbody>
    </table>
  </div>

  <div class="card-footer">
    {{ $products->links() }}
  </div>
@include('admin.products._delete_modal')
</div>
@endsection
