<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
{
    return [
        'id'           => $this->id,
        'product_name' => $this->product_name,
        'description'  => $this->description,
        'brands'       => json_decode($this->brands, true), // return array of brand name + price
        'details'      => $this->details,
        'price'        => $this->price,
        'image'        => $this->image ? url('uploads/product/'.$this->image) : null,
        'created_at'   => $this->created_at->format('Y-m-d H:i:s'),
    ];
}

}
