# Technical Design Document

ZAFFICO Corporate Website and CMS. Read this together with [SRS.md](SRS.md).

## 1. Technology stack

| Layer | Technology |
| --- | --- |
| Language | PHP 8.3 |
| Framework | Laravel 13 |
| Admin panel | Filament (version compatible with Laravel 13) |
| Database | PostgreSQL |
| Front end | Blade templates, Tailwind CSS 4, Vite |
| Testing | PHPUnit 12 |
| Code style | Laravel Pint |

## 2. Architecture

The system is a single Laravel application with two entry points that share the same models and database.

```mermaid
flowchart TB
    subgraph publicSide [Public Website]
        Routes["routes/web.php"] --> Controllers["App/Http/Controllers"]
        Controllers --> Views["resources/views (Blade)"]
    end
    subgraph adminSide [Admin CMS]
        Panel["AdminPanelProvider (/admin)"] --> Resources["App/Filament/Resources"]
    end
    Controllers --> Models["App/Models"]
    Resources --> Models
    Models --> DB[(PostgreSQL)]
    Resources --> Disk["public disk: storage/app/public"]
    Views -->|"Storage::url()"| Disk
```

### 2.1 Directory layout (planned)

```
app/
  Filament/
    Resources/          # One Filament resource per content type
    Widgets/            # Dashboard widgets
  Http/Controllers/     # Public site controllers
  Models/               # Eloquent models
  Providers/Filament/AdminPanelProvider.php
database/
  migrations/
  factories/
  seeders/
resources/
  views/
    layouts/app.blade.php
    components/         # Header, footer, cards, etc.
    pages/              # home, about, contact
    news/ gallery/ team/ corporate-announcements/
routes/web.php
docs/                   # This documentation
```

## 3. Public routes

| Method | URI | Controller@action | View |
| --- | --- | --- | --- |
| GET | `/` | `HomeController@index` | `pages.home` |
| GET | `/about` | route view | `pages.about` (sections in `config/about.php`) |
| GET | `/contact` | route view | `pages.contact` |
| GET | `/news` | `NewsController@index` | `news.index` |
| GET | `/news/{newsPost:slug}` | `NewsController@show` | `news.show` |
| GET | `/gallery` | `GalleryController@index` | `gallery.index` |
| GET | `/gallery/{galleryAlbum:slug}` | `GalleryController@show` | `gallery.show` |
| GET | `/corporate-governance` | `GovernanceController` | `governance.index` |
| GET | `/team` | redirect | `team` → `/corporate-governance` |
| GET | `/plantations` | `PlantationController@index` | `pages.plantations.index` |
| GET | `/plantations/{slug}` | `PlantationController@show` | `pages.plantations.show` |
| GET | `/value-addition` | `ValueAdditionController@index` | `pages.value-addition.index` (facility hub) |
| GET | `/value-addition/{slug}` | `ValueAdditionController@show` | `pages.value-addition.show` (CMS sections per facility from `config/zaffico.php` `value_addition_menu`) |
| GET | `/corporate-announcements` | `DocumentController` | `corporate-announcements` |
| GET | `/downloads` | redirect (301) | → `/corporate-announcements` |
| GET | `/robots.txt` | `RobotsController` | Plain text; disallows `/admin`; links sitemap |
| GET | `/sitemap.xml` | `SitemapController` | XML sitemap (static + published CMS URLs) |

Filament registers all routes under `/admin` automatically.

## 4. Data dictionary

All tables also have `id` (bigint primary key) and `created_at` / `updated_at` timestamps.

### 4.1 `users`

| Column | Type | Rules |
| --- | --- | --- |
| name | string | required |
| email | string | required, unique |
| password | string | hashed |
| is_admin | boolean | default `false`; grants CMS access |
| is_super_admin | boolean | default `false`; grants admin user management |

### 4.2 `news_posts`

| Column | Type | Rules |
| --- | --- | --- |
| title | string(255) | required |
| slug | string | required, unique |
| excerpt | text | nullable, max 300 characters |
| body | longText | required, rich text HTML |
| cover_image | string | nullable, path on public disk (`news/`) |
| published_at | timestamp | nullable |
| is_published | boolean | default `false` |

**Visible publicly when** `is_published = true` and `published_at <= now()`.

### 4.3 `gallery_albums`

| Column | Type | Rules |
| --- | --- | --- |
| title | string | required |
| slug | string | required, unique |
| description | text | nullable |
| cover_image | string | nullable (`gallery/covers/`) |
| is_published | boolean | default `true` |

### 4.4 `gallery_items`

| Column | Type | Rules |
| --- | --- | --- |
| gallery_album_id | foreign key | required, cascade on delete |
| type | string | `image` or `video` |
| image_path | string | required when type is `image` (`gallery/items/`) |
| video_url | string | required when type is `video`; YouTube or Vimeo URL |
| caption | string | nullable |
| sort_order | integer | default 0 |

### 4.5 `team_members`

| Column | Type | Rules |
| --- | --- | --- |
| name | string | required |
| position | string | required |
| group | string | `board` or `management` |
| photo | string | nullable (`team/`) |
| bio | text | nullable |
| sort_order | integer | default 0 |
| is_active | boolean | default `true` |

### 4.6 `documents`

| Column | Type | Rules |
| --- | --- | --- |
| title | string | required |
| category | string | `annual_report`, `policy`, `brochure`, `other` |
| file_path | string | required (`documents/`) |
| mime_type | string | set automatically |
| file_size | bigint | bytes, set automatically |
| published_at | date | nullable |
| is_published | boolean | default `true` |

### 4.7 `plantations`

| Column | Type | Rules |
| --- | --- | --- |
| title | string | required |
| slug | string | required, unique |
| location | string | nullable (district/province label) |
| excerpt | text | nullable |
| body | longText | required, rich text HTML |
| sort_order | integer | default 0 |
| is_published | boolean | default `false` |
| published_at | timestamp | nullable |

**Visible publicly when** `is_published = true` and `published_at <= now()`.

## 5. Key implementation rules

- **Visibility scopes:** public controllers must always filter with these query scopes:
  - `NewsPost::published()`: published and `published_at` reached
  - `Document::published()`: published and `published_at` empty or reached
  - `GalleryAlbum::published()`
  - `Plantation::published()`, plus `ordered()` (by `sort_order`, then title)
  - `TeamMember::active()`, plus `ordered()` (by `sort_order`, then name)
- **Slugs:** the `App\Models\Concerns\HasSlug` trait fills an empty slug from the title (or name) on save and appends `-2`, `-3`, and so on to keep it unique. Filament forms also validate uniqueness.
- **Enums:** `TeamGroup`, `DocumentCategory`, and `GalleryItemType` are PHP backed enums cast on the models and used as Filament select options.
- **File cleanup:** the `App\Models\Concerns\DeletesFiles` trait removes a model's files (listed in `fileAttributes()`) from the `public` disk when they are replaced or the record is deleted. Deleting a gallery album deletes its items through Eloquent so their images are removed too.
- **Document metadata:** `Document` fills `mime_type` and `file_size` from the stored file whenever `file_path` changes.
- **Sample data:** `php artisan migrate:fresh --seed` creates CMS users (`superadmin@zaffico.co.zm` and `admin@zaffico.co.zm`, password `password`) and sample content with placeholder images and PDFs. Seeding does nothing in production.
- **Admin access:** `User` implements `Filament\Models\Contracts\FilamentUser`; `canAccessPanel()` returns `$this->is_admin`. The user resource is visible only to users with `is_super_admin`, enforced by a `UserPolicy`.
- **Uploads:** Filament `FileUpload` fields use `->disk('public')`, a per-type `->directory()`, `->acceptedFileTypes()`, and `->maxSize()` as set out in the SRS.
- **N+1 prevention:** eager load relations (`category`, `items`) in public controllers.

## 6. Environment configuration

Key `.env` values:

| Key | Development | Production |
| --- | --- | --- |
| `APP_NAME` | `ZAFFICO` | `ZAFFICO` |
| `APP_ENV` | `local` | `production` |
| `APP_DEBUG` | `true` | `false` |
| `APP_URL` | `http://127.0.0.1:8000` | `https://<domain>` |
| `DB_CONNECTION` | `pgsql` | `pgsql` |
| `FILESYSTEM_DISK` | `public` | `public` (or `s3`) |
| `MAIL_MAILER` | `log` | `smtp` |

Never commit `.env`. Keep `.env.example` up to date with the keys, without real secrets.

## 7. Testing strategy

- **Feature tests** (`tests/Feature`): every public route returns 200; drafts and future-dated content return 404 or are not listed; non-admin users cannot access `/admin`.
- **Unit tests** (`tests/Unit`): slug generation and publishing scopes.
- Run with `composer test`.
