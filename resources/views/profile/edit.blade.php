@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Profile</h1>
            <p class="text-gray-500 text-sm mt-1">Manage your account information.</p>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
