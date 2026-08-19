{{-- resources/views/admin/poster-templates/_form.blade.php --}}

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
  $isEdit = isset($posterTemplate) && $posterTemplate;

  $posterPlaceholder = 'data:image/svg+xml;base64,' . base64_encode('
    <svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800">
      <rect width="600" height="800" fill="#f8fafc"/>
      <rect x="28" y="28" width="544" height="744" rx="28" fill="#e2e8f0"/>
      <circle cx="300" cy="315" r="60" fill="#cbd5e1"/>
      <path d="M150 545 L250 430 L335 520 L390 465 L470 545 Z" fill="#cbd5e1"/>
      <text x="300" y="650" text-anchor="middle" font-family="Arial, sans-serif" font-size="32" font-weight="700" fill="#64748b">
        Preview Poster
      </text>
    </svg>
  ');

  $imagePreview = $isEdit && $posterTemplate->image_url
    ? asset($posterTemplate->image_url)
    : $posterPlaceholder;

  $statusValue = old('status', $isEdit ? $posterTemplate->status : 'draft');
  $isBanner = old('is_banner', $isEdit ? (int) $posterTemplate->is_banner : 0);
  $isFeatured = old('is_featured', $isEdit ? (int) $posterTemplate->is_featured : 0);

  $selectedCategoryIds = old(
    'category_ids',
    $isEdit ? $posterTemplate->categories->pluck('id')->toArray() : []
  );
@endphp

<div class="poster-template-form">
  <div class="row">
    <div class="col-lg-3 col-md-4">
      <div class="preview-card">
        <label class="mb-2">Preview Poster</label>

        <div class="poster-preview-box">
          <img
            id="imagePreview"
            src="{{ $imagePreview }}"
            alt="Preview Poster"
          >
        </div>

        <small class="text-muted d-block mt-2">
          Preview dari gambar yang diupload.
        </small>
      </div>
    </div>

    <div class="col-lg-9 col-md-8">
      <div class="row">

        <div class="col-md-12">
          <div class="form-group">
            <label>Judul Template <span class="text-danger">*</span></label>
            <input
              type="text"
              name="title"
              class="form-control @error('title') is-invalid @enderror"
              value="{{ old('title', $isEdit ? $posterTemplate->title : '') }}"
              placeholder="Contoh: Poster Kajian Jumat"
            >

            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>
              Upload Gambar Poster
              @if (!$isEdit)
                <span class="text-danger">*</span>
              @endif
            </label>

            <input
              type="file"
              name="image"
              id="imageInput"
              class="form-control-file @error('image') is-invalid @enderror"
              accept="image/png,image/jpeg,image/jpg,image/webp"
            >

            @error('image')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted d-block mt-1">
              Format: JPG, PNG, atau WebP. Maksimal 4MB.
              @if ($isEdit)
                Kosongkan jika tidak ingin mengganti gambar.
              @endif
            </small>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>Kategori Poster</label>

            <div class="category-box">
              @forelse ($categories as $category)
                <div class="custom-control custom-checkbox category-item">
                  <input
                    type="checkbox"
                    class="custom-control-input"
                    id="category_{{ $category->id }}"
                    name="category_ids[]"
                    value="{{ $category->id }}"
                    {{ in_array($category->id, $selectedCategoryIds) ? 'checked' : '' }}
                  >

                  <label
                    class="custom-control-label"
                    for="category_{{ $category->id }}"
                  >
                    {{ $category->name }}
                  </label>
                </div>
              @empty
                <div class="text-muted small">
                  Belum ada kategori poster.
                </div>
              @endforelse
            </div>

            @error('category_ids')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @error('category_ids.*')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted">
              Satu poster bisa memilih lebih dari satu kategori.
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
      <option value="published" {{ $statusValue === 'published' ? 'selected' : '' }}>
        Published
      </option>
      <option value="draft" {{ $statusValue === 'draft' ? 'selected' : '' }}>
        Draft
      </option>
      <option value="hidden" {{ $statusValue === 'hidden' ? 'selected' : '' }}>
        Hidden
      </option>
    </select>

    @error('status')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>

        <div class="col-md-4 d-none d-md-block"></div>

        <div class="col-md-6">
          <div
            class="template-option-card {{ $isBanner ? 'active' : '' }}"
            id="bannerCard"
          >
            <div class="d-flex align-items-center justify-content-between">
              <div class="pr-3">
                <h6 class="mb-1">Jadikan Banner</h6>
                <small class="text-muted">
                  Muncul di bagian banner.
                </small>
              </div>

              <div class="custom-control custom-switch">
                <input type="hidden" name="is_banner" value="0">

                <input
                  type="checkbox"
                  class="custom-control-input option-switch"
                  id="is_banner"
                  name="is_banner"
                  value="1"
                  data-target="bannerCard"
                  {{ $isBanner ? 'checked' : '' }}
                >

                <label class="custom-control-label" for="is_banner"></label>
              </div>
            </div>

            @error('is_banner')
              <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-6">
          <div
            class="template-option-card {{ $isFeatured ? 'active' : '' }}"
            id="featuredCard"
          >
            <div class="d-flex align-items-center justify-content-between">
              <div class="pr-3">
                <h6 class="mb-1">Jadikan Featured</h6>
                <small class="text-muted">
                  Ditandai sebagai pilihan utama.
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
  .poster-template-form .form-group {
    margin-bottom: 1rem;
  }

  .preview-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px;
  }

  .poster-preview-box {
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

  .poster-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .category-box {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: .75rem;
    background: #f8fafc;
    max-height: 170px;
    overflow-y: auto;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .5rem .75rem;
  }

  .category-item {
    background: #ffffff;
    border: 1px solid #edf2f7;
    border-radius: 10px;
    padding: .45rem .75rem .45rem 2rem;
  }

  .template-option-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: .85rem 1rem;
    background: #f8fafc;
    margin-bottom: .5rem;
    transition: .2s ease;
  }

  .template-option-card h6 {
    font-size: .95rem;
  }

  .template-option-card.active {
    border-color: rgba(59, 130, 246, .55);
    background: #eff6ff;
  }

  @media (max-width: 767.98px) {
    .preview-card {
      margin-bottom: 1rem;
    }

    .poster-preview-box {
      max-height: none;
    }

    .category-box {
      grid-template-columns: 1fr;
      max-height: 220px;
    }
  }
</style>

@push('js')
<script>
(function () {
  const imageInput = document.getElementById('imageInput');
  const imagePreview = document.getElementById('imagePreview');
  const defaultPoster = @json($posterPlaceholder);

  if (imageInput && imagePreview) {
    imageInput.addEventListener('change', function () {
      const file = this.files && this.files[0];

      if (!file) {
        imagePreview.src = defaultPoster;
        return;
      }

      imagePreview.src = URL.createObjectURL(file);
    });

    imagePreview.addEventListener('error', function () {
      if (this.src !== defaultPoster) {
        this.src = defaultPoster;
      }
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