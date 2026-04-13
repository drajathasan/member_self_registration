# Panduan Kontribusi

Terima kasih telah tertarik berkontribusi! Berikut panduan untuk memulai.

## Setup Development

```bash
git clone https://github.com/drajathasan/member_self_registration.git
cd member_self_registration
composer install
```

## Menjalankan Test

```bash
./vendor/bin/phpunit --testdox
```

Test tidak membutuhkan instalasi SLiMS — semua dependency di-stub.

## Konvensi Kode

- PHP 8.1+ dengan `declare(strict_types=1)`
- Type hints pada semua parameter dan return type
- Nama class: `PascalCase`, method: `camelCase`, konstanta: `UPPER_SNAKE_CASE`
- Tidak ada global functions baru — gunakan class

## Alur PR

1. Fork repo ini
2. Buat branch dari `master`: `git checkout -b fix/nama-fix`
3. Tulis test untuk perubahan kamu
4. Pastikan semua test pass: `./vendor/bin/phpunit`
5. Submit PR ke branch `master`

## Melaporkan Bug

Gunakan [issue template](.github/ISSUE_TEMPLATE/bug_report.md).

Sertakan:
- Versi PHP dan SLiMS
- Langkah reproduksi
- Expected vs actual behavior
