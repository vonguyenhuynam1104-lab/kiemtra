<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Log;

class MailTestController extends Controller
{
    public function index()
    {
        $config = [
            'MAIL_MAILER' => config('mail.default'),
            'MAIL_HOST' => config('mail.mailers.smtp.host'),
            'MAIL_PORT' => config('mail.mailers.smtp.port'),
            'MAIL_USERNAME' => config('mail.mailers.smtp.username'),
            'MAIL_FROM_ADDRESS' => config('mail.from.address'),
            'MAIL_FROM_NAME' => config('mail.from.name'),
        ];

        return view('mail_test', compact('config'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        $details = [
            'title' => $request->subject ?: 'Test Mail from Laravel',
            'body' => $request->message ?: 'This is a test message to verify that your mail configuration is working correctly.'
        ];

        try {
            Mail::to($request->email)->send(new TestMail($details));
            
            $status = 'success';
            $message = 'Email sent successfully!';
            
            if (config('mail.default') === 'log') {
                $message .= ' (Sent to log file as per your configuration)';
            }
        } catch (\Exception $e) {
            Log::error('Mail Test Error: ' . $e->getMessage());
            $status = 'error';
            $message = 'Failed to send email: ' . $e->getMessage();
        }

        return back()->with($status, $message);
    }
}
