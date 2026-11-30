<?php

namespace App\Policies;

use App\Models\BillOccurrence;
use App\Models\User;

class BillOccurrencePolicy
{
    public function view(User $user, BillOccurrence $occurrence): bool
    {
        return (int) $occurrence->user_id === (int) $user->id;
    }

    public function update(User $user, BillOccurrence $occurrence): bool
    {
        return (int) $occurrence->user_id === (int) $user->id;
    }
}
