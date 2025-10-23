@extends('layouts.dashboard')

@section('title', 'Geliştirici Ekibi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users me-2"></i>Geliştirici Ekibi
        </h1>
        <a href="{{ route('developers.about') }}" class="btn btn-primary">
            <i class="fas fa-info-circle me-1"></i>Proje Hakkında
        </a>
    </div>

    <div class="row">
        @foreach($developers as $developer)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-center mb-3">
                                <img src="{{ asset($developer['photo']) }}" 
                                     alt="{{ $developer['name'] }}" 
                                     class="rounded-circle img-fluid" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-center">
                                {{ $developer['name'] }}
                            </div>
                            <div class="h6 mb-2 font-weight-bold text-gray-800 text-center">
                                {{ $developer['title'] }}
                            </div>
                            <p class="text-muted small text-center mb-3">
                                {{ $developer['description'] }}
                            </p>
                            
                            <div class="mb-3">
                                @foreach($developer['skills'] as $skill)
                                <span class="badge bg-secondary me-1 mb-1">{{ $skill }}</span>
                                @endforeach
                            </div>
                            
                            <div class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="mailto:{{ $developer['email'] }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    <a href="tel:{{ $developer['phone'] }}" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-phone"></i>
                                    </a>
                                    <a href="{{ $developer['github'] }}" target="_blank" class="btn btn-sm btn-outline-dark">
                                        <i class="fab fa-github"></i>
                                    </a>
                                    <a href="{{ $developer['linkedin'] }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="fab fa-linkedin"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection