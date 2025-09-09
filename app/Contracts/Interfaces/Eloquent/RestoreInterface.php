<?php

namespace App\Contracts\Interfaces\Eloquent;

interface RestoreInterface
{
    public function restore(int $id): mixed;
}
