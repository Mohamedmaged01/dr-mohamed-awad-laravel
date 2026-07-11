<x-layouts.app>
    <main class="min-h-screen">
        <x-layout.header />
        @include('home._hero')
        @include('home._services')
        @include('home._about')
        @include('home._testimonials')
        @include('home._booking')
        @include('home._faq')
        <x-layout.footer />
        <x-whatsapp-button />
    </main>
</x-layouts.app>
