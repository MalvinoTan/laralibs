<?php

namespace PsiMikroskil\Laralibs\Http;

use PsiMikroskil\Laralibs\Http\Contracts\CollectionRequestContract;

class CollectionRequest extends Request implements CollectionRequestContract
{
    use Traits\InteractsWithCollection;
}