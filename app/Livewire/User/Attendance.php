<?php

namespace App\Livewire\User;

use App\Models\Attendance as ModelsAttendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Symfony\Contracts\Service\Attribute\Required;
use Livewire\WithFileUploads;


class Attendance extends Component
{
    use WithFileUploads;

    public $status = '';
    public $photo;

    public function save()
    {
        $this->validate([
            'status' => 'required'
        ]);

        ModelsAttendance::create([
            'user_id' => Auth::user()->id,
            'date' => now()->toDateString(),
            'status' => $this->status,
        ]);

        $this->dispatch('attendance-added');

        $this->reset('status'); // reset select setelah save
    }

    public function render()
    {
        return view('livewire.user.attendance', [
            'attendances' => ModelsAttendance::with('user')
                ->latest()
                ->get()
        ]);
    }

    public function uploadPhoto()
    {
        $this->validate([
        'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $user = Auth::user();

    $fileName = time() . '.' . $this->photo->extension();

    $this->photo->storeAs('profiles', $fileName, 'public');

    $user->update([
        'image' => 'profiles/' . $fileName
    ]);

    $this->reset('photo');

    $this->dispatch('photo-updated');
    }
}
