<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->company_id === $order->buyer_company_id
            || $user->company_id === $order->seller_company_id;
    }

    public function complete(User $user, Order $order): bool
    {
        return $user->company_id === $order->buyer_company_id
            || $user->company_id === $order->seller_company_id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $user->company_id === $order->buyer_company_id
            || $user->company_id === $order->seller_company_id;
    }
}
