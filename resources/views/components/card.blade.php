<div class="col-md-4 mb-4">
    <div class="card h-100 shadow-sm">
        <img src="{{ $hero['image'] }}" class="card-img-top hero-img" alt="{{ $hero['name'] }}">
        <div class="card-body">
            <h5 class="card-title">{{ $hero['name'] }}</h5>
            <p class="card-text text-muted">{{ $hero['alias'] }}</p>
            <a href="{{ route('heroes.show', $hero['id']) }}" class="btn btn-primary">Dettagli</a>
        </div>
    </div>
</div>
