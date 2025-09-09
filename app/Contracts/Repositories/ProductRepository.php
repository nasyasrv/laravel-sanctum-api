<?php

namespace App\Contracts\Repositories;

use App\Models\product;
use App\Contracts\Interfaces\ProductInterface;

class ProductRepository extends BaseRepository implements ProductInterface
{
    public function __construct(product $product)
    {
        $this->model = $product;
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
        return $this->model->query()->findOrFail($id)->update($data);

    }

    public function destroy(int $id): mixed
    {
        return $this->model->query()->findOrFail($id)->destroy($id);
    }
}
