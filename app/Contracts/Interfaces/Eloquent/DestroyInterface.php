<?php

namespace App\Contracts\Interfaces\Eloquent;

interface DestroyInterface {
    
    public function destroy(int $id): mixed;
}
