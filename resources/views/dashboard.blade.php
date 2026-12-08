<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
    </x-slot>

    <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
        <p class="text-sm text-slate-700">{{ __("You're logged in!") }}</p>
    </section>
</x-app-layout>
