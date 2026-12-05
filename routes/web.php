<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ForumDispatchController;
use App\Http\Controllers\Admin\RiderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumPostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JoinRequestController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Keanggotaan — pengajuan gabung chapter (publik, anti spam)
Route::get('/gabung', [JoinRequestController::class, 'create'])->name('join.create');
Route::post('/join-request', [JoinRequestController::class, 'store'])->middleware('throttle:join-form')->name('join.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Rider Pass (aktivasi wajib login dulu — Q4)
    Route::post('/rider-pass/activate', [MembershipController::class, 'activate'])->name('membership.activate');
    Route::post('/dashboard/membership/renew', [MembershipController::class, 'renew'])->name('membership.renew');
    Route::get('/dashboard/membership/edit', [MembershipController::class, 'edit'])->name('membership.edit');
    Route::post('/dashboard/membership/photo', [MembershipController::class, 'updatePhoto'])->name('membership.photo');
    Route::post('/dashboard/membership/signature', [MembershipController::class, 'updateSignature'])->name('membership.signature');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Forum — feed dibaca publik di landing, CRUD untuk member (owner/admin via policy)
    Route::post('/forum', [ForumPostController::class, 'store'])->middleware('throttle:forum-writes')->name('forum.store');
    Route::patch('/forum/{post}', [ForumPostController::class, 'update'])->middleware('throttle:forum-writes')->name('forum.update');
    Route::delete('/forum/{post}', [ForumPostController::class, 'destroy'])->middleware('throttle:forum-writes')->name('forum.destroy');
    Route::post('/forum/{post}/vote', [ForumPostController::class, 'vote'])->middleware('throttle:forum-votes')->name('forum.vote');
    Route::post('/forum/{post}/comments', [ForumCommentController::class, 'store'])->middleware('throttle:forum-writes')->name('forum.comments.store');
    Route::patch('/comments/{comment}', [ForumCommentController::class, 'update'])->middleware('throttle:forum-writes')->name('forum.comments.update');
    Route::delete('/comments/{comment}', [ForumCommentController::class, 'destroy'])->middleware('throttle:forum-writes')->name('forum.comments.destroy');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/join-requests/{joinRequest}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('/join-requests/{joinRequest}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');

    Route::get('/riders', [RiderController::class, 'index'])->name('riders.index');
    Route::post('/riders/{member}/account', [RiderController::class, 'storeAccount'])->name('riders.account');
    Route::patch('/riders/{member}', [RiderController::class, 'update'])->name('riders.update');

    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::patch('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::post('/events/{event}/toggle-publish', [EventController::class, 'togglePublish'])->name('events.toggle-publish');

    Route::get('/forum', [ForumDispatchController::class, 'index'])->name('forum.index');
    Route::post('/forum/announcements', [ForumDispatchController::class, 'storeAnnouncement'])->name('forum.announcement');
    Route::post('/forum/{post}/pin', [ForumDispatchController::class, 'pin'])->name('forum.pin');
    Route::post('/forum/{post}/flag', [ForumDispatchController::class, 'flag'])->name('forum.flag');
    Route::post('/forum/{post}/reply', [ForumDispatchController::class, 'officialReply'])->name('forum.reply');
    Route::delete('/forum/{post}', [ForumDispatchController::class, 'destroy'])->name('forum.destroy');
});

require __DIR__.'/auth.php';
