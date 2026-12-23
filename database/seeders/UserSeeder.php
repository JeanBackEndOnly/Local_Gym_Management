<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Default accounts, one per role.
     *
     * @var array<string, string> username => role
     */
    private const ACCOUNTS = [
        'admin' => 'Admin',
        'cashier' => 'Cashier',
    ];

    /**
     * Create the default accounts with random passwords.
     * Existing accounts are left untouched, so re-running is safe.
     */
    public function run(): void
    {
        $created = [];

        foreach (self::ACCOUNTS as $username => $role) {
            if (User::where('username', $username)->exists()) {
                $this->command?->warn("User '{$username}' already exists. Skipped.");

                continue;
            }

            $password = Str::password(16, symbols: false);

            User::create([
                'username' => $username,
                'password' => $password, // hashed by the model cast
                'user_role' => $role,
                'status' => 'Active',
            ]);

            $created[] = [$username, $role, $password];
        }

        if ($created !== []) {
            $this->command?->info('Save these passwords now. They will not be shown again.');
            $this->command?->table(['Username', 'Role', 'Password'], $created);
        }
    }
}