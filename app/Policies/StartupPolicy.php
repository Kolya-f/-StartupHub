<?php

namespace App\Policies;

use App\Models\Startup;
use App\Models\User;

class StartupPolicy
{
    public function update(User $user, Startup $startup): bool
    {
        return $user->id === $startup->user_id;
    }

    public function delete(User $user, Startup $startup): bool
    {
        return $user->id === $startup->user_id;
    }
}
