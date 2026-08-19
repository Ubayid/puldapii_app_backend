@props([
  'name' => 'image',                 // name input file
  'label' => '',
  'current' => '',                   // URL gambar lama
  'removeName' => 'remove_image',    // name checkbox hapus (optional)
  'aspect' => '16/9',                // aspect-ratio css
  'maxWidth' => '520px',             // max-width box
  'hint' => 'JPG/PNG/WebP',
  'id' => null,                      // optional custom id
])

@php
  $uid = $id ?: 'imgw_' . Str::random(8);
  $hasRemove = !empty($removeName);
@endphp

<div class="form-group image-widget" id="{{ $uid }}">
  <label>{{ $label }}</label>

  <input type="file" name="{{ $name }}" class="iw-input" accept="image/*" hidden>

  @if($hasRemove)
    <input type="checkbox" name="{{ $removeName }}" class="iw-remove" value="1" hidden>
  @endif

  <div class="iw-box"
       role="button"
       tabindex="0"
       aria-label="Pilih gambar"
       data-current-image="{{ $current }}"
       data-aspect="{{ $aspect }}"
       data-max-width="{{ $maxWidth }}">

    <button type="button"
            class="btn btn-danger btn-sm iw-clear"
            aria-label="Hapus gambar"
            style="display:none;">
      <i class="fas fa-times"></i>
    </button>

    <div class="iw-placeholder">
      <i class="fas fa-image iw-icon"></i>
      <div class="iw-text">
        <div class="iw-title">Klik untuk pilih gambar</div>
        <div class="iw-hint">{{ $hint }}</div>
      </div>
    </div>

    <img class="iw-preview" src="" alt="Preview" style="display:none;">
  </div>

  <small class="text-muted d-block mt-1 iw-remove-hint" style="display:none;">
    Gambar lama akan dihapus saat klik <b>Update</b>.
  </small>
</div>
