<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\customerCreateRequest;
use App\Contracts\Repositories\CustomerRepository;
use App\Http\Requests\customerUpdateRequest;
use App\Models\customer;

class CustomerService
{
    private CustomerRepository $customerRepository;

    public function __construct(CustomerRepository $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function store(customerCreateRequest $request)
    {


        $validate = $request->validated();

        if (customer::where('name', $validate['name'])->exists()) {
            throw new \Exception('this customer name already exists');
        }

        if (customer::where('phone', $validate['phone'])->exists()) {
            throw new \Exception('this customer phone number already exists');
        }

        return [
            'customer' => [
                'name' => $validate['name'],
                'phone' => $validate['phone'],
                'address' => $validate['address'],
                'city' => $validate['city']
            ],
        ];
    }

    public function update(customerUpdateRequest $request)
    {
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized, only admin can access this resource'
            ], 403);
        }
        $validate = $request->validated();

        $dataCustomerUpdate = [
            'name' => $validate['name'],
            'phone' => $validate['phone'],
            'address' => $validate['address'],
            'city' => $validate['city']
        ];

        return [
            'customer' => $dataCustomerUpdate,
        ];
    }
}
