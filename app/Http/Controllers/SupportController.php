<?php

namespace App\Http\Controllers;

use App\Models\SupportMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SupportController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'phone' => ['required', 'regex:/^[0-9+ ()\-]{8,20}$/'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $back = redirect()->to(route('home').'#support');

        SupportMessage::create($data);

        try {
            $supportEmail = config('support.email');

            if (! \is_string($supportEmail) || trim($supportEmail) === '') {
                throw new \RuntimeException('SUPPORT_EMAIL is not configured.');
            }

            $body = "Email: {$data['email']}\nPhone: {$data['phone']}\n\n".($data['message'] ?? '');

            Mail::mailer('smtp')->raw($body, function ($mail) use ($data, $supportEmail) {
                $mail->to($supportEmail)
                    ->replyTo($data['email'])
                    ->subject('Website support request');
            });
        } catch (\Throwable $e) {
            report($e);

            return $back->with('status', 'Your message has been saved, but email delivery failed.');
        }

        return $back->with('status', 'Your message has been received.');
    }
}
