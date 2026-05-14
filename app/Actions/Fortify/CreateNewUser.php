<?php

namespace App\Actions\Fortify;

use App\Models\Usuario\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): Usuario
    {
        Validator::make($input, [
            'codigo' => ['required', 'string', 'max:50', 'unique:pfp_usuarios,codigo'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:pfp_usuarios,email'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return Usuario::create([
            'codigo' => $input['codigo'],
            'name' => $input['name'],
            'email' => $input['email'] ?? null,
            'password' => Hash::make($input['password']),
            'rol' => 1,
            'activo' => true,
        ]);
    }
}