<?php

namespace App\Contracts\Interfaces\Eloquent;

interface GetOldestInterface
{
    public function getOldest(string $id): mixed;
}
