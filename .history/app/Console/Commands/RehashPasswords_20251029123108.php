<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class RehashPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:rehash-passwords {--password=111 : The default password to set for all users}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rehash all user passwords that are not properly hashed with bcrypt';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $defaultPassword = $this->option('password');

        $users = User::all();
        $count = 0;

        foreach ($users as $user) {
            // Check if password is properly hashed (bcrypt hashes start with $2y$ and are 60 chars)
            if (!$user->password || strlen($user->password) !== 60 || !str_starts_with($user->password, '$2y$')) {
                // Password is not properly hashed, rehash it with bcrypt
                $user->password = bcrypt($defaultPassword);
                $user->save();
                $count++;

                $this->info("Rehashed password for user: {$user->email}");
            }
        }

        if ($count === 0) {
            $this->info('All passwords are already properly hashed.');
        } else {
            $this->info("Successfully rehashed {$count} user password(s) to: {$defaultPassword}");
        }

        return 0;
    }
}

