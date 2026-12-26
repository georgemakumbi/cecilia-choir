<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Services\AuditLogger;
use App\Services\ContactNotificationService;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function store(
        StoreContactMessageRequest $request,
        AuditLogger $audit,
        ContactNotificationService $notifications,
    ): RedirectResponse {
        $message = ContactMessage::query()->create($request->validated());
        $audit->record('contact_message.received', null, $message, [], ['subject' => $message->subject]);
        $notifications->notifyChoir($message);

        return redirect()->route('contact.create')->with('status', 'Thank you. Your message has been received.');
    }
}
