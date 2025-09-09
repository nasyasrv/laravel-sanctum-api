<?php

namespace App\Contracts\Interfaces\Eloquent;

interface ShowSlugInterface
{
    public function showSlug(string $slug): mixed;
}
