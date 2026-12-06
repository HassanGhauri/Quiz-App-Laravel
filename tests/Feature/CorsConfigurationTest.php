<?php

namespace Tests\Feature;

use Tests\TestCase;

class CorsConfigurationTest extends TestCase
{
    public function test_preflight_requests_are_allowed_from_configured_origins(): void
    {
        foreach (config('cors.allowed_origins') as $origin) {
            $response = $this->withHeaders([
                'Origin' => $origin,
                'Access-Control-Request-Method' => 'GET',
            ])->options('/api/cqs/quizzes');

            $response->assertNoContent();
            $response->assertHeader('Access-Control-Allow-Origin', $origin);
        }
    }

    public function test_preflight_requests_do_not_allow_unconfigured_origins(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'https://not-allowed.example',
            'Access-Control-Request-Method' => 'GET',
        ])->options('/api/cqs/quizzes');

        $response->assertNoContent();
        $response->assertHeaderMissing('Access-Control-Allow-Origin');
    }
}
