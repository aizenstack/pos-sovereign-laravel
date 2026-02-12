<div id="paymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-[70] flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-white">Payment</h3>
            <button onclick="closePaymentModal()" class="text-white hover:bg-white/20 rounded-lg p-1 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6 space-y-4">
             <div class="flex justify-between items-center border-b pb-4">
                <span class="text-gray-600 font-medium">Total Amount</span>
                <span id="paymentTotalDisplay" class="text-2xl font-bold text-gray-900">Rp 0</span>
            </div>

             <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cash Received</label>
                <div class="relative">
                    <span
                        class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">Rp</span>
                    <input type="number" id="paymentAmount"
                        class="w-full pl-10 pr-4 py-3 border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 text-lg font-semibold"
                        placeholder="0" oninput="calculateChange()">
                </div>
            </div>

             <div class="grid grid-cols-4 gap-2 mb-4">
                <button onclick="setAmount(10000)"
                    class="bg-gray-100 hover:bg-gray-200 p-2 rounded text-sm font-medium text-gray-700 transition">10.000</button>
                <button onclick="setAmount(20000)"
                    class="bg-gray-100 hover:bg-gray-200 p-2 rounded text-sm font-medium text-gray-700 transition">20.000</button>
                <button onclick="setAmount(50000)"
                    class="bg-gray-100 hover:bg-gray-200 p-2 rounded text-sm font-medium text-gray-700 transition">50.000</button>
                <button onclick="setAmount(100000)"
                    class="bg-gray-100 hover:bg-gray-200 p-2 rounded text-sm font-medium text-gray-700 transition">100.000</button>
                <button onclick="setAmount(currentTotal)"
                    class="col-span-4 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 p-2 rounded text-sm font-medium transition">Uang
                    Pas</button>
            </div>

             <div class="bg-gray-50 p-4 rounded-lg flex justify-between items-center">
                <span class="text-gray-600 font-medium">Change</span>
                <span id="changeDisplay" class="text-xl font-bold text-green-600">Rp 0</span>
            </div>

            <div id="paymentError" class="text-red-600 text-sm hidden text-center"></div>
        </div>

        <div class="p-4 bg-gray-50 border-t flex justify-end gap-3">
            <button onclick="closePaymentModal()"
                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium">Cancel</button>
            <button onclick="submitPayment()" id="confirmPaymentBtn" disabled
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                Confirm Payment
            </button>
        </div>
    </div>
</div>

<script>
    let currentTotal = 0;

    function openPaymentModal() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const tax = subtotal * 0.1;
        currentTotal = subtotal + tax;

        document.getElementById('paymentTotalDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(currentTotal);
        document.getElementById('paymentAmount').value = '';
        document.getElementById('changeDisplay').textContent = 'Rp 0';
        document.getElementById('paymentError').classList.add('hidden');
        document.getElementById('confirmPaymentBtn').disabled = true;

        document.getElementById('paymentModal').classList.remove('hidden');
        document.getElementById('paymentAmount').focus();
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
    }

    function setAmount(amount) {
        document.getElementById('paymentAmount').value = amount;
        calculateChange();
    }

    function calculateChange() {
        const payAmount = parseFloat(document.getElementById('paymentAmount').value) || 0;
        const change = payAmount - currentTotal;
        const confirmBtn = document.getElementById('confirmPaymentBtn');

        if (change >= 0) {
            document.getElementById('changeDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(change);
            document.getElementById('changeDisplay').classList.remove('text-red-600');
            document.getElementById('changeDisplay').classList.add('text-green-600');
            confirmBtn.disabled = false;
        } else {
            document.getElementById('changeDisplay').textContent = '- Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(change));
            document.getElementById('changeDisplay').classList.add('text-red-600');
            document.getElementById('changeDisplay').classList.remove('text-green-600');
            confirmBtn.disabled = true;
        }
    }

    async function submitPayment() {
        const confirmBtn = document.getElementById('confirmPaymentBtn');
        const errorDiv = document.getElementById('paymentError');
        const payAmount = parseFloat(document.getElementById('paymentAmount').value) || 0;

        confirmBtn.disabled = true;
        confirmBtn.textContent = 'Processing...';
        errorDiv.classList.add('hidden');

        try {
            const customerId = document.getElementById('customer_id').value;

            const response = await fetch("{{ route('transaction.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    customer_id: customerId || null,
                    items: cart.map(item => ({
                        id: item.id,
                        qty: item.qty,
                        price: item.price
                    })),
                    total_price: currentTotal,
                    pay_amount: payAmount
                })
            });

            const result = await response.json();

            if (response.ok) {
                openSuccessModal(result.transaction_id);
            } else {
                errorDiv.textContent = result.message || 'Transaction failed';
                errorDiv.classList.remove('hidden');
                confirmBtn.disabled = false;
                confirmBtn.textContent = 'Confirm Payment';
            }
        } catch (error) {
            console.error(error);
            errorDiv.textContent = 'Network error';
            errorDiv.classList.remove('hidden');
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Confirm Payment';
        }
    }
</script>