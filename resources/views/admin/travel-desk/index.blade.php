@extends('layouts.admin')

@section('title', 'Travel Desk')

@push('styles')
<link rel="stylesheet" href="{{ asset('travel-desk/style.css') }}">
@endpush

@section('content')
<div class="travel-desk" id="travel-desk"
     data-api="{{ route('admin.travel-desk.data') }}"
     data-fixed="{{ route('admin.travel-desk.fixed', ['id' => 'ID']) }}"
     data-token="{{ csrf_token() }}">
    <nav class="desk-nav" aria-label="Travel Desk">
        <button type="button" data-nav="packages">Packages</button>
        <button type="button" data-nav="quotes">Quotes</button>
        <button type="button" data-nav="pipeline">Pipeline</button>
        <button type="button" data-nav="destinations">Destinations</button>
        <button type="button" data-nav="templates">Templates</button>
    </nav>
    <div id="desk-content" class="desk-content" aria-live="polite">Loading Travel Desk…</div>
    <dialog id="desk-dialog" aria-labelledby="desk-dialog-title"><div id="desk-dialog-body"></div></dialog>
    <div id="desk-notice" role="status" hidden></div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('travel-desk/app.js') }}" defer></script>
@endpush
