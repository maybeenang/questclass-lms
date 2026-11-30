# QuestClass LMS

A **Learning Management System (LMS)** built on **Laravel 12 + Inertia.js + React**, supporting three roles (admin, teacher/guide, student) with online classrooms, learning content, quizzes, achievements/gamification, and notifications.

## Features

- **Multi-role**: admin, teacher (guide), student, enforced with `role:` middleware
- **Classrooms**: admin creates classes, teachers are assigned, students join via invite codes
- **Learning content**: teachers publish content, students mark it completed
- **Quizzes**: students take quizzes, teachers export grade recaps to Excel (`maatwebsite/excel`)
- **Gamification**: achievement system (QuizChallenger, PerfectScore, TopRanker, LegendaryLearner, and more) in `app/Achievements/`
- **Notifications**: event driven (new class, new content, quiz completed, student joined, achievement unlocked), planned via Laravel Notifications and Inertia shared props (see `PLAN.md`)
- **Monitoring and admin**: custom DataTables and activity monitoring

## Tech Stack

| Component | Technology |
|---|---|
| Backend | Laravel 12, PHP ^8.2 |
| Frontend | Inertia.js 2 + React |
| Auth | Laravel Sanctum |
| Data | SQLite (default) / MySQL, optional Redis |
| Excel | maatwebsite/excel |
| Routing | tightenco/ziggy |
| Testing | Pest 3 |

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env` (SQLite by default, MySQL optional), then:

```bash
php artisan migrate
npm run dev
php artisan serve
```

## Testing

```bash
php artisan test       # or: vendor/bin/pest
```

## Project Structure (summary)

```
├── app/
│   ├── Achievements/        # Gamification achievements
│   ├── Enums/               # RoleEnum, etc.
│   ├── Events/              # AchievementUnlocked, ContentCompleted
│   ├── Exports/             # RekapNilaiExport
│   └── Http/Controllers/    # Admin/, Teacher/, Student/
├── routes/web.php
├── PLAN.md                  # Notification system implementation plan
└── composer.json
```

## License

MIT (per `composer.json`).
