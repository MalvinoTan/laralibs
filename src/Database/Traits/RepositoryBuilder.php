<?php

namespace PsiMikroskil\Laralibs\Database\Traits;

use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PsiMikroskil\Laralibs\Database\Exceptions\EmptyWhereClauseException;
use PsiMikroskil\Laralibs\Database\Exceptions\QueryNotFoundException;
use stdClass;
use Throwable;

trait RepositoryBuilder
{
    /**
     * Query builder instance
     *
     * @var Builder $builder
     */
    protected Builder $builder;

    /**
     * @var bool $default_join_is_integrated
     */
    protected bool $default_join_is_integrated = false;

    /**
     * parameter separator token
     *
     * @var string $parameter_separator
     */
    protected string $parameter_separator = '|';

    /**
     * @var string $table_name
     */
    protected string $table_name;

    /**
     * Separator token for in query
     *
     * @var string $in_query_separator
     */
    protected string $in_query_separator = ";";

    /**
     * Current database connection name used by this repository
     *
     * @var string $connection_name
     */
    protected string $connection_name;

    /**
     * Current connection used by this repository
     *
     * @var Connection $connection
     */
    protected Connection $connection;

    /**
     * Suffix of repository file
     *
     * @var string $repository_file_suffix
     */
    protected string $repository_file_suffix = "Repository";

    /**
     * @param array $selects
     * @param array $where
     * @param string|array $order_by
     * @param string|array $group_by
     * @param string|null $limit
     * @param int|null $offset
     * @param array $special_parameters
     * @param bool $distinct
     * @return Collection
     */
    public function find(array $selects = [], array $where = [], string|array $order_by = [], string|array $group_by = [], ?string $limit = null, ?int $offset = null, array $special_parameters = [], bool $distinct = true): Collection
    {
        if (empty($selects)) $selects = $this->defaultSelect();

        $query = $this->createFindQuery($selects, $where, $order_by, $group_by, $limit, $offset, $special_parameters)->addDefaultJoin()->builder();

        return $distinct ? $query->distinct()->get() : $query->get();
    }

    /**
     * Set default select value in repository
     *
     * Note: Insert your default table select here
     *
     * @return string[]
     */
    protected function defaultSelect(): array
    {
        $this->builderShouldBuilt();

        return [$this->getTableName() . '.*'];
    }

    /**
     * Force any operations to have a builder
     *
     * @return static
     */
    protected function builderShouldBuilt(): static
    {
        return !$this->builder() ? $this->createBuilder() : $this;
    }

    /**
     * Builder instance getter
     *
     * @return Builder|null
     */
    public function builder(): ?Builder
    {
        return $this->builder ?? null;
    }

    /**
     * Create query builder
     *
     * @param string|null $table_name
     * @param string|null $connection_name
     * @return static
     */
    public function createBuilder(?string $table_name = null, ?string $connection_name = null): static
    {
        if (!$connection_name && !$this->getConnection()) {
            if (!$this->getConnectionName()) {
                $this->connection($this->getDefaultConnectionName());
            }
            $this->createConnection();
        } else if (!$this->getConnection()) {
            $this->connection($connection_name)->createConnection();
        }

        if ($table_name) $this->table($table_name);
        if (!$this->getTableName()) $this->table($this->getDefaultTableName());

        $this->builder = $this->getConnection()->table($this->getTableName());

        return $this;
    }

    /**
     * Get current connection instance
     *
     * @return Connection|null
     */
    public function getConnection(): ?Connection
    {
        return $this->connection ?? null;
    }

    /**
     * Get current connection name
     *
     * @param mixed|null $fallback
     * @return string|null
     */
    public function getConnectionName(mixed $fallback = null): ?string
    {
        return $this->connection_name ?? $fallback;
    }

    /**
     * Set new connection name
     *
     * @param string $connection_name
     * @return static
     */
    public function connection(string $connection_name): static
    {
        $this->connection_name = $connection_name;

        return $this;
    }

    /**
     * Get default connection name for repository
     *
     * @return string
     */
    public function getDefaultConnectionName(): string
    {
        $class_name = basename(dirname(str_replace('\\', '/', get_called_class())), $this->repository_file_suffix);
        return Str::snake($class_name);
    }

    /**
     * Create new connection instance
     *
     * @return static
     */
    public function createConnection(): static
    {
        $this->connection = DB::connection($this->connection_name);

        return $this;
    }

    public function table(string $table_name): static
    {
        $this->table_name = $table_name;

        return $this;
    }

    /**
     * Table name getter
     *
     * @param string|null $fallback_result
     * @return string|null
     */
    public function getTableName(?string $fallback_result = null): ?string
    {
        return $this->table_name ?? $fallback_result;
    }

    public function getDefaultTableName(): ?string
    {
        $class_name = basename(str_replace('\\', '/', get_called_class()), $this->repository_file_suffix);
        return Str::snake($class_name);
    }

    /**
     * Add default join if not joined yet
     *
     * @return static
     */
    public function addDefaultJoin(): static
    {
        if ($this->default_join_is_integrated) {
            return $this;
        }

        $this->default_join_is_integrated = true;

        return $this->addDefaultJoinClause();
    }

    /**
     * Add default join clause into query builder
     *
     * Note: Insert your default join method here using $builder->join() method
     * @return static
     */
    public function addDefaultJoinClause(): static
    {
        return $this;
    }

    /**
     * Create find query
     *
     * @param array $selects
     * @param array $where
     * @param string|array $order_by
     * @param string|array $group_by
     * @param string|null $limit
     * @param int|null $offset
     * @param array $special_parameters
     * @return static
     */
    public function createFindQuery(array $selects = [], array $where = [], string|array $order_by = [], string|array $group_by = [], ?string $limit = null, ?int $offset = null, array $special_parameters = []): static
    {
        return $this->builderShouldBuilt()->addSelectClause($selects)->addWhereClause($where)->addOrderByClause($order_by)->addGroupByClause($group_by)->addLimitClause($limit)->addOffsetClause($offset)->resolveSpecialParameters($special_parameters);
    }

    /**
     * Resolve provided special parameters. Change however you like....
     *
     * @param array $special_parameters
     * @return static
     */
    protected function resolveSpecialParameters(array $special_parameters = []): static
    {
        // Example:
        // foreach ($special_parameters as $key => $value) {
        //    // Do something
        // }

        return $this;
    }

    /**
     * Add offset clause into query builder
     *
     * @param int|null $offset
     * @return static
     */
    protected function addOffsetClause(?int $offset = null): static
    {
        $query = $this->builder instanceof EloquentBuilder ? $this->builder->getQuery() : $this->builder;
        $limitProperty = $query->unions ? 'unionLimit' : 'limit';

        if ($query->$limitProperty !== null) {
            $this->builder()->offset($offset ?? config('repository.default_offset', 0));
        }

        return $this;
    }

    /**
     * Add limit clause into query builder
     *
     * @param string|null $limit
     * @return static
     */
    protected function addLimitClause(?string $limit = null): static
    {
        if (is_null($limit) || strtolower($limit) != "all") {
            $this->builder()->limit($limit ?? config('repository.default_limit', 10));
        }

        return $this;
    }

    /**
     * Add group by clause into query builder
     *
     * @param string|array $group_by
     * @return static
     */
    protected function addGroupByClause(string|array $group_by = []): static
    {
        if (!is_array($group_by)) $group_by = [$group_by];

        foreach ($group_by as $column) {
            $this->builder()->groupBy($this->resolvePrefixedColumn($column));
        }

        return $this;
    }

    /**
     * Resolve prefixed column with table name
     *
     * @param string $column
     * @return string
     */
    protected function resolvePrefixedColumn(string $column): string
    {
        return !str_contains($column, '.') ? $this->getTableName() . '.' . $column : $column;
    }

    /**
     * Add order by clause into query builder
     *
     * @param string|array $order_by
     * @return static
     */
    protected function addOrderByClause(string|array $order_by = []): static
    {
        $order_by = is_array($order_by) ? $order_by : [$order_by];

        foreach ($order_by as $column => $direction) {
            [$column, $direction] = $this->resolveOrderParamQuery($column, $direction);

            $this->builder()->orderBy($this->resolvePrefixedColumn($column), $direction);
        }

        return $this;
    }

    /**
     * Resolve order by parameter before add id into query builder
     *
     * @param int|string $column
     * @param string $direction
     * @return array
     */
    protected function resolveOrderParamQuery(int|string $column, string $direction): array
    {
        if (is_integer($column)) $column = $direction;

        if (str_contains($direction, $this->parameter_separator)) {
            [$column, $direction] = explode($this->parameter_separator, $direction, 2);
        }

        $direction = strtolower($direction) == 'desc' ? 'desc' : 'asc';

        return [$column, $direction];
    }

    /**
     * Add where clause into query builder
     *
     * @param array $parameters
     * @return static
     */
    protected function addWhereClause(array $parameters = []): static
    {
        foreach ($parameters as $column => $parameter) {
            $column = $this->resolvePrefixedColumn($column);

            if (is_array($parameter)) {
                foreach ($parameter as $param) {
                    $this->buildWhereClause($column, $param);
                }
            } else {
                $this->buildWhereClause($column, $parameter);
            }
        }

        return $this;
    }

    /**
     * Build where clause before added into query builder
     *
     * @param string $column
     * @param string $parameter
     * @return void
     */
    protected function buildWhereClause(string $column, string $parameter): void
    {
        [$operator, $value] = $this->resolveParamQueryValue($parameter);

        if ($operator === 'null') {
            $value == 'true' ? $this->builder()->whereNull($column) : $this->builder()->WhereNotNull($column);
        } else if (strtoupper($operator) === 'IN') {
            if (in_array('null', $value)) {
                unset($value[array_search('null', $value)]);
                $this->builder()->where(function ($q) use ($column, $value) {
                    $q->whereNull($column)->orWhereIn($column, $value);
                });
            } else {
                $this->builder()->whereIn($column, $value);
            }
        } else {
            $this->builder()->where($column, $operator, $value);
        }
    }

    /**
     * @param string $parameter
     * @param string $operator
     * @return array
     */
    protected function resolveParamQueryValue(string $parameter, string $operator = '='): array
    {
        $value = $parameter;
        if (str_contains($parameter, $this->parameter_separator)) {
            [$type, $value] = explode($this->parameter_separator, $parameter, 2);
            $type = strtolower($type);
            $operator = $this->resolveWhereParamOperator($type, $operator);

            if (strtolower($type) == "in") {
                $operator = "in";
                $value = explode($this->in_query_separator, $value);
            }
        }

        return [$operator, $value];
    }

    /**
     * Resolve where param based on param type
     *
     * @param string $type
     * @param string $default
     * @return string
     */
    protected function resolveWhereParamOperator(string $type, string $default = '='): string
    {
        return ['neq' => '!=', 'lt' => '<', 'lte' => '<=', 'gt' => '>', 'gte' => '>=', 'like' => 'LIKE',][$type] ?? $default;
    }

    /**
     * Add select clause into query builder
     *
     * @param array $selects
     * @return static
     */
    protected function addSelectClause(array $selects = []): static
    {
        foreach ($selects as $select) {
            if ($select instanceof Expression) {
                $this->builder()->addSelect($select);
                continue;
            }
            $this->builder()->addSelect($this->resolvePrefixedColumn($select));
        }

        return $this;
    }

    /**
     * Gets the fully qualified table name, including the connection name.
     *
     * This method constructs a unique identifier for the table by combining the
     * connection name and the table name, like "database.table". It will use
     * default values if a specific connection or table name has not been set.
     *
     * @return string The qualified table name.
     */
    public function getQualifiedTableName(): string
    {
        $connection_name = $this->getConnectionName($this->getDefaultConnectionName());
        $table_name = $this->getTableName($this->getDefaultTableName());

        return $connection_name . '.' . $table_name;
    }

    /**
     * Reset repository
     * temporary logic, I will update it when I found another best solution
     *
     * @return $this
     */
    public function resetInstance(bool $reset_connection = false): static
    {
        $this->default_join_is_integrated = false;

        $new_connection = $reset_connection ? $this->getConnectionName($this->getDefaultConnectionName()) : null;
        return $this->createBuilder($this->getTableName($this->getDefaultTableName()), $new_connection);
    }

    /**
     * Perform table join with array
     *
     * @param array $join_clause
     * @return static
     */
    public function addJoinClauseArray(array $join_clause = []): static
    {
        foreach ($join_clause as $value) {
            $method = $value['method'] ?? $value[0] ?? 'join';
            $table = $value['table'] ?? $value[1] ?? '';
            $first = $value['first'] ?? $value[2] ?? '';
            $operator = $value['operator'] ?? $value[3] ?? '';
            $second = $value['second'] ?? $value[4] ?? '';
            $type = $value['type'] ?? $value[5] ?? '';
            $where = $value['where'] ?? $value[6] ?? '';

            $this->builder()->$method($table, $first, $operator, $second, $type, $where);
        }
        return $this;
    }

    /**
     * Empty table record
     *
     * @throws Throwable
     */
    public function truncate(): void
    {
        $this->builderShouldBuilt()->getConnection()->transaction(function () {
            $this->builder()->truncate();
        });
    }

    /**
     * Executes a set of operations within a database transaction.
     *
     * This is a convenient way to ensure data integrity. All database
     * queries inside the callback will either complete successfully (a commit)
     * or be completely undone (a rollback) if any error occurs.
     *
     * @param callable $callback The function containing the database queries to execute.
     * @throws Throwable  Rethrows any exception that occurred within the callback.
     */
    public function transaction(callable $callback)
    {
        return $this->builderShouldBuilt()->getConnection()->transaction($callback);
    }

    /**
     * Update data
     *
     * @param array $data
     * @param bool $return_data
     * @param bool $ignoreIfDuplicate
     * @return static|Collection
     * @throws Throwable
     */
    public function create(array $data = [], bool $return_data = true, bool $ignoreIfDuplicate = true): static|Collection
    {
        return $this->builderShouldBuilt()->getConnection()->transaction(function () use ($data, $return_data, $ignoreIfDuplicate) {

            $ignoreIfDuplicate ? $this->builder()->insertOrIgnore($data) : $this->builder()->insert($data);
            return (!$return_data) ? $this : $this->changeBuilderWhereClause()->builder()->where($data)->get();
        });
    }

    /**
     * Change where parameters in builder
     *
     * @param array $wheres
     * @return static
     */
    protected function changeBuilderWhereClause(array $wheres = []): static
    {
        $this->builder()->wheres = [];
        $this->builder()->bindings['where'] = [];

        foreach ($wheres as $where => $value) {
            $this->builder()->where($this->resolvePrefixedColumn($where), $value);
        }

        return $this;
    }

    /**
     * Update data
     *
     * @param array $updated_data
     * @param array $where
     * @param bool $return_data
     * @param bool $force_empty_where
     * @return static|Collection
     * @throws Throwable
     */
    public function update(array $updated_data = [], array $where = [], bool $return_data = true, bool $force_empty_where = false): static|Collection
    {
        return $this->builderShouldBuilt()->getConnection()->transaction(function () use ($where, $updated_data, $return_data, $force_empty_where) {

            if (!empty($where)) $this->changeBuilderWhereClause($where);

            if (empty($this->builder()->wheres) && !$force_empty_where) {
                throw new EmptyWhereClauseException();
            }

            $this->builder()->update($updated_data);
            if (!$return_data) return $this;

            $this->changeBuilderWhereClause($updated_data);

            return $this->builder()->get();
        });
    }

    /**
     * Delete database record
     *
     * @param array $parameters
     * @param bool $return_data
     * @param bool $force_empty_where
     * @return static|Collection
     * @throws Throwable
     */
    public function delete(array $parameters = [], bool $return_data = true, bool $force_empty_where = false): static|Collection
    {
        return $this->builderShouldBuilt()->getConnection()->transaction(function () use ($parameters, $return_data, $force_empty_where) {
            if (!empty($parameters)) $this->changeBuilderWhereClause($parameters);

            if (empty($this->builder()->wheres) && !$force_empty_where) {
                throw new EmptyWhereClauseException();
            }

            $result = $return_data ? $this->builder()->get() : $this;
            $this->builder()->delete();
            return $result;
        });
    }

    /**
     * Find some records with and return it with the total amount of records
     * @param array $selects
     * @param array $where
     * @param string|array $order_by
     * @param string|array $group_by
     * @param string|null $limit
     * @param int|null $offset
     * @param array $special_parameters
     * @param bool $distinct
     * @return array
     * @package "Special PSI Method"
     *
     */
    public function findManyBy(array $selects = [], array $where = [], string|array $order_by = [], string|array $group_by = [], ?string $limit = null, ?int $offset = null, array $special_parameters = [], bool $distinct = true): array
    {
        if (empty($selects)) $selects = $this->defaultSelect();

        $this->createFindQuery($selects, $where, $order_by, $group_by, 'all', $offset, $special_parameters)->addDefaultJoin();

        if ($distinct) {
            $this->builder()->distinct();
        }

        return ['total' => $this->builder()->count(), 'data' => $this->addLimitClause($limit)->addOffsetClause($offset)->builder()->get()];
    }

    /**
     * Find one data
     * @param array $selects
     * @param array $where
     * @param string|array $order_by
     * @param string|array $group_by
     * @param string|null $limit
     * @param int|null $offset
     * @param array $special_parameters
     * @param bool $allow_null_result
     * @return stdClass|null
     * @throws QueryNotFoundException
     * @package "Special PSI Method"
     */
    public function findOneBy(array $selects = [], array $where = [], string|array $order_by = [], string|array $group_by = [], ?string $limit = null, ?int $offset = null, array $special_parameters = [], bool $allow_null_result = false): ?stdClass
    {
        return $this->first($selects, $where, $order_by, $group_by, $limit, $offset, $special_parameters, $allow_null_result);
    }

    /**
     * @param array $selects
     * @param array $where
     * @param string|array $order_by
     * @param string|array $group_by
     * @param string|null $limit
     * @param int|null $offset
     * @param array $special_parameters
     * @param bool $allow_null_result
     * @return stdClass|null
     * @throws QueryNotFoundException
     * @package "Special PSI Method"
     */
    public function first(array $selects = [], array $where = [], string|array $order_by = [], string|array $group_by = [], ?string $limit = null, ?int $offset = null, array $special_parameters = [], bool $allow_null_result = false): ?stdClass
    {
        if (empty($selects)) $selects = $this->defaultSelect();

        $this->createFindQuery($selects, $where, $order_by, $group_by, $limit, $offset, $special_parameters)->addDefaultJoin()->builder();

        $result = $this->builder()->first();

        if ($result || $allow_null_result) {
            return $result;
        }

        throw new QueryNotFoundException('Data ' . $this->table_name . ' dengan parameter yang diberikan tidak ditemukan');
    }

    /**
     * Get one records by its id
     *
     * @param int $id
     * @param array $selects
     * @param bool $allow_null_result
     * @return stdClass|null
     * @throws QueryNotFoundException
     * @package "Special PSI Method"
     */
    public function findById(int $id, array $selects = [], bool $allow_null_result = false): ?stdClass
    {
        return $this->first($selects, ['id' => $id], allow_null_result: $allow_null_result);
    }

    /**
     * Add default select table into query builder
     *
     * @param array $merge_select
     * @return static
     */
    public function addDefaultSelect(array $merge_select = []): static
    {
        $this->addSelectClause(array_merge($this->defaultSelect(), $merge_select));

        return $this;
    }
}