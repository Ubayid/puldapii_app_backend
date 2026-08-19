<section>
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <h5 class="mb-1">
                <i class="fas fa-lock mr-1"></i>
                Update Password
            </h5>
            <small class="text-muted">
                Gunakan password yang kuat agar akun tetap aman.
            </small>
        </div>

        <span class="badge badge-light border px-3 py-2">
            Keamanan
        </span>
    </div>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Password Saat Ini</label>

                    <input
                        id="update_password_current_password"
                        name="current_password"
                        type="password"
                        class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                        autocomplete="current-password"
                        placeholder="Masukkan password saat ini"
                    >

                    @if($errors->updatePassword->has('current_password'))
                        <div class="invalid-feedback">
                            {{ $errors->updatePassword->first('current_password') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Password Baru</label>

                    <input
                        id="update_password_password"
                        name="password"
                        type="password"
                        class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                        autocomplete="new-password"
                        placeholder="Masukkan password baru"
                    >

                    @if($errors->updatePassword->has('password'))
                        <div class="invalid-feedback">
                            {{ $errors->updatePassword->first('password') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>

                    <input
                        id="update_password_password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                    >

                    @if($errors->updatePassword->has('password_confirmation'))
                        <div class="invalid-feedback">
                            {{ $errors->updatePassword->first('password_confirmation') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if (session('status') === 'password-updated')
            <div class="alert alert-success mb-3">
                <i class="fas fa-check-circle mr-1"></i>
                Password berhasil diperbarui.
            </div>
        @endif

        <div class="d-flex justify-content-end align-items-center mt-3">
            <button type="submit" class="btn text-white" style="background-color: rgb(24, 100, 80);">
                <i class="fas fa-save mr-1"></i>
                Simpan Password
            </button>
        </div>
    </form>
</section>