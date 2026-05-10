<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\Unicodemail;

Route::get('/', function () {
    return view('app');
});

Route::get('/send-email', 'App\Http\Controllers\unicodeController@sendEmail');
Route::post('/contact/send', 'App\Http\Controllers\unicodeController@sendContactEmail')->name('sendemail');

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
Route::get('/test-mail', function () {

    Mail::to('ahmed01210278141m@gmail.com')
        ->send(new Unicodemail());

    return 'Mail Sent';
});
