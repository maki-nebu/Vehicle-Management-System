<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;

    public function showLinkRequestForm()
    {
        return app(SecurityQuestionController::class)->showIdentifyForm();
    }

    public function sendResetLinkEmail(Request $request)
    {
        return app(SecurityQuestionController::class)->identify($request);
    }
}
