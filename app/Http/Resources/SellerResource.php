<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SellerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'email'     => $this->email,
            'mobile_no' => $this->mobile_no,
            'country'   => $this->country,
            'state'     => $this->state,
            'skills'    => $this->skills,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
