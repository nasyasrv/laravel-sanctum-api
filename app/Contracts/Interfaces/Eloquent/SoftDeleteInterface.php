<?php

namespace App\Contracts\Interfaces\Eloquent;

interface SoftDeleteInterface
{
    public function softDelete(mixed $id): mixed;
}
