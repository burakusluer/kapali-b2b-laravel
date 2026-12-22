<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function view(User $user, Reservation $reservation): bool
    {
        return $user->company_id === $reservation->buyer_company_id
            || $user->company_id === $reservation->seller_company_id;
    }

    public function create(User $user): bool
    {
        return $user->company_id !== null;
    }
}
