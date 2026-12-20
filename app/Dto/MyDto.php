<?php

namespace App\Dto;

use App\Models\MyModel;
use Illuminate\Support\Collection;

class MyDto
{
    public function __construct(
        /** @var Collection<int, MyModel> $collection */
        public Collection $collection
    ) {
    }
}