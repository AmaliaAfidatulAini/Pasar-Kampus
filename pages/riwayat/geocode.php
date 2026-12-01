<?php

declare(strict_types=1);

// Same-origin proxy for Nominatim: the page CSP only allows `connect-src 'self'`.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    response_json(['error' => 'Metode tidak diizinkan.'], 405);
}

// The onboarding page fetches its area polygon from here; it must not be
// redirected to /my, or the map would receive an HTML page instead of JSON.
if (!is_array(get_session(false))) {
    response_json(['error' => 'Sesi berakhir. Muat ulang halaman.'], 401);
}

$query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
if ($query === '') {
    response_json(['error' => 'Kata kunci alamat kosong.'], 400);
}

$wantArea = ($_GET['area'] ?? '') === '1';

$params = [
    'format' => 'json',
    'limit' => 1,
    'q' => $query,
];
if ($wantArea) {
    $params['polygon_geojson'] = 1;
    $params['polygon_threshold'] = 0.0005;
}

$url = 'https://nominatim.openstreetmap.org/search?' . http_build_query($params);

$curl = curl_init($url);
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 6,
    CURLOPT_USERAGENT => 'PasarKampus/1.0 (support@pasarkampus.id)',
]);
$body = curl_exec($curl);
$status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
curl_close($curl);

$rows = is_string($body) ? json_decode($body, true) : null;
if ($status !== 200 || !is_array($rows) || !isset($rows[0]['lat'], $rows[0]['lon'])) {
    response_json(['error' => 'Alamat tidak ditemukan.'], 502);
}

$row = $rows[0];
$payload = [
    'lat' => (float) $row['lat'],
    'lng' => (float) $row['lon'],
    'label' => (string) ($row['display_name'] ?? $query),
];

if ($wantArea) {
    $bounds = $row['boundingbox'] ?? null;
    $payload['bounds'] = is_array($bounds) && count($bounds) === 4
        ? [[(float) $bounds[0], (float) $bounds[2]], [(float) $bounds[1], (float) $bounds[3]]]
        : null;

    $geometry = $row['geojson'] ?? null;
    $payload['geojson'] = is_array($geometry) && in_array($geometry['type'] ?? '', ['Polygon', 'MultiPolygon'], true)
        ? $geometry
        : null;
}

response_json($payload);
