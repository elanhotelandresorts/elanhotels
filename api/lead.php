<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — Public Lead Intake API (Contact Form, Resort Enquiry & WhatsApp Attribution)
 * Accepts POST (JSON or form-urlencoded), validates input, enforces honeypot + IP rate limit,
 * stores in MySQL `leads`, and never exposes internal database errors.
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/repositories/ResortRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/LeadRepository.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}

// Same-origin check when Origin header is provided by browsers
if (!empty($_SERVER['HTTP_ORIGIN']) && !empty($_SERVER['HTTP_HOST'])) {
    $originHost = strtolower((string) parse_url((string) $_SERVER['HTTP_ORIGIN'], PHP_URL_HOST));
    $serverHost = strtolower((string) preg_replace('/:\d+$/', '', (string) $_SERVER['HTTP_HOST']));
    if ($originHost !== '' && $serverHost !== '' && $originHost !== $serverHost) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Cross-origin submission blocked.']);
        exit;
    }
}

$raw = file_get_contents('php://input');
$input = [];
if (is_string($raw) && $raw !== '' && str_contains((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $input = $decoded;
    }
} else {
    $input = $_POST;
}

// Honeypot anti-spam check
if (trim((string) ($input['website_hp'] ?? '')) !== '') {
    echo json_encode(['ok' => true]);
    exit;
}

$ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
if (LeadRepository::isIpRateLimited($ip, 25)) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'Too many enquiries submitted. Please reach us directly on WhatsApp.']);
    exit;
}

$rawSource = (string) ($input['source'] ?? 'contact_form');
$isWebForm = in_array($rawSource, ['contact_form', 'resort_enquiry', 'investor_enquiry'], true);
$source = ($rawSource === 'investor_enquiry') ? 'contact_form' : $rawSource;
if (!in_array($source, LeadRepository::SOURCES, true)) {
    $source = 'other';
}

$guestName = trim((string) ($input['guest_name'] ?? ''));
$email = trim((string) ($input['email'] ?? ''));
$phone = trim((string) ($input['phone'] ?? ''));
$message = trim((string) ($input['message'] ?? ''));

// For direct web forms, verify public CSRF token + require name + (phone or email)
if ($isWebForm) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $expectedCsrf = (string) ($_SESSION['public_csrf'] ?? '');
    $providedCsrf = (string) ($input['_public_csrf'] ?? '');
    if ($expectedCsrf === '' || $providedCsrf === '' || !hash_equals($expectedCsrf, $providedCsrf)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Session expired. Please refresh the page and try again.']);
        exit;
    }
    if ($guestName === '' || ($email === '' && $phone === '')) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'error' => 'Please enter your name and either a phone number or email address.']);
        exit;
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'error' => 'Please enter a valid email address.']);
        exit;
    }
}

// Resolve resort_id from slug or name if provided
$resortId = !empty($input['resort_id']) ? (int) $input['resort_id'] : null;
if (!$resortId && !empty($input['resort'])) {
    $rQuery = strtolower(trim((string) $input['resort']));
    foreach (ResortRepository::allActive() as $r) {
        if (strtolower((string) $r['slug']) === $rQuery || strtolower((string) $r['name']) === $rQuery) {
            $resortId = (int) ($r['id'] ?? 0) ?: null;
            break;
        }
    }
}

$checkIn = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($input['check_in'] ?? '')) ? (string) $input['check_in'] : null;
$checkOut = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($input['check_out'] ?? '')) ? (string) $input['check_out'] : null;

try {
    $leadId = LeadRepository::create([
        'resort_id' => $resortId,
        'source' => $source,
        'guest_name' => $guestName !== '' ? $guestName : 'WhatsApp Visitor',
        'email' => $email,
        'phone' => $phone,
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guests_label' => (string) ($input['guests'] ?? ''),
        'rooms_label' => (string) ($input['rooms'] ?? ''),
        'message' => $message,
        'page_url' => (string) ($input['page_url'] ?? ($_SERVER['HTTP_REFERER'] ?? '')),
        'lead_source_ref' => (string) ($input['lead_source_ref'] ?? ''),
    ]);

    echo json_encode(['ok' => true, 'id' => $leadId, 'message' => 'Thank you — your enquiry has been received. Reservations are confirmed only after advance payment and written confirmation from our desk. Standard Check-in: 1:00 PM · Check-out: 11:00 AM.']);
} catch (Throwable $e) {
    error_log('[ÉLAN api/lead.php] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'We could not save your enquiry right now. Please message us on WhatsApp.']);
}
