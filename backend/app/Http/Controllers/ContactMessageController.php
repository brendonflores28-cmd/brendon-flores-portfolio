<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactMessageController extends Controller
{
    public function store(ContactRequest $request): JsonResponse
    {
        $data = $request->safe()->only(['name', 'email', 'subject', 'message']);
        $msg = ContactMessage::create($data + ['ip' => $request->ip()]);

        // Optional email copy to the owner. Never fail the request if mail is not configured.
        if (config('mail.default') !== 'log' && config('portfolio.profile.email')) {
            try {
                Mail::raw(
                    "From: {$msg->name} <{$msg->email}>\n\n{$msg->message}",
                    fn ($m) => $m->to(config('portfolio.profile.email'))
                        ->replyTo($msg->email, $msg->name)
                        ->subject('[Portfolio] '.$msg->subject)
                );
            } catch (\Throwable $e) {
                Log::warning('Contact mail failed: '.$e->getMessage());
            }
        }

        return response()->json(['ok' => true, 'id' => $msg->id], 201);
    }
}
