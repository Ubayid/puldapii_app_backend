@extends('adminlte::page')

@section('title', 'Detail Taawun Buku')

@section('content')
@php
  use Illuminate\Support\Facades\Route;
  use Illuminate\Support\Facades\Storage;

  $statusPending = \App\Models\BookTaawun::STATUS_PENDING;
  $statusApproved = \App\Models\BookTaawun::STATUS_APPROVED;
  $statusCancelled = \App\Models\BookTaawun::STATUS_CANCELLED;

  $status = $taawun->status;

  $statusLabel = [
    $statusPending => 'Pending',
    $statusApproved => 'Approved',
    $statusCancelled => 'Cancelled',
  ][$status] ?? ucwords(str_replace('_', ' ', $status));

  $invoiceNumber = $taawun->invoice_number
    ?? 'TB-' . str_pad($taawun->id, 5, '0', STR_PAD_LEFT);

  $book = $taawun->book;
  $bookTitle = optional($book)->title ?? '-';
  $bookAuthor = optional($book)->author;
  $bookCategory = optional(optional($book)->category)->name;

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

  // Ganti data rekening di bawah ini sesuai rekening asli.
  $bankName = 'Bank Syariah Indonesia';
  $bankAccountNumber = '1234567890';
  $bankAccountName = 'PULDAPII';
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

<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <h3 class="card-title mb-0">
            <i class="fas fa-hand-holding-heart mr-2"></i> Detail Taawun Buku
          </h3>

          <div class="ml-auto">
            @if(Route::has('admin.book-taawuns.edit'))
              <a href="{{ route('admin.book-taawuns.edit', $taawun->id) }}"
                 class="btn btn-warning btn-sm mr-1">
                <i class="fas fa-edit mr-1"></i> Edit
              </a>
            @endif

            <a href="{{ route('admin.book-taawuns.index') }}"
               class="btn btn-secondary btn-sm">
              <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-lg-8">
            <div class="detail-section">
              <h5 class="section-title">
                <i class="fas fa-file-invoice mr-2"></i> Informasi Taawun
              </h5>

              <div class="table-responsive">
                <table class="table table-bordered detail-table">
                  <tr>
                    <th style="width: 220px;">Invoice Number</th>
                    <td>
                      <strong>{{ $invoiceNumber }}</strong>
                    </td>
                  </tr>

                  <tr>
                    <th>Status</th>
                    <td>
                      @if($status === $statusApproved)
                        <span class="badge badge-success px-3 py-2">{{ $statusLabel }}</span>
                      @elseif($status === $statusCancelled)
                        <span class="badge badge-secondary px-3 py-2">{{ $statusLabel }}</span>
                      @else
                        <span class="badge badge-warning px-3 py-2">{{ $statusLabel }}</span>
                      @endif
                    </td>
                  </tr>

                  <tr>
                    <th>Nominal Taawun</th>
                    <td>
                      <strong>Rp {{ number_format($amount, 0, ',', '.') }}</strong>
                    </td>
                  </tr>

                  <tr>
                    <th>Estimasi Jumlah Buku</th>
                    <td>
                      {{ number_format($estimatedBooks, 0, ',', '.') }} buku

                      @if($printCost > 0)
                        <div class="small text-muted">
                          Biaya cetak: Rp {{ number_format($printCost, 0, ',', '.') }} / buku
                        </div>
                      @endif
                    </td>
                  </tr>

                  <tr>
                    <th>Tanggal Dibuat</th>
                    <td>
                      {{ optional($taawun->created_at)->format('d M Y H:i') ?? '-' }}
                    </td>
                  </tr>

                  <tr>
                    <th>Terakhir Diperbarui</th>
                    <td>
                      {{ optional($taawun->updated_at)->format('d M Y H:i') ?? '-' }}
                    </td>
                  </tr>

                  @if($taawun->verified_at)
                    <tr>
                      <th>Tanggal Approved</th>
                      <td>
                        {{ optional($taawun->verified_at)->format('d M Y H:i') }}
                      </td>
                    </tr>
                  @endif

                  @if($taawun->verifier)
                    <tr>
                      <th>Diproses Oleh</th>
                      <td>
                        {{ $taawun->verifier->name }}
                      </td>
                    </tr>
                  @endif
                </table>
              </div>
            </div>

            <div class="detail-section mt-4">
              <h5 class="section-title">
                <i class="fas fa-user mr-2"></i> Data Donatur
              </h5>

              <div class="table-responsive">
                <table class="table table-bordered detail-table">
                  <tr>
                    <th style="width: 220px;">Nama Donatur</th>
                    <td>
                      <strong>{{ $taawun->donor_name ?? optional($taawun->user)->name ?? '-' }}</strong>
                    </td>
                  </tr>

                  <tr>
                    <th>WhatsApp</th>
                    <td>
                      @if($taawun->donor_whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $taawun->donor_whatsapp) }}"
                           target="_blank">
                          {{ $taawun->donor_whatsapp }}
                        </a>
                      @else
                        -
                      @endif
                    </td>
                  </tr>

                  <tr>
                    <th>Email</th>
                    <td>
                      @if($taawun->donor_email)
                        <a href="mailto:{{ $taawun->donor_email }}">
                          {{ $taawun->donor_email }}
                        </a>
                      @else
                        -
                      @endif
                    </td>
                  </tr>

                  @if($taawun->user)
                    <tr>
                      <th>Akun User</th>
                      <td>
                        {{ $taawun->user->name }}

                        @if($taawun->user->email)
                          <div class="small text-muted">
                            {{ $taawun->user->email }}
                          </div>
                        @endif
                      </td>
                    </tr>
                  @endif
                </table>
              </div>
            </div>

            <div class="detail-section mt-4">
              <h5 class="section-title">
                <i class="fas fa-book mr-2"></i> Data Buku
              </h5>

              <div class="table-responsive">
                <table class="table table-bordered detail-table">
                  <tr>
                    <th style="width: 220px;">Judul Buku</th>
                    <td>
                      <strong>{{ $bookTitle }}</strong>
                    </td>
                  </tr>

                  <tr>
                    <th>Penulis</th>
                    <td>{{ $bookAuthor ?: '-' }}</td>
                  </tr>

                  <tr>
                    <th>Kategori</th>
                    <td>
                      @if($bookCategory)
                        <span class="badge badge-light border">
                          {{ $bookCategory }}
                        </span>
                      @else
                        -
                      @endif
                    </td>
                  </tr>

                  <tr>
                    <th>Biaya Cetak</th>
                    <td>
                      Rp {{ number_format($printCost, 0, ',', '.') }}
                    </td>
                  </tr>

                  <tr>
                    <th>Progress Buku</th>
                    <td>
                      @if($book)
                        <div class="mb-1">
                          {{ number_format($book->collected_quantity ?? 0, 0, ',', '.') }}
                          /
                          {{ number_format($book->target_quantity ?? 0, 0, ',', '.') }}
                          buku
                        </div>

                        @php
                          $progress = 0;

                          if (($book->target_quantity ?? 0) > 0) {
                            $progress = round(($book->collected_quantity / $book->target_quantity) * 100);
                          }
                        @endphp

                        <div class="progress" style="height: 8px;">
                          <div class="progress-bar bg-success"
                               role="progressbar"
                               style="width: {{ min($progress, 100) }}%">
                          </div>
                        </div>

                        <div class="small text-muted mt-1">
                          {{ min($progress, 100) }}%
                        </div>
                      @else
                        -
                      @endif
                    </td>
                  </tr>
                </table>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="side-card">
              <h5 class="section-title">
                <i class="fas fa-university mr-2"></i> Rekening Pembayaran
              </h5>

              <div class="bank-card">
                <div class="text-muted small mb-1">Bank</div>
                <div class="font-weight-bold mb-3">
                  {{ $bankName }}
                </div>

                <div class="text-muted small mb-1">Nomor Rekening</div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="bank-number">
                    {{ $bankAccountNumber }}
                  </div>

                  <button type="button"
                          class="btn btn-outline-primary btn-sm"
                          onclick="copyBankAccount('{{ $bankAccountNumber }}')">
                    <i class="fas fa-copy mr-1"></i> Salin
                  </button>
                </div>

                <div class="text-muted small mb-1">Atas Nama</div>
                <div class="font-weight-bold">
                  {{ $bankAccountName }}
                </div>
              </div>

              <small class="text-muted d-block mt-3">
                Pastikan nominal transfer sesuai dengan nominal taawun.
              </small>
            </div>

            <div class="side-card mt-3">
              <h5 class="section-title">
                <i class="fas fa-image mr-2"></i> Bukti Pembayaran
              </h5>

              @if($taawun->payment_proof)
                <div class="payment-proof-box">
                  <img src="{{ Storage::url($taawun->payment_proof) }}"
                       alt="Bukti Pembayaran">
                </div>

                <a href="{{ Storage::url($taawun->payment_proof) }}"
                   target="_blank"
                   class="btn btn-outline-info btn-block mt-3">
                  <i class="fas fa-external-link-alt mr-1"></i> Lihat Bukti Penuh
                </a>
              @else
                <div class="empty-proof">
                  <i class="fas fa-image fa-3x text-muted mb-3"></i>

                  <div class="text-muted">
                    Belum ada bukti pembayaran.
                  </div>

                  <small class="text-muted d-block mt-1">
                    Upload bukti melalui halaman edit agar status menjadi approved.
                  </small>
                </div>
              @endif
            </div>

            <div class="side-card mt-3">
              <h5 class="section-title">
                <i class="fas fa-cogs mr-2"></i> Aksi
              </h5>

              @if(Route::has('admin.book-taawuns.edit'))
                <a href="{{ route('admin.book-taawuns.edit', $taawun->id) }}"
                   class="btn btn-warning btn-block">
                  <i class="fas fa-edit mr-1"></i> Edit Taawun
                </a>
              @endif

              @if($status !== $statusCancelled)
                <button type="button"
                        class="btn btn-secondary btn-block"
                        data-toggle="modal"
                        data-target="#cancelModal">
                  <i class="fas fa-ban mr-1"></i> Cancel Taawun
                </button>
              @endif

              @if($status !== $statusApproved)
                <button type="button"
                        class="btn btn-danger btn-block"
                        data-toggle="modal"
                        data-target="#deleteModal">
                  <i class="fas fa-trash mr-1"></i> Hapus Taawun
                </button>
              @endif

              @if($status === $statusApproved)
                <div class="alert alert-info mt-3 mb-0">
                  Taawun yang sudah approved tidak bisa langsung dihapus.
                  Cancel dulu jika ingin membatalkan kontribusi buku.
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Cancel Modal --}}
<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <form action="{{ route('admin.book-taawuns.cancel', $taawun->id) }}" method="POST">
      @csrf

      <div class="modal-content">
        <div class="modal-header bg-secondary">
          <h5 class="modal-title" id="cancelModalLabel">
            <i class="fas fa-ban mr-2"></i> Cancel Taawun
          </h5>

          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          Yakin ingin membatalkan taawun <strong>{{ $invoiceNumber }}</strong>?

          @if($status === $statusApproved)
            <div class="alert alert-warning mt-3 mb-0">
              Karena status saat ini approved, jumlah buku terkumpul akan dikurangi sesuai nominal taawun ini.
            </div>
          @endif
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
            Batal
          </button>

          <button type="submit" class="btn btn-danger btn-sm">
            Ya, Cancel
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <form action="{{ route('admin.book-taawuns.destroy', $taawun->id) }}" method="POST">
      @csrf
      @method('DELETE')

      <div class="modal-content">
        <div class="modal-header bg-danger">
          <h5 class="modal-title" id="deleteModalLabel">
            <i class="fas fa-trash mr-2"></i> Hapus Taawun
          </h5>

          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          Yakin ingin menghapus taawun <strong>{{ $invoiceNumber }}</strong>?
          Data yang sudah dihapus tidak bisa dikembalikan.
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
            Batal
          </button>

          <button type="submit" class="btn btn-danger btn-sm">
            Hapus
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('css')
<style>
  .detail-section {
    background: #ffffff;
  }

  .section-title {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 1rem;
  }

  .detail-table th {
    background: #f8fafc;
    color: #334155;
    vertical-align: middle;
  }

  .detail-table td {
    vertical-align: middle;
  }

  .side-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #f8fafc;
    padding: 16px;
  }

  .bank-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    padding: 14px;
  }

  .bank-number {
    font-size: 1.15rem;
    font-weight: 800;
    letter-spacing: .5px;
    color: #0f172a;
  }

  .payment-proof-box {
    width: 100%;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    min-height: 240px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .payment-proof-box img {
    width: 100%;
    height: auto;
    display: block;
  }

  .empty-proof {
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    min-height: 240px;
    background: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
  }

  @media (max-width: 991.98px) {
    .side-card {
      margin-top: 1rem;
    }
  }
</style>
@endsection

@section('js')
<script>
  function copyBankAccount(number) {
    if (navigator.clipboard) {
      navigator.clipboard.writeText(number);
      alert('Nomor rekening berhasil disalin.');
      return;
    }

    const input = document.createElement('input');
    input.value = number;
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    document.body.removeChild(input);

    alert('Nomor rekening berhasil disalin.');
  }
</script>
@endsection