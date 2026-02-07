<?php

namespace PsiMikroskil\Laralibs\Database;

use PsiMikroskil\Laralibs\Database\Traits\RepositoryBuilder;

/**
 * Base Repository class providing query builder capabilities.
 * This class serves as a foundational component for implementing the Repository Pattern.
 */
class Repository
{
    use RepositoryBuilder;

    public function __construct(?string $connection_name = null, ?string $table_name = null)
    {
        if (!is_null($connection_name)) {
            $this->connection_name = $connection_name;
        }
        if (!is_null($table_name)) {
            $this->table_name = $table_name;
        }
    }
}