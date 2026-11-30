<?php

namespace App\Modules\Directory\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tombs;
use App\Models\Wedding;
use App\Models\Worker;
use Illuminate\Http\JsonResponse;

/** Tombs, weddings and craftsmen for the mobile app. */
class PublicDirectoryController extends Controller
{
    public function tombs(): JsonResponse
    {
        return response()->json(Tombs::with('regionRecord')->orderBy('name')->get());
    }

    public function weddings(): JsonResponse
    {
        return response()->json(Wedding::orderBy('date')->get());
    }

    public function workers(): JsonResponse
    {
        return response()->json(Worker::all());
    }
}
