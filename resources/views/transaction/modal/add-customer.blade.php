<div id="addCustomerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-[60] flex items-center justify-center p-4">
    <!-- Higher z-index than customerModal (50) -->
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full flex flex-col">
        <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4 flex items-center justify-between rounded-t-xl">
             <h3 class="text-xl font-semibold text-white">Add New Customer</h3>
             <button type="button" onclick="closeAddCustomerModal()" class="text-white hover:bg-white/20 rounded-lg p-1 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
             </button>
        </div>
        
        <form id="addCustomerForm" onsubmit="submitCustomerAjax(event)" class="p-6">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" required class="w-full rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500 shadow-sm p-2 border">
                </div>
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                     <input type="text" name="phone" class="w-full rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500 shadow-sm p-2 border">
                </div>
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                     <textarea name="address" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500 shadow-sm p-2 border"></textarea>
                </div>
            </div>
            
            <div id="addCustomerError" class="mt-4 text-sm text-red-600 hidden bg-red-50 p-2 rounded"></div>
            
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeAddCustomerModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium shadow-sm transition">Save Customer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddCustomerModal() {
        // Hide selection modal strictly
        document.getElementById('customerModal').classList.add('hidden');
        document.getElementById('addCustomerModal').classList.remove('hidden');
    }

    function closeAddCustomerModal() {
        document.getElementById('addCustomerModal').classList.add('hidden');
        // Re-open selection modal
        document.getElementById('customerModal').classList.remove('hidden'); 
    }

    async function submitCustomerAjax(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const errorDiv = document.getElementById('addCustomerError');
        errorDiv.classList.add('hidden');

        try {
            const response = await fetch("{{ route('customer.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const result = await response.json();
            
            if (response.ok) {
                // Success: Update UI
                const newCustomer = result.data;
                
                // Add to Global Customers Array (if exists) so search works
                if (typeof customers !== 'undefined') {
                    customers.push(newCustomer);
                }

                // Add to the list in customer modal (optional, but good)
                const list = document.getElementById('customerList');
                if (list) {
                    const newItem = document.createElement('div');
                    newItem.className = "flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:border-red-300 hover:bg-red-50 cursor-pointer transition customer-item";
                    newItem.setAttribute('onclick', `selectCustomer(${newCustomer.id}, '${newCustomer.name.replace(/'/g, "\\'")}')`);
                    newItem.setAttribute('data-name', newCustomer.name.toLowerCase());
                    newItem.setAttribute('data-phone', newCustomer.phone || '');
                    
                    newItem.innerHTML = `
                         <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                                <span class="font-bold text-lg">${newCustomer.name.charAt(0)}</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">${newCustomer.name}</h4>
                                <p class="text-sm text-gray-500">${newCustomer.phone || '-'}</p>
                            </div>
                        </div>
                        <div class="text-red-600 font-semibold text-sm">Select</div>
                    `;
                    list.insertBefore(newItem, list.firstChild.nextSibling); // Insert after walk-in (optional placement)
                }

                // Select the customer
                // Use existing global function: selectCustomer(id, name)
                if (typeof selectCustomer === 'function') {
                    selectCustomer(newCustomer.id, newCustomer.name);
                }

                closeAddCustomerModal();
                form.reset();

            } else {
                errorDiv.textContent = result.message || 'Error saving customer';
                errorDiv.classList.remove('hidden');
            }

        } catch (err) {
            console.error(err);
             errorDiv.textContent = 'Network error occurred.';
             errorDiv.classList.remove('hidden');
        }
    }
</script>