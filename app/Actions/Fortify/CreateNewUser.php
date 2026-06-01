<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;
use Illuminate\Support\Facades\Mail;
use App\Mail\BienvenidaMail;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'name'             => ['required', 'string', 'max:255'],
            'last_name'        => ['required', 'string', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'document_type_id' => ['nullable', 'exists:documentos,id'],
            'document_number'  => ['nullable', 'string', 'max:20'],
            'email'            => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'         => $this->passwordRules(),
            'terms'            => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        // 1. Creamos el usuario con todos tus campos personalizados
        $user = User::create([
            'name'             => $input['name'],
            'last_name'        => $input['last_name'],
            'phone'            => $input['phone'] ?? null,
            'document_type_id' => $input['document_type_id'] ?? null,
            'document_number'  => $input['document_number'] ?? null,
            'email'            => $input['email'],
            'password'         => Hash::make($input['password']),
        ]);

        // 2. Le asignamos el rol de usuario cliente
        $user->assignRole('user');

        // 3. Disparamos el correo de bienvenida atrapando errores por seguridad
        try {
            Mail::to($user->email)->send(new BienvenidaMail($user->name));
        } catch (\Exception $e) {
            \Log::error("Error enviando correo de bienvenida desde Jetstream Action: " . $e->getMessage());
        }

        // 4. AL FINAL: Retornamos el usuario para que Jetstream complete el inicio de sesión
        return $user;
    }
}