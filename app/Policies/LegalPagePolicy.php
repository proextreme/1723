<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\LegalPage;
use App\Models\User;

/**
 * The legal pages are fixed (created by the migration), so they can be viewed
 * and edited by any Content Administrator but never created or deleted.
 */
class LegalPagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::ContentAdministrator);
    }

    public function view(User $user, LegalPage $legalPage): bool
    {
        return $user->hasRole(UserRole::ContentAdministrator);
    }

    public function update(User $user, LegalPage $legalPage): bool
    {
        return $user->hasRole(UserRole::ContentAdministrator);
    }
}
