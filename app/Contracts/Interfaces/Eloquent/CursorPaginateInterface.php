<?php

namespace App\Contracts\Interfaces\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Pagination\CursorPaginator;

interface CursorPaginateInterface
{
    public function cursorPaginate(int $perPage = 15, array $columns = ['*'], string $cursorName = 'cursor', $cursor = null, Request $request):CursorPaginator;
}
