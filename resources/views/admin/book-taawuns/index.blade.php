@extends('adminlte::page')

@section('title', 'Taawun Buku')

@section('content')
@php
  $statusPending = \App\Models\BookTaawun::STATUS_PENDING;
  $statusApproved = \App\Models\BookTaawun::STATUS_APPROVED;
  $statusCancelled = \App\Models\BookTaawun::STATUS_CANCELLED;

  $statusOptions = [
    $statusPending => 'Pending',
    $statusApproved => 'Approved',
    $statusCancelled => 'Cancelled',
  ];

  $perPageValue = (int) request('per_page', 10);

  if (!in_array($perPageValue, [10, 25, 50, 100])) {
    $perPageValue = 10;
  }
@endphp

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    {{ session('success') }}

    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    {{ session('error') }}

    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    <strong>Terjadi kesalahan:</strong>

    <ul class="mb-0 mt-2">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>

    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif

<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <h3 class="card-title mb-0">
            <i class="fas fa-hand-holding-heart mr-2"></i> Daftar Taawun Buku
          </h3>

          <div class="ml-auto d-flex flex-wrap">
  <button type="button"
          class="btn btn-success btn-sm mr-2 mb-1"
          data-toggle="modal"
          data-target="#bankAccountModal">
    <i class="fas fa-university mr-2"></i> Rekening Transfer
  </button>

  <a href="{{ route('admin.book-taawuns.create') }}"
     class="btn btn-primary btn-sm mb-1">
    <i class="fas fa-plus mr-2"></i> Tambah
  </a>
</div>
        </div>

        <form method="GET" action="{{ route('admin.book-taawuns.index') }}" class="mt-3">
          <div class="row">
            <div class="col-md-6 mb-2 mb-md-0">
              <div class="input-group">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Cari invoice / nama / whatsapp / email / judul buku...">

                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="fas fa-search"></i>
                  </button>

                  @if(request()->filled('search') || request()->filled('status'))
                    <a class="btn btn-outline-danger"
                       href="{{ route('admin.book-taawuns.index', ['per_page' => $perPageValue]) }}"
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

                @foreach($statusOptions as $value => $label)
                  <option value="{{ $value }}" {{ (string) request('status') === (string) $value ? 'selected' : '' }}>
                    {{ $label }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3">
              <select name="per_page" class="form-control" onchange="this.form.submit()">
                @foreach([10, 25, 50, 100] as $n)
                  <option value="{{ $n }}" {{ $perPageValue === $n ? 'selected' : '' }}>
                    {{ $n }} / halaman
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
                <th style="width:160px">Invoice</th>
                <th>Donatur</th>
                <th>Buku</th>
                <th style="width:130px">Jumlah Buku</th>
                <th style="width:150px">Nominal</th>
                <th style="width:130px">Bukti</th>
                <th style="width:130px">Status</th>
                <th style="width:150px">Tanggal</th>
                <th style="width:210px">Aksi</th>
              </tr>
            </thead>

            <tbody class="align-middle">
              @forelse($taawuns as $i => $taawun)
                @php
                  $status = $taawun->status;
                  $statusLabel = $statusOptions[$status] ?? ucwords(str_replace('_', ' ', $status));

                  $invoiceNumber = $taawun->invoice_number
                    ?? 'TB-' . str_pad($taawun->id, 5, '0', STR_PAD_LEFT);

                  $donorName = $taawun->donor_name
                    ?? optional($taawun->user)->name
                    ?? '-';

                  $donorWhatsapp = $taawun->donor_whatsapp
                    ?? optional($taawun->user)->phone
                    ?? null;

                  $donorEmail = $taawun->donor_email
                    ?? optional($taawun->user)->email
                    ?? null;

                  $book = $taawun->book;
                  $bookTitle = optional($book)->title ?? '-';
                  $bookAuthor = optional($book)->author;

                  $amount = (int) ($taawun->amount ?? 0);
                  $printCost = (int) (optional($book)->print_cost ?? 0);

                  $estimatedBooks = 0;

                  if ($amount > 0) {
                    $estimatedBooks = 1;

                    if ($printCost > 0) {
                      $estimatedBooks = (int) floor($amount / $printCost);

                      if ($estimatedBooks < 1) {
                        $estimatedBooks = 1;
                      }
                    }
                  }
                @endphp

                <tr>
                  <td>{{ $taawuns->firstItem() + $i }}</td>

                  <td>
                    <strong>{{ $invoiceNumber }}</strong>
                  </td>

                  <td>
                    <strong>{{ $donorName }}</strong>

                    @if($donorWhatsapp)
                      <div class="small text-muted">
                        WA: {{ $donorWhatsapp }}
                      </div>
                    @endif

                    @if($donorEmail)
                      <div class="small text-muted">
                        {{ $donorEmail }}
                      </div>
                    @endif
                  </td>

                  <td>
                    <strong>{{ $bookTitle }}</strong>

                    @if($bookAuthor)
                      <div class="small text-muted">
                        Penulis: {{ $bookAuthor }}
                      </div>
                    @endif

                    @if(optional($book)->category)
                      <span class="badge badge-light border mt-1">
                        {{ optional($book->category)->name }}
                      </span>
                    @endif
                  </td>

                  <td>
                    {{ number_format($estimatedBooks, 0, ',', '.') }} buku

                    @if($printCost > 0)
                      <div class="small text-muted">
                        Rp {{ number_format($printCost, 0, ',', '.') }} / buku
                      </div>
                    @endif
                  </td>

                  <td>
                    <strong>
                      Rp {{ number_format($amount, 0, ',', '.') }}
                    </strong>
                  </td>

                  <td>
                    @if($taawun->payment_proof)
                      <a href="{{ \Illuminate\Support\Facades\Storage::url($taawun->payment_proof) }}"
                         target="_blank"
                         class="btn btn-outline-info btn-sm">
                        <i class="fas fa-image mr-1"></i> Lihat
                      </a>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>

                  <td>
                    @if($status === $statusApproved)
                      <span class="badge badge-success">{{ $statusLabel }}</span>
                    @elseif($status === $statusCancelled)
                      <span class="badge badge-secondary">{{ $statusLabel }}</span>
                    @else
                      <span class="badge badge-warning">{{ $statusLabel }}</span>
                    @endif
                  </td>

                  <td>
                    {{ optional($taawun->created_at)->format('d M Y') ?? '-' }}

                    @if($taawun->created_at)
                      <div class="small text-muted">
                        {{ $taawun->created_at->format('H:i') }}
                      </div>
                    @endif
                  </td>

                  <td class="text-nowrap">
                    <a href="{{ route('admin.book-taawuns.show', $taawun->id) }}"
                       class="btn btn-info btn-sm"
                       title="Detail">
                      <i class="fas fa-eye"></i>
                    </a>

                    <a href="{{ route('admin.book-taawuns.edit', $taawun->id) }}"
                       class="btn btn-warning btn-sm"
                       title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>

                    @if($status !== $statusCancelled)
                      <form id="cancelForm-{{ $taawun->id }}"
                            action="{{ route('admin.book-taawuns.cancel', $taawun->id) }}"
                            method="POST"
                            class="d-inline">
                        @csrf

                        <button type="button"
                                class="btn btn-secondary btn-sm btn-action"
                                data-form="cancelForm-{{ $taawun->id }}"
                                data-title="Cancel Taawun"
                                data-message="Yakin ingin membatalkan taawun {{ $invoiceNumber }}?"
                                data-button="Cancel"
                                data-button-class="btn-secondary"
                                title="Cancel">
                          <i class="fas fa-ban"></i>
                        </button>
                      </form>
                    @endif

                    @if($status !== $statusApproved)
                      <form id="deleteForm-{{ $taawun->id }}"
                            action="{{ route('admin.book-taawuns.destroy', $taawun->id) }}"
                            method="POST"
                            class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="button"
                                class="btn btn-danger btn-sm btn-delete"
                                data-id="{{ $taawun->id }}"
                                data-name="{{ $invoiceNumber }}"
                                title="Hapus">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="10" class="text-center p-3">
                    Belum ada data taawun buku
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted small mb-2 mb-md-0">
          @if($taawuns->total() > 0)
            Menampilkan {{ $taawuns->firstItem() }} - {{ $taawuns->lastItem() }} dari {{ $taawuns->total() }} data
          @else
            Tidak ada data
          @endif
        </div>

        <div>
          {{ $taawuns->appends(request()->query())->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
        
{{-- Bank Account Modal --}}
<div class="modal fade" id="bankAccountModal" tabindex="-1" role="dialog" aria-labelledby="bankAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <form method="POST" action="{{ route('admin.book-taawuns.bank-account.store') }}" class="modal-content">
      @csrf

      <div class="modal-header bg-success">
        <h5 class="modal-title" id="bankAccountModalLabel">
          <i class="fas fa-university mr-2"></i> Rekening Tujuan Transfer
        </h5>

        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="alert alert-info small">
          Rekening ini akan digunakan sebagai tujuan transfer uang bantuan / taawun buku.
        </div>

        <div class="form-group">
          <label for="bank_name">Nama Bank</label>
          <input type="text"
                 name="bank_name"
                 id="bank_name"
                 value="{{ old('bank_name', $bankAccount->bank_name ?? '') }}"
                 class="form-control"
                 placeholder="Contoh: BSI / BCA / Mandiri"
                 required>
        </div>

        <div class="form-group">
          <label for="account_number">Nomor Rekening</label>
          <input type="text"
                 name="account_number"
                 id="account_number"
                 value="{{ old('account_number', $bankAccount->account_number ?? '') }}"
                 class="form-control"
                 placeholder="Masukkan nomor rekening"
                 required>
        </div>

        <div class="form-group mb-0">
          <label for="account_name">Nama Pemilik Rekening</label>
          <input type="text"
                 name="account_name"
                 id="account_name"
                 value="{{ old('account_name', $bankAccount->account_name ?? '') }}"
                 class="form-control"
                 placeholder="Contoh: Yayasan / Admin / Nama Pemilik"
                 required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
          Batal
        </button>

        <button type="submit" class="btn btn-success btn-sm">
          <i class="fas fa-save mr-1"></i> Simpan Rekening
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Action Modal --}}
<div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="actionModalLabel">
          Konfirmasi
        </h5>

        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body" id="actionModalMessage">
        Yakin ingin melanjutkan?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
          Batal
        </button>

        <button type="button" class="btn btn-primary btn-sm" id="confirmActionBtn">
          Ya
        </button>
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
          <i class="fas fa-trash mr-2"></i> Hapus Taawun Buku
        </h5>

        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        Yakin ingin menghapus taawun <strong id="deleteItemName"></strong>?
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
  let selectedActionForm = null;
  let selectedDeleteId = null;

  $(document).on('click', '.btn-action', function () {
    selectedActionForm = $(this).data('form');

    const title = $(this).data('title');
    const message = $(this).data('message');
    const button = $(this).data('button');
    const buttonClass = $(this).data('button-class');

    $('#actionModalLabel').text(title);
    $('#actionModalMessage').text(message);

    $('#confirmActionBtn')
      .removeClass('btn-primary btn-success btn-warning btn-danger btn-secondary')
      .addClass(buttonClass)
      .text(button);

    $('#actionModal').modal('show');
  });

  $('#confirmActionBtn').on('click', function () {
    if (selectedActionForm) {
      $('#' + selectedActionForm).submit();
    }
  });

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