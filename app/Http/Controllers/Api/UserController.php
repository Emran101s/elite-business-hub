<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends ResourceController
{
    protected string $model = User::class;

    protected string $writeAbility = 'manage-users';

    protected string $deleteAbility = 'manage-users';

    protected array $bulkFields = ['status'];

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($record)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'status' => ['required', Rule::in(User::STATUSES)],
            'team' => ['nullable', 'string', 'max:100'],
            'password' => [$record ? 'nullable' : 'required', 'string', Password::min(12)],
        ];
    }

    protected function present(Model $record): array
    {
        return [
            ...$record->only(['id', 'name', 'email', 'role', 'status', 'team']),
            'role_label' => User::ROLES[$record->role] ?? $record->role,
            'access' => $record->isAdmin() ? 'Full access' : 'Add and edit; users view only',
        ];
    }

    protected function persist(Model $record, array $data): void
    {
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        parent::persist($record, $data);
    }

    protected function guardDelete(Collection $records): void
    {
        if ($records->contains('id', auth()->id())) {
            throw ValidationException::withMessages(['ids' => 'You cannot delete your own account.']);
        }
    }

    protected function verify(): void
    {
        if (! User::where('role', 'admin')->where('status', '!=', 'Inactive')->exists()) {
            throw ValidationException::withMessages(['role' => 'At least one active administrator is required.']);
        }
    }
}
