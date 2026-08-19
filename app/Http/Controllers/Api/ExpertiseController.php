<?php

namespace App\Http\Controllers\Api;

use App\Models\Expertise;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpertiseController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Expertise::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'List expertise',
            'data' => $data,
        ]);
    }
}
