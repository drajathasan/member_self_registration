<?php
/**
 * Test bootstrap — stubs SLiMS globals and classes so tests run
 * without a full SLiMS installation.
 *
 * Tested environment:
 *   PHP        : 8.2.x
 *   Extensions : mysqli, pdo, pdo_mysql, gd, mbstring, json, curl, openssl, fileinfo, intl
 *   MariaDB    : 10.5.x
 *   SLiMS      : 9.6.1+ (Bulian)
 *   OS         : Linux (Debian 12 / Docker)
 *
 * Minimum requirements (per plugin README):
 *   PHP   >= 8.1
 *   SLiMS >= 9.6.1
 */

declare(strict_types=1);

define('INDEX_AUTH', 1);
define('DS', DIRECTORY_SEPARATOR);

// ---------------------------------------------------------------------------
// Minimal SLiMS stubs
// ---------------------------------------------------------------------------

if (!class_exists('SLiMS\DB')) {
    class_alias(\MemberSelfRegistration\Tests\Stubs\DBStub::class, 'SLiMS\DB');
}

if (!class_exists('SLiMS\Plugins')) {
    class_alias(\MemberSelfRegistration\Tests\Stubs\PluginsStub::class, 'SLiMS\Plugins');
}

if (!function_exists('redirect')) {
    function redirect(): \MemberSelfRegistration\Tests\Stubs\RedirectStub {
        return new \MemberSelfRegistration\Tests\Stubs\RedirectStub();
    }
}

if (!function_exists('toastr')) {
    function toastr(string $msg): \MemberSelfRegistration\Tests\Stubs\ToastrStub {
        return new \MemberSelfRegistration\Tests\Stubs\ToastrStub($msg);
    }
}

if (!function_exists('pluginUrl')) {
    function pluginUrl(array $data = [], bool $reset = false): string {
        return '/admin/index.php?mod=membership';
    }
}

require_once __DIR__ . '/Stubs/DBStub.php';
require_once __DIR__ . '/Stubs/PluginsStub.php';
require_once __DIR__ . '/Stubs/RedirectStub.php';
require_once __DIR__ . '/Stubs/ToastrStub.php';
