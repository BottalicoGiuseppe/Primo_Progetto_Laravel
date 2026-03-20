<x-layout :title="$hero['name']">
    <div class="text-center">
        <img src="{{ $hero['image'] }}" alt="{{ $hero['name'] }}" class="img-fluid mb-4" style="max-width: 300px;">
        <h1>{{ $hero['name'] }}</h1>
        <h5 class="text-muted">{{ $hero['alias'] }}</h5>
        <p class="mt-3">{{ $hero['description'] }}</p>

        <a href="{{ route('heroes.index') }}" class="btn btn-secondary mt-3">← Torna agli Eroi</a>
    </div>
</x-layout>
