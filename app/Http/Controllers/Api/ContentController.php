<?php

namespace App\Http\Controllers\Api;

use App\Ai\Agents\PostGenerator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreContentRequest;

class ContentController extends Controller
{
public function repurpose(StoreContentRequest $request)
{
    $rawContent = $request->user()->rawContents()->create([
        'blueprint_id' => $request->validated('blueprint_id'),
        'content'      => $request->validated('content'),
        'status'       => 'pending',
    ]);

    $response = (new PostGenerator)->prompt($rawContent->content);

    $rawContent->post()->create([
        'hook_propose'                  => $response['hook_propose'],
        'body_points'                   => $response['body_points'],
        'technical_readability_score'   => $response['technical_readability_score'],
        'suggested_hashtag'             => $response['suggested_hashtag'],
        'tone_compliance_justification' => $response['tone_compliance_justification'],
        'status'                        => 'draft',
    ]);

    $rawContent->update(['status' => 'processed']);

    return response()->json(['message' => 'Post généré.', 'raw_content_id' => $rawContent->id]);
}}
