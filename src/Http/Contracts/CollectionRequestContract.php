<?php

namespace PsiMikroskil\Laralibs\Http\Contracts;

interface CollectionRequestContract
{
    /**
     * Gets the validated and sanitized filtering parameters from the request.
     *
     * This method should return all validated request parameters except for the
     * reserved keys used for pagination, sorting, and grouping.
     *
     * @param array $params An initial array to merge the parameters into.
     * @return array An array of validated filter parameters.
     */
    public function getParameters(array $params = []): array;

    /**
     * Gets special parameters that require custom processing logic.
     *
     * This is intended for specific parameters that are not simple filters
     * and need to be handled separately by the application logic.
     *
     * @return array An array of validated special parameters.
     */
    public function getSpecialParameters(): array;

    /**
     * Gets the pagination offset from the request.
     *
     * @param int|null $default A default value to use if 'offset' is not present.
     * @return int|null The pagination offset.
     */
    public function getOffset(?int $default = null): ?int;

    /**
     * Gets the pagination limit from the request.
     *
     * @param string|null $default A default value to use if 'limit' is not present.
     * @return string|null The pagination limit (can be an integer or the string 'all').
     */
    public function getLimit(?string $default = null): ?string;

    /**
     * Gets the ordering parameters from the request.
     *
     * @param array $result An initial array to merge the ordering rules into.
     * @return array An associative array of ordering rules, e.g., ['name' => 'asc'].
     */
    public function getOrderBy(array $result = []): array;

    /**
     * Gets the grouping parameters from the request.
     *
     * @param array $result An initial array to merge the grouping fields into.
     * @return array An array of fields to group by.
     */
    public function getGroupBy(array $result = []): array;
}