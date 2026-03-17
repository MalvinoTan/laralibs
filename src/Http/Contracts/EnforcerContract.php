<?php

namespace PsiMikroskil\Laralibs\Http\Contracts;

use PsiMikroskil\Laralibs\Http\Request;

interface EnforcerContract
{
    public function handle(Request $request): bool;
}