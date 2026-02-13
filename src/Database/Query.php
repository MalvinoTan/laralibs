<?php

namespace PsiMikroskil\Laralibs\Database;

/**
 * @deprecated This class is not used again in new repository system, because it's already integrated within it
 */
class Query
{
    /**
     * Break the query into operator and actual value respectively
     *
     * @param string $query Query from request params
     *
     * @return array
     */
    static function parseQueryValue(string $query): array
    {
        $operator = '=';
        $value = $query;
        $position = strpos($query, "|");
        if ($position) {
            $type = substr($query, 0, $position);
            $value = substr($query, $position + 1);
            if ($type === "neq") {
                $operator = '!=';
            } else if ($type === "lt") {
                $operator = '<';
            } else if ($type === "lte") {
                $operator = '<=';
            } else if ($type === "gt") {
                $operator = '>';
            } else if ($type === "gte") {
                $operator = '>=';
            } else if ($type === "like") {
                $operator = 'LIKE';
                $value = '%' . $value . '%';
            } else if ($type === "in") {
                $operator = 'in';
                $value = explode(";", $value);
            } else if ($type === "null") {
                $operator = 'null';
            } else {
                // Change value back to query because not valid
                $value = $query;
            }
        }

        return [$operator, $value];
    }
}