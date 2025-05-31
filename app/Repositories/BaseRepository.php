<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Throwable;

abstract class BaseRepository
{
    public function __construct(protected Model $model) {}

    public function list(): LengthAwarePaginator
    {
        return $this->model->newQuery()->paginate();
    }

    public function search(?array $search = []): LengthAwarePaginator
    {
        $builder = $this->model->newQuery();

        if ($search) {
            foreach ($search as $key => $value) {
                $builder->where($key, 'like', "%$value%");
            }
        }

        return $builder->paginate();
    }

    public function getById(int|string $id, ?array $with = []): Model
    {
        return $this->model->newQuery()
            ->with($with)
            ->where('id', $id)
            ->firstOrFail();
    }

    /**
     * @throws Throwable
     */
    public function store(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            return $this->model
                ->newQuery()
                ->create($data);
        });
    }

    /**
     * Update a record.
     *
     * @throws Throwable
     */
    public function update(array $data, Model $model): Model
    {
        return DB::transaction(function () use ($data, $model) {
            $model->update($data);
            $model->fresh();

            return $model;
        });
    }

    /**
     * Delete a record.
     */
    public function destroy(int|string $id): Model
    {
        $model = $this->getById($id);
        $model->delete();

        return $model;
    }

    /**
     * Restore a record.
     */
    public function restore(int|string $id): Model
    {
        $deletedModel = $this->model
            ->newQuery()
            ->onlyTrashed()
            ->findOrFail($id);

        $deletedModel->restore();

        return $deletedModel;
    }
}
