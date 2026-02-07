<?php

namespace PsiMikroskil\Laralibs\Database;

use Closure;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @method static static make(array $attributes = [])
 * @method static static create(array $attributes = [])
 * @method static static forceCreate(array $attributes = [])
 * @method static static firstOrNew(array $attributes = [], array $values = [])
 * @method static static firstOrCreate(array $attributes, array $values = [])
 * @method static static updateOrCreate(array $attributes, array $values = [])
 * @method static static|null find($id, array $columns = ['*'])
 * @method static Collection|static[] findMany($ids, array $columns = ['*'])
 * @method static static findOrFail($id, array $columns = ['*'])
 * @method static static findOrNew($id, array $columns = ['*'])
 * @method static static|null first(array $columns = ['*'])
 * @method static static firstOrFail(array $columns = ['*'])
 * @method static static|null firstWhere($column, $operator = null, $value = null, $boolean = 'and')
 * @method static static firstOr($columns = ['*'], Closure $callback = null)
 * @method static int upsert(array $values, $uniqueBy, $update = null)
 *
 * @method static Builder|static select($columns = ['*'])
 * @method static Builder|static where($column, $operator = null, $value = null, $boolean = 'and')
 * @method static Builder|static orWhere($column, $operator = null, $value = null)
 * @method static Builder|static whereIn($column, $values, $boolean = 'and', $not = false)
 * @method static Builder|static orWhereIn($column, $values)
 * @method static Builder|static whereNotIn($column, $values, $boolean = 'and')
 * @method static Builder|static orWhereNotIn($column, $values)
 * @method static Builder|static whereBetween($column, array $values, $boolean = 'and', $not = false)
 * @method static Builder|static whereNull($columns, $boolean = 'and', $not = false)
 * @method static Builder|static whereNotNull($columns, $boolean = 'and')
 * @method static Builder|static whereDate($column, $operator, $value = null, $boolean = 'and')
 * @method static Builder|static whereMonth($column, $operator, $value = null, $boolean = 'and')
 * @method static Builder|static whereDay($column, $operator, $value = null, $boolean = 'and')
 * @method static Builder|static whereYear($column, $operator, $value = null, $boolean = 'and')
 * @method static Builder|static whereLike($column, $value, $caseSensitive = false, $boolean = 'and', $not = false)
 *
 * @method static Builder|static with($relations)
 * @method static Builder|static without($relations)
 * @method static Builder|static withCount($relations)
 * @method static Builder|static has($relation, $operator = '>=', $count = 1, $boolean = 'and', Closure $callback = null)
 * @method static Builder|static whereHas($relation, Closure $callback = null, $operator = '>=', $count = 1)
 * @method static Builder|static orWhereHas($relation, Closure $callback = null, $operator = '>=', $count = 1)
 *
 * @method static Builder|static orderBy($column, $direction = 'asc')
 * @method static Builder|static latest($column = null)
 * @method static Builder|static oldest($column = null)
 * @method static Builder|static inRandomOrder($seed = '')
 * @method static Builder|static groupBy($groups)
 * @method static Builder|static skip(int $value)
 * @method static Builder|static take(int $value)
 * @method static Builder|static limit(int $value)
 *
 * @method static int count($columns = '*')
 * @method static float|int sum($column)
 * @method static float|int|null avg($column)
 * @method static mixed min($column)
 * @method static mixed max($column)
 * @method static bool exists()
 * @method static bool doesntExist()
 *
 * @method static int update(array $values)
 * @method static int delete()
 * @method static int destroy($ids)
 * @method static int forceDelete()
 * @method static int restore()
 *
 * @method static LengthAwarePaginator paginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null)
 * @method static Paginator simplePaginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null)
 *
 * @mixin Builder
 * @see Builder
 */
class Model extends BaseModel
{
    public $timestamps = true;
}