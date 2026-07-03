<?php

namespace App\Jobs;

use App\Ai\Agents\PostGenerator;
use App\Models\RawContent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenererPostJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public RawContent $rawContent)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = (new PostGenerator)->prompt($this->rawContent->content);

        $this->rawContent->post()->create([
            'hook_propose'                  => $response['hook_propose'],
            'body_points'                   => $response['body_points'],
            'technical_readability_score'   => $response['technical_readability_score'],
            'suggested_hashtag'             => $response['suggested_hashtag'],
            'tone_compliance_justification' => $response['tone_compliance_justification'],
            'status'                        => 'draft',
        ]);

        $this->rawContent->update(['status' => 'processed']);
    }
}
