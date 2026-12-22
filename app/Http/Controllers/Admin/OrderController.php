<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderTransitionRequest;
use App\Models\Order;
use App\Services\AdminOrderBoardService;
use App\Services\OrderStatusService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderStatusService $status,
        private readonly AdminOrderBoardService $board,
    ) {
    }

    public function index(): View
    {
        return view('admin.orders.index', ['board' => $this->board->snapshot()]);
    }

    public function feed(): JsonResponse
    {
        return response()->json($this->board->snapshot());
    }

    public function advance(OrderTransitionRequest $request, Order $order): JsonResponse
    {
        return $this->transition(fn () => $this->status->advance($order, OrderStatus::from($request->validated('from'))));
    }

    public function cancel(OrderTransitionRequest $request, Order $order): JsonResponse
    {
        return $this->transition(fn () => $this->status->cancel($order, OrderStatus::from($request->validated('from'))));
    }


    private function transition(callable $action): JsonResponse
    {
        try {
            $action();
        } catch (DomainException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'board' => $this->board->snapshot(),
            ], 409);
        }

        return response()->json($this->board->snapshot());
    }
}