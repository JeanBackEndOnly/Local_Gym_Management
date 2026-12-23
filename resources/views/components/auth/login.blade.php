<?php

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component
{
    public string $username = '';
    public string $password = '';

    public function login(): void
    {
        $this->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        // Two limits: 5 tries per username per device, 20 per device overall.
        $userKey = 'login:'.Str::lower($this->username).'|'.request()->ip();
        $ipKey = 'login-ip:'.request()->ip();

        foreach ([$userKey => 5, $ipKey => 20] as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                AuditLog::record('login_locked', "Too many attempts for '{$this->username}'");
                $this->fail('Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.');
            }
        }

        $credentials = [
            'username' => $this->username,
            'password' => $this->password,
            'status' => 'Active',
        ];

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($userKey, 60);
            RateLimiter::hit($ipKey, 60);
            AuditLog::record('login_failed', "Failed login for '{$this->username}'");

            // Same message for every case, so nobody can guess which usernames exist.
            $this->fail('Incorrect username or password.');
        }

        RateLimiter::clear($userKey);
        session()->regenerate(); // prevents session fixation
        AuditLog::record('login_success', 'Signed in');

        $this->redirectIntended(route('dashboard'));
    }

    private function fail(string $message): never
    {
        $this->reset('password');

        throw ValidationException::withMessages(['username' => $message]);
    }
};
?>

<div class="flex min-h-screen items-center justify-center bg-gray-100 p-4">
    <form wire:submit="login" class="w-full max-w-sm space-y-4 rounded-xl bg-white p-8 shadow">
        <h1 class="text-center text-2xl font-bold text-gray-900">Gym System</h1>

        <div>
            <label for="username" class="mb-1 block text-sm font-medium text-gray-700">Username</label>
            <input wire:model="username" id="username" type="text" autocomplete="username" required autofocus
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900">
            @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-gray-700">Password</label>
            <input wire:model="password" id="password" type="password" autocomplete="current-password" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" wire:loading.attr="disabled"
                class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
            Log in
        </button>
    </form>
</div>