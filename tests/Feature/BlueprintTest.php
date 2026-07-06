<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('liste les blueprints d\'un utilisateur authentifié', function (){
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $user->blueprints()->create([
        'name' => 'Tech éducatif',
        'tone' => 'professionnel',
        'max_characters' => 280,
        'max_hashtags' => 2,
    ]);

    $response = $this->getJson('/api/blueprints');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                ['id', 'name', 'tone', 'max_hashtags', 'max_characters'],
            ],
    ]);
});