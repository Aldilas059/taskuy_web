<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight" style="color: #018592;">
            {{ __('Pengaturan Profil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700 relative overflow-hidden transition-colors duration-300">
                <div class="absolute left-0 top-0 bottom-0 w-1" style="background-color: #018592;"></div>
                <div class="max-w-xl ml-2">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700 relative overflow-hidden transition-colors duration-300">
                <div class="absolute left-0 top-0 bottom-0 w-1" style="background-color: #eab308;"></div>
                <div class="max-w-xl ml-2">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700 relative overflow-hidden transition-colors duration-300">
                <div class="absolute left-0 top-0 bottom-0 w-1" style="background-color: #ef4444;"></div>
                <div class="max-w-xl ml-2">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>