<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProvisionAdminsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'aocc:provision-admins
                            {--username=* : One or more admin usernames (e.g. --username=admin1 --username=admin2)}
                            {--name=* : Matching display names (optional)}
                            {--password= : Shared password for non-interactive setups (avoid in shell history when possible)}';

    /**
     * @var string
     */
    protected $description = 'Create or update active AOCC admin accounts securely from the CLI without storing credentials in seeders.';

    public function handle(): int
    {
        /** @var list<string> $usernames */
        $usernames = array_values(array_filter(array_map('trim', (array) $this->option('username'))));
        /** @var list<string> $names */
        $names = array_values(array_map('trim', (array) $this->option('name')));
        $providedPassword = $this->option('password');

        if ($usernames === []) {
            $inputUsername = trim((string) $this->ask('Username admin baru/update'));

            if ($inputUsername === '') {
                $this->error('Username tidak boleh kosong.');

                return self::FAILURE;
            }

            $usernames = [$inputUsername];
        }

        foreach ($usernames as $index => $rawUsername) {
            $username = Str::lower(trim($rawUsername));

            if (! preg_match('/^[a-z0-9._-]{3,60}$/', $username)) {
                $this->error("Username '{$rawUsername}' tidak valid (gunakan 3-60 huruf kecil, angka, titik, garis bawah, atau tanda hubung).");

                return self::FAILURE;
            }

            $displayName = $names[$index] ?? '';

            if ($displayName === '') {
                if ($this->input->isInteractive() && ! is_string($providedPassword)) {
                    $displayName = trim((string) $this->ask("Nama tampilan untuk {$username}", Str::headline($username)));
                } else {
                    $displayName = Str::headline($username);
                }
            }

            $password = is_string($providedPassword) && $providedPassword !== ''
                ? $providedPassword
                : (string) $this->secret("Password untuk {$username} (minimal 10 karakter)");

            if (mb_strlen($password) < 10) {
                $this->error("Password untuk {$username} harus minimal 10 karakter.");

                return self::FAILURE;
            }

            User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $displayName,
                    'password' => Hash::make($password),
                    'is_active' => true,
                ]
            );

            $this->info("Akun admin '{$username}' berhasil disiapkan dan diaktifkan.");
        }

        return self::SUCCESS;
    }
}
