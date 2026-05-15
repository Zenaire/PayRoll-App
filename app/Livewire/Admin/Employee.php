<?php

namespace App\Livewire\Admin;

use App\Models\Employee as ModelsEmployee;
use App\Models\Position;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

class Employee extends Component
{

    public $user_id;
    public $position_id;
    public $salary;
    public $editCheck = false;
    public $idEdit;

    protected $listeners = [
        'deleteEmployee' => 'destroy'
    ];

    public function render()
    {
        $users = User::all();
        $positions = Position::all();
        $employees = ModelsEmployee::all();
        return view('livewire.admin.employee', compact('users','positions','employees'));
    }

    public function store(){
        $validate = $this->validate([
            "user_id" => 'required',
            'position_id' => 'required',
            'salary' => "required"
        ]);
        
        ModelsEmployee::create($validate);
        $this->reset(['user_id', 'position_id', 'salary']);
        $this->dispatch('employee-added');
    }

    public function destroy($id)
    {
        $employee = ModelsEmployee::find($id);

        if ($employee) {
            $employee->delete();
            $this->dispatch('employee-deleted');
        }
    }

    public function edit($id){
        $employee = ModelsEmployee::find($id);
        $this->user_id = $employee->user_id;
        $this->position_id = $employee->position_id;
        $this->salary = $employee->salary;
        $this->editCheck = true;
        $this->idEdit = $employee->id;
    }

    public function clear(){
        $this->user_id = '';
        $this->position_id ='';
        $this->salary = '';
        $this->editCheck = false;
        $this->idEdit = '';
    }

    public function update($id){
        $validate = $this->validate([
            'user_id' => 'required',
            'position_id' => 'required',
            'salary' => 'required'
        ]);

        $employee = ModelsEmployee::find($id);
        $employee->update($validate);
        $this->dispatch('employee-updated');
        $this->clear();
    }

}
