@csrf

@php
    $advantagesOld = old('advantages', $product->advantages ?? '');

    if (is_array($advantagesOld)) {
        $advantagesValue = implode(', ', $advantagesOld);
    } else {
        $advantagesValue = $advantagesOld;
    }
@endphp

<div class="form-group">
    <label>Nama Produk</label>
    <input
        name="name"
        class="form-control"
        value="{{ old('name', $product->name ?? '') }}"
        placeholder="Contoh: Ensiklopedia Akhlak"
        required
    >
</div>

<div class="form-group">
    <label>Badge</label>
    <input
        name="badge"
        class="form-control"
        value="{{ old('badge', $product->badge ?? '') }}"
        placeholder="Contoh: Baru"
    >
</div>

<div class="form-group">
    <label>Kategori</label>
    <input
        name="category"
        class="form-control"
        value="{{ old('category', $product->category ?? '') }}"
        placeholder="Contoh: Buku Islam"
    >
</div>

<div class="form-group">
    <label>Harga</label>
    <input
        type="number"
        name="price"
        class="form-control"
        value="{{ old('price', $product->price ?? 0) }}"
        min="0"
        required
    >
</div>

<div class="form-group">
    <label>Stok</label>
    <input
        type="number"
        name="stock"
        class="form-control"
        value="{{ old('stock', $product->stock ?? 0) }}"
        min="0"
    >
</div>

<div class="form-group">
    <label>Status Stok</label>
    <select name="stock_status" class="form-control">
        @php
            $stockStatus = old('stock_status', $product->stock_status ?? 'tersedia');
        @endphp

        <option value="tersedia" {{ $stockStatus === 'tersedia' ? 'selected' : '' }}>
            Stok tersedia
        </option>
        <option value="habis" {{ $stockStatus === 'habis' ? 'selected' : '' }}>
            Stok habis
        </option>
        <option value="pre_order" {{ $stockStatus === 'pre_order' ? 'selected' : '' }}>
            Pre Order
        </option>
    </select>
</div>

<div class="form-group">
    <label>Gambar</label>

    <x-image-upload-widget
        name="image"
        label="Gambar"
        :current="$product->image_url ?? ''"
        removeName="remove_image"
        aspect="16/9"
        maxWidth="520px"
        hint="JPG/PNG/WebP"
    />
</div>

<div class="form-group">
    <label>Deskripsi Produk</label>
    <textarea
        name="description"
        class="form-control"
        rows="4"
        placeholder="Contoh: Buku ini berisi pembahasan akhlak sehari-hari..."
    >{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Kondisi</label>
    <input
        name="condition"
        class="form-control"
        value="{{ old('condition', $product->condition ?? '') }}"
        placeholder="Contoh: Baru"
    >
</div>

<div class="form-group">
    <label>Pengiriman</label>
    <input
        name="shipping_area"
        class="form-control"
        value="{{ old('shipping_area', $product->shipping_area ?? '') }}"
        placeholder="Contoh: Seluruh Indonesia"
    >
</div>

<div class="form-group">
    <label>Pembayaran</label>
    <input
        name="payment_method"
        class="form-control"
        value="{{ old('payment_method', $product->payment_method ?? '') }}"
        placeholder="Contoh: Transfer / COD"
    >
</div>

<div class="form-group">
    <label>Keunggulan</label>
    <input
        name="advantages"
        class="form-control"
        value="{{ $advantagesValue }}"
        placeholder="Contoh: Ringkas, Mudah, Cocok hadiah"
    >
    <small class="text-muted">
        Pisahkan dengan koma. Contoh: Ringkas, Mudah, Cocok hadiah
    </small>
</div>

<hr>

<h5 class="mb-3">Kontak Informasi Produk</h5>

<div class="form-group">
    <label>WhatsApp</label>
    <input
        name="whatsapp"
        class="form-control"
        value="{{ old('whatsapp', $product->whatsapp ?? '') }}"
        placeholder="Contoh: 08xx-xxxx-xxxx"
    >
</div>

<div class="form-group">
    <label>Email</label>
    <input
        type="email"
        name="email"
        class="form-control"
        value="{{ old('email', $product->email ?? '') }}"
        placeholder="Contoh: admin@salamdakwah.id"
    >
</div>

<div class="form-group">
    <label>Jam Layanan</label>
    <input
        name="service_hours"
        class="form-control"
        value="{{ old('service_hours', $product->service_hours ?? '') }}"
        placeholder="Contoh: Senin-Sabtu, 08.00-17.00 WIB"
    >
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">

    <div class="custom-control custom-switch">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="custom-control-input"
            id="is_active"
            {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
        >
        <label class="custom-control-label" for="is_active">
            Produk Aktif
        </label>
    </div>
</div>