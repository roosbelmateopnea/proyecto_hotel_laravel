<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'name'            => ['required', 'string', 'max:255'],
            'last_name'       => ['required', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'document_type_id'=> ['nullable', 'exists:documentos,id'],
            'document_number' => ['nullable', 'string', 'max:20'],
            'email'           => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'        => $this->passwordRules(),
            'terms'           => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $user = User::create([
            'name'             => $input['name'],
            'last_name'        => $input['last_name'],
            'phone'            => $input['phone'] ?? null,
            'document_type_id' => $input['document_type_id'] ?? null,
            'document_number'  => $input['document_number'] ?? null,
            'email'            => $input['email'],
            'password'         => Hash::make($input['password']),
        ]);

        // Asignar rol 'user' automáticamente al registrarse
        $user->assignRole('user');

        return $user;
    }
}