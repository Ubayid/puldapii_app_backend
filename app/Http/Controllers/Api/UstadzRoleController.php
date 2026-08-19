<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UstadzRole;
use Illuminate\Http\Request;

class UstadzRoleController extends Controller
{
    // GET /api/products?per_page=10
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $data = UstadzRole::query()
            ->latest()
            ->paginate($perPage);
       
        return response()->json([
            'success' => true,
            'message' => 'List role ustadz',
            'data' => $data
        ]);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $ustadzRole = UstadzRole::find($id);

        if (!$ustadzRole) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan'
            ], 404);
        }
      
        return response()->json([
            'success' => true,
            'message' => 'Detail role ustadz',
            'data' => $ustadzRole
        ]);
    }

}
