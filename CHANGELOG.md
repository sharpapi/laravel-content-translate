# Changelog

All notable changes to `laravel-content-translate` will be documented in this file.

## v1.2.0 - 2026-12-23

- Added optional `glossary` (up to 200 terms, as `source => target` map or `['source' => ..., 'target' => ...]` pairs) and `doNotTranslate` (up to 200 terms kept as written) arguments to `translate()`. Omitting them sends the same request as before. Documented in the README and the Boost skill.
- Docs: added a Links section with the product page, related APIs and the company behind SharpAPI.

## v1.1.0 - 2026-09-24

- Added a Laravel Boost skill (`resources/boost/skills/sharpapi-content-translate/SKILL.md`) so AI agents can discover the async submit/`fetchResults()` flow, the queued-job recipe, result shape and testing approach.
- Fixed: `SHARP_API_JOB_STATUS_USE_POLLING_INTERVAL` (`api_job_status_use_polling_interval`) is now applied; it was read by nobody before, so the fixed polling interval never replaced the server's `Retry-After`.
- Raised `sharpapi/php-core` to `^1.4.1`: failed jobs with no result now return a `SharpApiJob` instead of a TypeError, and a missing API key throws a clear `InvalidArgumentException`.
- Added a Pest + Orchestra Testbench test suite.
- Docs: fixed the README: the usage example claimed `translate()` returns the translated text; it returns a status URL for `fetchResults()`. Also closed an unterminated code block.

## v1.0.2 - 2026-02-21

Security: bumped minimum Laravel version to ^10.48.29 to address file validation bypass vulnerability (CVE). Dropped Laravel 9 support (EOL since Feb 2024).