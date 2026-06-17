<?php

use App\Http\Controllers\UserController;
use App\Jobs\QueuetestJob;
use App\Mail\QueueMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('users', UserController::class);

Route::get('/send-mail', function () {
    $name = 'Mr. Queue';
    $messageText = 'This is a test email sent from a queued job.';

    QueuetestJob::dispatch($name, $messageText)->delay(now()->addSeconds(10));

    // dispatch(function( ) use ($name, $messageText) {
    //     Mail::to('john@example.com')->send(new QueueMail($name, $messageText));
    // })->delay(now()->addSeconds(5));

    return 'Email has been queued for sending!';
});
