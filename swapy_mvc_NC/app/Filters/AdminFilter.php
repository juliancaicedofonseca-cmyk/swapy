<?php

namespace App\Filters;

/**
 * Igual que AuthFilter, pero además exige rol "administrador".
 */
class AdminFilter extends AuthFilter
{
    protected ?string $rolRequerido = 'administrador';
}
