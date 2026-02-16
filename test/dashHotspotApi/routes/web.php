<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// لوحة التحكم الرئيسية
Route::get('/', [CardController::class, 'dashboard'])->name('dashboard');

// رفع القالب
Route::post('/upload-template', [CardController::class, 'uploadTemplate'])->name('upload.template');

// رفع ملف CSV/PDF
Route::post('/upload-csv', [CardController::class, 'uploadCSV'])->name('upload.csv');

// توليد البطاقات
Route::post('/generate-cards', [CardController::class, 'generateCards'])->name('generate.cards');

// حفظ التصميم
Route::post('/save-template', [CardController::class, 'saveTemplate'])->name('save.template');

// صفحة الطباعة
Route::get('/print', [CardController::class, 'print'])->name('print');

// صفحة Hotspot Login (اختياري - يمكن أن تكون منفصلة)
Route::view('/hotspot-login', 'hotspot-login');
