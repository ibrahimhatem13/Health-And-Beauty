<?php

namespace App\Http\Controllers\Api\Home\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Home\TipResource;
use App\Models\Home\Tip;
use Illuminate\Http\Request;

class TipController extends Controller
{
    public function index(Request $request)
    {
        $query = Tip::with('author');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tips = $query->orderBy('published_at', 'desc')->paginate(20);

        return TipResource::collection($tips);
    }

    public function show($id)
    {
        $tip = Tip::with('author')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new TipResource($tip),
        ]);
    }

}
