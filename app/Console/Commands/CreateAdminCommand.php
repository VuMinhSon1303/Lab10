<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an administrator account';

    public function handle(): int
    {
        $details = [
            'admin_email' => $this->ask('Admin email'),
            'admin_name' => $this->ask('Admin name'),
            'admin_phone' => $this->ask('Admin phone'),
        ];

        $validator = Validator::make($details, [
            'admin_email' => ['required', 'email', 'max:255', 'unique:tbl_admin,admin_email'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_phone' => ['required', 'string', 'max:30'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 8 characters)');
        $passwordValidator = Validator::make(['password' => $password], [
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($passwordValidator->fails()) {
            foreach ($passwordValidator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if ($password !== $this->secret('Confirm password')) {
            $this->error('The passwords do not match.');

            return self::FAILURE;
        }

        Admin::create([
            ...$details,
            'admin_password' => $password,
        ]);

        $this->info('Administrator account created.');

        return self::SUCCESS;
    }
}
