@extends('layouts.dashboard')

@section('title', 'Yeni Satış')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cash-register me-2"></i>Yeni Satış
        </h1>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Geri Dön
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ürünler</h6>
                </div>
                <div class="card-body">
                    <!-- Barkod Tarama -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <input type="text" id="barcodeInput" class="form-control" placeholder="Barkod numarasını girin veya taratın...">
                        </div>
                        <div class="col-md-4">
                            <button type="button" id="scanBarcode" class="btn btn-info w-100">
                                <i class="fas fa-barcode me-1"></i>Barkod Tara
                            </button>
                        </div>
                    </div>

                    <!-- Ürün Listesi -->
                    <div class="table-responsive">
                        <table class="table table-bordered" id="cartTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Ürün</th>
                                    <th width="100">Birim Fiyat</th>
                                    <th width="120">Miktar</th>
                                    <th width="120">Toplam</th>
                                    <th width="80">İşlem</th>
                                </tr>
                            </thead>
                            <tbody id="cartItems">
                                <!-- Sepet öğeleri buraya eklenecek -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Ara Toplam:</strong></td>
                                    <td><strong id="subtotal">0.00 ₺</strong></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end">KDV (%<input type="number" id="taxRate" value="18" min="0" max="100" style="width: 60px;">):</td>
                                    <td id="taxAmount">0.00 ₺</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end">İndirim:</td>
                                    <td>
                                        <input type="number" id="discountAmount" value="0" min="0" step="0.01" class="form-control form-control-sm">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr class="table-active">
                                    <td colspan="3" class="text-end"><strong>Genel Toplam:</strong></td>
                                    <td><strong id="totalAmount">0.00 ₺</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Satış Bilgileri</h6>
                </div>
                <div class="card-body">
                    <form id="saleForm" action="{{ route('sales.store') }}" method="POST">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="invoice_number" class="form-label">Fatura No</label>
                            <input type="text" class="form-control" id="invoice_number" 
                                   value="{{ $invoiceNumber }}" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label for="customer_id" class="form-label">Müşteri</label>
                            <select class="form-control" id="customer_id" name="customer_id">
                                <option value="">Müşteri Seçiniz</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">
                                        {{ $customer->name }} - {{ $customer->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="payment_method" class="form-label">Ödeme Yöntemi</label>
                            <select class="form-control" id="payment_method" name="payment_method" required>
                                <option value="cash">Nakit</option>
                                <option value="credit_card">Kredi Kartı</option>
                                <option value="bank_transfer">Banka Havalesi</option>
                                <option value="check">Çek</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="payment_status" class="form-label">Ödeme Durumu</label>
                            <select class="form-control" id="payment_status" name="payment_status" required>
                                <option value="paid">Ödendi</option>
                                <option value="pending">Bekliyor</option>
                                <option value="cancelled">İptal Edildi</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="notes" class="form-label">Notlar</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>

                        <!-- Gizli inputlar -->
                        <input type="hidden" name="subtotal" id="formSubtotal">
                        <input type="hidden" name="tax_amount" id="formTaxAmount">
                        <input type="hidden" name="discount_amount" id="formDiscountAmount">
                        <input type="hidden" name="total_amount" id="formTotalAmount">
                        <input type="hidden" name="tax_rate" id="formTaxRate">

                        <div id="cartItemsInputs">
                            <!-- Sepet öğeleri için hidden inputlar -->
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100" id="completeSale">
                            <i class="fas fa-check me-1"></i>Satışı Tamamla
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = [];

// Barkod okuma
document.getElementById('scanBarcode').addEventListener('click', function() {
    const barcode = document.getElementById('barcodeInput').value;
    if (barcode) {
        searchProductByBarcode(barcode);
    }
});

// Enter tuşu ile barkod okuma
document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const barcode = this.value;
        if (barcode) {
            searchProductByBarcode(barcode);
        }
    }
});

function searchProductByBarcode(barcode) {
    fetch(`/api/products/barcode/${barcode}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                addToCart(data.product);
                document.getElementById('barcodeInput').value = '';
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ürün aranırken hata oluştu');
        });
}

function addToCart(product) {
    const existingItem = cart.find(item => item.product_id === product.id);
    
    if (existingItem) {
        existingItem.quantity += 1;
        existingItem.total_price = existingItem.quantity * existingItem.unit_price;
    } else {
        cart.push({
            product_id: product.id,
            name: product.name,
            brand: product.brand,
            model: product.model,
            unit_price: parseFloat(product.sale_price),
            quantity: 1,
            total_price: parseFloat(product.sale_price),
            stock_quantity: product.stock_quantity
        });
    }
    
    updateCartDisplay();
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cartItems');
    const cartItemsInputs = document.getElementById('cartItemsInputs');
    
    cartItems.innerHTML = '';
    cartItemsInputs.innerHTML = '';
    
    let subtotal = 0;
    
    cart.forEach((item, index) => {
        // Tablo satırı
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <strong>${item.name}</strong><br>
                <small class="text-muted">${item.brand} ${item.model}</small>
            </td>
            <td>${item.unit_price.toFixed(2)} ₺</td>
            <td>
                <input type="number" class="form-control form-control-sm" 
                       value="${item.quantity}" min="1" max="${item.stock_quantity}"
                       onchange="updateQuantity(${index}, this.value)">
            </td>
            <td>${item.total_price.toFixed(2)} ₺</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeFromCart(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        cartItems.appendChild(row);
        
        // Hidden input
        const itemInputs = `
            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
        `;
        cartItemsInputs.innerHTML += itemInputs;
        
        subtotal += item.total_price;
    });
    
    updateTotals(subtotal);
}

function updateQuantity(index, quantity) {
    quantity = parseInt(quantity);
    if (quantity > 0 && quantity <= cart[index].stock_quantity) {
        cart[index].quantity = quantity;
        cart[index].total_price = cart[index].quantity * cart[index].unit_price;
        updateCartDisplay();
    }
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

function updateTotals(subtotal) {
    const taxRate = parseFloat(document.getElementById('taxRate').value) || 0;
    const discountAmount = parseFloat(document.getElementById('discountAmount').value) || 0;
    
    const taxAmount = (subtotal * taxRate) / 100;
    const totalAmount = subtotal + taxAmount - discountAmount;
    
    // Görüntüleme
    document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' ₺';
    document.getElementById('taxAmount').textContent = taxAmount.toFixed(2) + ' ₺';
    document.getElementById('totalAmount').textContent = totalAmount.toFixed(2) + ' ₺';
    
    // Form değerleri
    document.getElementById('formSubtotal').value = subtotal;
    document.getElementById('formTaxAmount').value = taxAmount;
    document.getElementById('formDiscountAmount').value = discountAmount;
    document.getElementById('formTotalAmount').value = totalAmount;
    document.getElementById('formTaxRate').value = taxRate;
}

// Vergi oranı değişikliği
document.getElementById('taxRate').addEventListener('change', function() {
    const subtotal = cart.reduce((sum, item) => sum + item.total_price, 0);
    updateTotals(subtotal);
});

// İndirim miktarı değişikliği
document.getElementById('discountAmount').addEventListener('change', function() {
    const subtotal = cart.reduce((sum, item) => sum + item.total_price, 0);
    updateTotals(subtotal);
});

// Form gönderimi
document.getElementById('saleForm').addEventListener('submit', function(e) {
    if (cart.length === 0) {
        e.preventDefault();
        alert('Lütfen en az bir ürün ekleyin');
        return false;
    }
});
</script>
@endpush