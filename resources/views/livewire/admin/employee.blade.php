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



    // =====================================================
    // LIVEWIRE EVENTS
    // =====================================================

    document.addEventListener('livewire:init', () => {

        // =================================================
        // EMPLOYEE ADDED
        // =================================================

        Livewire.on('employee-added', () => {

            Swal.fire({
                ...swalCustom,

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'New employee has been created',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#3B82F6'
            });

        });



        // =================================================
        // EMPLOYEE UPDATED
        // =================================================

        Livewire.on('employee-updated', () => {

            Swal.fire({
                ...swalCustom,

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'Employee information updated',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#3B82F6'
            });

        });



        // =================================================
        // EMPLOYEE DELETED
        // =================================================

        Livewire.on('employee-deleted', () => {

            Swal.fire({
                ...swalCustom,

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'Employee removed successfully',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#6B7280'
            });

        });

    });



    // =====================================================
    // DELETE CONFIRMATION
    // =====================================================

    function confirmDelete(id) {

        Swal.fire({
            ...swalCustom,

            title: 'Delete employee?',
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

                Livewire.dispatch('deleteEmployee', {
                    id: id
                });

            }

        });

    }

</script>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-700">Employee Management</h1>
        <p class="text-gray-400 mt-1">Manage employee salary and positions</p>
    </div>

    <!-- Error -->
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
        <h2 class="text-xl font-semibold text-gray-700 mb-5">
            Add New Employee
        </h2>

        <form class="grid grid-cols-1 md:grid-cols-2 gap-5" wire:submit.prevent="store">

            <!-- User -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    User
                </label>

                <select
                    wire:model="user_id"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Select User --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Position -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Position
                </label>

                <select
                    wire:model="position_id"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Select Position --</option>
                    @foreach ($positions as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Salary -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Salary
                </label>

                <input
                    wire:model="salary"
                    type="number"
                    placeholder="Enter salary amount"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Buttons -->
            <div class="md:col-span-2 flex gap-3 mt-2">
                @if ($editCheck == false)
                    <button
                        type="submit"
                        class="bg-gradient-to-r from-blue-500 to-blue-400 text-white px-6 py-3 rounded-2xl shadow-md hover:scale-105 transition">
                        Save Employee
                    </button>
                @endif
            </div>
        </form>

        @if ($editCheck == true)
            <div class="flex gap-3 mt-4">
                <button
                    wire:click="update({{ $idEdit }})"
                    class="bg-blue-500 text-white px-6 py-3 rounded-2xl shadow-md hover:bg-blue-600 transition">
                    Update Employee
                </button>

                <button
                    wire:click="clear()"
                    class="bg-gray-200 text-gray-600 px-6 py-3 rounded-2xl hover:bg-gray-300 transition">
                    Clear
                </button>
            </div>
        @endif
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-700">
                Employee List
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#FAFAFC] text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">#</th>
                        <th class="px-6 py-4 text-left">Username</th>
                        <th class="px-6 py-4 text-left">Position</th>
                        <th class="px-6 py-4 text-left">Salary</th>
                        <th class="px-6 py-4 text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($employees as $item)
                        <tr class="hover:bg-purple-50 transition">
                            <td class="px-6 py-4 text-gray-600">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 text-gray-700 font-medium">
                                {{ $item->user->name }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-4 py-1 rounded-full text-xs font-medium bg-purple-100 text-blue-600">
                                    {{ $item->position->name }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-green-600 font-semibold">
                                Rp {{ number_format($item->salary, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 flex gap-2">
                                <button
                                    onclick="confirmDelete({{ $item->id }})"
                                    type="button"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm">
                                    Delete
                                </button>

                                @if ($editCheck == false)
                                    <button
                                        wire:click="edit({{ $item->id }})"
                                        class="bg-gradient-to-r from-blue-500 to-[#8B5CF6] text-white px-4 py-2 rounded-xl text-sm">
                                        Edit
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if ($employees->count() == 0)
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-400">
                                No employee data available
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>