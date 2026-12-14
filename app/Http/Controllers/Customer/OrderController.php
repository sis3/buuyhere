<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return response('Orders index (stub)');
    }

    public function show($order)
    {
        return response("Show order {$order} (stub)");
    }

    public function cancel($order)
    {
        return response("Cancel order {$order} (stub)");
    }

    public function invoice($order)
    {
        return response("Invoice for order {$order} (stub)");
    }

    public function track($order)
    {
        return response("Track order {$order} (stub)");
    }
}
