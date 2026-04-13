# Changelog

Format mengikuti [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

## [Unreleased]

### Fixed
- `save.php`: Ganti `INSERT IGNORE` dengan validasi eksplisit — duplikat NIS kini menampilkan pesan error yang jelas
- `save.php`: Tambah server-side required field validation
- `acc.php`: Whitelist kolom yang boleh masuk ke tabel `member`
- `acc.php`: Ganti `INSERT IGNORE` dengan `INSERT` + cek duplikat eksplisit
- `acc.php`: Fix password hashing — nilai di `$result` kini ter-update dengan benar
- `acc.php`: Tambah try/catch — DB error tidak lagi menyebabkan white screen
- `index.php`: Fix typo `$_GET['actuion']` → `$_GET['action']`
- `index.php`: Tampilkan `self_regis_error` sebagai Bootstrap alert

### Added
- `src/RegistrationValidator.php`: Logika validasi yang dapat ditest secara unit
- Test suite dengan PHPUnit 10 (7 test, 12 assertions)
- `composer.json` dengan dev dependencies
- GitHub Actions CI workflow (PHP 8.1, 8.2, 8.3)
- `CONTRIBUTING.md`, `CHANGELOG.md`, issue/PR templates

## [2.0.2] — 2024-10-09

### Changed
- Update dependencies

## [2.0.0] — 2022-03-28

### Added
- Rilis awal plugin v2 dengan schema builder
