<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\BaseInterface;

interface WorkerInterface extends BaseInterface
{
    public function getByUser();
    public function findByUser($id);
}

