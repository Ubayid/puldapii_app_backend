<section>
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <h5 class="mb-1">
                <i class="fas fa-user-circle mr-1"></i>
                Informasi Profile
            </h5>
            <small class="text-muted">
                Perbarui informasi akun dan alamat email Anda.
            </small>
        </div>

        <span class="badge badge-light border px-3 py-2">
            Akun
        </span>
    </div>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Foto Profile</label>

                    <x-image-upload-widget
                        name="profile_photo"
                        :current="$user->profile_photo ? asset('storage/' . $user->profile_photo) : ''"
                        removeName="remove_profile_photo"
                        aspect="1/1"
                        maxWidth="260px"
                        hint="JPG/PNG/WebP, maksimal 2MB"
                    />

                    @error('profile_photo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-8">
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input 
                        id="name" 
                        name="name" 
                        type="text" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $user->name) }}" 
                        required
                    >

                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        id="email" 
                        name="email" 
                        type="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email', $user->email) }}" 
                        required
                    >

                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor HP</label>
                    <input 
                        id="phone" 
                        name="phone" 
                        type="text" 
                        class="form-control @error('phone') is-invalid @enderror" 
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="Contoh: 081234567890"
                    >

                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save mr-1"></i>
            Simpan
        </button>
    </form>
</section>