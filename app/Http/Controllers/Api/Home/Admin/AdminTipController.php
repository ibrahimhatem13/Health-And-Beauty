<?php

namespace App\Http\Controllers\Api\Home\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Home\Tip\StoreTipRequest;
use App\Http\Requests\Home\Tip\UpdateTipRequest;
use App\Http\Resources\Home\TipResource;
use App\Models\Home\Tip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminTipController extends Controller
{
    public function index(Request $request)
    {
        $query = Tip::with('doctor');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tips = $query->orderBy('published_at', 'desc')->paginate(20);

        return TipResource::collection($tips);
    }

    public function store(StoreTipRequest $request)
    {
        $imagePath = $request->file('image')->store('tips', 'public');

        $tip = Tip::create([
            'title' => $request->title,
            'description' => $request->description,
            'content' => $request->content,
            'image' => $imagePath,
            'doctor_id' => $request->author_id,
            'order' => $request->order ?? 0,
            'is_active' => $request->is_active ?? true,
            'published_at' => $request->published_at ?? now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة النصيحة بنجاح',
            'data' => new TipResource($tip->load('doctor')),
        ], 201);
    }

    public function show($id)
    {
        $tip = Tip::with('doctor')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new TipResource($tip),
        ]);
    }

    public function update(UpdateTipRequest $request, $id)
    {
        $tip = Tip::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($tip->image) {
                Storage::disk('public')->delete($tip->image);
            }
            $tip->image = $request->file('image')->store('tips', 'public');
        }

        $tip->update($request->only([
            'title',
            'description',
            'content',
            'doctor_id',
            'order',
            'is_active',
            'published_at'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث النصيحة بنجاح',
            'data' => new TipResource($tip->load('doctor')),
        ]);
    }

    public function destroy($id)
    {
        $tip = Tip::findOrFail($id);

        if ($tip->image) {
            Storage::disk('public')->delete($tip->image);
        }

        $tip->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف النصيحة بنجاح',
        ]);
    }
    
}
