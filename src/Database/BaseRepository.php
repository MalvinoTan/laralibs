<?php

namespace PsiMikroskil\Laralibs\Database;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;
use PsiMikroskil\Laralibs\Database\Exceptions\QueryNotFoundException as NotFoundException;
use stdClass;
use Throwable;

/**
 * @deprecated This repository is no longer updated, please use PsiMikroskil\Laralibs\Database\Repository instead
 */
class BaseRepository
{
    /**
     * Main Table Name for Repositories
     *
     * @var string $tableName
     */
    protected string $tableName;

    /**
     * Main Connection Name for Repositories
     *
     * @var string $connectionName
     */
    protected string $connectionName;

    /**
     * Object constructor
     *
     * @return void
     */
    public function __construct()
    {
        if (!isset($this->tableName)) $this->table($this->defineTableName());

        if (!isset($this->connectionName)) $this->connection($this->defineConnectionName());

        $this->connectionName = $this->connectionName ?? $this->defineConnectionName();

        if (method_exists($this, 'boot')) app()->call([$this, 'boot']);
    }

    /**
     * Set table name
     *
     * @param string $tableName
     * @return $this
     */
    public function table(string $tableName): self
    {
        $this->tableName = $tableName;

        return $this;
    }

    /**
     * Define default table name based by class namespace
     *
     * @return string
     */
    public function defineTableName(): string
    {
        return camel_to_snake(get_class_name(get_called_class(), 'Repository'));
    }

    /**
     * Set connection name
     *
     * @param string $connectionName
     * @return $this
     */
    public function connection(string $connectionName): self
    {
        $this->connectionName = $connectionName;

        return $this;
    }

    /**
     * Define default connection name based by class namespace
     *
     * @return string
     */
    public function defineConnectionName(): string
    {
        return camel_to_snake(get_class_current_directory(get_called_class()));
    }

    /**
     * Find multiple data -> for collection usage
     *
     * @param array $selects
     * @param array $parameters
     * @param array $orders
     * @param array $groups
     * @param string|null $limit
     * @param int|null $offset
     * @param array $specialParameters
     * @return array
     */
    public function findManyBy(array $selects = [], array $parameters = [], array $orders = [], array $groups = [], ?string $limit = null, ?int $offset = null, array $specialParameters = []): array
    {
        $query = $this->find($selects, $parameters, $orders, $groups, $specialParameters);

        $this->addDefaultJoin($query);
        $totalData = $query->count();

        $this->addLimit($query, $limit, $offset);

        $result['data'] = $query->get();
        $result['total'] = $totalData;

        return $result;
    }

    /**
     * Build query to get data from database
     *
     * @param array $selects
     * @param array $parameters
     * @param array $orders
     * @param array $groups
     * @param array $specialParameters
     * @return Builder
     */
    public function find(array $selects = [], array $parameters = [], array $orders = [], array $groups = [], array $specialParameters = []): Builder
    {
        $selects = $this->buildSelects($selects);
        $query = DB::connection($this->connectionName ?? config('database.default'))->table($this->tableName)->select($selects);

        $this->addParameters($query, $parameters);
        $this->addOrders($query, $orders);
        $this->addGroups($query, $groups);
        $this->addSpecialParameters($query, $specialParameters);

        if (empty($selects)) $this->addDefaultSelect($query);

        return $query;
    }

    /**
     * Set tablename as default select table
     *
     * @param array $selects
     * @return array
     */
    protected function buildSelects(array $selects = []): array
    {
        $result = [];
        foreach ($selects as $select) {

            if ($select instanceof Expression) {
                $result[] = $select;
                continue;
            }

            $result[] = !str_contains($select, '.') ? $this->tableName . '.' . $select : $select;
        }
        return $result;
    }

    /**
     * Add parameters to query
     *
     * @param Builder $queryBuilder
     * @param array $parameters
     * @param string|null $tableName
     * @return void
     */
    protected function addParameters(Builder $queryBuilder, array $parameters = [], ?string $tableName = null): void
    {
        foreach ($parameters as $key => $value) {
            if (count(explode('.', $key)) <= 1) $key = $tableName ?? $this->tableName . '.' . $key;

            if (is_array($value)) {
                foreach ($value as $parameter) $this->buildParamQuery($queryBuilder, $key, $parameter);
            } else $this->buildParamQuery($queryBuilder, $key, $value);
        }
    }

    /**
     * Build parameter query
     *
     * @param $queryBuilder
     * @param $key
     * @param $value
     * @return void
     */
    protected function buildParamQuery($queryBuilder, $key, $value): void
    {
        [$operator, $actualValue] = Query::parseQueryValue($value);

        if ($operator === 'null') {
            $actualValue == 'true' ? $queryBuilder->whereNull($key) : $queryBuilder->whereNotNull($key);
        } else if (strtoupper($operator) === 'IN') {
            if (in_array('null', $actualValue)) {
                unset($actualValue[array_search('null', $actualValue)]);
                $queryBuilder->where(function ($q) use ($key, $actualValue) {
                    $q->whereNull($key)->orWhereIn($key, $actualValue);
                });
            } else {
                $queryBuilder->whereIn($key, $actualValue);
            }
        } else {
            $queryBuilder->where($key, $operator, $actualValue);
        }
    }

    /**
     * Add ordering method to query
     *
     * @param Builder $query
     * @param array $orders
     * @return void
     */
    protected function addOrders(Builder $query, array $orders): void
    {
        foreach ($orders as $key => $value) {
            $query->orderBy(!str_contains($key, '.') ? $this->tableName . '.' . $key : $key, $value);
        }
    }

    /**
     * Add grouping method to query
     *
     * @param Builder $query
     * @param $groups
     * @return void
     */
    protected function addGroups(Builder $query, $groups): void
    {
        foreach ($groups as $value) {
            $query->groupBy(!str_contains($value, '.') ? $this->tableName . '.' . $value : $value);
        }
    }

    /**
     * Add special parameters to query, if given
     *
     * @param Builder $query
     * @param array $specialParameters
     * @return void
     */
    protected function addSpecialParameters(Builder $query, array $specialParameters = []): void
    {
        // Todo: add something if the request have some kind of special parameters
    }

    /**
     * Add default select to query
     *
     * @param Builder $query
     * @return void
     */
    protected function addDefaultSelect(Builder $query): void
    {
        $query->addSelect(method_exists($this, 'defaultSelect') ? $this->defaultSelect() : [$this->tableName . '.*']);
    }

    /**
     * Add default join table to query
     *
     * @param Builder $query
     * @return void
     */
    protected function addDefaultJoin(Builder $query): void
    {
        // Todo: add your default table join in here
    }

    /**
     * Add limit to showing data in query
     *
     * @param Builder $query
     * @param string|null $limit
     * @param int|null $offset
     * @return void
     */
    protected function addLimit(Builder $query, ?string $limit, ?int $offset): void
    {
        if ($limit != 'all') $query->limit($limit ?? 10)->offset($offset ?? 0);
    }

    /**
     * Find One Record By id
     *
     * @param int $id
     * @param array $selects
     * @param bool $allow_null
     * @return stdClass|null
     * @throws NotFoundException
     */
    public function findById(int $id, array $selects = [], bool $allow_null = false): ?stdClass
    {
        return $this->findOneBy(selects: $selects, parameters: ['id' => $id], allow_null: $allow_null);
    }

    /**
     * Find only on data
     *
     * @param array $selects
     * @param array $parameters
     * @param bool $allow_null
     * @return stdClass|null
     * @throws NotFoundException
     */
    public function findOneBy(array $selects = [], array $parameters = [], bool $allow_null = false): ?stdClass
    {
        $query = $this->find($selects, $parameters);
        $this->addDefaultJoin($query);
        $result = $query->first();

        if (!$result && !$allow_null) throw new NotFoundException('Data ' . $this->tableName . ' dengan parameter yang diberikan tidak ditemukan');
        return $result;
    }

    /**
     * @return bool
     * @throws Throwable
     */
    public function truncate(): bool
    {
        DB::connection($this->connectionName)->beginTransaction();
        try {
            $this->builder()->truncate();
        } catch (Throwable $exception) {
            DB::connection($this->connectionName)->rollBack();

            throw $exception;
        }
        return true;
    }

    /**
     * Create builder
     *
     * @return Builder
     */
    public function builder(): Builder
    {
        return DB::connection($this->connectionName)->table($this->tableName);
    }

    /**
     * @param $data
     * @return int
     * @throws Throwable
     */
    public function create($data): int
    {
        DB::connection($this->connectionName)->beginTransaction();
        try {
            $result = $this->builder()->insertGetId($data);
            DB::connection($this->connectionName)->commit();
            return $result;
        } catch (Throwable $exception) {
            DB::connection($this->connectionName)->rollBack();

            throw $exception;
        }
    }
}