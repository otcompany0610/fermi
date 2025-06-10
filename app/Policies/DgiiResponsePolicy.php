<?php

namespace App\Policies;

use App\Enums\Action;
use App\Enums\Model;
use App\Models\Company;
use App\Models\DgiiResponse;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DgiiResponsePolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo(combine_permissions(Model::DGII_RESPONSE, Action::VIEW_ANY));
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DgiiResponse $dgiiResponse): bool
    {
        return $user->hasPermissionTo(combine_permissions(Model::DGII_RESPONSE, Action::VIEW));
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo(combine_permissions(Model::DGII_RESPONSE, Action::CREATE));
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DgiiResponse $dgiiResponse): bool
    {
        return $user->hasPermissionTo(combine_permissions(Model::DGII_RESPONSE, Action::UPDATE));
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DgiiResponse $dgiiResponse): bool
    {
        return $user->hasPermissionTo(combine_permissions(Model::DGII_RESPONSE, Action::DELETE));
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, DgiiResponse $dgiiResponse): bool
    {
        return $user->hasPermissionTo(combine_permissions(Model::DGII_RESPONSE, Action::RESTORE));
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, DgiiResponse $dgiiResponse): bool
    {
        return $user->hasPermissionTo(combine_permissions(Model::DGII_RESPONSE, Action::FORCE_DELETE));
    }
}
