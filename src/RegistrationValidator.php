<?php
declare(strict_types=1);

namespace MemberSelfRegistration;

use SLiMS\DB;

/**
 * Registration validator — extracted from save.php for testability.
 *
 * Validates a registration submission before it is persisted.
 * All checks throw \InvalidArgumentException with a user-friendly
 * message so the caller can redirect back with the error.
 */
class RegistrationValidator
{
    public function __construct(private readonly string $baseTable) {}

    /**
     * @throws \InvalidArgumentException
     */
    public function validate(string $nisValue, string $password, string $confirmPassword): void
    {
        $this->validateNisNotEmpty($nisValue);
        $this->validateNisNotPending($nisValue);
        $this->validateNisNotActiveMember($nisValue);
        $this->validatePasswordMatch($password, $confirmPassword);
    }

    private function validateNisNotEmpty(string $nis): void
    {
        if (empty(trim($nis))) {
            throw new \InvalidArgumentException('NIS/ID tidak boleh kosong.');
        }
    }

    private function validateNisNotPending(string $nis): void
    {
        $stmt = DB::getInstance()->prepare('SELECT id FROM ' . $this->baseTable . ' WHERE member_id = ?');
        $stmt->execute([$nis]);
        if ($stmt->rowCount() > 0) {
            throw new \InvalidArgumentException(
                'NIS/ID ' . htmlspecialchars($nis) . ' sudah terdaftar dan sedang menunggu verifikasi pustakawan.'
            );
        }
    }

    private function validateNisNotActiveMember(string $nis): void
    {
        $stmt = DB::getInstance()->prepare('SELECT member_id FROM member WHERE member_id = ?');
        $stmt->execute([$nis]);
        if ($stmt->rowCount() > 0) {
            throw new \InvalidArgumentException(
                'NIS/ID ' . htmlspecialchars($nis) . ' sudah terdaftar sebagai anggota aktif perpustakaan.'
            );
        }
    }

    private function validatePasswordMatch(string $password, string $confirm): void
    {
        if ($password !== $confirm) {
            throw new \InvalidArgumentException('Password tidak cocok.');
        }
    }
}
