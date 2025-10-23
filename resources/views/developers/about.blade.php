@extends('layouts.dashboard')

@section('title', 'Proje Hakkında')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-info-circle me-2"></i>Proje Hakkında
        </h1>
        <a href="{{ route('developers.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Ekibe Dön
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Proje Bilgileri</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Proje Adı</th>
                            <td>{{ $projectInfo['name'] }}</td>
                        </tr>
                        <tr>
                            <th>Versiyon</th>
                            <td>
                                <span class="badge bg-primary">{{ $projectInfo['version'] }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Açıklama</th>
                            <td>{{ $projectInfo['description'] }}</td>
                        </tr>
                        <tr>
                            <th>Başlangıç Tarihi</th>
                            <td>{{ \Carbon\Carbon::parse($projectInfo['start_date'])->format('d.m.Y') }}</td>
                        </tr>
                        <tr>
                            <th>Son Güncelleme</th>
                            <td>{{ \Carbon\Carbon::parse($projectInfo['last_update'])->format('d.m.Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kullanılan Teknolojiler</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($projectInfo['technologies'] as $tech)
                        <div class="col-md-4 mb-3">
                            <div class="card bg-light">
                                <div class="card-body text-center py-3">
                                    <i class="fab fa-{{ strtolower($tech) }} fa-2x text-primary mb-2"></i>
                                    <h6 class="card-title mb-0">{{ $tech }}</h6>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sistem Özellikleri</h6>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($projectInfo['features'] as $feature)
                        <div class="list-group-item d-flex align-items-center">
                            <i class="fas fa-check text-success me-3"></i>
                            <span>{{ $feature }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sistem İstatistikleri</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-users fa-3x text-primary mb-2"></i>
                            <h4>{{ \App\Models\User::count() }}</h4>
                            <p class="text-muted">Toplam Kullanıcı</p>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-mobile-alt fa-3x text-success mb-2"></i>
                            <h4>{{ \App\Models\Product::count() }}</h4>
                            <p class="text-muted">Toplam Ürün</p>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-tools fa-3x text-warning mb-2"></i>
                            <h4>{{ \App\Models\Repair::count() }}</h4>
                            <p class="text-muted">Toplam Servis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Designed By Section -->
    <div class="card shadow mt-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Bu Site Tasarlayan</h6>
        </div>
        <div class="card-body text-center">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card bg-gradient-primary text-white">
                        <div class="card-body">
                            <img src="{{ asset('images/developers/team-logo.png') }}" 
                                 alt="Development Team" 
                                 class="img-fluid mb-3" 
                                 style="max-height: 80px;">
                            <h4 class="card-title">Hürriyet GSM Development Team</h4>
                            <p class="card-text">
                                Profesyonel yazılım çözümleri ve modern web uygulamaları geliştirme konusunda uzmanlaşmış bir ekip.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-light text-primary me-2">Laravel</span>
                                <span class="badge bg-light text-primary me-2">Vue.js</span>
                                <span class="badge bg-light text-primary me-2">MySQL</span>
                                <span class="badge bg-light text-primary me-2">Bootstrap</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection