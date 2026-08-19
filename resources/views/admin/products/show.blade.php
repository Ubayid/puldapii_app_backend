@extends('adminlte::page')

@section('title', 'Detail Produk')

@section('content')
@php
    $advantages = $product->advantages ?? [];

    if (is_string($advantages)) {
        $decoded = json_decode($advantages, true);
        $advantages = is_array($decoded)
            ? $decoded
            : array_filter(array_map('trim', explode(',', $advantages)));
    }

    if (!is_array($advantages)) {
        $advantages = [];
    }

    $stockStatus = $product->stock_status ?? 'tersedia';

    $stockLabels = [
        'tersedia' => 'Stok tersedia',
        'habis' => 'Stok habis',
        'pre_order' => 'Pre Order',
    ];

    $stockBadgeClasses = [
        'tersedia' => 'badge-success',
        'habis' => 'badge-danger',
        'pre_order' => 'badge-warning',
    ];

    $stockLabel = $stockLabels[$stockStatus] ?? ucfirst(str_replace('_', ' ', $stockStatus));
    $stockBadgeClass = $stockBadgeClasses[$stockStatus] ?? 'badge-secondary';
@endphp

<div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-box-open mr-2"></i> Detail Produk
        </h3>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm ml-auto">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="card-body">
        <div class="row">
            {{-- LEFT: IMAGE --}}
            <div class="col-md-5">
                <div class="border rounded p-2 bg-light text-center position-relative" style="border-radius:14px;">
                    @if(!empty($product->badge))
                        <span class="badge badge-warning position-absolute"
                              style="top:12px; left:12px; z-index:2; border-radius:999px; padding:7px 12px;">
                            {{ $product->badge }}
                        </span>
                    @endif

                    @if($product->image_url)
                        <img
                            src="{{ $product->image_url }}"
                            class="img-fluid"
                            alt="Gambar {{ $product->name }}"
                            style="max-height:320px; object-fit:contain; border-radius:12px; cursor: zoom-in;"
                            data-toggle="modal"
                            data-target="#imageModal"
                        >
                        <div class="small text-muted mt-2">Klik gambar untuk memperbesar</div>
                    @else
                        <div class="py-5 text-muted">
                            <i class="far fa-image fa-3x mb-2"></i>
                            <div>Belum ada gambar</div>
                        </div>
                    @endif
                </div>

                <div class="card mt-3" style="border-radius:14px;">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-headset mr-1"></i> Kontak Informasi Produk
                        </h5>

                        <div class="mb-2">
                            <div class="text-muted small">WhatsApp</div>
                            <b>{{ $product->whatsapp ?: '-' }}</b>
                        </div>

                        <div class="mb-2">
                            <div class="text-muted small">Email</div>
                            <b>{{ $product->email ?: '-' }}</b>
                        </div>

                        <div>
                            <div class="text-muted small">Jam Layanan</div>
                            <b>{{ $product->service_hours ?: '-' }}</b>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: DETAILS --}}
            <div class="col-md-7">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <h3 class="mb-1">{{ $product->name }}</h3>

                        <div class="text-muted mb-2">
                            <i class="fas fa-hashtag mr-1"></i> ID: {{ $product->id }}
                        </div>

                        <div>
                            @if(!empty($product->category))
                                <span class="badge badge-info p-2 mr-1">
                                    <i class="fas fa-book mr-1"></i> {{ $product->category }}
                                </span>
                            @endif

                            <span class="badge {{ $stockBadgeClass }} p-2 mr-1">
                                <i class="fas fa-cubes mr-1"></i> {{ $stockLabel }}
                            </span>

                            @if($product->is_active ?? true)
                                <span class="badge badge-success p-2">
                                    <i class="fas fa-check-circle mr-1"></i> Aktif
                                </span>
                            @else
                                <span class="badge badge-secondary p-2">
                                    <i class="fas fa-ban mr-1"></i> Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="text-right">
                        <span class="badge badge-success p-2" style="font-size:14px;">
                            <i class="fas fa-tag mr-1"></i>
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <hr>

                <div class="callout callout-info" style="border-radius:14px;">
                    <h5 class="mb-2">
                        <i class="fas fa-align-left mr-1"></i> Deskripsi Produk
                    </h5>

                    <div style="white-space: pre-line;">
                        {{ $product->description ?: '-' }}
                    </div>
                </div>

                <div class="card mt-3" style="border-radius:14px;">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle mr-1"></i> Informasi Produk
                        </h5>

                        <ul class="list-group" style="border-radius:14px; overflow:hidden;">
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-receipt mr-1"></i> Harga
                                </span>
                                <b>Rp {{ number_format($product->price, 0, ',', '.') }}</b>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-boxes mr-1"></i> Stok
                                </span>
                                <b>{{ number_format($product->stock ?? 0, 0, ',', '.') }}</b>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-check-circle mr-1"></i> Status Stok
                                </span>
                                <span class="badge {{ $stockBadgeClass }} p-2">{{ $stockLabel }}</span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-layer-group mr-1"></i> Kategori
                                </span>
                                <b>{{ $product->category ?: '-' }}</b>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-star mr-1"></i> Badge
                                </span>
                                <b>{{ $product->badge ?: '-' }}</b>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-clipboard-check mr-1"></i> Kondisi
                                </span>
                                <b>{{ $product->condition ?: '-' }}</b>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-truck mr-1"></i> Pengiriman
                                </span>
                                <b>{{ $product->shipping_area ?: '-' }}</b>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="fas fa-money-check-alt mr-1"></i> Pembayaran
                                </span>
                                <b>{{ $product->payment_method ?: '-' }}</b>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-3" style="border-radius:14px;">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-medal mr-1"></i> Keunggulan
                        </h5>

                        @if(count($advantages))
                            <div>
                                @foreach($advantages as $advantage)
                                    <span class="badge badge-light border mr-1 mb-1 p-2">
                                        <i class="fas fa-check text-success mr-1"></i>
                                        {{ $advantage }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted">-</div>
                        @endif
                    </div>
                </div>

                <ul class="list-group mt-3" style="border-radius:14px; overflow:hidden;">
                    @if(!empty($product->created_at))
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">
                                <i class="far fa-calendar-plus mr-1"></i> Dibuat
                            </span>
                            <span>{{ $product->created_at->format('d M Y, H:i') }}</span>
                        </li>
                    @endif

                    @if(!empty($product->updated_at))
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">
                                <i class="far fa-calendar-check mr-1"></i> Diupdate
                            </span>
                            <span>{{ $product->updated_at->format('d M Y, H:i') }}</span>
                        </li>
                    @endif
                </ul>

                <div class="mt-3 d-flex flex-wrap" style="gap:8px;">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">
                        <i class="fas fa-pen mr-1"></i> Edit Produk
                    </a>

                    <form id="deleteForm-{{ $product->id }}"
                          action="{{ route('admin.products.destroy', $product->id) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="button"
                                class="btn btn-danger btn-delete"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: ZOOM IMAGE --}}
@if($product->image_url)
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius:16px;">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $product->name }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body text-center">
                    <img
                        src="{{ $product->image_url }}"
                        class="img-fluid"
                        alt="Zoom {{ $product->name }}"
                        style="border-radius:12px;"
                    >
                </div>
            </div>
        </div>
    </div>
@endif

@include('admin.products._delete_modal')
@endsection