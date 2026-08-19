<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BookCategoryController;
use App\Http\Controllers\Api\BookPreviewImageController;
use App\Http\Controllers\Api\BookRecipientApplicationController;
use App\Http\Controllers\Api\BookTaawunController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\DakwahController;
use App\Http\Controllers\Api\DakwahTagsController;
use App\Http\Controllers\Api\DzikirPPController;
use App\Http\Controllers\Api\ExpertiseController;
use App\Http\Controllers\Api\FcmTokenController;
use App\Http\Controllers\Api\HaditsController;
use App\Http\Controllers\Api\InstitutionController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PosterTemplateController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\QuranProxyController;
use App\Http\Controllers\Api\UstadzController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::get('/expertises', [ExpertiseController::class, 'index']);
Route::get('/ustadz', [UstadzController::class, 'index']);
Route::get('/ustadz/{id}', [UstadzController::class, 'show']);
Route::get('/ustadz/code/{code}', [UstadzController::class, 'showByCode']);

Route::get('/dakwah', [DakwahController::class, 'index']);
Route::get('/dakwah/{id}', [DakwahController::class, 'show']);
Route::get('/tags', [DakwahTagsController::class, 'index']);
Route::get('/tags/{idOrSlug}/dakwah', [DakwahTagsController::class, 'dakwah']);

Route::get('/hadist/books', [HaditsController::class, 'books']);
Route::get('/hadist/{book}', [HaditsController::class, 'index']);
Route::get('/hadist/{book}/{id}', [HaditsController::class, 'show']);

Route::get('dzikir-pp', [DzikirPPController::class, 'index']);
Route::get('dzikir-pp/slug/{slug}', [DzikirPPController::class, 'showBySlug']);
Route::get('dzikir-pp/{id}', [DzikirPPController::class, 'show']);

Route::get('/quran/mushafs', [QuranProxyController::class, 'mushafs']);
Route::get('/quran/mushafs/{id}', [QuranProxyController::class, 'mushafDetail']);
Route::get('/quran/mushaf-page/{mushaf}/{page}', [QuranProxyController::class, 'mushafPage',]);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('poster-templates/', [PosterTemplateController::class, 'index']);
Route::get('poster-templates/{id}', [PosterTemplateController::class, 'show']);
Route::get('poster-categories', [PosterTemplateController::class, 'posterCategories']);

Route::get('book-categories', [BookCategoryController::class, 'index']);

Route::get('books', [BookController::class, 'index']);
Route::get('books/featured', [BookController::class, 'featured']);
Route::get('books/{book}', [BookController::class, 'show']);

Route::get('/institutions', [InstitutionController::class, 'index']);
Route::get('/institutions/stats', [InstitutionController::class, 'stats']);
Route::get('/institutions/{institution}', [InstitutionController::class, 'show']);

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{news}', [NewsController::class, 'show'])->whereNumber('news');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
	Route::post('/fcm-token', [FcmTokenController::class, 'store']);

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

	Route::get('/profile', [ProfileController::class, 'show']); 
    Route::match(['post', 'patch'], '/profile', [ProfileController::class, 'update']); // Bisa dipakai PATCH biasa atau POST multipart dari Flutter
    Route::delete('/profile', [ProfileController::class, 'destroy']);

 // USER
    Route::post('/consultations', [ConsultationController::class, 'store']);
    Route::get('/my-consultations', [ConsultationController::class, 'myConsultations']);
    Route::get('/my-consultations/{id}', [ConsultationController::class, 'showMyConsultation']);

    // USTADZ CONSULTATION
    Route::get('/ustadz-consultations', [ConsultationController::class, 'ustadzConsultations']);
    Route::get('/ustadz-consultations/{id}', [ConsultationController::class, 'showUstadzConsultation']);
    Route::post('/ustadz-consultations/{id}/answer', [ConsultationController::class, 'answer']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

	Route::post('/poster-templates', [PosterTemplateController::class, 'store']);
    Route::post('/poster-templates/{id}', [PosterTemplateController::class, 'update']);
    Route::delete('/poster-templates/{id}', [PosterTemplateController::class, 'destroy']);

	Route::post('/book-recipients', [BookRecipientApplicationController::class, 'store']);
	Route::get('/book-recipients/my', [BookRecipientApplicationController::class, 'myApplications']);
	Route::get('/book-recipients/{id}', [BookRecipientApplicationController::class, 'show']);

	Route::get('/book-taawuns', [BookTaawunController::class, 'index']);
    Route::get('/book-taawuns/books', [BookTaawunController::class, 'books']);
    Route::post('/book-taawuns', [BookTaawunController::class, 'store']);
	Route::get('/book-taawuns/bank-account', [BookTaawunController::class, 'bankAccount']);
    Route::get('/book-taawuns/{id}', [BookTaawunController::class, 'show']);

    // Untuk upload file dari Flutter/Web lebih aman pakai POST.
    Route::post('/book-taawuns/{id}/update', [BookTaawunController::class, 'update']);

    Route::post('/book-taawuns/{id}/approve', [BookTaawunController::class, 'approve']);
    Route::post('/book-taawuns/{id}/cancel', [BookTaawunController::class, 'cancel']);
    Route::delete('/book-taawuns/{id}', [BookTaawunController::class, 'destroy']);
    Route::post('/book-taawuns/reject', [BookTaawunController::class, 'reject']);
});