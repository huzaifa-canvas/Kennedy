<?php

namespace App\Policies;

use App\Models\IncomeSource;
use App\Models\User;

class IncomeSourcePolicy
{
    public function view(User $user, IncomeSource $source): bool
    {
        return (int) $source->user_id === (int) $user->id;
    }

    public function update(User $user, IncomeSource $source): bool
    {
        return (int) $source->user_id === (int) $user->id;
    }

    public function delete(User $user, IncomeSource $source): bool
    {
        return (int) $source->user_id === (int) $user->id;
    }
}
