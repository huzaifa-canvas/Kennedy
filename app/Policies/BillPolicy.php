<?php

namespace App\Policies;

use App\Models\Bill;
use App\Models\User;

class BillPolicy
{
    public function view(User $user, Bill $bill): bool
    {
        return (int) $bill->user_id === (int) $user->id;
    }

    public function update(User $user, Bill $bill): bool
    {
        return (int) $bill->user_id === (int) $user->id;
    }

    public function delete(User $user, Bill $bill): bool
    {
        return (int) $bill->user_id === (int) $user->id;
    }
}
