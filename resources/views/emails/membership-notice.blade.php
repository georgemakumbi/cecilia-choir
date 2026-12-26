<!doctype html>
<html lang="en"><body style="margin:0;background:#f7f4ec;color:#252a29;font-family:Arial,sans-serif;line-height:1.6">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 12px"><tr><td align="center"><table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;background:#fff;padding:32px;border-top:5px solid #123b32"><tr><td>
<h1 style="margin:0 0 20px;color:#123b32;font-family:Georgia,serif">{{ config('choir.name') }}</h1>
<p>Hello {{ $recipientName ?? 'Applicant' }},</p><p>{{ $messageText }}</p>
@if ($interviewDetails)<p><strong>Interview appointment:</strong> {{ $interviewDetails }}</p>@endif
<p><strong>Application reference:</strong> {{ $applicationNumber }}</p><p>Regards,<br>{{ config('choir.name') }} Membership Team</p>
</td></tr></table></td></tr></table></body></html>
