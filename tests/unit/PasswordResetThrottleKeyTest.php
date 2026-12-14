<?php

use App\Controllers\PasswordReset;
use Config\Cache;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PasswordResetThrottleKeyTest extends CIUnitTestCase
{
    public function testKeysHaveNoReservedCacheCharacters(): void
    {
        foreach (['::1', '2001:db8::ff00:42:8329', 'nombre@dominio.com', '{raro}(x)/y\\z'] as $value) {
            $key = PasswordReset::throttleKey('ip', $value);
            $this->assertSame(strpbrk($key, config(Cache::class)->reservedCharacters), false, $value);
        }
    }

    public function testScopesDoNotCollide(): void
    {
        $this->assertNotSame(
            PasswordReset::throttleKey('ip', 'a@b.co'),
            PasswordReset::throttleKey('email', 'a@b.co')
        );
    }
}
