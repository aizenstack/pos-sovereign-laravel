 <div id="addCustomerModal"
    class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
         <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4 flex items-center justify-between sticky top-0">
            <h3 class="text-xl font-semibold text-white flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Add New Customer
            </h3>
            <button onclick="closeAddCustomerModal()" class="text-white hover:bg-white/20 rounded-lg p-1 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

         <form action="{{ route('customer.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

             <div>
                <label for="add_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Name <span class="text-red-600">*</span>
                </label>
                <input type="text" id="add_name" name="name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                    placeholder="Enter customer name" required>
            </div>

             <div>
                <label for="add_phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Phone Number
                </label>
                <input type="text" id="add_phone" name="phone"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                    placeholder="08123456789">
            </div>

             <div>
                <label for="add_address" class="block text-sm font-medium text-gray-700 mb-2">
                    Address
                </label>
                <textarea id="add_address" name="address" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                    placeholder="Enter customer address"></textarea>
            </div>

             <div class="flex items-center gap-3 pt-4 border-t">
                <button type="button" onclick="closeAddCustomerModal()"
                    class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 font-semibold transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Customer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddCustomerModal() {
        document.getElementById('addCustomerModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeAddCustomerModal() {
        document.getElementById('addCustomerModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

     document.getElementById('addCustomerModal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeAddCustomerModal();
        }
    });

     document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAddCustomerModal();
        }
    });
</script>