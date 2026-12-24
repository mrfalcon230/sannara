<?php

namespace Tests\Unit;

use App\Support\UrlGuard;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UrlGuardTest extends TestCase
{
    public function test_it_rejects_local_addresses(): void
    {
        foreach (['http://127.0.0.1/admin', 'http://localhost:6379/', 'http://10.0.0.5/', 'http://192.168.1.1/', 'http://169.254.169.254/latest/meta-data/'] as $url) {
            try {
                UrlGuard::assertPublicUrl($url);
                $this->fail('Expected rejection for '.$url);
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('url', $exception->errors());
            }
        }
    }

    public function test_it_rejects_other_schemes(): void
    {
        $this->expectException(ValidationException::class);

        UrlGuard::assertPublicUrl('file:///etc/passwd');
    }

    public function test_it_rejects_garbage(): void
    {
        $this->expectException(ValidationException::class);

        UrlGuard::assertPublicUrl('not a url');
    }
}
