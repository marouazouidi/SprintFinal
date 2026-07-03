<?php

namespace App\Http\Controllers\Api;

use App\Ai\Agents\PostGenerator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreContentRequest;
use App\Jobs\GenererPostJob;

class ContentController extends Controller
{
public function repurpose(StoreContentRequest $request)
{
    $rawContent = $request->user()->rawContents()->create([
        'blueprint_id' => $request->validated('blueprint_id'),
        'content'      => $request->validated('content'),
        'status'       => 'pending',
    ]);

    GenererPostJob::dispatch($rawContent);

    return response()->json([
        'message' => 'Post généré.', 
        'raw_content_id' => $rawContent->id
        ], 202);
}}
