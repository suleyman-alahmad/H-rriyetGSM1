@extends('layouts.dashboard')

@section('title', 'Ürün Yönetimi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-mobile-alt me-2"></i>Ürün Yönetimi
        </h1>
        <div>
            <a href="{{ route('products.scan') }}" class="btn btn-info me-2">
                <i class="fas fa-barcode me-1"></i>Barkod Tara
            </a>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Yeni Ürün
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Barkod</th>
                            <th>Ürün</th>
                            <th>Marka/Model</th>
                            <th>Alış Fiyatı</th>
                            <th>Satış Fiyatı</th>
                            <th>Stok</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <small class="text-muted">{{ $product->barcode }}</small>
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($product->imei)
                                <br><small class="text-muted">IMEI: {{ $product->imei }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $product->brand }}</span>
                                <br><small>{{ $product->model }}</small>
                            </td>
                            <td>{{ number_format($product->purchase_price, 2) }} ₺</td>
                            <td>
                                <strong>{{ number_format($product->sale_price, 2) }} ₺</strong>
                            </td>
                            <td>
                                @php $stockStatus = $product->stock_status; @endphp
                                <span class="badge bg-{{ $stockStatus['status'] }}">
                                    {{ $product->stock_quantity }} - {{ $stockStatus['text'] }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $product->status ? 'success' : 'danger' }}">
                                    {{ $product->status ? 'Aktif' : 'Pasif' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info" title="Barkod">
                                        <i class="fas fa-barcode"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('products.toggle-status', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-{{ $product->status ? 'warning' : 'success' }}">
                                            <i class="fas fa-{{ $product->status ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" 
                                                onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection