<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'correo_usu' => ['required', 'string'],
        'password' => ['required', 'string'],
    ];
}

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Buscar el usuario por correo
        $usuario = Usuario::where('correo_usu', $this->correo_usu)->first();

        // Verificar existencia y contraseña
        if (! $usuario || ! Hash::check($this->password, $usuario->contra_usu)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'correo_usu' => trans('auth.failed'),
            ]);
        }

        // Verificar estado
        if ($usuario->estado_usu !== 'activo') {
            throw ValidationException::withMessages([
                'correo_usu' => 'Tu cuenta está inactiva. Contacta con el administrador.',
            ]);
        }

        // Autenticar
        Auth::login($usuario, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }


    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('correo_usu')).'|'.$this->ip());
    }
}
