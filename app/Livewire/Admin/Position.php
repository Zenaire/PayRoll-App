<?php

namespace App\Livewire\Admin;

use App\Models\Position as ModelsPosition;
use Livewire\Component;
use Livewire\Attributes\On;

class Position extends Component
{

    public $name;
    public $editCheck = false;
    public $idEdit;
    public $keyword;

    public function render()
    {
        $positions = ModelsPosition::where('name','like','%'. $this->keyword . '%')->get();
        return view('livewire.admin.position', compact('positions'));
    }

    public function store(){
       $validated = $this->validate(
            [
            'name'=>'required'
            ]
        );

        ModelsPosition::create($validated);
        $this->reset(['name']);
        $this->dispatch('position-added');
    }

        #[On('deletePosition')]
        public function destroy($id)
        {
            $position = ModelsPosition::find($id);

            if ($position) {
                $position->delete();
                $this->dispatch('position-deleted');
            }
        }

    public function edit($id){
        $position = ModelsPosition::find($id);
        $this->name = $position->name;
        $this->idEdit = $position->id;
        $this->editCheck = true;
    }

    public function clear(){
        $this->name = '';
        $this->idEdit = '';
        $this->editCheck = false;
    }

    public function update($id){
        $validate = $this->validate([
            'name'=>'required'
        ]);

        $position = ModelsPosition::find($id);
        $position->update($validate);
        $this->clear();
        $this->dispatch('position-updated');
    }

}
