<?php

namespace App\Policies;

use App\Models\BienSolicitado;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BienSolicitadoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BienSolicitado $bienSolicitado): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BienSolicitado $bienSolicitado): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BienSolicitado $bienSolicitado): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BienSolicitado $bienSolicitado): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BienSolicitado $bienSolicitado): bool
    {
        return false;
    }
}
