<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Profil</h1>
    </x-slot>

    <div class="space-y-6">
        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </section>
    </div>
</x-app-layout>
