<!-- Success Modal -->
<div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-60 z-[80] flex items-center justify-center p-4">
    <div
        class="bg-white rounded-2xl shadow-2xl max-w-sm w-full text-center overflow-hidden transform transition-all scale-100">
        <div class="p-8">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
            <p class="text-gray-500 mb-6">Transaction has been completed successfully.</p>

            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Transaction ID</span>
                    <span class="font-bold text-gray-900" id="successTransactionId">#000000</span>
                </div>
            </div>

            <div class="space-y-3">
                <button onclick="printReceipt()"
                    class="w-full bg-white border border-gray-300 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-50 flex items-center justify-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2-4h6a2 2 0 012 2v2m-6 2l2-2m-2 2l-2-2" />
                    </svg>
                    Print Receipt
                </button>

                <button onclick="newTransaction()"
                    class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-3 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 shadow-lg shadow-red-200 transition">
                    New Transaction
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let lastTransactionId = null;

    function openSuccessModal(id) {
        lastTransactionId = id;
        document.getElementById('successTransactionId').textContent = '#' + String(id).padStart(6, '0');

        // Ensure other modals are closed
        const paymentModal = document.getElementById('paymentModal');
        if (paymentModal) paymentModal.classList.add('hidden');

        document.getElementById('successModal').classList.remove('hidden');
    }

    function printReceipt() {
        if (lastTransactionId) {
            window.open("{{ url('/transaction') }}/" + lastTransactionId, '_blank');
        }
    }

    function newTransaction() {
        location.reload();
    }
</script>