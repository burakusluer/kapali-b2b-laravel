<?php

namespace App\Policies;

use App\Models\Demand;
use App\Models\Offer;
use App\Models\User;

class OfferPolicy
{
    public function view(User $user, Offer $offer): bool
    {
        $companyId = $user->company_id;

        return $offer->company_id === $companyId || $offer->demand->company_id === $companyId;
    }

    public function create(User $user, Demand $demand): bool {
        if ($user->company_id === null) {
            return false;
        }
        // Kendi talebine teklif veremez.
        if ($user->company_id === $demand->company_id) {
            return false;
        }
        // Kapalı talebe teklif verilemez.
        if ($demand->status !== 'open') {
            return false;
        }
        // Süresi geçmiş talebe teklif verilemez.
        if ($demand->expires_at->isPast()) {
            return false;
        }
        return true;
    }

    public function accept(User $user, Offer $offer): bool {
        return $user->company_id === $offer->demand->company_id
            && $offer->status === 'open'
            && $offer->demand->status ==='open';
    }

    public function reject(User $user, Offer $offer): bool {
        return $user->company_id === $offer->demand->company_id
            && $offer->status === 'open'
            && $offer->demand->status === 'open';
    }

    public function update(User $user, Offer $offer): bool
    {
        return $offer->company_id === $user->company_id;
    }
}
