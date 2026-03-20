<x-layout title="Eroi DC">
    <h1 class="mb-4 text-center">Eroi e Anti-Eroi del DC Universe</h1>

    <div class="row">
        @foreach ($hero as $hero)
            <x-card :hero="$hero" />
        @endforeach
    </div>
</x-layout>
