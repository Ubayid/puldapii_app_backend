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
  $isEdit = isset($book) && $book;

  $bookPlaceholder = 'data:image/svg+xml;base64,' . base64_encode('
    <svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800">
      <rect width="600" height="800" fill="#f8fafc"/>
      <rect x="60" y="60" width="480" height="680" rx="28" fill="#e2e8f0"/>
      <rect x="120" y="130" width="360" height="80" rx="12" fill="#cbd5e1"/>
      <rect x="120" y="250" width="360" height="26" rx="8" fill="#cbd5e1"/>
      <rect x="120" y="300" width="280" height="26" rx="8" fill="#cbd5e1"/>
      <circle cx="300" cy="470" r="85" fill="#cbd5e1"/>
      <text x="300" y="650" text-anchor="middle" font-family="Arial, sans-serif" font-size="34" font-weight="700" fill="#64748b">
        Cover Buku
      </text>
    </svg>
  ');

  $coverPreview = $isEdit && $book->cover_image_url
    ? $book->cover_image_url
    : $bookPlaceholder;

  $statusValue = old('status', $isEdit ? $book->status : 'active');
  $isFeatured = old('is_featured', $isEdit ? (int) $book->is_featured : 0);

  $benefitsValue = old('benefits');

  if ($benefitsValue === null) {
    if ($isEdit && is_array($book->benefits)) {
      $benefitsValue = implode("\n", $book->benefits);
    } else {
      $benefitsValue = '';
    }
  }
@endphp

<div class="book-form">
  <div class="row">
    <div class="col-lg-3 col-md-4">
      <div class="preview-card">
        <label class="mb-2">Preview Cover</label>

        <div class="book-preview-box">
          <img
            id="coverPreview"
            src="{{ $coverPreview }}"
            alt="Preview Cover Buku"
          >
        </div>

        <small class="text-muted d-block mt-2">
          Preview dari cover buku yang diupload.
        </small>
      </div>
    </div>

    <div class="col-lg-9 col-md-8">
      <div class="row">

        <div class="col-md-8">
          <div class="form-group">
            <label>Judul Buku <span class="text-danger">*</span></label>
            <input
              type="text"
              name="title"
              class="form-control @error('title') is-invalid @enderror"
              value="{{ old('title', $isEdit ? $book->title : '') }}"
              placeholder="Contoh: Panduan Shalat Lengkap"
            >

            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label>Slug</label>
            <input
              type="text"
              name="slug"
              class="form-control @error('slug') is-invalid @enderror"
              value="{{ old('slug', $isEdit ? $book->slug : '') }}"
              placeholder="Kosongkan otomatis"
            >

            @error('slug')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
              Kosongkan jika ingin otomatis dari judul.
            </small>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Penulis</label>
            <input
              type="text"
              name="author"
              class="form-control @error('author') is-invalid @enderror"
              value="{{ old('author', $isEdit ? $book->author : '') }}"
              placeholder="Contoh: Ustadz Ahmad"
            >

            @error('author')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Kategori Buku</label>

            <select
              name="book_category_id"
              class="form-control @error('book_category_id') is-invalid @enderror"
            >
              <option value="">Pilih Kategori</option>

              @foreach($categories as $category)
                <option
                  value="{{ $category->id }}"
                  {{ (string) old('book_category_id', $isEdit ? $book->book_category_id : '') === (string) $category->id ? 'selected' : '' }}
                >
                  {{ $category->name }}
                </option>
              @endforeach
            </select>

            @error('book_category_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>
              Upload Cover Buku
              @if (!$isEdit)
                <span class="text-danger">*</span>
              @endif
            </label>

            <input
              type="file"
              name="cover_image"
              id="coverInput"
              class="form-control-file @error('cover_image') is-invalid @enderror"
              accept="image/png,image/jpeg,image/jpg,image/webp"
            >

            @error('cover_image')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted d-block mt-1">
              Format: JPG, PNG, atau WebP. Maksimal 2MB.
              @if ($isEdit)
                Kosongkan jika tidak ingin mengganti cover.
              @endif
            </small>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Upload Preview Isi Buku</label>

            <input
              type="file"
              name="preview_images[]"
              id="previewImagesInput"
              class="form-control-file @error('preview_images') is-invalid @enderror @error('preview_images.*') is-invalid @enderror"
              accept="image/png,image/jpeg,image/jpg,image/webp"
              multiple
            >

            @error('preview_images')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @error('preview_images.*')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted d-block mt-1">
              Bisa upload lebih dari satu gambar. Format JPG, PNG, atau WebP. Maksimal 2MB per gambar.
              @if ($isEdit)
                Jika upload baru, preview lama akan tetap ada kecuali dihapus dari controller.
              @endif
            </small>

            <div id="previewImagesBox" class="book-preview-images-grid mt-3">
              @if ($isEdit && $book->previewImages && $book->previewImages->count())
                @foreach ($book->previewImages as $preview)
                  <div class="book-preview-image-item">
                    <img
                      src="{{ $preview->image_url }}"
                      alt="Preview Isi Buku"
                    >
                  </div>
                @endforeach
              @endif
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label>Jumlah Halaman</label>
            <input
              type="number"
              name="total_pages"
              min="0"
              class="form-control @error('total_pages') is-invalid @enderror"
              value="{{ old('total_pages', $isEdit ? $book->total_pages : 0) }}"
              placeholder="0"
            >

            @error('total_pages')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label>Biaya Cetak</label>
            <input
              type="number"
              name="print_cost"
              min="0"
              class="form-control @error('print_cost') is-invalid @enderror"
              value="{{ old('print_cost', $isEdit ? $book->print_cost : 0) }}"
              placeholder="0"
            >

            @error('print_cost')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">Isi angka saja, contoh: 25000</small>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label>Urutan</label>
            <input
              type="number"
              name="sort_order"
              min="0"
              class="form-control @error('sort_order') is-invalid @enderror"
              value="{{ old('sort_order', $isEdit ? $book->sort_order : 0) }}"
              placeholder="0"
            >

            @error('sort_order')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Target Buku</label>
            <input
              type="number"
              name="target_quantity"
              min="0"
              class="form-control @error('target_quantity') is-invalid @enderror"
              value="{{ old('target_quantity', $isEdit ? $book->target_quantity : 0) }}"
              placeholder="0"
            >

            @error('target_quantity')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Deskripsi Buku</label>
            <textarea
              name="description"
              rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Tulis deskripsi singkat buku..."
            >{{ old('description', $isEdit ? $book->description : '') }}</textarea>

            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Manfaat Buku</label>
            <textarea
              name="benefits"
              rows="4"
              class="form-control @error('benefits') is-invalid @enderror"
              placeholder="Tulis satu manfaat per baris"
            >{{ $benefitsValue }}</textarea>

            @error('benefits')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
              Contoh: Membantu pembinaan ibadah. Tekan enter untuk manfaat berikutnya.
            </small>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Status <span class="text-danger">*</span></label>

            <select
              name="status"
              class="form-control @error('status') is-invalid @enderror"
            >
              <option value="active" {{ $statusValue === 'active' ? 'selected' : '' }}>
                Active
              </option>
              <option value="draft" {{ $statusValue === 'draft' ? 'selected' : '' }}>
                Draft
              </option>
              <option value="inactive" {{ $statusValue === 'inactive' ? 'selected' : '' }}>
                Inactive
              </option>
            </select>

            @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-6">
          <div
            class="book-option-card {{ $isFeatured ? 'active' : '' }}"
            id="featuredCard"
          >
            <div class="d-flex align-items-center justify-content-between">
              <div class="pr-3">
                <h6 class="mb-1">Jadikan Featured</h6>
                <small class="text-muted">
                  Ditampilkan sebagai buku pilihan utama.
                </small>
              </div>

              <div class="custom-control custom-switch">
                <input type="hidden" name="is_featured" value="0">

                <input
                  type="checkbox"
                  class="custom-control-input option-switch"
                  id="is_featured"
                  name="is_featured"
                  value="1"
                  data-target="featuredCard"
                  {{ $isFeatured ? 'checked' : '' }}
                >

                <label class="custom-control-label" for="is_featured"></label>
              </div>
            </div>

            @error('is_featured')
              <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<style>
  .book-form .form-group {
    margin-bottom: 1rem;
  }

  .preview-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px;
  }

  .book-preview-box {
    width: 100%;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    aspect-ratio: 3 / 4;
    max-height: 360px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .book-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .book-preview-images-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
    gap: 12px;
  }

  .book-preview-image-item {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
    background: #ffffff;
    aspect-ratio: 3 / 4;
  }

  .book-preview-image-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .book-option-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: .85rem 1rem;
    background: #f8fafc;
    margin-bottom: .5rem;
    transition: .2s ease;
  }

  .book-option-card h6 {
    font-size: .95rem;
  }

  .book-option-card.active {
    border-color: rgba(59, 130, 246, .55);
    background: #eff6ff;
  }

  @media (max-width: 767.98px) {
    .preview-card {
      margin-bottom: 1rem;
    }

    .book-preview-box {
      max-height: none;
    }
  }
</style>

@push('js')
<script>
(function () {
  const coverInput = document.getElementById('coverInput');
  const coverPreview = document.getElementById('coverPreview');
  const defaultCover = @json($bookPlaceholder);

  if (coverInput && coverPreview) {
    coverInput.addEventListener('change', function () {
      const file = this.files && this.files[0];

      if (!file) {
        coverPreview.src = defaultCover;
        return;
      }

      coverPreview.src = URL.createObjectURL(file);
    });

    coverPreview.addEventListener('error', function () {
      if (this.src !== defaultCover) {
        this.src = defaultCover;
      }
    });
  }

  const previewImagesInput = document.getElementById('previewImagesInput');
  const previewImagesBox = document.getElementById('previewImagesBox');

  if (previewImagesInput && previewImagesBox) {
    previewImagesInput.addEventListener('change', function () {
      previewImagesBox.innerHTML = '';

      Array.from(this.files).forEach(function (file) {
        const item = document.createElement('div');
        item.className = 'book-preview-image-item';

        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.alt = 'Preview Isi Buku';

        item.appendChild(img);
        previewImagesBox.appendChild(item);
      });
    });
  }

  document.querySelectorAll('.option-switch').forEach(function (switchEl) {
    const targetId = switchEl.dataset.target;
    const card = document.getElementById(targetId);

    function syncCard() {
      if (!card) return;
      card.classList.toggle('active', switchEl.checked);
    }

    switchEl.addEventListener('change', syncCard);
    syncCard();
  });
})();
</script>
@endpush