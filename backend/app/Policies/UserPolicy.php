<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(?User $authUser, User $targetUser): bool
    {
        // Semua bisa lihat profil publik
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $authUser, User $targetUser): bool
    {
        // Admin bisa update semua, user hanya diri sendiri
        return $authUser->isAdmin() || $authUser->id === $targetUser->id;
    }

    public function delete(User $authUser, User $targetUser): bool
    {
        // Tidak boleh hapus diri sendiri
        return $authUser->isAdmin() && $authUser->id !== $targetUser->id;
    }

    public function updateRole(User $user): bool
    {
        return $user->isAdmin();
    }

    public function toggleActive(User $user): bool
    {
        return $user->isAdmin();
    }
}