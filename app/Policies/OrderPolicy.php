<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    // Lihat detail: buyer pemilik, seller pemilik produk, atau admin
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin()
            || $order->id_buyer === $user->id
            || $order->product->id_seller === $user->id;
    }

    public function actAsBuyer(User $user, Order $order): bool
    {
        return $user->isBuyer() && $order->id_buyer === $user->id;
    }

    public function actAsSeller(User $user, Order $order): bool
    {
        return $user->isSeller() && $order->product->id_seller === $user->id;
    }
}