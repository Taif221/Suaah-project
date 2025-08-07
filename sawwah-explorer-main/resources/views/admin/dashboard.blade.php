@extends('layouts.admin-layout')

@section('title', __('Admin Dashboard'))

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <x-admin.stat-card
        :count="$tripCount"
        label="{{ __('Total Trips') }}"
        color="blue"
        href="{{ route('trips.index') }}"
    />

    <x-admin.stat-card
        :count="$requestCount"
        label="{{ __('Trip Requests') }}"
        color="green"
        href="{{ route('requests.index') }}"
    />

    <x-admin.stat-card
        :count="$suggestionCount"
        label="{{ __('User Suggestions') }}"
        color="yellow"
    />

    <x-admin.stat-card
        :count="$userCount"
        label="{{ __('Registered Users') }}"
        color="indigo"
        {{-- href="{{ route('admin.users.index') }}" --}}
    />

    <x-admin.stat-card
        :count="$destinationCount"
        label="{{ __('Destinations') }}"
        color="red"
        {{-- href="{{ route('admin.destinations.index') }}" --}}
    />
</div>
@endsection
