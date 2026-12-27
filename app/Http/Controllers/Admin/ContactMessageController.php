<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('contact_messages.manage');

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $messages = ContactMessage::query()
            ->when($status === 'unread', fn (Builder $query): Builder => $query->whereNull('read_at'))
            ->when($status === 'read', fn (Builder $query): Builder => $query->whereNotNull('read_at'))
            ->when($search !== '', fn (Builder $query): Builder => $query->where(function (Builder $builder) use ($search): void {
                $builder->where('full_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('subject', 'like', '%'.$search.'%');
            }))
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.contact-messages.index', [
            'messages' => $messages,
            'search' => $search,
            'selectedStatus' => in_array($status, ['unread', 'read'], true) ? $status : '',
            'unreadCount' => ContactMessage::query()->whereNull('read_at')->count(),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        Gate::authorize('contact_messages.manage');

        return view('admin.contact-messages.show', [
            'contactMessage' => $contactMessage,
        ]);
    }

    public function toggleRead(Request $request, ContactMessage $contactMessage, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('contact_messages.manage');

        $markAsRead = $contactMessage->read_at === null;
        $contactMessage->update([
            'read_at' => $markAsRead ? now() : null,
        ]);

        $audit->record(
            $markAsRead ? 'contact_message.marked_read' : 'contact_message.marked_unread',
            $request->user(),
            $contactMessage,
            ['read' => ! $markAsRead],
            ['read' => $markAsRead],
        );

        return back()->with('status', $markAsRead ? 'Message marked as read.' : 'Message marked as unread.');
    }

    public function destroy(Request $request, ContactMessage $contactMessage, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('contact_messages.manage');

        $audit->record('contact_message.deleted', $request->user(), $contactMessage, [
            'subject' => $contactMessage->subject,
        ]);
        $contactMessage->delete();

        return redirect()->route('admin.contact-messages.index')->with('status', 'Contact message deleted.');
    }
}
