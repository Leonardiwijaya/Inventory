<?php

namespace App\Http\Controllers;


use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Global')]
class GlobalController extends Controller
{
    #[Endpoint('Health')]
    public function health(): JsonResponse
    {
        return response()->json([
            'message' => 'OK'
        ]);
    }
}
