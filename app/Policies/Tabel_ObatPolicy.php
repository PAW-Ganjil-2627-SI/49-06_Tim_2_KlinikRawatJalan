<?php

namespace App\Policies;

use App\Models\Tabel_Obat;
use App\Models\User;

class Tabel_ObatPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Tabel_Obat $obat): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Tabel_Obat $obat): bool
    {
        return in_array($user->role, ['admin', 'petugas'], true);
    }

    public function delete(User $user, Tabel_Obat $obat): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Tabel_Obat $obat): bool
    {
        return false;
    }

    public function forceDelete(User $user, Tabel_Obat $obat): bool
    {
        return false;
    }
}
