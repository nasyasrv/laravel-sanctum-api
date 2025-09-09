<?php

namespace App\Http\Controllers\API;

use App\Services\WorkerService;
use App\Http\Controllers\Controller;
use App\Http\Resources\WorkerResource;
use App\Http\Requests\workerCreateRequest;
use App\Http\Requests\workerUpdateRequest;
use App\Contracts\Repositories\WorkerRepository;

class WorkerController extends Controller {

    private WorkerRepository $workerRepository;
    private WorkerService $workerService;

    public function __construct(
        WorkerRepository $workerRepository,
        WorkerService $workerService
    )
    {
        $this->workerRepository = $workerRepository;
        $this->workerService = $workerService;
    }

    public function index()
    {
        try {
            $worker = $this->workerRepository->getByUser();
            return response()->json([
                'status' => 'true',
                'messages' => 'load data',
                'data' => $worker
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'false',
                'messages' => 'error',
                'data' => $e->getMessage()
            ], 500);
        }
    }

    public function store(workerCreateRequest $request)
    {
        try {
            $data = $this->workerService->store($request);
            if ($data instanceof \Illuminate\Http\JsonResponse) {
                return $data;
            }
            $worker = $this->workerRepository->store($data['workers']);

            return response()->json([
                'status' => true,
                'messages' => 'Store data is succes',
                'data' => new WorkerResource($worker)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'messages' => $e->getMessage()
            ], 403);
        }
    }

    public function update(workerUpdateRequest $request, $id)
    {
        try {
            $oldData = $this->workerRepository->findByUser($id);
            $data = $this->workerService->update($request, $oldData);
            $worker = $this->workerRepository->update($id, $data['workers']);

            return response()->json([
                'status' => true,
                'messages' => 'Update data Success',
                'data' => $data['workers']
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'messages' => 'Update failed',
                'data' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $this->workerRepository->findByUser($id);
            $this->workerRepository->destroy($id);

            return response()->json([
                'status' => 'true',
                'messages' => 'Data deleted successfully'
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
