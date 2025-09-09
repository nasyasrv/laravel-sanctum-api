<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\CategoryInterface;
use App\Models\category;

class CategoryRepository extends BaseRepository implements CategoryInterface
{
    public function __construct(category $category)
    {
        $this->model = $category;
    }

    public function get(): mixed
    {
        return $this->model->all();
    }

    public function find(int $id): mixed
    {
        return $this->model->query()->findOrFail($id);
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
        return $this->model->findOrFail($id)->update($data);

    }

    public function destroy(int $id): mixed
    {
        return $this->model->query()->findOrFail($id)->destroy($id);
    }
}
