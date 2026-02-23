<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PortofolioResource;
use App\Models\Portofolio;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function index(Request $request)
    {
        $validTypes = ['web', 'video', 'design', 'photo'];

        // Validasi type
        if ($request->type && !in_array($request->type, $validTypes)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid type filter'
            ], 404);
        }

        $query = Portofolio::with(['category:id,name', 'keypoint:id,portofolio_id,name'])
            ->when(
                $request->search,
                fn($q, $search) =>
                $q->where(
                    fn($qq) => $qq
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                )
            )
            ->when($request->type, fn($q, $type) => $q->where('type', $type))
            ->when($request->category_id, fn($q, $category) => $q->where('category_id', $category));

        // Sorting
        $sortBy = $request->sort_by ?? 'created_at';
        $sortOrder = $request->sort_order ?? 'desc';
        $allowedSort = ['title', 'created_at', 'updated_at'];
        $sortBy = in_array($sortBy, $allowedSort) ? $sortBy : 'created_at';
        $sortOrder = in_array($sortOrder, ['asc', 'desc']) ? $sortOrder : 'desc';

        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->per_page ?? 10;
        $paginated = $query->paginate($perPage);

        if ($paginated->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No portofolio found for given filter'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Portofolios retrieved successfully',
            'data' => PortofolioResource::collection($paginated),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total()
            ]
        ]);
    }

    public function show($slug)
    {
        $portofolio = Portofolio::with(['category:id,name', 'keypoint:id,portofolio_id,name'])
            ->where('slug', $slug)
            ->first();

        if (!$portofolio) {
            return response()->json([
                'success' => false,
                'message' => 'Portofolio not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Portofolio retrieved successfully',
            'data' => new PortofolioResource($portofolio)
        ]);
    }
}
