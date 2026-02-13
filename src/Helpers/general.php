<?php

use PsiMikroskil\Laralibs\Http\CollectionRequest;
use PsiMikroskil\Laralibs\Support\Pagination;

if (!function_exists('get_class_name')) {
    /**
     * Get classname from given namespace
     *
     * @param string $called_class
     * @param string|null $separator
     * @return string
     */
    function get_class_name(string $called_class, ?string $separator = null): string
    {
        $namespace = explode('\\', $called_class);
        return explode($separator, array_pop($namespace))[0];
    }
}

if (!function_exists('get_class_current_directory')) {
    /**
     * Ex: Level1/Level2/ClassName
     * This going to return Level2
     *
     * @param string $called_class
     * @return string
     */
    function get_class_current_directory(string $called_class): string
    {
        $namespace = explode('\\', $called_class);
        array_pop($namespace);
        return array_pop($namespace);
    }
}

if (!function_exists('camel_to_snake')) {
    /**
     * Convert camel case styling name to snake case
     *
     * @param string $word
     * @return string
     */
    function camel_to_snake(string $word): string
    {
        return strtolower(preg_replace("/([a-z])([A-Z])/", "$1_$2", $word));
    }
}


/**
 * Paginate response
 *
 * @param CollectionRequest $request
 * @param int $total
 * @return array|null
 */
function paginate(CollectionRequest $request, int $total): ?array
{
    return Pagination::paginate($request, $total);
}

if (!function_exists('snakeToWord')) {
    /**
     * Convert snake case string into normal string
     *
     * @param string $word
     * @return string
     */
    function snakeToWord(string $word): string
    {
        return str_replace('_', ' ', $word);
    }
}

if (!function_exists('sortArrayAndClearKey')) {
    /**
     * Sort given array and clear key
     *
     * @param $array
     * @return array
     */
    function sortArrayAndClearKey($array): array
    {
        ksort($array);

        $i = 0;
        $result = [];
        foreach ($array as $value) {
            $result[$i] = $value;
            $i++;
        }

        return $result;
    }
}

if (!function_exists('buildOldOrderByParams')) {
    /**
     * Build old older by params
     * where our params look like: id.asc,tahun_ajaran.desc
     * and turn it to ['id' => 'asc', 'tahun_ajaran' => 'desc']
     *
     * our current order by params actually have changed to id|asc,tahun_ajaran|desc format
     *
     * @param $orderString
     * @return array
     */
    function buildOldOrderByParams($orderString): array
    {

        $result = [];
        if (!$orderString) return $result;

        $orderArray = explode(',', $orderString);
        foreach ($orderArray as $order) {
            $orderDetail = explode('.', $order);
            $result[$orderDetail[0]] = $orderDetail[1];
        }

        return $result;
    }
}