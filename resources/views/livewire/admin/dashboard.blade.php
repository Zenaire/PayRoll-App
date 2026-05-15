<div>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="min-h-screen bg-[#F5F5F7] p-6">

        <!-- Header -->
        <div class="mb-8">

            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
                Admin Dashboard
            </h1>
        
            <p class="text-gray-500 mt-2 text-sm">
                Statistic of the Payroll System
            </p>
        
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
        
            <!-- Users -->
            <div class="bg-white
                        p-5
                        rounded-2xl
                        border border-gray-200
                        shadow-sm
                        hover:border-blue-300
                        hover:shadow-md
                        transition-all duration-200">
        
                <p class="text-gray-400 text-sm font-medium text-center">
                    Users
                </p>
        
                <h2 class="text-3xl font-bold text-blue-500 mt-3 text-center">
                    {{ $users }}
                </h2>
        
            </div>
        
            <!-- Positions -->
            <div class="bg-white
                        p-5
                        rounded-2xl
                        border border-gray-200
                        shadow-sm
                        hover:border-blue-300
                        hover:shadow-md
                        transition-all duration-200">
        
                <p class="text-gray-400 text-sm font-medium text-center">
                    Positions
                </p>
        
                <h2 class="text-3xl font-bold text-blue-500 mt-3 text-center">
                    {{ $positions }}
                </h2>
        
            </div>
        
            <!-- Employees -->
            <div class="bg-white
                        p-5
                        rounded-2xl
                        border border-gray-200
                        shadow-sm
                        hover:border-blue-300
                        hover:shadow-md
                        transition-all duration-200">
        
                <p class="text-gray-400 text-sm font-medium text-center">
                    Employees
                </p>
        
                <h2 class="text-3xl font-bold text-blue-500 mt-3 text-center">
                    {{ $employees }}
                </h2>
        
            </div>
        
            <!-- Payroll -->
            <div class="bg-white
                        p-5
                        rounded-2xl
                        border border-gray-200
                        shadow-sm
                        hover:border-blue-300
                        hover:shadow-md
                        transition-all duration-200">
        
                <p class="text-gray-400 text-sm font-medium text-center">
                    Payroll
                </p>
        
                <h2 class="text-3xl font-bold text-blue-500 mt-3 text-center">
                    {{ $payrolls }}
                </h2>
        
            </div>
        
            <!-- Attendance -->
            <div class="bg-white
                        p-5
                        rounded-2xl
                        border border-gray-200
                        shadow-sm
                        hover:border-blue-300
                        hover:shadow-md
                        transition-all duration-200">
        
                <p class="text-gray-400 text-sm font-medium text-center">
                    Attendance
                </p>
        
                <h2 class="text-3xl font-bold text-blue-500 mt-3 text-center">
                    {{ $attendances }}
                </h2>
        
            </div>
        
        </div>

       <!-- Payroll Summary -->
        <div class="bg-white mb-5 p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-200">
        
            <h3 class="text-lg font-semibold text-gray-700 mb-5 text-center">
                Payroll Summary
            </h3>
        
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        
                <!-- Total Allowance -->
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-center">
                    <p class="text-sm text-gray-500">Total Allowance</p>
                    <h2 class="text-2xl font-bold text-blue-600 mt-2">
                        {{ number_format($totalAllowance, 0, ',', '.') }}
                    </h2>
                </div>
        
                <!-- Total Deduction -->
                <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-center">
                    <p class="text-sm text-gray-500">Total Deduction</p>
                    <h2 class="text-2xl font-bold text-red-600 mt-2">
                        {{ number_format($totalDeduction, 0, ',', '.') }}
                    </h2>
                </div>
        
                <!-- Total Net Salary -->
                <div class="p-4 rounded-xl bg-green-50 border border-green-100 text-center">
                    <p class="text-sm text-gray-500">Total Net Salary</p>
                    <h2 class="text-2xl font-bold text-green-600 mt-2">
                        {{ number_format($totalNetSalary, 0, ',', '.') }}
                    </h2>
                </div>
        
            </div>
        
        </div> 

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Bar Chart -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">
                    User & Employee Statistics
                </h2>
                <canvas id="barChart"></canvas>
            </div>

            <!-- Line Chart -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">
                    Payroll Trend
                </h2>
                <canvas id="lineChart"></canvas>
            </div>

            <!-- Doughnut Chart -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">
                    Attendance Overview
                </h2>
                <canvas id="doughnutChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Bar Chart
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Users', 'Employees'],
                datasets: [{
                    label: 'Total Data',
                    data: [{{ $users }}, {{ $employees }}],
                    backgroundColor: ['#3B82F6', '#93C5FD'],
                    borderRadius: 12
                }]
            }
        });

        // Line Chart
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                datasets: [{
                    label: 'Payroll',
                    data: [12, 19, 10, 15, {{ $payrolls }}],
                    borderColor: '#6B7280',
                    tension: 0.4,
                    fill: false
                }]
            }
        });

        // Doughnut Chart
        new Chart(document.getElementById('doughnutChart'), {
            type: 'doughnut',
        
            data: {
                labels: [
                    'Checked In',
                    'Off Duty',
                    'Medical',
                    'Leave'
                ],
        
                datasets: [{
                    data: [42, 9, 5, 3],
        
                    backgroundColor: [
                        '#3B82F6', // blue-500
                        '#93C5FD', // blue-300
                        '#6B7280', // gray-500
                        '#D1D5DB'  // gray-300
                    ],
        
                    borderWidth: 4,
                    borderColor: '#F3F4F6',
                    hoverOffset: 6
                }]
            },
        
            options: {
                responsive: true,
                cutout: '72%',
        
                plugins: {
                    legend: {
                        position: 'bottom',
        
                        labels: {
                            color: '#374151',
                            padding: 18,
                            usePointStyle: true,
                            pointStyle: 'circle',
        
                            font: {
                                family: 'JetBrains Mono',
                                size: 11
                            }
                        }
                    },
        
                    tooltip: {
                        backgroundColor: '#1F2937',
                        titleColor: '#FFFFFF',
                        bodyColor: '#D1D5DB',
                        borderColor: '#374151',
                        borderWidth: 1,
        
                        titleFont: {
                            family: 'JetBrains Mono'
                        },
        
                        bodyFont: {
                            family: 'JetBrains Mono'
                        }
                    }
                },
        
                animation: {
                    animateRotate: true,
                    duration: 900
                }
            }
        });

    </script>
</div>
