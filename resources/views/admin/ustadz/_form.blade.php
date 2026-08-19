{{-- resources/views/admin/ustadz/_form.blade.php --}}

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
  // Mode: create/edit
  $isEdit = isset($item) && $item;
  $currentImage = $isEdit ? ($item->image_url ?? '') : '';

  // Roles terpilih (old() menang kalau ada error validasi)
  $selectedRoles = old('role_ids', $isEdit ? $item->roles->pluck('id')->toArray() : []);

	$selectedExpertises = old(
    'expertises',
    $isEdit && isset($item->expertises)
      ? $item->expertises->pluck('id')->toArray()
      : []
  );


  // Preview image
  $imagePreview = $isEdit && !empty($item->image_url)
    ? $item->image_url
    : 'https://via.placeholder.com/600x600?text=Preview';
@endphp

<div class="row">
  <div class="col-md-4">
    <div class="form-group">

      <x-image-upload-widget
        name="image"
        :current="$item->image_url ?? ''"
        removeName="remove_image"
        aspect="16/9"
        maxWidth="520px"
        hint="JPG/PNG/WebP"
      />
    </div>
  
    {{-- ROLES (Simple, tanpa search) --}}
    <div class="form-group">
      <label class="d-flex justify-content-between align-items-center">
        <span>Role Ustadz</span>
        <small class="text-muted">Dipilih: <span id="rolesSelectedCount">0</span></small>
      </label>

      <div class="role-list" id="roleGrid">
        @forelse($roles as $r)
          @php
  $checked = in_array($r->id, $selectedRoles);

  $oldAvail = old("roles.{$r->id}.is_available");
  $roleItem = $isEdit ? $item->roles->firstWhere('id', $r->id) : null;
  $pivotAvail = optional(optional($roleItem)->pivot)->is_available;

  $available = $oldAvail !== null
    ? (int) $oldAvail
    : ($pivotAvail !== null ? (int) $pivotAvail : 1);
@endphp

          <div class="role-item {{ $checked ? 'active' : '' }}">

            <div class="d-flex align-items-center justify-content-between">
              <div class="custom-control custom-checkbox">
                <input type="checkbox"
                      class="custom-control-input role-check"
                      id="role_{{ $r->id }}"
                      name="roles[{{ $r->id }}][checked]"
                      value="1"
                      {{ $checked ? 'checked' : '' }}>
                <label class="custom-control-label" for="role_{{ $r->id }}">
                  <b>{{ $r->name }}</b>
                </label>
              </div>

            </div>

            <div class="d-flex align-items-center justify-content-between mt-2">
              <small class="text-muted mb-0">Bersedia</small>

              <div class="d-flex align-items-center" style="gap:.5rem;">
                <span class="badge badge-light" id="availText_{{ $r->id }}">
                  {{ $available ? 'Ya' : 'Tidak' }}
                </span>

                {{-- hidden 0 biar tetap terkirim saat off --}}
                <input type="hidden" name="roles[{{ $r->id }}][is_available]" value="0">

                <div class="custom-control custom-switch mb-0">
                  <input type="checkbox"
                        class="custom-control-input role-available"
                        id="avail_{{ $r->id }}"
                        name="roles[{{ $r->id }}][is_available]"
                        value="1"
                        data-role-id="{{ $r->id }}"
                        {{ $available ? 'checked' : '' }}
                        {{ $checked ? '' : 'disabled' }}>
                  <label class="custom-control-label" for="avail_{{ $r->id }}"></label>
                </div>
              </div>
            </div>

          </div>
        @empty
          <div class="text-muted p-2">Belum ada role.</div>
        @endforelse
      </div>

      @error('roles') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>
  </div>
  <div class="col-md-8">
    {{-- DATA --}}
    <div class="row">
      <div class="col-md-4">
        <div class="form-group">
          <label>Kode <span class="text-danger">*</span></label>
          <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                 value="{{ old('code', $isEdit ? $item->code : '') }}"  readonly>
          @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-8">
        <div class="form-group">
          <label>Nama <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                 value="{{ old('name', $isEdit ? $item->name : '') }}" placeholder="Nama ustadz">
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
          <label>Gelar</label>
          <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                 value="{{ old('title', $isEdit ? $item->title : '') }}" placeholder="Lc., MA, dll">
          @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label>Gender</label>
          @php $g = old('gender', $isEdit ? $item->gender : ''); @endphp
          <select name="gender" class="form-control @error('gender') is-invalid @enderror">
            <option value="">-</option>
            <option value="Laki-laki" {{ $g=='Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ $g=='Perempuan' ? 'selected' : '' }}>Perempuan</option>
          </select>
          @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label>Umur</label>
          <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
                 value="{{ old('age', $isEdit ? $item->age : '') }}" min="0">
          @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
          <label>Tempat Lahir</label>
          <input type="text" name="birth_place" class="form-control @error('birth_place') is-invalid @enderror"
                 value="{{ old('birth_place', $isEdit ? $item->birth_place : '') }}">
          @error('birth_place') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      @php
  $birthDateValue = old(
    'birth_date',
    $isEdit && $item->birth_date
      ? \Carbon\Carbon::parse($item->birth_date)->format('Y-m-d')
      : ''
  );
@endphp

<div class="col-md-6">
  <div class="form-group">
    <label>Tanggal Lahir</label>
    <input
      type="date"
      name="birth_date"
      class="form-control @error('birth_date') is-invalid @enderror"
      value="{{ $birthDateValue }}"
    >
    @error('birth_date')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>

      <div class="col-md-6">
        <div class="form-group">
          <label>No. Kontak</label>
          <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror"
                 value="{{ old('contact_number', $isEdit ? $item->contact_number : '') }}">
          @error('contact_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email', $isEdit ? $item->email : '') }}">
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-12">
        <div class="form-group">
          <label>Alamat</label>
          <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                 value="{{ old('address', $isEdit ? $item->address : '') }}">
          @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label>Desa</label>
          <input type="text" name="village" class="form-control @error('village') is-invalid @enderror"
                 value="{{ old('village', $isEdit ? $item->village : '') }}">
          @error('village') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label>Kecamatan</label>
          <input type="text" name="district" class="form-control @error('district') is-invalid @enderror"
                 value="{{ old('district', $isEdit ? $item->district : '') }}">
          @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label>Kota</label>
          <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                 value="{{ old('city', $isEdit ? $item->city : '') }}">
          @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

     <div class="col-md-12">
  <div class="form-group">
    <label>Keahlian Utama</label>

    <div class="d-flex flex-wrap" style="gap: .5rem;">
      @forelse($expertises as $expertise)
        <div>
          <input
            type="checkbox"
            class="d-none expertise-check"
            id="expertise_{{ $expertise->id }}"
            name="expertises[]"
            value="{{ $expertise->id }}"
            {{ in_array($expertise->id, $selectedExpertises) ? 'checked' : '' }}
          >
          <label class="badge badge-light border px-3 py-2 mb-0"
                 for="expertise_{{ $expertise->id }}"
                 style="cursor:pointer;">
            {{ $expertise->name }}
          </label>
        </div>
      @empty
        <div class="text-muted">Belum ada data keahlian.</div>
      @endforelse
    </div>

    @error('expertises')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
  </div>
</div>

      <div class="col-md-4">
  <div class="form-group">
    <label>Tema Utama</label>
    <input type="text" name="main_theme" class="form-control @error('main_theme') is-invalid @enderror"
           value="{{ old('main_theme', $isEdit ? $item->main_theme : '') }}">
    @error('main_theme') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>

      <div class="col-md-4">
        <div class="form-group">
          <label>Bahasa</label>
          <input type="text" name="languages" class="form-control @error('languages') is-invalid @enderror"
                 value="{{ old('languages', $isEdit ? $item->languages : '') }}" placeholder="Indonesia, Arab, Inggris">
          @error('languages') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

     @php
  $statusValue = strtolower(trim(old('status', $isEdit ? $item->status : '')));
@endphp

<div class="col-md-4">
  <div class="form-group">
    <label>Status</label>
    <select name="status" class="form-control @error('status') is-invalid @enderror">
      <option value="">Pilih status</option>
      <option value="aktif" {{ $statusValue == 'aktif' ? 'selected' : '' }}>Aktif</option>
      <option value="nonaktif" {{ $statusValue == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
    </select>
    @error('status')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>

      <div class="col-md-12">
        <div class="form-group">
          <label>Referensi Masjid</label>
          <input type="text" name="mosque_reference" class="form-control @error('mosque_reference') is-invalid @enderror"
                 value="{{ old('mosque_reference', $isEdit ? $item->mosque_reference : '') }}">
          @error('mosque_reference') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="col-md-12">
        <div class="form-group">
          <label>Catatan Admin</label>
          <textarea name="admin_note" rows="3" class="form-control @error('admin_note') is-invalid @enderror"
                    placeholder="Catatan internal">{{ old('admin_note', $isEdit ? $item->admin_note : '') }}</textarea>
          @error('admin_note') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>
    
    <div class="col-md-12">
        <div class="form-group">
          <label>Related Video</label>
          <input
            type="text"
            name="related_videos"
            class="form-control @error('related_videos') is-invalid @enderror"
            value="{{ old('related_videos', $isEdit ? $item->related_videos : '') }}"
            placeholder="https://youtube.com/watch?v=..."
          >
          @error('related_videos')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
          <small class="text-muted">Masukkan 1 link video terkait.</small>
        </div>
      </div>

    </div>
  </div>
</div>

<style>
  .role-list{
    max-height: 360px;
    overflow: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: .5rem;
    background: #fff;
  }
  .role-item{
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: .6rem .75rem;
    margin-bottom: .5rem;
    background: #f8fafc;
  }
  .role-item.active{
    border-color: rgba(59,130,246,.55);
    background: #eff6ff;
  }
	
  .expertise-check:checked + label {
    background: #e8f1ff !important;
    border-color: #0d6efd !important;
    color: #0d6efd !important;
  }

</style>

@push('js')
<script>

(function () {

  // Role JS
  const roleGrid = document.getElementById('roleGrid');
  const countEl = document.getElementById('rolesSelectedCount');

  function setAvailText(roleId, checked){
    const el = document.getElementById(`availText_${roleId}`);
    if (el) el.textContent = checked ? 'Ya' : 'Tidak';
  }

  function updateCount(){
    if (!roleGrid || !countEl) return;
    countEl.textContent = roleGrid.querySelectorAll('.role-check:checked').length;
  }

  function syncRow(row){
    const check = row.querySelector('.role-check');
    const sw = row.querySelector('.role-available');
    if (!check || !sw) return;

    row.classList.toggle('active', check.checked);
    sw.disabled = !check.checked;

    if (!check.checked) {
      sw.checked = false; // kalau role di-uncheck, bersedia off
      setAvailText(sw.dataset.roleId, false);
    } else {
      setAvailText(sw.dataset.roleId, sw.checked);
    }
  }

  if (roleGrid){
    roleGrid.querySelectorAll('.role-item').forEach(row => {
      const check = row.querySelector('.role-check');
      const sw = row.querySelector('.role-available');

      if (check){
        check.addEventListener('change', () => {
          syncRow(row);
          updateCount();
        });
      }

      if (sw){
        setAvailText(sw.dataset.roleId, sw.checked);
        sw.addEventListener('change', () => setAvailText(sw.dataset.roleId, sw.checked));
      }

      // init
      syncRow(row);
    });

    updateCount();
  }
})();
</script>

@endpush