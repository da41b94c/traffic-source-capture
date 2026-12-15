# TrafficSourceCapture

[Русский](README.md)

Capture the first visit in PHP and attach its source to a lead in your CRM, database or notification. The library stores the visit in the session with an optional backup cookie. It uses no external services.

## Channel selection

1. A known AI source with `utm_medium=ai_chat` and recognized media take precedence. Examples include `email`, `social`, `organic`, `referral`, and paid media such as `cpc` or `paid_social`.
2. Otherwise, a recognized click ID implies `paid`. This is a heuristic. Some IDs also occur on unpaid visits.
3. With no medium, an exact AI service domain in `utm_source` yields `ai`. Unrecognized tracking tags yield `tagged`.
4. Without tags, the referrer determines the channel. The library detects AI services, search engines and referring sites. Missing or internal referrers yield `direct`.

**Upgrading from 1.1.0** — allow `email`, `social` and `tagged` in your CRM and database before updating. Existing field names and stored first visits are preserved.

## Installation

```bash
composer require da41b94c/traffic-source-capture
```

## Quick start

Call once early in the request (before form handling):

```php
use Da41b94c\TrafficSource\TrafficSourceCapture;

require __DIR__.'/vendor/autoload.php';
TrafficSourceCapture::Capture();
```

When saving a lead:

```php
$TrafficText = TrafficSourceCapture::GetHuman();     // for notifications/CRM
$TrafficData = TrafficSourceCapture::GetLeadData();  // for DB/CRM
```

## Try a URL locally

From the repository root, pass a landing URL and an optional referrer. The script parses both inputs locally without fetching either page.

```bash
php examples/inspect.php 'https://example.com/?utm_source=chatgpt.com'
php examples/inspect.php 'https://example.com/?utm_source=newsletter&utm_medium=email'
php examples/inspect.php 'https://example.com/?utm_source=telegram&utm_medium=social'
php examples/inspect.php 'https://example.com/' 'https://www.google.com/search?q=php'
```

Expected channels in order — `ai`, `email`, `social`, `organic`.

## Cookie backup and TTL

`Capture()` supports cookie backup (enabled by default) and optional TTL.

```php
// useCookieBackup=true, ttlSeconds=0 (default)
TrafficSourceCapture::Capture(null, null, true, 0);

// Example: allow overwriting first-touch after 30 days
TrafficSourceCapture::Capture(null, null, true, 2592000);
```

## What GetLeadData() returns

`GetLeadData()` returns:

- `traffic_channel` — `ai|paid|email|social|organic|referral|direct|tagged`
- `traffic_source` — a short source (e.g., utm_source or search engine name)
- `traffic_details` — human-readable string (`GetHuman()`)
- `traffic_raw` — JSON with all stored data

## Security notes

Traffic source data is **untrusted**:
- Anyone can spoof UTM parameters.
- `HTTP_REFERER` may be missing or stripped.
- Do not use this as a security mechanism.

Recommendations:
- When displaying values in an admin UI, output as plain text or escape (`htmlspecialchars`).
- Do not make access-control decisions based on traffic source.

## Requirements

- PHP `>= 7.0`
- (optional) `ext-intl` for `idn_to_ascii()` when normalizing IDN domains

## License

MIT
