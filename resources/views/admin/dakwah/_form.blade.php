@csrf

<div class="row">
  <div class="col-md-6">
    <div class="form-group">
      <label>Ustadz <span class="text-danger">*</span></label>
      <select name="ustadz_code" class="form-control @error('ustadz_code') is-invalid @enderror" required>
        <option value="">-- Pilih Ustadz --</option>
        @foreach($ustadz as $u)
          <option value="{{ $u->code }}"
            {{ old('ustadz_code', $item->ustadz_code ?? '') === $u->code ? 'selected' : '' }}>
            {{ $u->name }}
          </option>
        @endforeach
      </select>
      @error('ustadz_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

   <div class="form-group">
      <label>Judul <span class="text-danger">*</span></label>
      <input name="title" class="form-control @error('title') is-invalid @enderror"
             value="{{ old('title', $item->title ?? '') }}" required maxlength="200">
      @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label>Tanggal</label>
      <input type="date"
             name="date"
             class="form-control @error('date') is-invalid @enderror"
             value="{{ old('date', optional($item->date ?? null)->format('Y-m-d')) }}">
      @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Hijri auto dari controller --}}
    <div class="form-group">
      <label>Tanggal (Hijriah)</label>
      <input name="islamic_date"
             class="form-control @error('islamic_date') is-invalid @enderror"
             value="{{ old('islamic_date', $item->islamic_date ?? '') }}"
             maxlength="100"
             readonly
             placeholder="Otomatis mengikuti tanggal masehi">
      @error('islamic_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

     {{-- Jam range (Mulai / Selesai / Zona) --}}
    <div class="form-group">
      <label>Jam</label>

      <div class="row">
        <div class="col-md-4 mb-2 mb-md-0">
          <input type="time"
                name="time_start"
                class="form-control @error('time_start') is-invalid @enderror"
                value="{{ old('time_start', $item->time_start ?? '') }}">
          @error('time_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4 mb-2 mb-md-0">
          <input type="time"
                name="time_end"
                class="form-control @error('time_end') is-invalid @enderror"
                value="{{ old('time_end', $item->time_end ?? '') }}">
          @error('time_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
          <select name="time_tz"
                  class="form-control @error('time_tz') is-invalid @enderror">
            @foreach(['WIB','WITA','WIT'] as $tz)
              <option value="{{ $tz }}" {{ old('time_tz', $item->time_tz ?? 'WIB') === $tz ? 'selected' : '' }}>
                {{ $tz }}
              </option>
            @endforeach
          </select>
          @error('time_tz') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>
    </div>

     <div class="form-group">
  <label>Deskripsi</label>
  <textarea name="description"
            rows="5"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Tambahkan deskripsi kajian (opsional)">{{ old('description', $item->description ?? '') }}</textarea>
  @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

    <div class="callout callout-info mb-0">
      <b>Catatan:</b> Foto ustadz otomatis mengikuti data dari tabel <code>ustadz</code>.
    </div>
  </div>

  <div class="col-md-6">

     

    @php
  $picked = collect(old('tag_ids', $selectedTagIds ?? []))
            ->map(fn($v) => (int) $v)
            ->all();
@endphp

<div class="form-group">
  <label class="mb-2">Tag</label>

  <div class="tag-wrap">
    @foreach($tags as $t)
      @php $checked = in_array($t->id, $picked, true); @endphp

      <label class="tag-chip">
        <input type="checkbox"
               class="tag-chip__input"
               name="tag_ids[]"
               value="{{ $t->id }}"
               {{ $checked ? 'checked' : '' }}>

        <span class="tag-chip__bg" aria-hidden="true"></span>
        <span class="tag-chip__text">{{ $t->name }}</span>
        <span class="tag-chip__tick" aria-hidden="true">✓</span>
      </label>
    @endforeach
  </div>

  @error('tag_ids') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
  @error('tag_ids.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
</div>

    <div class="form-group">
      <label>Lokasi</label>

      <div class="position-relative">
        <div class="input-group">
          <input id="location"
                name="location"
                class="form-control @error('location') is-invalid @enderror"
                value="{{ old('location', $item->location ?? '') }}"
                maxlength="255"
                placeholder="Contoh: Masjid Al-Ikhlas, Jakarta">

          <div class="input-group-append">
            <button type="button" class="btn btn-outline-primary" id="btnGeocode">
              Cari di peta
            </button>
          </div>
        </div>

        {{-- dropdown results --}}
        <div id="geocodeResults"
            class="list-group position-absolute w-100"
            style="display:none; z-index:1050; max-height:240px; overflow:auto;"></div>
      </div>

      @error('location') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label>Alamat (Detail)</label>
      <input id="location_address"
            name="location_address"
            class="form-control @error('location_address') is-invalid @enderror"
            value="{{ old('location_address', $item->location_address ?? '') }}"
            maxlength="255">
      @error('location_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row" hidden>
      <div class="col-md-6">
        <div class="form-group">
          <label>Latitude</label>
          <input id="location_lat" name="location_lat"
                class="form-control @error('location_lat') is-invalid @enderror"
                value="{{ old('location_lat', $item->location_lat ?? '') }}">
          @error('location_lat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label>Longitude</label>
          <input id="location_lng" name="location_lng"
                class="form-control @error('location_lng') is-invalid @enderror"
                value="{{ old('location_lng', $item->location_lng ?? '') }}">
          @error('location_lng') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>
    </div>

    <input type="hidden" id="place_id" name="place_id" value="{{ old('place_id', $item->place_id ?? '') }}">

    <div class="form-group">
      {{-- <label>Pin Lokasi</label> --}}
      <div id="mapPick" style="height:320px;border-radius:12px;overflow:hidden;border:1px solid #e5e5e5;"></div>
    </div>
  </div>
</div>

<style>
  /* ===== 5 kolom horizontal ===== */
  .tag-wrap{
    display:grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap:10px;
    padding-top:2px;
  }

  /* biar chip ngisi 1 kolom penuh */
  .tag-chip{
    position:relative;
    width:100%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:9px 12px;
    border-radius:999px;
    cursor:pointer;
    user-select:none;
    margin:0;
  }

  .tag-chip__input{
    position:absolute;
    opacity:0;
    pointer-events:none;
  }

  .tag-chip__bg{
    position:absolute;
    inset:0;
    border-radius:999px;
    border:1px solid #e5e7eb;
    background:#fff;
    transition:.15s ease;
    box-shadow: 0 1px 0 rgba(0,0,0,.02);
  }

  /* hover tanpa translate (biar gak “kepotong” baris atas) */
  .tag-chip:hover .tag-chip__bg{
    border-color:#cbd5e1;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
  }

  .tag-chip__text,
  .tag-chip__tick{ position:relative; z-index:1; }

  .tag-chip__text{
    font-size:.9rem;
    color:#111827;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
    min-width:0; /* penting biar ellipsis jalan di flex */
  }

  .tag-chip__tick{
    width:22px;height:22px;
    display:inline-flex;align-items:center;justify-content:center;
    border-radius:999px;
    border:1px solid #e5e7eb;
    background:#fff;
    color:transparent;
    transition:.15s ease;
    flex:0 0 auto;
  }

  .tag-chip__input:checked ~ .tag-chip__bg{
    border-color:#2563eb;
    background:rgba(37,99,235,.07);
  }
  .tag-chip__input:checked ~ .tag-chip__tick{
    border-color:#2563eb;
    background:#2563eb;
    color:#fff;
  }

  .tag-chip__input:focus-visible ~ .tag-chip__bg{
    outline:3px solid rgba(37,99,235,.25);
    outline-offset:2px;
  }

  /* Responsif (opsional tapi enak) */
  @media (max-width: 992px){
    .tag-wrap{ grid-template-columns: repeat(3, minmax(0, 1fr)); }
  }
  @media (max-width: 576px){
    .tag-wrap{ grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
</style>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const latEl = document.getElementById('location_lat');
  const lngEl = document.getElementById('location_lng');
  const locEl = document.getElementById('location');
  const addrEl = document.getElementById('location_address');
  const placeEl = document.getElementById('place_id');
  const btn = document.getElementById('btnGeocode');
  const mapEl = document.getElementById('mapPick');
  const resultsEl = document.getElementById('geocodeResults');

  if (!latEl || !lngEl || !locEl || !btn || !mapEl) return;

  const initLat = parseFloat(latEl.value) || -6.200000;
  const initLng = parseFloat(lngEl.value) || 106.816666;

  const map = L.map('mapPick').setView([initLat, initLng], 13);

  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors',
  }).addTo(map);

  let marker = null;

  function syncLatLngInputs(lat, lng) {
    latEl.value = Number(lat).toFixed(6);
    lngEl.value = Number(lng).toFixed(6);
  }

  function hideResults() {
    if (!resultsEl) return;
    resultsEl.style.display = 'none';
    resultsEl.innerHTML = '';
  }

  // ====== NEW: reverse geocode dari endpoint kamu ======
  const reverseUrl = @json(route('admin.reverse_geocode'));

  async function reverseGeocode(lat, lng) {
    try {
      const res = await fetch(
        `${reverseUrl}?lat=${encodeURIComponent(lat)}&lng=${encodeURIComponent(lng)}`,
        { headers: { 'Accept': 'application/json' } }
      );
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.ok) throw new Error(json.message || 'Reverse gagal');

      const it = json.result || {};

      // isi detail alamat selalu
      if (addrEl && it.display_name) addrEl.value = it.display_name;
      if (placeEl && it.place_id) placeEl.value = it.place_id;

      // isi "location" HANYA kalau masih kosong
      if (locEl && (!locEl.value || !locEl.value.trim())) {
        if (it.place) locEl.value = it.place;
      }

      // update popup marker
      if (marker) {
        const label = (addrEl?.value || locEl.value || '').trim();
        if (label) marker.bindPopup(label).openPopup();
      }
    } catch (e) {
      // biarkan
    }
  }

  function setMarker(lat, lng, label) {
    lat = parseFloat(lat);
    lng = parseFloat(lng);
    if (!isFinite(lat) || !isFinite(lng)) return;

    if (marker) marker.remove();
    marker = L.marker([lat, lng], { draggable: true }).addTo(map);

    if (label && String(label).trim()) {
      marker.bindPopup(String(label)).openPopup();
    }

    map.setView([lat, lng], 16);
    syncLatLngInputs(lat, lng);

    marker.on('dragend', async () => {
      const p = marker.getLatLng();
      syncLatLngInputs(p.lat, p.lng);
      await reverseGeocode(p.lat, p.lng); // ====== NEW ======
    });
  }

  // Klik map -> set marker + reverse ke endpoint
  map.on('click', async (e) => {
    hideResults();
    setMarker(e.latlng.lat, e.latlng.lng, '');
    await reverseGeocode(e.latlng.lat, e.latlng.lng); // ====== NEW ======
  });

  document.addEventListener('click', (e) => {
    if (!resultsEl) return;
    const wrapper = resultsEl.parentElement;
    if (wrapper && !wrapper.contains(e.target)) hideResults();
  });

  // Kalau ada value lama -> tampilkan marker + reverse biar address konsisten
  if (latEl.value && lngEl.value) {
    setMarker(parseFloat(latEl.value), parseFloat(lngEl.value), addrEl?.value || locEl.value);
    reverseGeocode(parseFloat(latEl.value), parseFloat(lngEl.value)); // ====== NEW ======
  }

  function showResults(items) {
    if (!resultsEl) return;

    resultsEl.innerHTML = '';
    resultsEl.style.display = 'block';

    items.forEach((it) => {
      const a = document.createElement('button');
      a.type = 'button';
      a.className = 'list-group-item list-group-item-action';
      a.innerHTML = `
        <div style="font-weight:600">${it.place || 'Indonesia'}</div>
        <div style="font-size:12px;opacity:.8">${it.display_name}</div>
      `;

      a.addEventListener('click', (ev) => {
        ev.preventDefault();
        ev.stopPropagation();

        setMarker(parseFloat(it.lat), parseFloat(it.lng), it.display_name);

        // location = nama tempat (short)
        if (locEl) locEl.value = (it.place || locEl.value || '').trim();

        // alamat detail
        if (addrEl) addrEl.value = it.display_name || '';

        if (placeEl && it.place_id) placeEl.value = it.place_id;

        hideResults();
      });

      resultsEl.appendChild(a);
    });
  }

  async function geocode() {
    const q = (locEl.value || '').trim();
    if (q.length < 3) return alert('Isi lokasi minimal 3 karakter');
    hideResults();

    btn.disabled = true;
    const oldText = btn.textContent;
    btn.textContent = 'Mencari...';

    try {
      const url = @json(route('admin.geocode'));
      const res = await fetch(`${url}?q=${encodeURIComponent(q)}`, {
        headers: { 'Accept': 'application/json' }
      });

      const json = await res.json().catch(() => ({}));

      if (!res.ok || !json.ok) {
        throw new Error(json.message || 'Gagal mencari lokasi');
      }

      const items = json.results || [];
      if (!items.length) throw new Error('Lokasi tidak ditemukan');

     if (items.length === 1) {
        const it = items[0];

        setMarker(parseFloat(it.lat), parseFloat(it.lng), it.display_name);

        // location = nama tempat (short)
        if (locEl) locEl.value = (it.place || q).trim();

        // alamat detail
        if (addrEl) addrEl.value = it.display_name || '';

        if (placeEl && it.place_id) placeEl.value = it.place_id;
        if (resultsEl) resultsEl.style.display = 'none';
        return;
      }

      showResults(items);

    } catch (e) {
      alert(e.message || 'Terjadi kesalahan');
    } finally {
      btn.disabled = false;
      btn.textContent = oldText || 'Cari di peta';
    }
  }

  btn.addEventListener('click', geocode);

  locEl.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      geocode();
    }
  });
});
</script>