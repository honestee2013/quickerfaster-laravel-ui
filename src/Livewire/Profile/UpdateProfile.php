<?php

namespace QuickerFaster\LaravelUI\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UpdateProfile extends Component
{
    public $name;
    public $email;
    
    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ];
    }
    
    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }
    
    public function updateProfile()
    {
        $this->validate();
        
        $user = Auth::user();
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);
        
        session()->flash('profile_updated', 'Profile updated successfully!');
    }
    
    public function render()
    {
        return view('quickerfaster::livewire.profile.update-profile');
    }
}