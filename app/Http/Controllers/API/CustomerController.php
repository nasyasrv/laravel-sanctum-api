<?php

namespace App\Http\Controllers\API;


use App\Contracts\Repositories\CustomerRepository;
use App\Http\Controllers\Controller;
use App\Http\Requests\customerCreateRequest;
use App\Http\Requests\customerUpdateRequest;
use App\Http\Resources\CustomerResource;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private CustomerRepository $customerRepository;
    private CustomerService $customerService;

    public function __construct(
        CustomerRepository $customerRepository,
        CustomerService $customerService
    ) {
        $this->customerRepository = $customerRepository;
        $this->customerService = $customerService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $customer = $this->customerRepository->get();
            return response()->json([
                'status' => 'true',
                'messages' => 'load data',
                'data' => $customer
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'false',
                'messages' => 'error',
                'data' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(customerCreateRequest $request)
    {
        try {
            $data = $this->customerService->store($request);
            if ($data instanceof \Illuminate\Http\JsonResponse) {
                return $data;
            }
            $customer = $this->customerRepository->store($data['customer']);

            return response()->json([
                'status' => true,
                'messages' => 'Store data is success',
                'data' => new CustomerResource($customer)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'messages' => $e->getMessage()
            ], 403);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(customerUpdateRequest $request, $id)
    {
        try {
            $oldData = $this->customerRepository->find($id);
            $data = $this->customerService->update($request, $oldData);
            $customer = $this->customerRepository->update($id, $data['customer']);

            return response()->json([
                'status' => true,
                'messages' => 'Update data Success',
                'data' => $data['customer']
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => true,
                'messages' => 'update failed',
                'data' => $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $this->customerRepository->find($id);
            $this->customerRepository->destroy($id);

            return response()->json([
                'status' => 'true',
                'messages' => 'Data deleted succcessfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'false',
                'messages' => 'failed to delete data',
                'data' => $e->getMessage()
            ]);
        }
    }
}
