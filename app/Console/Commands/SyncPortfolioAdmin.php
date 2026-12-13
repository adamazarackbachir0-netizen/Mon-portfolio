<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SyncPortfolioAdmin extends Command
{
    protected $signature = 'portfolio:sync-admin';

    protected $description = 'Create or update the portfolio administrator from a password hash on standard input';

    public function handle(): int
    {
        $email = config('portfolio.admin_email');
        $passwordHash = trim(stream_get_contents(STDIN));
        $hashInfo = password_get_info($passwordHash);

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('The configured admin email address is invalid.');

            return self::FAILURE;
        }

        if (($hashInfo['algoName'] ?? 'unknown') !== 'bcrypt') {
            $this->error('A bcrypt password hash must be provided on standard input.');

            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Portfolio administrator',
                'password' => $passwordHash,
                'is_admin' => true,
            ],
        );

        $this->info('Portfolio administrator account synchronized.');

        return self::SUCCESS;
    }
}
