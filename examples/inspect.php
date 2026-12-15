<?php

declare(strict_types=1);

use Da41b94c\TrafficSource\TrafficSourceCapture;

if (PHP_SAPI !== 'cli') {
	http_response_code(404);
	exit;
}

require __DIR__.'/../src/TrafficSourceCapture.php';

$url = parse_url($argv[1] ?? '');
if (empty($url['host']) || !in_array($url['scheme'] ?? '', ['https', 'http'], true)) {
	fwrite(STDERR, "Usage: php examples/inspect.php <landing-url> [referrer]\n");
	exit(1);
}

parse_str($url['query'] ?? '', $tags);
TrafficSourceCapture::Capture([
	'HTTP_HOST' => $url['host'],
	'REQUEST_URI' => $url['path'] ?? '/',
	'HTTP_REFERER' => $argv[2] ?? '',
], $tags, false);

$lead = TrafficSourceCapture::GetLeadData();
unset($lead['traffic_raw']);
echo json_encode($lead, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), PHP_EOL;
