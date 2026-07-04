<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RepairResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'diagnosis' => $this->diagnosis,
            'notes' => $this->notes,
            'started_at' => $this->started_at,
            'completed_at' => $this->completed_at,
            'delivered_at' => $this->delivered_at,
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'vehicle' => $this->whenLoaded('vehicle', function () {
                return [
                    'id' => $this->vehicle->id,
                    'brand' => $this->vehicle->brand,
                    'model' => $this->vehicle->model,
                    'plate_number' => $this->vehicle->plate_number,
                ];
            }),
            'total_services' => $this->total_services,
            'total_parts' => $this->total_parts,
            'created_at' => $this->created_at,
        ];
    }
}
