<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('admin:create')]
#[Description('Створити адміна або змінити йому пароль')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = text('Пошта для входу', required: true, validate: ['email' => 'required|email']);
        $password = password('Пароль (від 10 символів)', required: true, validate: ['password' => 'required|min:10']);

        User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => Hash::make($password)]);

        $this->components->info('Готово. Вхід: '.route('admin.login'));

        return self::SUCCESS;
    }
}
