<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    public function test_supabase_connection_failure_returns_a_generic_error(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Internal endpoint details');
        });

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login')
            ->assertSessionHas('error', 'Layanan login sedang tidak dapat dihubungi. Silakan coba beberapa saat lagi.')
            ->assertDontSee('Internal endpoint details');
    }
}
