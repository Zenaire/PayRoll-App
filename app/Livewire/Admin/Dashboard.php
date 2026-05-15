<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Position;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Attendance;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'users' => User::count(),
            'positions' => Position::count(),
            'employees' => Employee::count(),
            'payrolls' => Payroll::count(),
            'attendances' => Attendance::count(),
            'totalAllowance' => Payroll::sum('allowance'),
            'totalDeduction' => Payroll::sum('deduction'),
            'totalNetSalary' => Payroll::sum('net_salary'),
        ]);
    }
}