<?php
declare(strict_types=1);

namespace MemberSelfRegistration\Tests\Unit;

use MemberSelfRegistration\RegistrationValidator;
use MemberSelfRegistration\Tests\Stubs\DBStub;
use PHPUnit\Framework\TestCase;

/**
 * @covers \MemberSelfRegistration\RegistrationValidator
 *
 * Environment:
 *   PHP     >= 8.1
 *   SLiMS   >= 9.6.1 (Bulian)
 *   MariaDB >= 10.5
 *
 * These tests use DBStub — no real database required.
 * Run: composer test
 */
class RegistrationValidatorTest extends TestCase
{
    private const TABLE = 'self_registration_daftar_online';

    protected function setUp(): void
    {
        DBStub::reset();
    }

    // -----------------------------------------------------------------------
    // NIS empty
    // -----------------------------------------------------------------------

    public function test_throws_when_nis_is_empty(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('NIS/ID tidak boleh kosong');

        (new RegistrationValidator(self::TABLE))->validate('', 'pass', 'pass');
    }

    public function test_throws_when_nis_is_whitespace(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new RegistrationValidator(self::TABLE))->validate('   ', 'pass', 'pass');
    }

    // -----------------------------------------------------------------------
    // Duplicate NIS in pending table
    // -----------------------------------------------------------------------

    public function test_throws_when_nis_already_pending(): void
    {
        DBStub::willReturn(self::TABLE, rowCount: 1);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('sedang menunggu verifikasi');

        (new RegistrationValidator(self::TABLE))->validate('12345', 'pass', 'pass');
    }

    // -----------------------------------------------------------------------
    // Duplicate NIS in active member table
    // -----------------------------------------------------------------------

    public function test_throws_when_nis_already_active_member(): void
    {
        DBStub::willReturn(self::TABLE, rowCount: 0);   // not pending
        DBStub::willReturn('member', rowCount: 1);       // active member exists

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('anggota aktif');

        (new RegistrationValidator(self::TABLE))->validate('12345', 'pass', 'pass');
    }

    // -----------------------------------------------------------------------
    // Password mismatch
    // -----------------------------------------------------------------------

    public function test_throws_when_passwords_do_not_match(): void
    {
        DBStub::willReturn(self::TABLE, rowCount: 0);
        DBStub::willReturn('member', rowCount: 0);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Password tidak cocok');

        (new RegistrationValidator(self::TABLE))->validate('12345', 'abc', 'xyz');
    }

    // -----------------------------------------------------------------------
    // Happy path
    // -----------------------------------------------------------------------

    public function test_passes_with_valid_unique_nis_and_matching_password(): void
    {
        DBStub::willReturn(self::TABLE, rowCount: 0);
        DBStub::willReturn('member', rowCount: 0);

        // Should not throw
        (new RegistrationValidator(self::TABLE))->validate('12345', 'StrongPass1', 'StrongPass1');

        $this->assertTrue(true); // reached here = no exception
    }

    // -----------------------------------------------------------------------
    // XSS in NIS
    // -----------------------------------------------------------------------

    public function test_nis_is_html_escaped_in_error_message(): void
    {
        DBStub::willReturn(self::TABLE, rowCount: 1);

        try {
            (new RegistrationValidator(self::TABLE))->validate('<script>alert(1)</script>', 'p', 'p');
            $this->fail('Expected exception not thrown');
        } catch (\InvalidArgumentException $e) {
            $this->assertStringNotContainsString('<script>', $e->getMessage());
            $this->assertStringContainsString('&lt;script&gt;', $e->getMessage());
        }
    }
}
