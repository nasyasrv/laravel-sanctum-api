<?php

namespace App\Contracts\Interfaces\Eloquent;

interface GetWhereInterface
{
    public function getWhere(array $data): mixed;
}
