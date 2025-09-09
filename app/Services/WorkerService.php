<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\workerCreateRequest;
use App\Contracts\Repositories\WorkerRepository;
use App\Http\Requests\workerUpdateRequest;

class WorkerService
{
    private WorkerRepository $workerRepository;

    public function __construct(WorkerRepository $workerRepository)
    {
        $this->workerRepository = $workerRepository;
    }

    public function store(workerCreateRequest $request)
    {
        $validate = $request->validated();

        return [
            'workers' => [
                'user_id' => Auth::id(),
                'phone' => $validate['phone'],
                'address' => $validate['address'],
                'position' => $validate['position'],
                'description' => $validate['description']
            ],
        ];
    }

    public function update(workerUpdateRequest $request)
    {
        $validate = $request->validated();

        $dataWorkerUpdate = [
            'user_id' => Auth::id(),
            'phone' => $validate['phone'],
            'address' => $validate['address'],
            'position' => $validate['position'],
            'description' => $validate['description']
        ];

        return [
            'workers' => $dataWorkerUpdate
        ];
    }
}
