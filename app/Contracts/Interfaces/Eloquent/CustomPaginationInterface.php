<?php

namespace App\Contracts\Interfaces\Eloquent;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface CustomPaginationInterface
{

    public function customPaginate(Request $request, int $pagination = 10 ): LengthAwarePaginator;
}
