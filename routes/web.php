<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppSettingController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\BookPreviewImageController;
use App\Http\Controllers\BookRecipientApplicationController;
use App\Http\Controllers\BookTaawunController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DakwahController;
use App\Http\Controllers\GeocodeController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PosterTemplateController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UstadzController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserManagementController;


// Route untuk file
Route::get('/files/{path}', function ($path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    $fullPath = Storage::disk('public')->path($path);

    return response()->file($fullPath, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => '*',
    ]);
})->where('path', '.*');

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login'); // Mengarahkan ke halaman login
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store']);

Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');

Route::view('/child-safety-standard', 'child-safety-standard')
    ->name('child-safety-standard');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/edit', [ProfileController::class, 'destroy'])->name('profile.destroy');

	Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
 	Route::put('/password', function (Request $request) {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    })->name('password.update');


    Route::prefix('admin')
        ->name('admin.')
    	->middleware('admin')
        ->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        	Route::get('/settings/admin-phone', [AppSettingController::class, 'editAdminPhone'])->name('settings.admin-phone.edit');
			Route::put('/settings/admin-phone', [AppSettingController::class, 'updateAdminPhone'])->name('settings.admin-phone.update');
            Route::get('/geocode', [GeocodeController::class, 'geocode'])->name('geocode');
            Route::get('/reverse-geocode', [GeocodeController::class, 'reverse'])->name('reverse_geocode');
        	Route::resource('/users', UserManagementController::class)->except(['show']);
        
            Route::resource('products', ProductController::class);
            
            Route::resource('dakwah', DakwahController::class)->parameters(['dakwah' => 'id']);
        
            Route::resource('ustadz', UstadzController::class);
        
        	Route::resource('consultations', ConsultationController::class);
			Route::post('/consultations/{consultation}/answer', [ConsultationController::class, 'answer'])->name('consultations.answer');
        
        	Route::resource('poster-templates', PosterTemplateController::class);

			// CATEGORY BUKU DARI WORDPRESS
			Route::get('/book-categories', [BookCategoryController::class, 'index'])->name('book-categories.index');
			Route::post('/book-categories/sync', [BookCategoryController::class, 'sync'])->name('book-categories.sync');

			// BUKU
			Route::resource('books', BookController::class);

			// PREVIEW IMAGE BUKU
			Route::get('/books/{book}/preview-images/create', [BookPreviewImageController::class, 'create'])->name('book-preview-images.create');
			Route::post('/books/{book}/preview-images', [BookPreviewImageController::class, 'store'])->name('book-preview-images.store');
			Route::get('/book-preview-images/{bookPreviewImage}/edit', [BookPreviewImageController::class, 'edit'])->name('book-preview-images.edit');
			Route::put('/book-preview-images/{bookPreviewImage}', [BookPreviewImageController::class, 'update'])->name('book-preview-images.update');
			Route::delete('/book-preview-images/{bookPreviewImage}', [BookPreviewImageController::class, 'destroy'])->name('book-preview-images.destroy');
        
        	Route::resource('book-recipient-applications',BookRecipientApplicationController::class);
        	Route::patch('book-recipient-applications/{bookRecipientApplication}/status',[BookRecipientApplicationController::class, 'updateStatus'])->name('book-recipient-applications.update-status');
        
        	// TAAWUN BUKU
			Route::get('/book-taawuns', [BookTaawunController::class, 'index'])->name('book-taawuns.index');
			Route::get('/book-taawuns/create', [BookTaawunController::class, 'create'])->name('book-taawuns.create');
			Route::post('/book-taawuns', [BookTaawunController::class, 'store'])->name('book-taawuns.store');
			Route::get('/book-taawuns/{id}/edit', [BookTaawunController::class, 'edit'])->name('book-taawuns.edit');
			Route::put('/book-taawuns/{id}', [BookTaawunController::class, 'update'])->name('book-taawuns.update');
			Route::get('/book-taawuns/{id}', [BookTaawunController::class, 'show'])->name('book-taawuns.show');
			Route::post('/book-taawuns/{id}/approve', [BookTaawunController::class, 'approve'])->name('book-taawuns.approve');
			Route::post('/book-taawuns/{id}/reject', [BookTaawunController::class, 'reject'])->name('book-taawuns.reject');
			Route::post('/book-taawuns/{id}/cancel', [BookTaawunController::class, 'cancel'])->name('book-taawuns.cancel');
			Route::delete('/book-taawuns/{id}', [BookTaawunController::class, 'destroy'])->name('book-taawuns.destroy');
        	Route::post('/book-taawuns/bank-account',[BookTaawunController::class, 'storeBankAccount'])->name('book-taawuns.bank-account.store');
        
			// Bagian Lembaga 
        	Route::resource('institutions', InstitutionController::class);
       	 	Route::post('institutions/{institution}/programs', [InstitutionController::class, 'storeProgram'])->name('institutions.programs.store');
        	Route::put('institution-programs/{program}', [InstitutionController::class, 'updateProgram'])->name('institution-programs.update');
        	Route::delete('institution-programs/{program}', [InstitutionController::class, 'destroyProgram'])->name('institution-programs.destroy');
        	Route::post('institutions/{institution}/galleries', [InstitutionController::class, 'storeGallery'])->name('institutions.galleries.store');
        	Route::put('institution-galleries/{gallery}', [InstitutionController::class, 'updateGallery'])->name('institution-galleries.update');
        	Route::delete('institution-galleries/{gallery}', [InstitutionController::class, 'destroyGallery'])->name('institution-galleries.destroy');
        
        	Route::resource('news', NewsController::class);
        });
});