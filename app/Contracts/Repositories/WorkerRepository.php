<?php

namespace App\Contracts\Repositories;

use App\Models\worker;
use Illuminate\Support\Facades\Auth;
use App\Contracts\Interfaces\WorkerInterface;

class WorkerRepository extends BaseRepository implements WorkerInterface
{
    public function __construct(worker $worker)
    {
        $this->model = $worker;
    }

    public function get(): mixed
    {
        return $this->model->all();
    }

    public function getByUser()
    {
        return $this->model->where('user_id', Auth::id())->get();
    }

    public function find(int $id): mixed
    {
        return $this->model->query()->findOrFail($id);
    }

    public function findByUser($id)
    {
        return $this->model->where('id', $id)->where('user_id', Auth::id())->first();
    }

    public function store(array $data): mixed
    {
        return $this->model->create($data);
    }

    public function show(int $id): mixed
    {
        return $this->model->query()->findOrFail($id);
    }

    public function update(mixed $id, array $data): mixed
    {
        return $this->model->query()->findOrFail($id)->update($data);

    }

    public function destroy(int $id): mixed
    {
        return $this->model->query()->findOrFail($id)->destroy($id);
    }
}
