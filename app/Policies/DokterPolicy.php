<?php

namespace App\Policies;

use App\Models\Dokter;
use App\Models\User;

class DokterPolicy
{
    public function update(User $user, Dokter $dokter): bool
    {
        return in_array($user->role, ['admin', 'petugas'], true);
    }

    public function delete(User $user, Dokter $dokter): bool
    {
        return $user->role === 'admin';
    }
}