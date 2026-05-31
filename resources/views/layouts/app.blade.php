<x-app-layout>
    <x-slot name="header">
        @isset($header)
            {{ $header }}
        @else
            <div class="d-flex align-items-center justify-content-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">{{ __('Dashboard') }}</h2>
            </div>
        @endisset
    </x-slot>

    {{ $slot }}

    @include('layouts.partials.toasts')

    {{-- Toast auto-init (requires Bootstrap JS on the page) --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toasts = document.querySelectorAll('[data-toast]');
            toasts.forEach((el) => {
                if (!window.bootstrap || !bootstrap.Toast) return;
                const t = bootstrap.Toast.getOrCreateInstance(el, { delay: 2500 });
                t.show();
            });
        });
    </script>
</x-app-layout>

