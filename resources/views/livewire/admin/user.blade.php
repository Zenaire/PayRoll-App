    <div class="min-h-screen bg-[#F5F5F7] p-6">

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>

    // =========================================================
    // GLOBAL SWEETALERT STYLE
    // =========================================================

    const swalCustom = {
        background: '#FFFFFF',
        color: '#374151',

        customClass: {
            popup: 'rounded-2xl border border-gray-200 shadow-xl',
            title: 'text-sm font-semibold text-gray-700',
            htmlContainer: 'text-xs text-gray-400',
            confirmButton: 'rounded-xl px-4 py-2 text-sm font-medium',
            cancelButton: 'rounded-xl px-4 py-2 text-sm font-medium'
        },


        showClass: {
            popup: 'animate__animated animate__fadeIn animate__faster'
        },

        hideClass: {
            popup: 'animate__animated animate__fadeOut animate__faster'
        }
    };



    // =========================================================
    // LIVEWIRE INIT
    // =========================================================

    document.addEventListener('livewire:init', () => {

        // =====================================================
        // USER ADDED
        // =====================================================

        Livewire.on('user-added', () => {

            Swal.fire({
                ...swalCustom,

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'New user has been created',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#3B82F6'
            });

        });



        // =====================================================
        // USER UPDATED
        // =====================================================

        Livewire.on('user-updated', () => {

            Swal.fire({
                ...swalCustom,

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'User information updated',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#3B82F6'
            });

        });



        // =====================================================
        // USER DELETED
        // =====================================================

        Livewire.on('user-deleted', () => {

            Swal.fire({
                ...swalCustom,

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'User removed successfully',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#6B7280'
            });

        });

    });



    // =========================================================
    // DELETE CONFIRMATION
    // =========================================================

    function confirmDelete(id) {

        Swal.fire({
            ...swalCustom,

            title: 'Delete user?',
            text: 'This action cannot be undone.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',

            confirmButtonColor: '#3B82F6',
            cancelButtonColor: '#D1D5DB',

            reverseButtons: true,

            iconColor: '#3B82F6'
        })

        .then((result) => {

            if (result.isConfirmed) {

                Livewire.dispatch('deleteUser', {
                    id: id
                });

            }

        });

    }

</script>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-700">User Management</h1>
            <p class="text-gray-400 mt-1">Manage users and account access</p>
        </div>

        <!-- Alert -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-100 text-red-500 p-4 rounded-2xl mb-6">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-700 mb-5">Add New User</h2>

            <form class="grid grid-cols-1 md:grid-cols-2 gap-5" wire:submit.prevent="store">

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Name</label>
                    <input type="text" wire:model="name" placeholder="Enter Name"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Email</label>
                    <input type="email" wire:model="email" placeholder="Enter Email"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Password</label>
                    <input type="password" wire:model="password"
                        placeholder="Enter password"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Role</label>
                    <select wire:model="role"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Select Role --</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-3 mt-2">
                    @if ($editCheck == false)
                        <button type="submit"
                            class="bg-gradient-to-r from-blue-500 to-blue-400 text-white px-6 py-3 rounded-2xl shadow-md hover:scale-105 transition">
                            Save User
                        </button>
                    @endif

                    @if ($editCheck == true)
                        <button type="button" wire:click="update({{ $idEdit }})"
                            class="bg-gradient-to-r from-blue-500 to-blue-400 text-white px-6 py-3 rounded-2xl shadow-md hover:scale-105 transition">
                            Update User
                        </button>

                        <button type="button" wire:click="clear"
                            class="bg-gray-200 text-gray-600 px-6 py-3 rounded-2xl hover:bg-gray-300 transition">
                            Clear
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Search -->
        <div class="mb-6">
            <input type="text"
                placeholder="Search user..."
                wire:model.live="keyword"
                class="w-full md:w-80 px-4 py-3 rounded-2xl border border-gray-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Table -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-semibold text-gray-700">User List</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#FAFAFC] text-gray-400 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 text-left">#</th>
                            <th class="px-6 py-4 text-left">Username</th>
                            <th class="px-6 py-4 text-left">Email</th>
                            <th class="px-6 py-4 text-left">Password</th>
                            <th class="px-6 py-4 text-left">Role</th>
                            <th class="px-6 py-4 text-left">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $item)
                            <tr class="hover:bg-purple-50 transition">
                                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium">{{ $item->name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $item->email }}</td>
                                <td class="px-6 py-4 text-gray-400">••••••••</td>

                                <td class="px-6 py-4">
                                    <span class="px-4 py-1 rounded-full text-xs font-medium
                                        {{ $item->role == 'admin'
                                            ? 'bg-blue-100 text-blue-600'
                                            : 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($item->role) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 flex gap-2">
                                    <button 
                                        onclick="confirmDelete({{ $item->id }})"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm">
                                        Delete
                                    </button>

                                    @if ($editCheck == false)
                                        <button wire:click="edit({{ $item->id }})"
                                            class="bg-gradient-to-r from-blue-500 to-blue-400 text-white px-4 py-2 rounded-xl text-sm">
                                            Edit
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>