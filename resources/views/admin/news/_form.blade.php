<div class="row">
    <div class="col-md-7">
        {{-- Judul --}}
        <div class="form-group">
            <label for="title">
                Judul <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="title"
                id="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $news->title ?? '') }}"
                maxlength="255"
                placeholder="Masukkan judul berita"
                required
            >

            @error('title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Kategori --}}
        <div class="form-group">
            <label class="d-block">
                Kategori <span class="text-danger">*</span>
            </label>

            <div class="border rounded p-3">
                <div class="custom-control custom-radio custom-control-inline">
                    <input
                        type="radio"
                        name="category"
                        id="categoryBerita"
                        value="Berita"
                        class="custom-control-input"
                        {{ old('category', $news->category ?? 'Berita') === 'Berita'
                            ? 'checked'
                            : '' }}
                        required
                    >

                    <label
                        class="custom-control-label"
                        for="categoryBerita"
                    >
                        Berita
                    </label>
                </div>

                <div class="custom-control custom-radio custom-control-inline">
                    <input
                        type="radio"
                        name="category"
                        id="categoryInfo"
                        value="Info"
                        class="custom-control-input"
                        {{ old('category', $news->category ?? '') === 'Info'
                            ? 'checked'
                            : '' }}
                        required
                    >

                    <label
                        class="custom-control-label"
                        for="categoryInfo"
                    >
                        Info
                    </label>
                </div>
            </div>

            @error('category')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div class="form-group">
            <label for="description">
                Deskripsi <span class="text-danger">*</span>
            </label>

            <textarea
                name="description"
                id="description"
                rows="12"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Masukkan isi atau deskripsi berita"
                required
            >{{ old('description', $news->description ?? '') }}</textarea>

            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-5">
        {{-- Upload gambar --}}
        <div class="form-group">
            <label for="image">
                Gambar
            </label>

            <div class="custom-file">
                <input
                    type="file"
                    name="image"
                    id="image"
                    class="custom-file-input @error('image') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

                <label
                    class="custom-file-label"
                    for="image"
                    id="imageLabel"
                >
                    Pilih gambar
                </label>
            </div>

            @error('image')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror

            <small class="form-text text-muted">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 4 MB.
            </small>

            @isset($news)
                @if ($news->image)
                    <small class="form-text text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>
                @endif
            @endisset
        </div>

        {{-- Preview gambar --}}
        <div
            class="card shadow-none"
            style="
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                overflow: hidden;
            "
        >
            <div class="card-header bg-light">
                <strong>Preview Gambar</strong>
            </div>

            <div class="card-body p-3">
                @php
                    $currentImage = isset($news) && $news->image
                        ? asset('storage/' . $news->image)
                        : null;
                @endphp

                <a
                    id="imageLink"
                    href="{{ $currentImage ?: '#' }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="{{ $currentImage ? '' : 'display: none;' }}"
                >
                    <img
                        id="imagePreview"
                        src="{{ $currentImage ?: '' }}"
                        alt="Preview gambar"
                        class="img-fluid"
                        style="
                            width: 100%;
                            height: 260px;
                            object-fit: cover;
                            border-radius: 10px;
                        "
                    >
                </a>

                <div
                    id="imagePlaceholder"
                    class="bg-light text-muted flex-column align-items-center justify-content-center"
                    style="
                        height: 260px;
                        border-radius: 10px;
                        {{ $currentImage
                            ? 'display: none !important;'
                            : 'display: flex;' }}
                    "
                >
                    <i class="far fa-image fa-3x mb-2"></i>
                    <span>Belum ada gambar</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const imageLabel = document.getElementById('imageLabel');
        const imagePreview = document.getElementById('imagePreview');
        const imageLink = document.getElementById('imageLink');
        const imagePlaceholder = document.getElementById('imagePlaceholder');

        if (!imageInput) {
            return;
        }

        imageInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                imageInput.value = '';
                imageLabel.textContent = 'Pilih gambar';

                alert('File yang dipilih harus berupa gambar.');
                return;
            }

            const imageUrl = URL.createObjectURL(file);

            imagePreview.src = imageUrl;
            imageLink.href = imageUrl;
            imageLink.style.display = 'block';

            imagePlaceholder.style.setProperty(
                'display',
                'none',
                'important'
            );

            imageLabel.textContent = file.name;
        });
    });
</script>
@endpush