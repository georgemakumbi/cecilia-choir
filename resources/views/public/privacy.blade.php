@extends('layouts.public')

@section('title', 'Privacy notice')
@section('description', 'How St. Cecilia Choir uses information submitted with a membership application.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Privacy notice', 'summary' => 'How information shared with St. Cecilia Choir is used during membership recruitment.'])
    <section class="page-content"><div class="container"><article class="about-panel mx-auto" style="max-width: 850px">
        <h2 class="section-title mb-3">Membership applications</h2>
        <p>When you apply to join, St. Cecilia Choir collects the details you enter in the application form, including your contact information, preferred voice section, and any experience or skills you choose to share.</p>
        <p>The membership team uses this information to review your application, arrange an interview where appropriate, and contact you about the application. If your application is approved, the choir creates a member record from the application details needed for membership administration.</p>
        <p>Application information is available to authorized choir administrators involved in membership review and administration. The application and interview history are retained as part of the recruitment record.</p>
        <p class="mb-0">For questions about information you have submitted, contact the choir through the <a href="{{ route('contact.create') }}">contact form</a>.</p>
    </article></div></section>
@endsection
