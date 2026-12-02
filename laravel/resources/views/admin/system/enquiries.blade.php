@extends('layouts.admin')
@section('title','Enquiries')
@section('content')
<header class="page-heading">
    <div>
        <p class="eyebrow">Website messages</p>
        <h1>Enquiries</h1>
        <p class="muted">Messages sent through the contact form. Every enquiry is saved here, even if an email fails. Open one to read it in full and record your follow-up.</p>
    </div>
    <a class="button button-outline" href="{{ route('admin.email.index') }}">Email delivery</a>
</header>

<section class="panel">
    <nav class="status-tabs" aria-label="Filter enquiries by status">
        <a href="{{ route('admin.enquiries.index', array_filter(['q' => $search])) }}" @class(['is-current' => $status === '']) @if($status === '') aria-current="page" @endif>All <span>{{ array_sum($counts) - ($counts['spam'] ?? 0) }}</span></a>
        @foreach ($statuses as $key => $label)
            <a href="{{ route('admin.enquiries.index', array_filter(['status' => $key, 'q' => $search])) }}" @class(['is-current' => $status === $key, 'is-alert' => $key === 'new' && ($counts['new'] ?? 0) > 0]) @if($status === $key) aria-current="page" @endif>{{ $label }} <span>{{ $counts[$key] ?? 0 }}</span></a>
        @endforeach
    </nav>

    <form method="get" class="filter-row">
        @if ($status !== '')<input type="hidden" name="status" value="{{ $status }}">@endif
        <label class="sr-only" for="enquiry-search">Search enquiries</label>
        <input id="enquiry-search" name="q" value="{{ $search }}" placeholder="Search name, email, phone or message">
        <button class="button button-outline" type="submit">Search</button>
        @if ($search !== '')<a class="button button-quiet" href="{{ route('admin.enquiries.index', array_filter(['status' => $status])) }}">Clear</a>@endif
    </form>

    <ul class="enquiry-list">
        @forelse ($enquiries as $enquiry)
            @php
                $failed = $enquiry->notification_error && !$enquiry->notification_sent_at || $enquiry->acknowledgement_error && !$enquiry->acknowledgement_sent_at;
            @endphp
            <li @class(['enquiry-item', 'is-new' => $enquiry->status === 'new'])>
                <a class="enquiry-link" href="{{ route('admin.enquiries.show', $enquiry) }}">
                    <span class="enquiry-sender">
                        <strong>{{ $enquiry->name }}</strong>
                        <small>{{ $enquiry->email }}@if($enquiry->phone) · {{ $enquiry->phone }}@endif</small>
                    </span>
                    <span class="enquiry-summary">
                        @if ($enquiry->service)<span class="enquiry-service">{{ $enquiry->service }}</span>@endif
                        <span class="enquiry-preview">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', (string) $enquiry->message), 170) }}</span>
                    </span>
                    <span class="enquiry-meta">
                        <time datetime="{{ $enquiry->created_at?->toIso8601String() }}" title="{{ $enquiry->created_at?->format('d M Y, H:i') }}">{{ $enquiry->created_at?->format('d M Y') }}<small>{{ $enquiry->created_at?->format('H:i') }}</small></time>
                        <span class="status-pill enquiry-status enquiry-status-{{ $enquiry->status }}">{{ $statuses[$enquiry->status] ?? ucfirst($enquiry->status) }}</span>
                        @if ($failed)<span class="mail-status mail-status-failed">Email failed</span>@endif
                    </span>
                </a>
            </li>
        @empty
            <li class="empty-row">{{ $search !== '' ? 'No enquiries match your search.' : ($status === 'spam' ? 'No spam.' : 'No enquiries yet.') }}</li>
        @endforelse
    </ul>
    <div class="pagination-wrap">{{ $enquiries->links('vendor.pagination.cms') }}</div>
</section>
@endsection
