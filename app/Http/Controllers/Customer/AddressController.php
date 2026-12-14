<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        return response('Addresses index (stub)');
    }

    public function store(Request $request)
    {
        return response('Store address (stub)');
    }

    public function update(Request $request, $address)
    {
        return response("Update address {$address} (stub)");
    }

    public function destroy($address)
    {
        return response("Destroy address {$address} (stub)");
    }

    public function setDefault($address)
    {
        return response("Set default address {$address} (stub)");
    }
}
