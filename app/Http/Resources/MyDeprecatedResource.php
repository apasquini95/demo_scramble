<?php

namespace App\Http\Resources;

use App\Http\Resources\MyOtherResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MyDeprecatedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $flag = random_int(0, 10) % 2 === 0;

        return [
            /** @deprecated Please use new_prop */
            'old_prop1' =>  $flag ? null : new MyOtherResource([]),
            /** @deprecated Please use new_prop */
            'old_prop2' =>  $flag ? ['key' => 'value'] : new MyOtherResource([]),
            /** @deprecated Please use new_prop */
            'old_prop3' =>  $flag ? 8 : new MyOtherResource([]),
            'new_prop' => 1
        ];
    }
}
