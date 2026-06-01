<?php

namespace App\Policies;

use App\Models\Carousel;
use App\Models\User;

class CarouselPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Carousel $carousel): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Carousel $carousel): bool
    {
        return $user->isAdmin();
    }
}