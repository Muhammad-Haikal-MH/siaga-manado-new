<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthMockService
{
    public function getCurrentUser(): array
    {
        /** @var User|null $account */
        $account = Auth::user();
        if (!$account) {
            return [
                'id' => '', 'name' => '', 'shortName' => '', 'username' => '',
                'initials' => '', 'avatarInitial' => '', 'email' => '',
                'phone' => '', 'role' => 'Tamu', 'verified' => false, 'address' => '', 'avatarUrl' => null,
            ];
        }

        return [
            'id' => (string) $account->id,
            'name' => $account->name,
            'shortName' => $account->shortName(),
            'username' => $account->email,
            'initials' => $account->initials(),
            'avatarInitial' => $account->initials(),
            'email' => $account->email,
            'phone' => $account->phone ?? '',
            'role' => $account->roleLabel(),
            'verified' => $account->email_verified_at !== null,
            'address' => $account->address ?? '',
            'avatarUrl' => $account->avatar_path ? Storage::disk('public')->url($account->avatar_path) : null,
        ];
    }

    public function updateProfile(array $data, ?User $user = null): array
    {
        /** @var User $account */
        $account = $user ?? Auth::user();
        $changes = ['name' => trim($data['name']), 'phone' => trim($data['phone'])];
        if (isset($data['avatar'])) {
            $newPath = $data['avatar']->store('avatars', 'public');
            $oldPath = $account->avatar_path;
            $changes['avatar_path'] = $newPath;
            $account->update($changes);
            if ($oldPath) Storage::disk('public')->delete($oldPath);
        } else {
            $account->update($changes);
        }

        return $this->getCurrentUser();
    }
}
