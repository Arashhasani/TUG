<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDriverRequest;
use App\Http\Resources\DriverResource;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::all();
        return DriverResource::collection($drivers);
    }

    public function store(StoreDriverRequest $request)
    {
        $driver = Driver::create($request->validated());
        return new DriverResource($driver);
    }
}
