<?php

namespace App\Repositories\Interfaces;

interface CartRepositoryInterface
{
    public function create(int $userId);

    public function get(int $userId);
}
