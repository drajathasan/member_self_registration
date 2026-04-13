# Member Self Registration — SLiMS Plugin

Plugin untuk pendaftaran anggota perpustakaan secara mandiri (online) melalui halaman OPAC SLiMS.

[![Tests](https://github.com/drajathasan/member_self_registration/actions/workflows/tests.yml/badge.svg)](https://github.com/drajathasan/member_self_registration/actions/workflows/tests.yml)
[![PHPStan](https://github.com/drajathasan/member_self_registration/actions/workflows/tests.yml/badge.svg?label=PHPStan)](https://github.com/drajathasan/member_self_registration/actions/workflows/tests.yml)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.1-blue)](https://php.net)
[![SLiMS](https://img.shields.io/badge/SLiMS-9.6.1%2B-green)](https://slims.web.id)
[![License](https://img.shields.io/badge/license-GPL--3.0-orange)](LICENSE)

## Fitur

- Form pendaftaran mandiri yang dapat dikustomisasi (field, label, urutan)
- Validasi duplikat NIS di tabel pending dan anggota aktif
- Approval/reject oleh pustakawan dari admin panel
- Pesan error yang jelas untuk pengguna
- Mendukung upload foto profil (opsional)
- CSRF protection bawaan

## Prasyarat

| Komponen | Versi Minimum |
|----------|---------------|
| PHP | 8.1 |
| SLiMS | 9.6.1 (Bulian) |
| MariaDB / MySQL | 10.3 / 5.7 |
| Ekstensi PHP | `pdo`, `pdo_mysql`, `mbstring`, `gd` |

## Instalasi

1. Download dari [Releases](https://github.com/drajathasan/member_self_registration/releases)
2. Ekstrak ke folder `plugins/member_self_registration/`
3. Login admin SLiMS → **Sistem** → **Plugin** → aktifkan plugin
4. Buka **Keanggotaan** → **Daftar Online** → buat schema form
5. Tambahkan link di navbar OPAC (lihat [Konfigurasi Navbar](#konfigurasi-navbar))

## Konfigurasi Navbar

Edit `template/default/parts/_navbar.php`, ganti bagian `Member Area`:

```php
<?php } else { ?>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
            Area Anggota
        </a>
        <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="index.php?p=member">Masuk</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="index.php?p=daftar_online">Daftar Online</a>
        </div>
    </li>
<?php } ?>
```

## Development

```bash
git clone https://github.com/drajathasan/member_self_registration.git
cd member_self_registration
composer install
./vendor/bin/phpunit --testdox
```

## Kontribusi

Lihat [CONTRIBUTING.md](CONTRIBUTING.md) untuk panduan kontribusi.

## Lisensi

GPL-3.0 — lihat [LICENSE](LICENSE)
