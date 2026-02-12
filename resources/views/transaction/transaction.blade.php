@extends('layout.app')

@section('title', 'POS Transaction')
@section('page-title', 'Point of Sale')

@section('content')
    <div class="flex h-[calc(100vh-8rem)] gap-6">
        <div class="flex-1 bg-white rounded-xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-4 border-b border-gray-200">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" id="productSearch"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                        placeholder="Search products...">
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="productGrid">
                    @forelse($products as $product)
                        <div class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow-md hover:border-red-300 transition group"
                            onclick="addToCart({{ $product->id }}, '{{ addslashes($product->product_name) }}', {{ $product->price }})">
                            <div
                                class="w-12 h-12 bg-red-50 rounded-lg flex items-center justify-center mb-3 group-hover:bg-red-100 transition">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 truncate">{{ $product->product_name }}</h3>
                            <div class="flex justify-between items-center">
                                <span class="text-red-600 font-bold text-sm">Rp
                                    {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="text-xs text-gray-500">Stok: {{ $product->stock }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-400">
                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <p>No products available</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="w-96 bg-white rounded-xl shadow-sm flex flex-col h-full">
            <div class="p-4 border-b border-gray-200">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-gray-900">Current Order</h3>
                    <button onclick="openCustomerModal()" class="text-xs text-red-600 font-medium hover:text-red-700">
                        Select Customer
                    </button>
                </div>
                <div id="selectedCustomer" class="text-sm text-gray-500 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Walk-in Customer</span>
                    <input type="hidden" id="customer_id" value="">
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-3" id="cartItems">
                <div id="emptyCart" class="flex flex-col items-center justify-center h-full text-gray-400">
                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="text-sm">Cart is empty</p>
                </div>
            </div>

            <div class="p-4 bg-gray-50 border-t border-gray-200">
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span id="cartSubtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Tax (10%)</span>
                        <span id="cartTax">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold text-gray-900 pt-2 border-t border-gray-200">
                        <span>Total</span>
                        <span id="cartTotal">Rp 0</span>
                    </div>
                </div>

                <button onclick="processPayment()" id="checkoutBtn" disabled
                    class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-3 rounded-lg font-semibold hover:from-red-700 hover:to-red-800 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Process Payment
                </button>
            </div>
        </div>
    </div>

    @include('transaction.modal.customer')
    @include('transaction.modal.add-customer')
    @include('transaction.modal.payment')
        @include('transaction.modal.success')
    <script>
        let cart = [];
        let customers = @json($customers ?? []);

        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id === id);

            if (existingItem) {
                existingItem.qty++;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    qty: 1
                });
            }

            updateCartUI();
        }

        function updateQty(id, change) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.qty += change;
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
                updateCartUI();
            }
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCartUI();
        }

        function updateTotals() {
            let subtotal = 0;
            cart.forEach(item => {
                subtotal += item.price * item.qty;
            });
            const tax = subtotal * 0.1;
            const total = subtotal + tax;

            document.getElementById('cartSubtotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
            document.getElementById('cartTax').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(tax);
            document.getElementById('cartTotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }

        function updateQtyInput(id, value) {
            const qty = parseInt(value);
            const item = cart.find(item => item.id === id);

            if (item) {
                if (!isNaN(qty) && qty > 0) {
                    item.qty = qty;
                    updateTotals();
                } else if (qty === 0) {
                    cart = cart.filter(i => i.id !== id);
                    updateCartUI();
                }
            }
        }

        const emptyStateHTML = `
                            <div id="emptyCart" class="flex flex-col items-center justify-center h-full text-gray-400">
                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <p class="text-sm">Cart is empty</p>
                            </div>`;

        function updateCartUI() {
            const cartContainer = document.getElementById('cartItems');
            const checkoutBtn = document.getElementById('checkoutBtn');

            if (cart.length === 0) {
                cartContainer.innerHTML = emptyStateHTML;
                checkoutBtn.disabled = true;
                updateTotals();
                return;
            }

            checkoutBtn.disabled = false;
            let html = '';

            cart.forEach(item => {
                const itemTotal = item.price * item.qty;

                html += `
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900 truncate">${item.name}</h4>
                                        <div class="text-xs text-gray-500">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button onclick="updateQty(${item.id}, -1)" class="w-6 h-6 rounded bg-white border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-100">-</button>
                                        <input 
                                            type="number" 
                                            value="${item.qty}" 
                                            min="1" 
                                            oninput="updateQtyInput(${item.id}, this.value)"
                                            class="w-12 h-6 text-center text-sm border border-gray-300 rounded focus:ring-1 focus:ring-red-500 focus:outline-none no-arrow"
                                        >
                                        <button onclick="updateQty(${item.id}, 1)" class="w-6 h-6 rounded bg-white border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-100">+</button>
                                    </div>
                                    <div class="text-sm font-semibold text-gray-900 ml-3">
                                        Rp ${new Intl.NumberFormat('id-ID').format(itemTotal)}
                                    </div>
                                </div>
                            `;
            });

            cartContainer.innerHTML = html;
            updateTotals();
        }

        document.getElementById('productSearch').addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase();
            const items = document.querySelectorAll('#productGrid > div');

            items.forEach(item => {
                const name = item.querySelector('h3').textContent.toLowerCase();
                if (name.includes(term)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });

        function processPayment() {
            if (cart.length === 0) return;
            openPaymentModal();
        }
    </script>
@endsection

<style>
    .no-arrow::-webkit-outer-spin-button,
    .no-arrow::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .no-arrow {
        -moz-appearance: textfield;
    }
</style>