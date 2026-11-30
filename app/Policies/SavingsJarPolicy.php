<?php

namespace App\Policies;

use App\Models\SavingsJar;
use App\Models\User;

class SavingsJarPolicy
{
    public function view(User $user, SavingsJar $jar): bool
    {
        return (int) $jar->user_id === (int) $user->id;
    }

    public function update(User $user, SavingsJar $jar): bool
    {
        return (int) $jar->user_id === (int) $user->id;
    }

    public function delete(User $user, SavingsJar $jar): bool
    {
        return (int) $jar->user_id === (int) $user->id;
    }
}
