<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly OrderService $orderService)
    {

    }

    public function index(Request $request)
    {
        $company = $request->user()->company;

        return inertia('Orders/Index', [
            'orders' => $this->orderService->getForCompany($company),
        ]);
    }

    public function complete(Order $order)
    {
        $this->authorize('complete', $order);

        $this->orderService->complete($order);

        return back()->with(
            'success',
            'Sipariş tamamlandı.'
        );
    }

    public function cancel(Order $order)
    {
        $this->authorize('cancel', $order);

        $this->orderService->cancel($order);

        return back()->with(
            'success',
            'Sipariş iptal edildi.'
        );
    }
}
