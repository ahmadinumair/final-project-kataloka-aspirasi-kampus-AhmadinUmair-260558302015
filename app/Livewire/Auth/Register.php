<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Daftar Akun Mahasiswa - Kataloka')]
class Register extends Component
{
    #[Rule('required|min:3|max:100')]
    public string $name = '';

    #[Rule('required|email|unique:users,email')]
    public string $email = '';

    #[Rule('required|min:8|same:password_confirmation')]
    public string $password = '';

    public string $password_confirmation = '';

    public function register()
    {
        $limiterKey = 'register:'.hash('sha256', (string) request()->ip());

        if (RateLimiter::tooManyAttempts($limiterKey, 10)) {
            $seconds = RateLimiter::availableIn($limiterKey);
            $this->resetErrorBag('email');
            $this->addError('email', "Terlalu banyak percobaan pendaftaran. Coba lagi dalam {$seconds} detik.");

            return;
        }

        RateLimiter::hit($limiterKey, 60);
        $this->email = Str::lower(trim($this->email));
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'student',
        ]);

        Auth::login($user);
        session()->regenerate();

        session()->flash('success', 'Akun berhasil dibuat! Selamat datang di Kataloka.');

        return $this->redirect(route('feedbacks.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
