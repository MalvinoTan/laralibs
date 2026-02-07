<?php

namespace PsiMikroskil\Laralibs\Database\Traits;

use Illuminate\Support\Collection;
use PsiMikroskil\Laralibs\Database\Model;
use stdClass;

trait EloquentRepository
{
    /**
     * Current used eloquent model
     *
     * @var Model $model
     */
    protected Model $model;

    /**
     * Perform find many by using eloquent model
     *
     * @param array $selects
     * @param array $parameters
     * @param array $orders
     * @param string|null $limit
     * @param int|null $offset
     * @return Collection
     */
    public function eloquentFindManyBy(array $selects = [], array $parameters = [], array $orders = [], ?string $limit = null, ?int $offset = null): Collection
    {
        $this->eloquentCreateFindQuery($selects, $parameters, $orders);
        $total = $this->builder->count();

        $result = $this->addLimitClause($limit)->addOffsetClause($offset)->builder()->get();
        $result['total'] = $total;
        return $result;
    }

    /**
     * Create find query using eloquent model
     *
     * @param array $selects
     * @param array $parameters
     * @param array $orders
     * @return $this
     */
    public function eloquentCreateFindQuery(array $selects = [], array $parameters = [], array $orders = []): static
    {
        return $this->useEloquent()->addDefaultSelect($selects)->addWhereClause($parameters)->addOrderByClause($orders);
    }

    /**
     * Use eloquent as main query builder
     *
     * @param Model|null $model
     * @return $this
     */
    public function useEloquent(Model $model = null): static
    {
        if (is_null($model)) {
            $model = $this->model;
        } else {
            $this->model = $model;
        }

        $this->builder = $model->newQuery();
        return $this;
    }

    /**
     * @param array $selects
     * @param array $parameters
     * @return stdClass|null
     */
    public function findOneEloquentBy(array $selects = [], array $parameters = []): ?StdClass
    {
        return $this->eloquentCreateFindQuery($selects, $parameters)->builder->firstOrFail();
    }
}