 <div id="addUserModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
         <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4 flex items-center justify-between sticky top-0">
            <h3 class="text-xl font-semibold text-white flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Add New User
            </h3>
            <button onclick="closeAddModal()" class="text-white hover:bg-white/20 rounded-lg p-1 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
         <form action="{{ route('user.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            
             <div>
                <label for="add_username" class="block text-sm font-medium text-gray-700 mb-2">
                    Username <span class="text-red-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="add_username" 
                    name="username" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                    placeholder="Enter username"
                    required
                >
            </div>
            
             <div>
                <label for="add_role" class="block text-sm font-medium text-gray-700 mb-2">
                    Role <span class="text-red-600">*</span>
                </label>
                <select 
                    id="add_role" 
                    name="role" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                    required
                >
                    <option value="petugas">Petugas</option>
                    <option value="administrator">Administrator</option>
                </select>
            </div>
            
             <div>
                <label for="add_password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password <span class="text-red-600">*</span>
                </label>
                <input 
                    type="password" 
                    id="add_password" 
                    name="password" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                    placeholder="••••••••"
                    required
                >
            </div>
            
             <div class="flex items-center gap-3 pt-4 border-t">
                <button 
                    type="button" 
                    onclick="closeAddModal()"
                    class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition"
                >
                    Cancel
                </button>
                <button 
                    type="submit"
                    class="flex-1 px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 font-semibold transition flex items-center justify-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save User
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('addUserModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeAddModal() {
        document.getElementById('addUserModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
     document.getElementById('addUserModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeAddModal();
        }
    });
    
     document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddModal();
        }
    });
</script>