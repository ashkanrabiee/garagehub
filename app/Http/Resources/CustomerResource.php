<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'notes' => $this->notes,
            'loyalty_points' => $this->loyalty_points,
            'vehicles_count' => $this->whenCounted('vehicles'),
            'created_at' => $this->created_at,
        ];
    }
}
