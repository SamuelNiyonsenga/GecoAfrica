@extends('layouts.admin')
@section('title', 'Enquiry from '.$enquiry->name)
@section('content')
@php
    $subject = 'Re: your enquiry to GECO Africa'.($enquiry->service ? ' ('.$enquiry->service.')' : '');
    $phoneDigits = preg_replace('/[^0-9+]/', '', (string) $enquiry->phone);
    $whatsappDigits = ltrim($phoneDigits, '+');
@endphp
<header class="page-heading">
    <div>
        <p class="eyebrow"><a href="{{ route('admin.enquiries.index') }}">Enquiries</a></p>
        <h1>{{ $enquiry->name }}</h1>
        <p class="muted">Received {{ $enquiry->created_at?->format('d M Y \a\t H:i') }} ({{ $enquiry->created_at?->diffForHumans() }})@if($enquiry->service) · {{ $enquiry->service }}@endif</p>
    </div>
    <a class="button button-outline" href="{{ route('admin.enquiries.index') }}">← All enquiries</a>
</header>

<div class="enquiry-detail">
    <div class="enquiry-detail-main">
        <section class="panel">
            <div class="panel-heading"><div><h2>Message</h2></div><span class="status-pill enquiry-status enquiry-status-{{ $enquiry->status }}">{{ $statuses[$enquiry->status] ?? ucfirst($enquiry->status) }}</span></div>
            <div class="enquiry-message">{{ $enquiry->message }}</div>
        </section>

        <section class="panel">
            <h2>Follow-up</h2>
            <p class="muted">Only CMS users see this. Choose <strong>Spam</strong> for junk or advertising; it leaves the inbox but is kept under the Spam tab.</p>
            <form method="post" action="{{ route('admin.enquiries.update', $enquiry) }}" class="enquiry-followup">
                @csrf @method('PUT')
                <fieldset class="status-choice">
                    <legend>Status</legend>
                    @foreach ($statuses as $key => $label)
                        <label @class(['is-checked' => $enquiry->status === $key])><input type="radio" name="status" value="{{ $key }}" @checked($enquiry->status === $key)> {{ $label }}</label>
                    @endforeach
                </fieldset>
                <div class="field">
                    <label for="admin-note">Internal note</label>
                    <textarea id="admin-note" name="admin_note" rows="4" maxlength="5000" placeholder="e.g. Called on Monday, quotation sent.">{{ $enquiry->admin_note }}</textarea>
                    @error('admin_note')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-actions"><button class="button button-primary" type="submit">Save follow-up</button></div>
            </form>
            @if ($enquiry->contacted_at || $enquiry->closed_at)
                <p class="muted enquiry-dates">@if($enquiry->contacted_at)Marked contacted {{ $enquiry->contacted_at->format('d M Y') }}.@endif @if($enquiry->closed_at) Closed {{ $enquiry->closed_at->format('d M Y') }}.@endif</p>
            @endif
        </section>
    </div>

    <aside class="enquiry-detail-aside">
        <section class="panel">
            <h2>Sender</h2>
            <dl class="config-list enquiry-contact">
                <dt>Name</dt><dd>{{ $enquiry->name }}</dd>
                <dt>Email</dt><dd><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd>
                @if ($enquiry->phone)<dt>Phone</dt><dd><a href="tel:{{ $phoneDigits }}">{{ $enquiry->phone }}</a></dd>@endif
                @if ($enquiry->service)<dt>Service</dt><dd>{{ $enquiry->service }}</dd>@endif
            </dl>
            <div class="enquiry-reply-actions">
                <a class="button button-primary" href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode($subject) }}">Reply by email</a>
                @if ($phoneDigits)
                    <a class="button button-outline" href="tel:{{ $phoneDigits }}">Call</a>
                    <a class="button button-outline" href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                @endif
            </div>
            <p class="muted enquiry-reply-note">Reply by email opens your own mail app; nothing is sent from the CMS.</p>
        </section>

        <section class="panel">
            <h2>Email delivery</h2>
            @foreach (['notification' => 'Notification to GECO Africa', 'acknowledgement' => 'Automatic reply to sender'] as $which => $label)
                @php($sentAt = $enquiry->{$which.'_sent_at'})
                @php($error = $enquiry->{$which.'_error'})
                <div class="mail-row">
                    <small>{{ $label }}</small><br>
                    @if ($sentAt)<span class="mail-status mail-status-ok" title="{{ $sentAt->format('d M Y H:i') }}">Sent {{ $sentAt->format('d M H:i') }}</span>
                    @elseif ($error)<span class="mail-status mail-status-failed">Failed</span><p class="mail-error">{{ \Illuminate\Support\Str::limit($error, 240) }}</p>
                    @else<span class="mail-status mail-status-pending">Not sent</span>@endif
                    @if (!$sentAt)<form method="post" action="{{ route('admin.enquiries.resend', $enquiry) }}">@csrf<input type="hidden" name="email" value="{{ $which }}"><button class="button button-small button-quiet">{{ $error ? 'Try again' : 'Send now' }}</button></form>@endif
                </div>
            @endforeach
        </section>
    </aside>
</div>
@endsection
