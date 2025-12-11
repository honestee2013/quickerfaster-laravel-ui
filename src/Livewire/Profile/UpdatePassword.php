<?php

namespace QuickerFaster\LaravelUI\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UpdatePassword extends Component
{
    public $current_password;
    public $password;
    public $password_confirmation;
    
    protected function rules()
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }
    
    public function updatePassword()
    {
        $this->validate();
        
        Auth::user()->update([
            'password' => Hash::make($this->password),
        ]);
        
        $this->reset(['current_password', 'password', 'password_confirmation']);
        
        session()->flash('password_updated', 'Password updated successfully!');
    }
    
    public function render()
    {
        return view('quickerfaster::livewire.profile.update-password');
    }
}