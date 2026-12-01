<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DecryptPassword extends Command
{
    protected $signature = 'password:decrypt {email? : Email user (kosongkan untuk menampilkan semua)}';

    protected $description = 'Decrypt kolom password_encrypted dari database (khusus admin, lewat terminal)';

    public function handle(): int
    {
        $query = DB::table('users')
            ->select('id', 'name', 'email', 'password_encrypted')
            ->orderBy('id');

        if ($email = $this->argument('email')) {
            $query->where('email', $email);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            $this->warn('Tidak ada data.');
            return self::SUCCESS;
        }

        foreach ($users as $user) {
            try {
                $plain = $user->password_encrypted
                    ? Crypt::decryptString($user->password_encrypted)
                    : '(kosong)';
            } catch (DecryptException $e) {
                $plain = '(gagal: APP_KEY berbeda atau data rusak)';
            }

            $this->line("ID               : {$user->id}");
            $this->line("Nama             : {$user->name}");
            $this->line("Email            : {$user->email}");
            $this->line('Terenkripsi (DB) : ' . Str::limit((string) $user->password_encrypted, 70));
            $this->info("Hasil decrypt    : {$plain}");
            $this->line(str_repeat('-', 60));
        }

        return self::SUCCESS;
    }
}
