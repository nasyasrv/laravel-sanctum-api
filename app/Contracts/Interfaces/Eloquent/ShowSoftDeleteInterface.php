<?php

namespace App\Contracts\Interfaces\Eloquent;

interface ShowSoftDeleteInterface
{
    public function showSoftDelete(mixed $id): mixed;
}
