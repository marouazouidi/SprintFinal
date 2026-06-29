<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlueprintRequest;
use App\Http\Resources\BlueprintResource;
use App\Models\Blueprint;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlueprintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $blueprints = $request->user()
            ->blueprints()
            ->latest()
            ->get();

        return BlueprintResource::collection($blueprints);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlueprintRequest $request)
    {
        $blueprint = Blueprint::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]);

        return (new BlueprintResource($blueprint))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Blueprint $blueprint)
    {
        return new BlueprintResource($blueprint);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBlueprintRequest $request, Blueprint $blueprint)
    {
        $blueprint->update(
            $request->Validated()
        );

        return new BlueprintResource($blueprint);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blueprint $blueprint)
    {
        $blueprint->delete();
        return response()->json([
            'messag' => 'Blueprint deleted successfully'
        ]);
    }
}
