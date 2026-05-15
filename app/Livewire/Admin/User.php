<?php

namespace App\Livewire\Admin;

use App\Models\User as ModelsUser; 
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\On;

class User extends Component
{

    public $name;
    public $email;
    public $password;
    public $role;
    public $editCheck = false;
    public $idEdit;
    public $keyword;
    


    public function render()
    {
        $users = ModelsUser::where('name','like','%'. $this->keyword.'%')->orWhere('email','like','%'. $this->keyword.'%')->get();
        return view('livewire.admin.user', compact('users'));
        
    }

    public function store()
    {
        $validate = $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required'
        ]);

        $validate['password'] = Hash::make($validate['password']);

        ModelsUser::create($validate);

        $this->reset(['name', 'email', 'password', 'role']);
        $this->dispatch('user-added');
    }
    
        #[On('deleteUser')]
        public function destroy($id)
        {
            $user = ModelsUser::find($id);

            if ($user) {
                $user->delete();
                $this->dispatch('user-deleted');
            }
        }

    
    public function edit($id){
        $user = ModelsUser::find($id);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = $user->password;
        $this->idEdit = $user->id;
        $this->editCheck = true;
    }
    

    public function clear(){
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->idEdit = '';
        $this->editCheck = false;
    }

    public function update($id)
    {
        $validate = $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'required',
            'role' => 'required'
        ]);

        $validate['password'] = Hash::make($validate['password']);

        $user = ModelsUser::find($id);
        $user->update($validate);

        $this->clear();
        $this->dispatch('user-updated');
    }

}
