<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl uppercase tracking-tight text-black">
            {{ __('Profile Settings') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        <div class="p-6 sm:p-8 bg-white border-4 border-black shadow-brutal-lg rounded-none rotate-[-0.5deg]">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-white border-4 border-black shadow-brutal-lg rounded-none rotate-[0.5deg]">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-white border-4 border-black shadow-brutal-lg rounded-none rotate-[-0.5deg]">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
