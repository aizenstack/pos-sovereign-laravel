<!-- Customer Selection Modal -->
<div id="customerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] flex flex-col">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-white flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Select Customer
            </h3>
            <button onclick="closeCustomerModal()" class="text-white hover:bg-white/20 rounded-lg p-1 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Search & Add -->
        <div class="p-4 border-b border-gray-200 flex gap-4">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" id="customerSearch"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                    placeholder="Search by name or phone...">
            </div>
            <button onclick="openAddCustomerModal()"
                class="bg-red-50 text-red-700 px-4 py-2 rounded-lg font-semibold hover:bg-red-100 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New
            </button>
        </div>

        <!-- Customer List -->
        <div class="flex-1 overflow-y-auto p-4">
            <div class="space-y-2" id="customerList">
                <!-- Walk-in Customer (Default) -->
                <div onclick="selectCustomer(null, 'Walk-in Customer')"
                    class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:border-red-300 hover:bg-red-50 cursor-pointer transition customer-item"
                    data-name="walk-in customer">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Walk-in Customer</h4>
                            <p class="text-sm text-gray-500">General Customer</p>
                        </div>
                    </div>
                    <div class="text-red-600 font-semibold text-sm">Select</div>
                </div>

                @foreach($customers as $customer)
                    <div onclick="selectCustomer({{ $customer->id }}, '{{ addslashes($customer->name) }}')"
                        class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:border-red-300 hover:bg-red-50 cursor-pointer transition customer-item"
                        data-name="{{ strtolower($customer->name) }}" data-phone="{{ $customer->phone ?? '' }}">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                                <span class="font-bold text-lg">{{ substr($customer->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $customer->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $customer->phone ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="text-red-600 font-semibold text-sm">Select</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="p-4 border-t border-gray-200 bg-gray-50 rounded-b-xl flex justify-end">
            <button onclick="closeCustomerModal()"
                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium transition">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
    function openCustomerModal() {
        document.getElementById('customerModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeCustomerModal() {
        document.getElementById('customerModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function selectCustomer(id, name) {
        document.getElementById('selectedCustomer').innerHTML = `
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="font-medium text-gray-900">${name}</span>
            <input type="hidden" id="customer_id" value="${id || ''}">
            <button onclick="selectCustomer(null, 'Walk-in Customer')" class="ml-auto text-xs text-red-500 hover:underline">Change</button>
        `;
        closeCustomerModal();
    }

    // Search Functionality
    document.getElementById('customerSearch').addEventListener('input', function (e) {
        const term = e.target.value.toLowerCase();
        const items = document.querySelectorAll('.customer-item');

        items.forEach(item => {
            const name = item.dataset.name;
            const phone = item.dataset.phone || '';

            if (name.includes(term) || phone.includes(term)) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    });

    // Close modal when clicking outside
    document.getElementById('customerModal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeCustomerModal();
        }
    });

    // Close with Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeCustomerModal();
        }
    });
</script>