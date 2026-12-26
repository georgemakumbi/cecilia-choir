<?php

namespace App\Services;

use App\Models\ContactMessage;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactNotificationService
{
    public function notifyChoir(ContactMessage $message): void
    {
        $address = config('choir.email');
        if (! is_string($address) || ! filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        try {
            Mail::raw(
                "A new contact message was received.\n\nFrom: {$message->full_name}\nEmail: {$message->email}\nPhone: ".($message->phone ?: 'Not provided')."\nSubject: {$message->subject}\n\n{$message->message}",
                function (Message $mail) use ($address, $message): void {
                    $mail->to($address)->subject('Website contact: '.$message->subject)->replyTo($message->email, $message->full_name);
                },
            );
        } catch (Throwable $exception) {
            Log::error('Contact notification email could not be sent.', [
                'message_id' => $message->id,
                'exception' => $exception->getMessage(),
            ]);
        }
    }
}
