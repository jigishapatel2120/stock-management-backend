<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Repositories\StoreRepository;
use App\Http\Resources\StoreResource;
class StoreController extends Controller
{
    protected StoreRepository $storeRepo;
    public function __construct(StoreRepository $storeRepo)
    {
        $this->storeRepo = $storeRepo;
    }
    public function index(): JsonResponse
    {
        $stores = $this->storeRepo->allActive();
        return response()->json([
            'success' => true,
            'data'    => StoreResource::collection($stores),
        ]);
    }
}
