<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\HaditsService;
use Illuminate\Http\Request;

class HaditsController extends Controller
{
     public function __construct(
        protected HaditsService $haditsService
    ) {}

    public function books()
    {
        return response()->json([
            'success' => true,
            'data' => $this->haditsService->getAllowedTables(),
        ]);
    }

    public function index(Request $request, string $book)
    {
        $perPage = (int) $request->get('per_page', 20);
        $keyword = trim((string) $request->get('q', ''));

        if ($keyword !== '') {
            $data = $this->haditsService->search($book, $keyword, $perPage);
        } else {
            $data = $this->haditsService->getPaginated($book, $perPage);
        }

        return response()->json([
            'success' => true,
            'book' => $book,
            'data' => $data,
        ]);
    }

    public function show(string $book, int $id)
    {
        $data = $this->haditsService->getDetail($book, $id);

        return response()->json([
            'success' => true,
            'book' => $book,
            'data' => $data,
        ]);
    }
}
