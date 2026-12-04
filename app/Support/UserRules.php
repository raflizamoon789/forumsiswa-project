<?php

namespace App\Support;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRules
{
    public static function name(): array
    {
        return ['required', 'string', 'min:3', 'max:100'];
    }

    public static function nis(?int $ignore = null): array
    {
        return ['required', 'regex:/^[0-9]{1,20}$/', Rule::unique('users', 'nis')->ignore($ignore)];
    }

    public static function username(?int $ignore = null): array
    {
        return ['required', 'alpha_dash', 'min:4', 'max:20', Rule::unique('users', 'username')->ignore($ignore)];
    }

    public static function email(?int $ignore = null): array
    {
        return ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($ignore)];
    }

    public static function password(bool $required = true): array
    {
        return [$required ? 'required' : 'nullable', 'max:20', Password::min(8)->letters()->numbers()];
    }
}
