<div class="min-h-screen bg-[#F5F5F7] p-6">
        
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    
        // =====================================================
        // SWEETALERT CUSTOM STYLE
        // =====================================================
    
        const swalCustom = {
    
            background: '#FFFFFF',
    
            color: '#374151',

            showClass: {
            popup: ''
            },
            
            hideClass: {
                popup: ''
            },
    
            customClass: {
    
                popup:
                    'rounded-3xl border border-gray-200 shadow-xl',
    
                title:
                    'text-lg font-semibold',
    
                htmlContainer:
                    'text-sm text-gray-500',
    
                confirmButton:
                    'rounded-xl px-5',
    
                cancelButton:
                    'rounded-xl px-5'
            }
    
        };
    
    
    
        document.addEventListener('livewire:init', () => {
    
            // =====================================================
            // POSITION ADDED
            // =====================================================
    
            Livewire.on('position-added', () => {
    
                Swal.fire({
                    ...swalCustom,
    
                    toast: true,
                    position: 'top-end',
    
                    icon: 'success',
    
                    title: 'New position has been created',
    
                    timer: 2200,
                    timerProgressBar: true,
    
                    showConfirmButton: false,
    
                    iconColor: '#3B82F6'
                });
    
            });
    
    
    
            // =====================================================
            // POSITION UPDATED
            // =====================================================
    
            Livewire.on('position-updated', () => {
    
                Swal.fire({
                    ...swalCustom,
    
                    toast: true,
                    position: 'top-end',
    
                    icon: 'success',
    
                    title: 'Position information updated',
    
                    timer: 2200,
                    timerProgressBar: true,
    
                    showConfirmButton: false,
    
                    iconColor: '#3B82F6'
                });
    
            });
    
    
    
            // =====================================================
            // POSITION DELETED
            // =====================================================
    
            Livewire.on('position-deleted', () => {
    
                Swal.fire({
                    ...swalCustom,
    
                    toast: true,
                    position: 'top-end',
    
                    icon: 'success',
    
                    title: 'Position removed successfully',
    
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
    
                title: 'Delete position?',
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
    
                    Livewire.dispatch('deletePosition', {
                        id: id
                    });
    
                }
    
            });
    
        }
    
    </script>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-700">Position Management</h1>
        <p class="text-gray-400 mt-1">Manage employee job positions</p>
    </div>

    <!-- Error Message -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-100 text-red-500 p-4 rounded-2xl mb-6">
            @foreach ($errors->all() as $item)
                <div>{{ $item }}</div>
            @endforeach
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-700 mb-5">
            Add New Position
        </h2>

        <form wire:submit.prevent="store" class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Position Name
                </label>

                <input
                    type="text"
                    wire:model="name"
                    placeholder="Enter position name..."
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div class="flex gap-3">
                @if ($editCheck == false)
                    <button
                        type="submit"
                        class="bg-gradient-to-r from-blue-500 to-blue-400 text-white px-6 py-3 rounded-2xl shadow-md hover:scale-105 transition">
                        Save Position
                    </button>
                @endif
            </div>
        </form>

        @if ($editCheck == true)
            <div class="flex gap-3 mt-4">
                <button
                    wire:click="update({{ $idEdit }})"
                    class="bg-cyan-500 text-white px-6 py-3 rounded-2xl shadow-md hover:bg-blue-600 transition">
                    Update Position
                </button>

                <button
                    wire:click="clear()"
                    class="bg-gray-200 text-gray-600 px-6 py-3 rounded-2xl hover:bg-gray-300 transition">
                    Clear
                </button>
            </div>
        @endif
    </div>

    <!-- Search -->
    <div class="mb-6">
        <input
            type="text"
            placeholder="Search position..."
            wire:model.live="keyword"
            class="w-full md:w-80 px-4 py-3 rounded-2xl border border-gray-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-700">
                Position List
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#FAFAFC] text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">#</th>
                        <th class="px-6 py-4 text-left">Position Name</th>
                        <th class="px-6 py-4 text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($positions as $item)
                        <tr class="hover:bg-purple-50 transition">
                            <td class="px-6 py-4 text-gray-600">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 text-gray-700 font-medium">
                                {{ $item->name }}
                            </td>

                            <td class="px-6 py-4 flex gap-2">
                                <button
                                    onclick="confirmDelete({{ $item->id }})"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm">
                                    Delete
                                </button>

                                @if ($editCheck == false)
                                    <button
                                        wire:click="edit({{ $item->id }})"
                                        class="bg-gradient-to-r from-blue-500 to-blue-400 text-white px-4 py-2 rounded-xl text-sm">
                                        Edit
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if ($positions->count() == 0)
                        <tr>
                            <td colspan="3" class="text-center py-8 text-gray-400">
                                No positions available
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>