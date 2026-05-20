<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\StockService;
use App\Http\Resources\StockResource;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StockRequest;
use App\Http\Requests\StockBulkRequest;
class StockController extends Controller
{
    protected StockService $stockService;
    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }
    public function index(Request $request): JsonResponse
    {
        $paginated = $this->stockService->list($request->only(['page', 'size', 'sort', 'order', 'search']));
        return response()->json([
            'success'      => true,
            "data" => StockResource::collection($paginated->items()),
            "last_page" => $paginated->lastPage(),
            "total" => $paginated->total(),
            "current_page" => $paginated->currentPage(),
        ]);
    }
    public function store(StockRequest $request): JsonResponse
    {
        $entry = $this->stockService->create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Stock entry created successfully.',
            'data'    => new StockResource($entry->load(['store', 'user'])),
        ], 201);
    }
    public function bulk(StockBulkRequest $request): JsonResponse
    {
        $created = $this->stockService->bulkCreate($request->input('rows'));
        return response()->json([
            'success' => true,
            'message' => count($created) . ' stock entries saved successfully.',
            'count'   => count($created),
        ], 201);
    }
    public function update(StockRequest $request, int $id): JsonResponse
    {
        $entry = $this->stockService->update($id, $request->validated());
        if (!$entry) {
            return response()->json([
                'success' => false,
                'message' => 'Stock entry not found.',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Stock entry updated successfully.',
            'data'    => new StockResource($entry),
        ]);
    }
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->stockService->delete($id);
        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Stock entry not found.',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Stock entry deleted successfully.',
        ]);
    }
}
