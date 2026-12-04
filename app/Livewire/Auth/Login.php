<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Masuk ke Akun - Kataloka')]
class Login extends Component
{
    #[Rule('required|email')]
    public string $email = '';

    #[Rule('required|min:6')]
    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $this->email = Str::lower(trim($this->email));
        $this->validate();

        $limiterKey = 'login:'.hash('sha256', Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            $seconds = RateLimiter::availableIn($limiterKey);
            $this->addError('email', "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.");

            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::clear($limiterKey);
            session()->regenerate();

            session()->flash('success', 'Selamat datang kembali, '.Auth::user()->name.'!');

            if (Auth::user()->role === 'admin') {
                return $this->redirect(route('admin.dashboard'), navigate: true);
            }

            return $this->redirect(route('feedbacks.index'), navigate: true);
        }

        RateLimiter::hit($limiterKey, 60);
        $this->addError('email', 'Email atau kata sandi yang Anda masukkan salah.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
