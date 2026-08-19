@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@php
  $isEdit = isset($taawun) && $taawun;

  $statusPending = \App\Models\BookTaawun::STATUS_PENDING;
  $statusApproved = \App\Models\BookTaawun::STATUS_APPROVED;
  $statusCancelled = \App\Models\BookTaawun::STATUS_CANCELLED;

  $invoiceValue = $isEdit
    ? $taawun->invoice_number
    : 'Otomatis setelah disimpan';

  $selectedBookId = old('book_id', $isEdit ? $taawun->book_id : '');

  $selectedBook = null;

  if ($selectedBookId && isset($books)) {
    $selectedBook = $books->firstWhere('id', (int) $selectedBookId);
  }

  $amountValue = old('amount', $isEdit ? $taawun->amount : 0);
  $printCostValue = $selectedBook ? (int) $selectedBook->print_cost : 0;

  $estimatedQty = 0;

  if ($amountValue > 0) {
    $estimatedQty = 1;

    if ($printCostValue > 0) {
      $estimatedQty = (int) floor((int) $amountValue / $printCostValue);

      if ($estimatedQty < 1) {
        $estimatedQty = 1;
      }
    }
  }

  $imagePlaceholder = 'data:image/svg+xml;base64,' . base64_encode('
    <svg xmlns="http://www.w3.org/2000/svg" width="600" height="700" viewBox="0 0 600 700">
      <rect width="600" height="700" fill="#f8fafc"/>
      <rect x="60" y="80" width="480" height="440" rx="24" fill="#e2e8f0"/>
      <circle cx="300" cy="260" r="90" fill="#cbd5e1"/>
      <rect x="170" y="390" width="260" height="34" rx="12" fill="#cbd5e1"/>
      <rect x="215" y="445" width="170" height="28" rx="10" fill="#cbd5e1"/>
      <text x="300" y="610" text-anchor="middle" font-family="Arial, sans-serif" font-size="32" font-weight="700" fill="#64748b">
        Bukti Pembayaran
      </text>
    </svg>
  ');

  $paymentProofPreview = $isEdit && $taawun->payment_proof
    ? \Illuminate\Support\Facades\Storage::url($taawun->payment_proof)
    : $imagePlaceholder;
@endphp

<div class="book-taawun-form">
  <div class="row">
    @if($isEdit)
      <div class="col-lg-3 col-md-4">
        <div class="preview-card">
          <label class="mb-2">Preview Bukti</label>

          <div class="payment-proof-preview-box">
            <img
              id="paymentProofPreview"
              src="{{ $paymentProofPreview }}"
              alt="Preview Bukti Pembayaran"
            >
          </div>

          <small class="text-muted d-block mt-2">
            Jika ada bukti pembayaran, status otomatis menjadi approved.
          </small>

          @if($taawun->payment_proof)
            <a href="{{ \Illuminate\Support\Facades\Storage::url($taawun->payment_proof) }}"
               target="_blank"
               class="btn btn-outline-info btn-sm btn-block mt-3">
              <i class="fas fa-image mr-1"></i> Lihat Bukti
            </a>
          @endif
        </div>
      </div>
    @endif

    <div class="{{ $isEdit ? 'col-lg-9 col-md-8' : 'col-12' }}">
      <div class="row">

        <div class="col-md-6">
          <div class="form-group">
            <label>Invoice Number</label>
            <input
              type="text"
              class="form-control"
              value="{{ $invoiceValue }}"
              disabled
            >

            <small class="text-muted">
              Invoice dibuat otomatis oleh sistem dan tidak bisa diubah.
            </small>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Status</label>

            <input
              type="text"
              class="form-control"
              value="{{ $isEdit ? ucwords(str_replace('_', ' ', $taawun->status)) : 'Pending' }}"
              disabled
            >

            <small class="text-muted">
              Create selalu pending. Edit dengan bukti pembayaran otomatis approved.
            </small>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Buku <span class="text-danger">*</span></label>

            <select
              name="book_id"
              id="bookSelect"
              class="form-control @error('book_id') is-invalid @enderror"
            >
              <option value="">Pilih Buku</option>

              @foreach($books as $book)
                <option
                  value="{{ $book->id }}"
                  data-print-cost="{{ $book->print_cost ?? 0 }}"
                  data-target="{{ $book->target_quantity ?? 0 }}"
                  data-collected="{{ $book->collected_quantity ?? 0 }}"
                  {{ (string) $selectedBookId === (string) $book->id ? 'selected' : '' }}
                >
                  {{ $book->title }} - Rp {{ number_format($book->print_cost ?? 0, 0, ',', '.') }}
                </option>
              @endforeach
            </select>

            @error('book_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-4">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-info">
              <i class="fas fa-print"></i>
            </span>

            <div class="info-box-content">
              <span class="info-box-text">Biaya Cetak</span>
              <span class="info-box-number" id="printCostText">
                Rp {{ number_format($printCostValue, 0, ',', '.') }}
              </span>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-success">
              <i class="fas fa-book"></i>
            </span>

            <div class="info-box-content">
              <span class="info-box-text">Estimasi Buku</span>
              <span class="info-box-number" id="estimatedQtyText">
                {{ number_format($estimatedQty, 0, ',', '.') }} buku
              </span>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-warning">
              <i class="fas fa-chart-line"></i>
            </span>

            <div class="info-box-content">
              <span class="info-box-text">Progress Buku</span>
              <span class="info-box-number" id="bookProgressText">
                @if($selectedBook)
                  {{ number_format($selectedBook->collected_quantity ?? 0, 0, ',', '.') }}
                  /
                  {{ number_format($selectedBook->target_quantity ?? 0, 0, ',', '.') }}
                @else
                  -
                @endif
              </span>
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <hr>
          <h5 class="mb-3">
            <i class="fas fa-user mr-2"></i> Data Donatur
          </h5>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Nama Donatur <span class="text-danger">*</span></label>
            <input
              type="text"
              name="donor_name"
              class="form-control @error('donor_name') is-invalid @enderror"
              value="{{ old('donor_name', $isEdit ? $taawun->donor_name : '') }}"
              placeholder="Nama donatur"
            >

            @error('donor_name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>WhatsApp Donatur <span class="text-danger">*</span></label>
            <input
              type="text"
              name="donor_whatsapp"
              class="form-control @error('donor_whatsapp') is-invalid @enderror"
              value="{{ old('donor_whatsapp', $isEdit ? $taawun->donor_whatsapp : '') }}"
              placeholder="Contoh: 081234567890"
            >

            @error('donor_whatsapp')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Email Donatur</label>
            <input
              type="email"
              name="donor_email"
              class="form-control @error('donor_email') is-invalid @enderror"
              value="{{ old('donor_email', $isEdit ? $taawun->donor_email : '') }}"
              placeholder="email@example.com"
            >

            @error('donor_email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-12">
          <hr>
          <h5 class="mb-3">
            <i class="fas fa-money-bill-wave mr-2"></i> Data Taawun
          </h5>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Nominal Taawun <span class="text-danger">*</span></label>
            <input
              type="number"
              name="amount"
              id="amountInput"
              min="0"
              class="form-control @error('amount') is-invalid @enderror"
              value="{{ $amountValue }}"
              placeholder="Contoh: 50000"
            >

            @error('amount')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
              Isi angka saja, contoh: 50000.
            </small>
          </div>
        </div>

        @if($isEdit)
          <div class="col-md-12">
            <div class="form-group">
              <label>Upload Bukti Pembayaran</label>

              <input
                type="file"
                name="payment_proof"
                id="paymentProofInput"
                class="form-control-file @error('payment_proof') is-invalid @enderror"
                accept="image/png,image/jpeg,image/jpg,image/webp"
              >

              @error('payment_proof')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror

              <small class="text-muted d-block mt-1">
                Jika bukti pembayaran diupload, status otomatis menjadi approved.
              </small>
            </div>
          </div>

          @if($taawun->payment_proof)
            <div class="col-md-12">
              <div class="form-group">
                <div class="custom-control custom-checkbox">
                  <input type="hidden" name="remove_payment_proof" value="0">

                  <input
                    type="checkbox"
                    name="remove_payment_proof"
                    value="1"
                    class="custom-control-input"
                    id="remove_payment_proof"
                  >

                  <label class="custom-control-label" for="remove_payment_proof">
                    Hapus bukti pembayaran dan kembalikan status menjadi pending
                  </label>
                </div>
              </div>
            </div>
          @endif
        @endif

      </div>
    </div>
  </div>
</div>

<style>
  .book-taawun-form .form-group {
    margin-bottom: 1rem;
  }

  .preview-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px;
  }

  .payment-proof-preview-box {
    width: 100%;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    aspect-ratio: 4 / 5;
    max-height: 360px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .payment-proof-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .info-box {
    min-height: 76px;
    box-shadow: none;
    border: 1px solid #e2e8f0;
  }

  .info-box .info-box-icon {
    width: 58px;
    font-size: 1.35rem;
  }

  .info-box .info-box-text {
    font-size: .8rem;
  }

  .info-box .info-box-number {
    font-size: .95rem;
  }
</style>

@push('js')
<script>
(function () {
  const imagePlaceholder = @json($imagePlaceholder);

  const paymentProofInput = document.getElementById('paymentProofInput');
  const paymentProofPreview = document.getElementById('paymentProofPreview');

  if (paymentProofInput && paymentProofPreview) {
    paymentProofInput.addEventListener('change', function () {
      const file = this.files && this.files[0];

      if (!file) {
        paymentProofPreview.src = imagePlaceholder;
        return;
      }

      paymentProofPreview.src = URL.createObjectURL(file);
    });

    paymentProofPreview.addEventListener('error', function () {
      if (this.src !== imagePlaceholder) {
        this.src = imagePlaceholder;
      }
    });
  }

  const bookSelect = document.getElementById('bookSelect');
  const amountInput = document.getElementById('amountInput');

  const printCostText = document.getElementById('printCostText');
  const estimatedQtyText = document.getElementById('estimatedQtyText');
  const bookProgressText = document.getElementById('bookProgressText');

  function rupiah(number) {
    number = parseInt(number || 0);

    return 'Rp ' + number.toLocaleString('id-ID');
  }

  function syncBookInfo() {
    if (!bookSelect) return;

    const selected = bookSelect.options[bookSelect.selectedIndex];

    const printCost = parseInt(selected.dataset.printCost || 0);
    const target = parseInt(selected.dataset.target || 0);
    const collected = parseInt(selected.dataset.collected || 0);
    const amount = parseInt(amountInput ? amountInput.value || 0 : 0);

    let estimatedQty = 0;

    if (amount > 0) {
      estimatedQty = 1;

      if (printCost > 0) {
        estimatedQty = Math.floor(amount / printCost);

        if (estimatedQty < 1) {
          estimatedQty = 1;
        }
      }
    }

    if (!bookSelect.value) {
      if (printCostText) printCostText.textContent = 'Rp 0';
      if (estimatedQtyText) estimatedQtyText.textContent = '0 buku';
      if (bookProgressText) bookProgressText.textContent = '-';
      return;
    }

    if (printCostText) {
      printCostText.textContent = rupiah(printCost);
    }

    if (estimatedQtyText) {
      estimatedQtyText.textContent = estimatedQty.toLocaleString('id-ID') + ' buku';
    }

    if (bookProgressText) {
      bookProgressText.textContent =
        collected.toLocaleString('id-ID') + ' / ' + target.toLocaleString('id-ID');
    }
  }

  if (bookSelect) {
    bookSelect.addEventListener('change', syncBookInfo);
  }

  if (amountInput) {
    amountInput.addEventListener('input', syncBookInfo);
  }

  syncBookInfo();
})();
</script>
@endpush