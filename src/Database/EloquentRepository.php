<?php

namespace PsiMikroskil\Laralibs\Database;

/**
 * Base Repository class providing eloquent based query building capabilities.
 * This class serves as a foundational component for implementing the Repository Pattern.
 */
class EloquentRepository extends Repository
{
    use Traits\EloquentRepository;
}