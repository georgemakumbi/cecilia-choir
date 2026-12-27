<?php

namespace App\Services;

use App\Mail\AdministratorApplicationMail;
use App\Mail\MembershipNoticeMail;
use App\Models\MembershipApplication;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MembershipNotificationService
{
    public function applicationReceived(MembershipApplication $application): void
    {
        $this->notifyAdministrators($application);
        $this->notifyApplicant($application, 'We received your choir membership application',
            'Thank you for applying to join St. Cecilia Choir. The membership team will review your application and contact you with updates.');
    }

    public function applicationReviewed(MembershipApplication $application): void
    {
        $status = str_replace('_', ' ', $application->status);
        $this->notifyApplicant($application, 'An update on your choir membership application',
            'Your application is now marked as '.$status.'. The membership team will contact you with the next steps.');
    }

    public function interviewScheduled(MembershipApplication $application, string $scheduledAt, ?string $venue, bool $rescheduled = false): void
    {
        $details = date('j F Y, g:i a', strtotime($scheduledAt)).($venue ? ' at '.$venue : '');
        $message = $rescheduled
            ? 'Your interview appointment has been rescheduled. Please use the updated details below.'
            : 'An interview has been scheduled for your membership application. Please contact the choir if you need to discuss this appointment.';
        $this->notifyApplicant($application, $rescheduled ? 'Your St. Cecilia Choir interview has changed' : 'Your St. Cecilia Choir interview', $message, $details);
    }

    public function interviewCancelled(MembershipApplication $application, string $scheduledAt, ?string $reason = null): void
    {
        $details = date('j F Y, g:i a', strtotime($scheduledAt)).' (Cancelled)';
        $message = 'Your scheduled interview appointment has been cancelled.'
            .(filled($reason) ? ' Reason: '.trim((string) $reason) : '')
            .' The membership team will contact you with next steps.';
        $this->notifyApplicant($application, 'Your St. Cecilia Choir interview was cancelled', $message, $details);
    }

    public function applicationDecided(MembershipApplication $application): void
    {
        $memberNumber = $application->member?->member_number;
        $message = $application->status === 'approved'
            ? 'Your application has been approved. Welcome to St. Cecilia Choir.'
                .($memberNumber ? ' Your member number is '.$memberNumber.'.' : '')
                .' The choir leadership will contact you with onboarding details.'
            : 'Your application has not been approved at this time. The choir leadership can answer questions about the process.';
        $this->notifyApplicant($application, 'A decision on your choir membership application', $message);
    }

    private function notifyApplicant(
        MembershipApplication $application,
        string $subject,
        string $message,
        ?string $interviewDetails = null,
    ): void {
        $this->deliver($application->email, new MembershipNoticeMail(
            $subject,
            $message,
            $application->application_number,
            $interviewDetails,
            $application->full_name,
        ));
    }

    private function notifyAdministrators(MembershipApplication $application): void
    {
        $addresses = User::query()->where('is_active', true)
            ->permission('applications.view')->pluck('email')->all();
        $fallback = config('choir.email');
        if ($addresses === [] && is_string($fallback) && filter_var($fallback, FILTER_VALIDATE_EMAIL)) {
            $addresses[] = $fallback;
        }
        foreach (array_unique($addresses) as $address) {
            $this->deliver($address, new AdministratorApplicationMail($application));
        }
    }

    private function deliver(string $address, MembershipNoticeMail|AdministratorApplicationMail $mail): void
    {
        if (! filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        try {
            Mail::to($address)->send($mail);
        } catch (Throwable $exception) {
            Log::error('Membership notification email could not be sent.', [
                'recipient' => $address,
                'exception' => $exception->getMessage(),
            ]);
        }
    }
}
