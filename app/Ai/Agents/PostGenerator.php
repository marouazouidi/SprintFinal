<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Stringable;

class PostGenerator implements Agent, Conversational, HasStructuredOutput, HasTools
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'Tu es un ghostwriter pour la tech community sur X. À partir dun contenu technique brut, tu produis un post optimisé : un hook accrocheur, des points clés courts, un score de lisibilité technique, des hashtags pertinents, et une justification du respect du ton';
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [];
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'hook_propose'                  => $schema->string()->required(),
            'body_points'                   => $schema->array()->items($schema->string())->required(),
            'technical_readability_score'   => $schema->integer()->required(),
            'suggested_hashtag'            => $schema->array()->items($schema->string())->required(),
            'tone_compliance_justification' => $schema->string()->required(),
        ];
    }
}
