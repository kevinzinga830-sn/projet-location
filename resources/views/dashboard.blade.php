@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark">LEVY-SERVICES</h2>
            <small class="text-muted">location & vente véhicule</small>
        </div>
        <a href="{{ route('locations.create') }}" class="btn btn-primary shadow-sm px-4">
            + Nouvelle Location
        </a>
    </div>

    <div class="row mb-5 g-4 text-center">
        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 h-100">
                <p class="text-muted mb-1">Clients</p>
                <h2 class="display-6 fw-bold">{{ $clients }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 h-100">
                <p class="text-muted mb-1">Locations</p>
                <h2 class="display-6 fw-bold">{{ $locations }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 h-100">
                <p class="text-muted mb-1">Ventes</p>
                <h2 class="display-6 fw-bold">{{ $ventes }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 bg-success text-white h-100">
                <p class="opacity-75 mb-1">Revenu Total</p>
                <h2 class="display-6 fw-bold text-white">{{ number_format($revenu, 0, ',', ' ') }} <small style="font-size: 15px;">FCFA</small></h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <h4 class="text-center mb-4">Véhicules en parc</h4>
            <div id="sliderVehicules" class="carousel slide" data-bs-ride="carousel" style="border-radius: 20px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1);">
                <div class="carousel-inner">
                    @forelse($vehicules as $index => $v)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $v->image) }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
                            <div class="carousel-caption" style="background: rgba(0,0,0,0.6); padding: 15px; border-radius: 10px;">
                                <h4 class="mb-0">{{ $v->marque }} {{ $v->modele }}</h4>
                                <p class="mb-0">{{ $v->statut }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="carousel-item active">
                            <div class="d-flex justify-content-center align-items-center" style="height: 400px; background: #eee;">
                                <p>Aucun véhicule disponible pour le moment.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#sliderVehicules" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#sliderVehicules" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function(){
        var myCarousel = document.querySelector('#sliderVehicules');
        if (myCarousel) {
            new bootstrap.Carousel(myCarousel, {
                interval: 3000,
                ride: 'carousel'
            });
        }
    });
</script>
@endsection