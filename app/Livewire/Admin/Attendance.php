<?php

namespace App\Livewire\Admin;

use App\Models\Attendance as ModelsAttendance;
use Livewire\Component;

class Attendance extends Component
{

    public $search = '';
    public $filterStatus = '';
    public $filterDate = '';


    public function render()
{
    $attendances = ModelsAttendance::with('user')
        ->when($this->search, function ($query) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        })
        ->when($this->filterStatus, function ($query) {
            $query->where('status', $this->filterStatus);
        })
        ->when($this->filterDate, function ($query) {
            $query->whereDate('date', $this->filterDate);
        })
        ->latest()
        ->get();

    return view('livewire.admin.attendance', compact('attendances'));
}
}
