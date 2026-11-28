# curly-memory

**Sistem Manajemen Pembelajaran (LMS)** berbasis **Laravel 12 + Inertia.js + React** — mendukung tiga peran (admin, guru/guide, siswa) dengan kelas online, konten pembelajaran, kuis, pencapaian/gamifikasi, dan notifikasi.

## Fitur

- **Multi-role**: admin, teacher (guide), student — dengan middleware `role:`
- **Classroom**: admin membuat kelas, guru ditugaskan, siswa bergabung via kode undangan
- **Konten pembelajaran**: guru membuat konten, siswa menandai selesai
- **Kuis**: siswa mengerjakan kuis, rekap nilai diekspor ke Excel (`maatwebsite/excel`)
- **Gamifikasi**: sistem achievement (QuizChallenger, PerfectScore, TopRanker, LegendaryLearner, dll.) via `app/Achievements/`
- **Notifikasi**: event-driven (kelas baru, konten baru, kuis selesai, siswa bergabung, achievement unlocked) — direncanakan via Laravel Notification + shared props Inertia (lihat `PLAN.md`)
- **Monitoring & admin**: DataTable kustom, monitoring aktivitas

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12, PHP ^8.2 |
| Frontend | Inertia.js 2 + React |
| Auth | Laravel Sanctum |
| Data | SQLite (default) / MySQL, Redis opsional |
| Excel | maatwebsite/excel |
| Routing | tightenco/ziggy |
| Testing | Pest 3 |

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Konfigurasi database di `.env` (default SQLite, MySQL opsional), lalu:

```bash
php artisan migrate
npm run dev
php artisan serve
```

## Testing

```bash
php artisan test       # / vendor/bin/pest
```

## Struktur Proyek (ringkas)

```
├── app/
│   ├── Achievements/        # Gamifikasi achievement
│   ├── Enums/               # RoleEnum, dll.
│   ├── Events/              # AchievementUnlocked, ContentCompleted
│   ├── Exports/             # RekapNilaiExport
│   └── Http/Controllers/    # Admin/, Teacher/, Student/
├── routes/web.php
├── PLAN.md                  # Rencana implementasi sistem notifikasi
└── composer.json
```

## Lisensi

MIT (sesuai `composer.json`).
