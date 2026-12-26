<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

// Known crawler signatures receive a generic result without opening the database.
$userAgent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
if (preg_match('/bot|crawler|spider|slurp|bingpreview|facebookexternalhit|facebookcatalog|linkedinbot|whatsapp|telegrambot|discordbot|google-inspectiontool|lighthouse|headlesschrome|mediapartners-google/i', $userAgent)) {
    echo json_encode(['country' => null, 'city' => null, 'latitude' => null, 'longitude' => null]);
    exit;
}

// REMOTE_ADDR is used deliberately: forwarding headers are not trusted by default.
$country = null;
$city = null; $latitude = null; $longitude = null;
try {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $db = '/home/arabnt/geo/GeoLite2-City.mmdb';
    if (is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) && is_readable($db)) {
        require_once __DIR__ . '/private-lib/maxmind-db/autoload.php';
        $reader = new \MaxMind\Db\Reader($db);
        try {
            $record = $reader->get($ip);
            $code = $record['country']['iso_code'] ?? null;
            if (is_string($code) && preg_match('/^[A-Z]{2}$/D', $code)) $country = $code;
            $cityData = $record['city']['names'] ?? [];
            $cityEn = $cityData['en'] ?? null;
            $cityAr = $cityData['ar'] ?? $cityEn;
            if (is_string($cityEn) && $cityEn !== '' && strlen($cityEn) <= 160) {
                if (!is_string($cityAr) || trim($cityAr) === '' || strlen($cityAr) > 320) $cityAr = $cityEn;
                $city = ['en' => $cityEn, 'ar' => $cityAr];
            }
            $lat = $record['location']['latitude'] ?? null; $lon = $record['location']['longitude'] ?? null;
            if (is_numeric($lat) && is_numeric($lon) && $lat >= -90 && $lat <= 90 && $lon >= -180 && $lon <= 180) { $latitude = round((float) $lat, 2); $longitude = round((float) $lon, 2); }
        } finally { $reader->close(); }
    }
} catch (\Throwable $error) {
    $country = null; $city = null; $latitude = null; $longitude = null;
}
echo json_encode(['country' => $country, 'city' => $city, 'latitude' => $latitude, 'longitude' => $longitude], JSON_UNESCAPED_SLASHES);
