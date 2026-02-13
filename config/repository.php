<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Query Offset
    |--------------------------------------------------------------------------
    |
    | This value serves as the default for the 'offset' clause in database
    | queries. It is applied when no specific offset is provided to the
    | repository's find methods, ensuring consistent pagination behavior.
    |
    */
    'default_offset' => env('REPOSITORY_DEFAULT_OFFSET', 0),

    /*
    |--------------------------------------------------------------------------
    | Default Query Limit
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default 'limit' for database queries. This
    | determines the maximum number of records returned in a single
    | result set when a limit is not explicitly defined in the query.
    |
    */
    'default_limit' => env('REPOSITORY_DEFAULT_LIMIT', 10),
];