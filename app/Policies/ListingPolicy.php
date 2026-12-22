<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function view(User $user, Listing $listing): bool
    {
        return $user->company_id === $listing->company_id;
    }

    public function create(User $user): bool
    {
        return $user->company_id !== null;
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->company_id === $listing->company_id;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $user->company_id === $listing->company_id;
    }
}
