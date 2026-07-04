<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CustomerController extends Controller
{
    public function index(Request $request): ResourceCollection
    {
        $workshop = $request->user()->currentWorkshop();

        $customers = Customer::where('workshop_id', $workshop->id)
            ->withCount('vehicles')
            ->latest()
            ->paginate(20);

        return CustomerResource::collection($customers);
    }

    public function show(Customer $customer): CustomerResource
    {
        $customer->load(['vehicles', 'repairs' => fn ($q) => $q->latest()->take(10)]);
        return new CustomerResource($customer);
    }

    public function store(Request $request): JsonResponse
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['workshop_id'] = $workshop->id;
        $customer = Customer::create($validated);

        return response()->json(new CustomerResource($customer), 201);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:15',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $customer->update($validated);

        return response()->json(new CustomerResource($customer->fresh()));
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();
        return response()->json(['message' => 'مشتری حذف شد']);
    }
}
