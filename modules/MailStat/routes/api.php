<?php

use Illuminate\Support\Facades\Route;
use Modules\MailStat\Http\Controllers\MailController;



Route::get('send', [MailController::class, 'send']);
Route::get('opened/{mailUUid}', [MailController::class, 'isOpened']);
