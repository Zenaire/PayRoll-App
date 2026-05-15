<div class="min-h-screen bg-[#F5F5F7] p-6">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-700">Attendance Management</h1>
        <p class="text-gray-400 mt-1">
            Manage employee attendance records
        </p>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mb-8">
        <h2 class="text-xl font-semibold text-gray-700 mb-5">
            Search & Filter
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Search -->
            <input
                type="text"
                placeholder="Search by employee name..."
                wire:model.live="search"
                class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]"
            >

            <!-- Status Filter -->
            <select
                wire:model.live="filterStatus"
                class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]"
            >
                <option value="">All Status</option>
                <option value="present">Present</option>
                <option value="absent">Absent</option>
                <option value="sick">Sick</option>
                <option value="permit">Permit</option>
            </select>

            <!-- Date Filter -->
            <input
                type="date"
                wire:model.live="filterDate"
                class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#7C4DFF]"
            >
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-700">
                Attendance Records
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#FAFAFC] text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">ID</th>
                        <th class="px-6 py-4 text-left">Employee Name</th>
                        <th class="px-6 py-4 text-left">Date</th>
                        <th class="px-6 py-4 text-left">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($attendances as $attendance)
                        <tr class="hover:bg-purple-50 transition">
                            <td class="px-6 py-4 text-gray-600">
                                {{ $attendance->id }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img
                                        src="{{ $attendance->user->image 
                                            ? asset('storage/' . $attendance->user->image) 
                                            : 'https://i.pravatar.cc/40' }}"
                                        alt="Profile"
                                        class="w-10 h-10 rounded-full object-cover ring-2 ring-violet-100"
                                    >

                                    <span class="font-medium text-gray-700">
                                        {{ $attendance->user->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-gray-500">
                                {{ $attendance->date }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="
                                    px-4 py-1 rounded-full text-xs font-medium
                                    @if($attendance->status == 'present')
                                        bg-purple-100 text-purple-600
                                    @elseif($attendance->status == 'absent')
                                        bg-red-100 text-red-500
                                    @elseif($attendance->status == 'sick')
                                        bg-yellow-100 text-yellow-600
                                    @else
                                        bg-blue-100 text-blue-600
                                    @endif
                                ">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-10 text-gray-400">
                                No attendance data found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>