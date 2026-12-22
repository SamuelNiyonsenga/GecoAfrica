<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title', 'CMS') · GECO Africa</title><link rel="icon" href="{{ asset('images/geco-mark.svg') }}" type="image/svg+xml"><link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}"></head>
<body class="admin-body"><div class="admin-shell">
<header class="admin-mobile-top"><a href="{{ route('admin.dashboard') }}" aria-label="GECO Africa CMS home"><img src="{{ asset('images/geco-logo.png') }}" alt="GECO Africa"></a><button type="button" class="button button-outline" data-admin-menu-open aria-controls="admin-sidebar" aria-expanded="false">Menu</button></header>
<div class="admin-sidebar-backdrop" data-admin-menu-backdrop hidden></div>
<aside class="admin-sidebar" id="admin-sidebar" aria-label="CMS sidebar"><a class="admin-brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/geco-logo.png') }}" alt="GECO Africa"><span class="admin-brand-copy"><strong>GECO Africa</strong><small>Content management</small></span></a>
@php
    $websiteNavActive = request()->routeIs('admin.pages.*', 'admin.media.*');
    $contentNavActive = request()->routeIs('admin.content.*');
    $toolsNavActive = request()->routeIs('admin.seo.*', 'admin.redirects.*', 'admin.email.*');
    $adminNavActive = request()->routeIs('admin.settings.*', 'admin.users.*', 'admin.activity.*', 'admin.trash.*');
@endphp
<nav class="admin-nav" aria-label="CMS navigation">
<p class="admin-nav-label">Workspace</p>
<a href="{{ route('admin.dashboard') }}" @class(['is-current' => request()->routeIs('admin.dashboard')]) @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Overview</a>
<a href="{{ route('admin.enquiries.index') }}" @class(['is-current' => request()->routeIs('admin.enquiries.*')]) @if(request()->routeIs('admin.enquiries.*')) aria-current="page" @endif>Enquiries @if(($adminNewEnquiries ?? 0) > 0)<span class="nav-badge" aria-label="{{ $adminNewEnquiries }} new enquiries">{{ $adminNewEnquiries }}</span>@endif</a>

<p class="admin-nav-label">Manage</p>
<details class="admin-nav-group" data-nav-group data-nav-key="website" data-nav-active="{{ $websiteNavActive ? 'true' : 'false' }}" @if($websiteNavActive) open @endif>
    <summary>Website</summary>
    <div>
        <a href="{{ route('admin.pages.index') }}" @class(['is-current' => request()->routeIs('admin.pages.*')]) @if(request()->routeIs('admin.pages.*')) aria-current="page" @endif>Pages</a>
        <a href="{{ route('admin.media.index') }}" @class(['is-current' => request()->routeIs('admin.media.*')]) @if(request()->routeIs('admin.media.*')) aria-current="page" @endif>Media library</a>
    </div>
</details>
<details class="admin-nav-group" data-nav-group data-nav-key="content" data-nav-active="{{ $contentNavActive ? 'true' : 'false' }}" @if($contentNavActive) open @endif>
    <summary>Content</summary>
    <div>
        @foreach(['team' => 'Team', 'services' => 'Services', 'featured-projects' => 'Featured projects', 'projects' => 'Project references', 'project-groups' => 'Project groups', 'blog' => 'Blog posts', 'blog-categories' => 'Blog categories', 'gallery' => 'Gallery', 'gallery-categories' => 'Gallery categories', 'partners' => 'Partners', 'activities' => 'Activities'] as $section => $label)
            <a href="{{ route('admin.content.index', $section) }}" @class(['is-current' => request()->route('section') === $section]) @if(request()->route('section') === $section) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </div>
</details>

<p class="admin-nav-label">Tools</p>
<details class="admin-nav-group" data-nav-group data-nav-key="tools" data-nav-active="{{ $toolsNavActive ? 'true' : 'false' }}" @if($toolsNavActive) open @endif>
    <summary>Site tools</summary>
    <div>
        <a href="{{ route('admin.seo.index') }}" @class(['is-current' => request()->routeIs('admin.seo.*')]) @if(request()->routeIs('admin.seo.*')) aria-current="page" @endif>SEO health</a>
        <a href="{{ route('admin.redirects.index') }}" @class(['is-current' => request()->routeIs('admin.redirects.*')]) @if(request()->routeIs('admin.redirects.*')) aria-current="page" @endif>Redirects</a>
        <a href="{{ route('admin.email.index') }}" @class(['is-current' => request()->routeIs('admin.email.*')]) @if(request()->routeIs('admin.email.*')) aria-current="page" @endif>Email delivery</a>
    </div>
</details>

<p class="admin-nav-label">Administration</p>
<details class="admin-nav-group" data-nav-group data-nav-key="administration" data-nav-active="{{ $adminNavActive ? 'true' : 'false' }}" @if($adminNavActive) open @endif>
    <summary>Settings &amp; activity</summary>
    <div>
        <a href="{{ route('admin.settings.edit') }}" @class(['is-current' => request()->routeIs('admin.settings.*')]) @if(request()->routeIs('admin.settings.*')) aria-current="page" @endif>Site settings</a>
        <a href="{{ route('admin.users.index') }}" @class(['is-current' => request()->routeIs('admin.users.*')]) @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>Users</a>
        <a href="{{ route('admin.activity.index') }}" @class(['is-current' => request()->routeIs('admin.activity.*')]) @if(request()->routeIs('admin.activity.*')) aria-current="page" @endif>Activity log</a>
        <a href="{{ route('admin.trash.index') }}" @class(['is-current' => request()->routeIs('admin.trash.*')]) @if(request()->routeIs('admin.trash.*')) aria-current="page" @endif>Trash</a>
    </div>
</details>
</nav>
<form method="post" action="{{ route('admin.logout') }}" class="admin-logout">@csrf<span>{{ auth()->user()->name }}</span><button type="submit" class="button button-quiet">Sign out</button></form>
</aside>
<main class="admin-main" id="main-content"><div class="admin-topbar"><span>@yield('title', 'CMS')</span><a href="{{ route('home') }}" target="_blank" rel="noopener">View website ↗</a></div>
@if (session('success'))<div class="notice notice-success" role="status" data-auto-dismiss>{{ session('success') }}</div>@endif
@if ($errors->any())<div class="notice notice-error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main></div><script src="{{ asset('js/admin-structured.js') }}?v={{ filemtime(public_path('js/admin-structured.js')) }}" defer></script><script src="{{ asset('js/admin-editor.js') }}?v={{ filemtime(public_path('js/admin-editor.js')) }}" defer></script></body></html>
