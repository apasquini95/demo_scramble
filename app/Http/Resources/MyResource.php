<?php

namespace App\Http\Resources;

use App\Dto\MyDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Summary of MyResource
 * @property MyDto $resource
 * @mixin MyDto
 */
class MyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $collection = collect([
            ['a' => 1],
            ['a' => 2],
            ['a' => 3],
        ]);

        return [
            'name' => 'my_resource',
            /** @var int[] */
            'ids'  => $this->resource->collection->pluck('id')->toArray(),
            /** @var int[] */
            'a'  => $collection->pluck('a')->toArray(),
        ];
    }
}
