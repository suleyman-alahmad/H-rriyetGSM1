<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ session('theme', 'light') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Hürriyet GSM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --body-bg: #ffffff;
            --card-bg: #ffffff;
            --text-color: #333333;
            --border-color: #dee2e6;
        }

        [data-theme="dark"] {
            --primary-color: #3498db;
            --secondary-color: #34495e;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #17a2b8;
            --body-bg: #1a1a1a;
            --card-bg: #2d2d2d;
            --text-color: #ffffff;
            --border-color: #444444;
        }

        [data-theme="blue"] {
            --primary-color: #2980b9;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --danger-color: #c0392b;
            --body-bg: #ecf0f1;
            --card-bg: #ffffff;
            --text-color: #2c3e50;
            --border-color: #bdc3c7;
        }

        [data-theme="green"] {
            --primary-color: #27ae60;
            --secondary-color: #2c3e50;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --body-bg: #f0f8f0;
            --card-bg: #ffffff;
            --text-color: #2c3e50;
            --border-color: #b8d8be;
        }

        body {
            background-color: var(--body-bg);
            color: var(--text-color);
            transition: all 0.3s ease;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--secondary-color);
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: var(--primary-color);
        }
        .sidebar .nav-link.active {
            background: var(--primary-color);
            color: white;
        }

        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
        }

        .table {
            color: var(--text-color);
        }

        .navbar-light {
            background-color: var(--card-bg) !important;
            border-bottom: 1px solid var(--border-color);
        }

        .form-control {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }

        .form-control:focus {
            background-color: var(--card-bg);
            border-color: var(--primary-color);
            color: var(--text-color);
        }

        .dropdown-menu {
            background-color: var(--card-bg);
            border-color: var(--border-color);
        }

        .dropdown-item {
            color: var(--text-color);
        }

        .dropdown-item:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* RTL Support for Arabic */
        [dir="rtl"] {
            text-align: right;
        }
        [dir="rtl"] .sidebar {
            right: 0;
            left: auto;
        }
        [dir="rtl"] .ms-auto {
            margin-left: 0 !important;
            margin-right: auto !important;
        }
        [dir="rtl"] .me-2 {
            margin-right: 0 !important;
            margin-left: 0.5rem !important;
        }
    </style>
</head>
<body dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Hürriyet GSM" style="height: 50px;">
                        <h6 class="text-white mt-2">Hürriyet GSM</h6>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                {{ __('messages.dashboard') }}
                            </a>
                        </li>
                        
                        @if(auth()->user()->isAdmin() || auth()->user()->isEmployee())
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                <i class="fas fa-mobile-alt me-2"></i>
                                {{ __('messages.products') }}
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('repairs*') ? 'active' : '' }}" href="{{ route('repairs.index') }}">
                                <i class="fas fa-tools me-2"></i>
                                {{ __('messages.repairs') }}
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('sales*') ? 'active' : '' }}" href="{{ route('sales.index') }}">
                                <i class="fas fa-shopping-cart me-2"></i>
                                {{ __('messages.sales') }}
                            </a>
                        </li>
                        @endif
                        
                        @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="fas fa-users me-2"></i>
                                {{ __('messages.users') }}
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('customers*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                                <i class="fas fa-address-book me-2"></i>
                                {{ __('messages.customers') }}
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Top navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto">
                                <!-- Language Selector -->
                                <li class="nav-item dropdown me-2">
                                    <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-language me-1"></i>
                                        @switch(app()->getLocale())
                                            @case('tr') TR @break
                                            @case('ar') العربية @break
                                            @case('en') EN @break
                                            @case('fr') FR @break
                                            @case('pt') PT @break
                                            @default TR
                                        @endswitch
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('language.switch', 'tr') }}">Türkçe (TR)</a></li>
                                        <li><a class="dropdown-item" href="{{ route('language.switch', 'ar') }}">العربية (AR)</a></li>
                                        <li><a class="dropdown-item" href="{{ route('language.switch', 'en') }}">English (EN)</a></li>
                                        <li><a class="dropdown-item" href="{{ route('language.switch', 'fr') }}">Français (FR)</a></li>
                                        <li><a class="dropdown-item" href="{{ route('language.switch', 'pt') }}">Português (PT)</a></li>
                                    </ul>
                                </li>

                                <!-- Theme Selector -->
                                <li class="nav-item dropdown me-2">
                                    <a class="nav-link dropdown-toggle" href="#" id="themeDropdown" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-palette me-1"></i>
                                        {{ __('messages.' . session('theme', 'light') . '_theme') }}
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('theme.switch', 'light') }}">{{ __('messages.light_theme') }}</a></li>
                                        <li><a class="dropdown-item" href="{{ route('theme.switch', 'dark') }}">{{ __('messages.dark_theme') }}</a></li>
                                        <li><a class="dropdown-item" href="{{ route('theme.switch', 'blue') }}">{{ __('messages.blue_theme') }}</a></li>
                                        <li><a class="dropdown-item" href="{{ route('theme.switch', 'green') }}">{{ __('messages.green_theme') }}</a></li>
                                    </ul>
                                </li>
@if(auth()->user()->isAdmin())
                                <!-- ... diğer menü öğeleri ... -->
<li class="nav-item">
    <a class="nav-link {{ Request::is('news*') ? 'active' : '' }}" href="{{ route('news.index') }}">
        <i class="fas fa-newspaper me-2"></i>
        Haber Yönetimi
    </a>
</li>
@endif 
                               <!-- Developers Link (Tüm kullanıcılar görebilir) -->
<li class="nav-item">
    <a class="nav-link {{ Request::is('developers*') ? 'active' : '' }}" href="{{ route('developers.index') }}">
        <i class="fas fa-code me-2"></i>
        Geliştiriciler
    </a>
</li>
                                <!-- User Menu -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user me-1"></i>
                                        {{ auth()->user()->name }}
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Ayarlar</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('logout') }}" 
                                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                <i class="fas fa-sign-out-alt me-2"></i>Çıkış Yap
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
@if(isset($showNewsBar) && $showNewsBar)
<div class="container-fluid mt-2">
    <div class="row">
        <div class="col-12">
            <div id="newsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @php $activeNews = \App\Models\News::getActiveNews(); @endphp
                    @foreach($activeNews as $index => $news)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="alert alert-{{ $news->type_color }} alert-dismissible fade show mb-0" role="alert">
                            <div class="container-fluid">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <i class="fas fa-{{ $news->type_icon }} fa-lg me-2"></i>
                                    </div>
                                    <div class="col">
                                        <strong>{{ $news->title }}</strong> - {!! $news->content !!}
                                    </div>
                                    <div class="col-auto">
                                        <small class="text-muted">
                                            {{ $news->created_at->format('d.m.Y') }}
                                        </small>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                @if($activeNews->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#newsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Önceki</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#newsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Sonraki</span>
                </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
                <!-- Main content area -->
                <div class="container-fluid">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>