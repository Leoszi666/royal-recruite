<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ForumDispatchController;
use App\Http\Controllers\Admin\RiderController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumPostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JoinRequestController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Membership — join chapter request. The form sits behind the Rider Pass card. The route is public and rate limited.
Route::post('/join-request', [JoinRequestController::class, 'store'])->middleware('throttle:join-form')->name('join.store');

Route::middleware(['auth', 'verified'])->group(function () {
    // Rider Pass — activation needs a signed in account.
    Route::post('/rider-pass/activate', [MembershipController::class, 'activate'])->name('membership.activate');
    Route::post('/dashboard/membership/renewal', [MembershipController::class, 'requestRenewal'])->name('membership.renewal-proof');
    Route::post('/dashboard/membership/signature', [MembershipController::class, 'updateSignature'])->name('membership.signature');
    Route::post('/dashboard/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Forum — everyone reads the feed on the landing page. Owner or admin policy permits the changes.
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
    Route::post('/renewals/{renewal}/approve', [ApprovalController::class, 'approveRenewal'])->name('renewals.approve');
    Route::post('/renewals/{renewal}/reject', [ApprovalController::class, 'rejectRenewal'])->name('renewals.reject');
    Route::post('/registration-payments/{payment}/approve', [ApprovalController::class, 'approveRegistration'])->name('registrations.approve');
    Route::post('/registration-payments/{payment}/reject', [ApprovalController::class, 'rejectRegistration'])->name('registrations.reject');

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
