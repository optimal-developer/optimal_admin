<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\ISBNBookController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\Api\PackageController as ApiPackageController; // Add this line
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HkiRegistrationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\HkiPricingPackageController;
use App\Http\Controllers\PaymentController; // Added
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('/v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/validate-token', [AuthController::class, 'validateOrRefreshToken']);
    Route::get('/institutions', [InstitutionController::class, 'index']);
    Route::get('/major', [MajorController::class, 'index']);
    Route::get('/major/{id}', [MajorController::class, 'show']);

    //book title by major id
    Route::get('/book-title', [ISBNBookController::class, 'index']);
    Route::get('/book-title/{id}', [ISBNBookController::class, 'getBookByMajorId']);


    //topic by book title id
    Route::get('/book-topic', [TopicController::class, 'index']);
    Route::get('/book-topic/{id}', [TopicController::class, 'getTopicByBookId']);
    //book
    Route::get('/books', [BookController::class, 'data']);
    Route::get('/book/{id}', [BookController::class, 'show']);
    Route::get('/categories/book', [BookController::class, 'categories']);
    Route::get('/author/book', [BookController::class, 'authors']);

    //event
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/event/{id}', [EventController::class, 'show']);

    //Article
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/article/{id}', [ArticleController::class, 'show']);
    Route::post('/upload-file', [FileUploadController::class, 'upload']);
    Route::post('/manuscript-upload', [FileUploadController::class, 'manuscriptUpload']);
    Route::post('/payment-proof-upload', [FileUploadController::class, 'paymentProofUpload']);
    Route::post('/profile/upload-file', [FileUploadController::class, 'profileUpload']);

    // New API route for fetching a single package
    Route::get('/packages/{package}', [ApiPackageController::class, 'show']);
    Route::get('/programs', [ProgramController::class, 'index']);
});

Route::prefix('/v1')->middleware('auth:api')->group(function () {
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/me', [AuthController::class, 'me']);
    Route::get('/programs', [ProgramController::class, 'index']);
    Route::get('/program/package/{key}', [PackageController::class, 'getPackageByProgram']);
    Route::get('/majors', [MajorController::class, 'index']);

    Route::post('/order', [OrderController::class, 'register']);
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transaction/{code}', [TransactionController::class, 'getTransactionByCode']);
    Route::get('/payment-methods', [TransactionController::class, 'getPaymentMethods']);
    Route::post('/receipt-proof', [OrderController::class, 'getReceiptProof']);
    Route::get('/event/transaction/{id}/{slug}', [EventController::class, 'showEventTransactionByUserId']);
    Route::get('/events/member/{slug}', [EventController::class, 'showTransactionByUserId']);
    Route::post('/event/transaction', [EventController::class, 'store']);
    Route::post('/payments/hki', [PaymentController::class, 'store']); // Added
    Route::post('/hki-register', [HkiRegistrationController::class, 'store']);
    Route::get('/hki-pricing-packages', [HkiPricingPackageController::class, 'index']);
    Route::get('/hki-pricing-package/{id}', [HkiPricingPackageController::class, 'show']);
    Route::post('/hki-pricing-package/update', [HkiRegistrationController::class, 'updatePricingPackage']);
    Route::get('/hki-transaction/{code}', [PaymentController::class, 'getDetailTransaction']);
    Route::post('/hki-transaction', [PaymentController::class, 'updatePaymentTransaction']);
    Route::get('/hki-transactions', [HkiRegistrationController::class, 'getHkiTransactionByUser']);
    Route::get('/member/{id}', [MemberController::class, 'show']);
    Route::post('/member/{id}', [MemberController::class, 'update']);

    Route::get('/event/transaction', [HkiRegistrationController::class, 'getHkiTransactionByUser']);
    Route::get('/event/transaction/{code}', [HkiRegistrationController::class, 'getDetailTransaction']);
});
