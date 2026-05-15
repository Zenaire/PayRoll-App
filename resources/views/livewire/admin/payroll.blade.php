<div class="min-h-screen bg-[#F5F5F7] p-6">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    document.addEventListener('livewire:init', () => {

        // =====================================================
        // PAYROLL ADDED
        // =====================================================

        Livewire.on('payroll-added', () => {

            Swal.fire({
            
                showClass: {
                    popup: ''
                },
                
                hideClass: {
                    popup: ''
                },

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'New payroll has been created',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#3B82F6',

                background: '#FFFFFF',
                color: '#374151',

                customClass: {

                    popup:
                        'rounded-3xl border border-gray-200 shadow-xl',

                    title:
                        'text-lg font-semibold'
                }

            });

        });

    });



    // =====================================================
    // DELETE PAYROLL
    // =====================================================

    function confirmDelete(id) {

        Swal.fire({

                showClass: {
                    popup: ''
                },
                
                hideClass: {
                    popup: ''
                },
            title: 'Delete payroll?',
            text: 'This action cannot be undone.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',

            confirmButtonColor: '#3B82F6',
            cancelButtonColor: '#D1D5DB',

            reverseButtons: true,

            iconColor: '#3B82F6',

            background: '#FFFFFF',
            color: '#374151',

            customClass: {

                popup:
                    'rounded-3xl border border-gray-200 shadow-xl',

                title:
                    'text-lg font-semibold',

                confirmButton:
                    'rounded-xl px-5',

                cancelButton:
                    'rounded-xl px-5'
            }

        }).then((result) => {

            if (result.isConfirmed) {

                Livewire.dispatch('deletePayroll', {
                    id: id
                });

            }

        });

    }



    // =====================================================
    // PAYROLL DELETED
    // =====================================================

    document.addEventListener('livewire:init', () => {

        Livewire.on('payroll-deleted', () => {

            Swal.fire({

                showClass: {
                    popup: ''
                },
                
                hideClass: {
                    popup: ''
                },
                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'Payroll removed successfully',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#6B7280',

                background: '#FFFFFF',
                color: '#374151',

                customClass: {

                    popup:
                        'rounded-3xl border border-gray-200 shadow-xl',

                    title:
                        'text-lg font-semibold'
                }

            });

        });

    });



    // =====================================================
    // PAYROLL UPDATED
    // =====================================================

    document.addEventListener('livewire:init', () => {

        Livewire.on('payroll-updated', () => {

            Swal.fire({

                showClass: {
                    popup: ''
                },
                
                hideClass: {
                    popup: ''
                },
                toast: true,
                position: 'top-end',

                icon: 'success',

                title: 'Payroll information updated',

                timer: 2200,
                timerProgressBar: true,

                showConfirmButton: false,

                iconColor: '#3B82F6',

                background: '#FFFFFF',
                color: '#374151',

                customClass: {

                    popup:
                        'rounded-3xl border border-gray-200 shadow-xl',

                    title:
                        'text-lg font-semibold'
                }

            });

        });

    });

</script>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-700">Payroll Management</h1>
        <p class="text-gray-400 mt-1">Manage employee payroll and salary calculation</p>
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
            Add Payroll Data
        </h2>

        <form class="grid grid-cols-1 md:grid-cols-2 gap-5" wire:submit.prevent="store">

            <!-- Employee -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Employee
                </label>
                <select
                    wire:model="employee_id"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]">
                    <option value="">-- Select Employee --</option>
                    @foreach ($employees as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Period -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Period
                </label>
                <input
                    type="date"
                    wire:model="period"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]"
                >
            </div>

            <!-- Allowance -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Allowance
                </label>
                <input
                    type="number"
                    wire:model="allowance"
                    placeholder="Enter allowance"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]"
                >
            </div>

            <!-- Deduction -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Deduction
                </label>
                <input
                    type="number"
                    wire:model="deduction"
                    placeholder="Enter deduction"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]"
                >
            </div>

            <!-- Buttons -->
            <div class="md:col-span-2 flex gap-3 mt-2">
                @if ($editCheck == false)
                    <button
                        type="submit"
                        class="bg-gradient-to-r from-[#7C4DFF] to-[#8B5CF6] text-white px-6 py-3 rounded-2xl shadow-md hover:scale-105 transition">
                        Save Payroll
                    </button>
                @endif
            </div>
        </form>

        @if ($editCheck == true)
            <div class="flex gap-3 mt-4">
                <button
                    wire:click="update({{ $idEdit }})"
                    class="bg-purple-500 text-white px-6 py-3 rounded-2xl shadow-md hover:bg-purple-600 transition">
                    Update Payroll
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
            placeholder="Search payroll..."
            wire:model.live="keyword"
            class="w-full md:w-80 px-4 py-3 rounded-2xl border border-gray-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]"
        >
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-700">
                Payroll List
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#FAFAFC] text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">#</th>
                        <th class="px-6 py-4 text-left">Employee</th>
                        <th class="px-6 py-4 text-left">Period</th>
                        <th class="px-6 py-4 text-left">Salary</th>
                        <th class="px-6 py-4 text-left">Allowance</th>
                        <th class="px-6 py-4 text-left">Deduction</th>
                        <th class="px-6 py-4 text-left">Net Salary</th>
                        <th class="px-6 py-4 text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($payrolls as $item)
                        <tr class="hover:bg-purple-50 transition">
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>

                            <td class="px-6 py-4 font-medium text-gray-700">
                                {{ $item->employee->user->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-500">
                                {{ $item->period }}
                            </td>

                            <td class="px-6 py-4 text-blue-600 font-medium">
                                Rp {{ number_format($item->employee->salary, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-green-600 font-medium">
                                + Rp {{ number_format($item->allowance, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-red-500 font-medium">
                                - Rp {{ number_format($item->deduction, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-4 py-1 rounded-full bg-purple-100 text-purple-600 text-xs font-semibold">
                                    Rp {{ number_format($item->net_salary, 0, ',', '.') }}
                                </span>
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
                                        class="bg-gradient-to-r from-[#7C4DFF] to-[#8B5CF6] text-white px-4 py-2 rounded-xl text-sm">
                                        Edit
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if ($payrolls->count() == 0)
                        <tr>
                            <td colspan="8" class="text-center py-8 text-gray-400">
                                No payroll data available
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>