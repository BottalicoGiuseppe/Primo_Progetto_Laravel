<x-layout>
    <div class="container text-center py-5">
        <h1 class="mb-4">Benvenuto nel DC Universe</h1>
        
        <div class="d-grid gap-3 col-6 mx-auto">
            <a href="{{ route('heroes.index') }}" class="btn btn-primary btn-lg">
                Scopri gli Eroi e Anti-Eroi
            </a>
            <a href="{{ route('hero.form') }}" class="btn btn-success btn-lg">
                Diventa un Hero
            </a>
        </div>
    </div>
</x-layout>

