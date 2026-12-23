# asset-api: Claude Code + Laravel REST API sample

The finished sample app from **Claude Code + Laravel: Build a REST API with AI**, Episode 9 of my free course *Mastering Claude & Claude Code*.

- 🎬 Watch the video: https://youtu.be/pWmJWxfwDQE
- 📖 Read the written guide: https://mouhimen.dev/claude-code-laravel-rest-api/
- ▶ Full course playlist: https://www.youtube.com/playlist?list=PLWt9MUzffNm8

It's a small IT asset inventory API (laptops, monitors and phones) built with **Laravel 13**, **Sanctum** API tokens and **Laravel Boost**, with feature tests for every endpoint.

## What's inside

| Part | File |
|---|---|
| Migration (unique `asset_tag`, `status` defaults to `in_stock`, owner `user_id`) | `database/migrations/*_create_assets_table.php` |
| Model + factory | `app/Models/Asset.php`, `database/factories/AssetFactory.php` |
| Validation | `app/Http/Requests/StoreAssetRequest.php`, `UpdateAssetRequest.php` |
| API resource (only listed fields leave the API) | `app/Http/Resources/AssetResource.php` |
| Ownership checks | `app/Policies/AssetPolicy.php` + `Gate::authorize()` in `AssetController` |
| Token login | `app/Http/Controllers/Api/TokenController.php` |
| Routes | `routes/api.php` |
| Feature tests | `tests/Feature/AssetApiTest.php` (12 tests from the video), `tests/Feature/TokenTest.php` |
| Claude Code context | `CLAUDE.md` (Boost guidelines + my rules), `.mcp.json` (Laravel Boost MCP server) |
| Claude Code safety | `.claude/settings.json` (deny rules for `migrate:fresh`, `migrate:reset`, `db:wipe` and reading `.env`) |

## Requirements

- PHP 8.3 or newer with the SQLite extension
- Composer
- Optional: [Claude Code](https://code.claude.com/docs/en/overview) (Pro plan or higher, or a Claude Console account)

## Run it

```bash
git clone https://github.com/mouhimen/claude-code-laravel-rest-api.git
cd claude-code-laravel-rest-api
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # Windows PowerShell: New-Item database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The seeder creates a demo user (`abd@example.com` / `password`) and three sample assets.

## Try the API

Get a token:

```bash
curl -X POST http://127.0.0.1:8000/api/tokens \
  -H "Accept: application/json" \
  -d "email=abd@example.com" -d "password=password" -d "device_name=api-client"
```

Then send it as a Bearer token:

```bash
curl http://127.0.0.1:8000/api/assets \
  -H "Accept: application/json" -H "Authorization: Bearer YOUR_TOKEN"

curl -X POST http://127.0.0.1:8000/api/assets \
  -H "Accept: application/json" -H "Authorization: Bearer YOUR_TOKEN" \
  -d "asset_tag=MHD-0004" -d "name=Lenovo ThinkPad T14" -d "type=laptop" \
  -d "status=assigned" -d "assigned_to=Abd almouhimen Shamout"
```

| Method | URL | Result |
|---|---|---|
| POST | `/api/tokens` | 201 with a token, 422 on wrong credentials |
| GET | `/api/assets` | 200, your assets only (paginated) |
| POST | `/api/assets` | 201 created, 422 with field errors |
| GET | `/api/assets/{id}` | 200, or 403 if it isn't yours |
| PUT/PATCH | `/api/assets/{id}` | 200, or 403 if it isn't yours |
| DELETE | `/api/assets/{id}` | 204, or 403 if it isn't yours |

`type` must be `laptop`, `monitor` or `phone`. `status` must be `in_stock`, `assigned` or `repair`.

## Run the tests

```bash
php artisan test
```

Tests use an in-memory SQLite database (set in `phpunit.xml`), so they never touch your real data.

### See the bug the tests catch

In the video, Claude's first version had no ownership check, so any signed-in user could edit someone else's laptop. To see it, delete this line from `update()` in `app/Http/Controllers/AssetController.php`:

```php
Gate::authorize('update', $asset);
```

Run `php artisan test` and you get:

```
user cannot update another users asset
Expected response status code [403] but received 200.
```

Put the line back and every test passes again.

## Use it with Claude Code

```bash
claude
```

Approve the `laravel-boost` MCP server when Claude Code asks. If it doesn't connect, run `claude mcp list`, or add it by hand:

```bash
claude mcp add -s local -t stdio laravel-boost php artisan boost:mcp
```

Plan one resource at a time (Shift+Tab until it says plan mode), read every diff, and ask for the failing test before the fix.

## Learn more

- 🎓 Courses: https://learn.mouhimen.dev
- Building an API by hand first: https://youtu.be/lCYEYcSkkNo (video) and https://mouhimen.dev/laravel-api-tutorial-for-beginners/ (guide)
- YouTube: Take Away Supports

## License

MIT. Sample data uses my own name. Not affiliated with Anthropic or Laravel.
