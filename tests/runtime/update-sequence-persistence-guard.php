<?php
declare(strict_types=1);

use Slotera\Application\Services\UpdateService;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

define('ABSPATH', dirname(__DIR__, 2) . DIRECTORY_SEPARATOR);
define('SLTR_PLUGIN_BASENAME', 'slotera-booking/slotera-booking.php');
define('SLTR_VERSION', '2.0.0');
define('SLTR_MINIMUM_WP_VERSION', '6.5');
define('SLTR_MINIMUM_PHP_VERSION', '8.1');
define('HOUR_IN_SECONDS', 3600);
define('DAY_IN_SECONDS', 86400);

const ACCEPTANCE = 'sltr_update_acceptance_v1';
const CACHE = 'sltr_verified_update_v2';
const RING = 'sltr_signing_keyring_v1';

$GLOBALS['options'] = [];
$GLOBALS['cache'] = [];
$GLOBALS['incoming'] = [];
$GLOBALS['write_failure'] = false;
$GLOBALS['http_calls'] = 0;
$GLOBALS['cache_deletions'] = 0;
$GLOBALS['controls'] = 0;

final class WP_Error {}

function get_option($key, $default = false) {
    return $GLOBALS['options'][$key] ?? $default;
}

function update_option($key, $value, $autoload = null): bool {
    if ($key !== ACCEPTANCE) {
        throw new RuntimeException('Unexpected option write.');
    }

    if ($GLOBALS['write_failure']) {
        return false;
    }

    $GLOBALS['options'][$key] = $value;
    return true;
}

function get_site_transient($key) {
    return $GLOBALS['cache'][$key] ?? false;
}

function set_site_transient($key, $value, $expiry): bool {
    if ($key !== CACHE) {
        throw new RuntimeException('Unexpected cache write.');
    }

    $GLOBALS['cache'][$key] = $value;
    return true;
}

function delete_site_transient($key): bool {
    unset($GLOBALS['cache'][$key]);
    $GLOBALS['cache_deletions']++;
    return true;
}

function wp_parse_url($url) {
    return parse_url($url);
}

function wp_json_encode($value) {
    return json_encode($value, JSON_THROW_ON_ERROR);
}

function sltr_update_uri() {
    return 'https://update.example.invalid/';
}

function sltr_update_api_url() {
    return 'https://update.example.invalid/check';
}

function get_bloginfo($key) {
    return '6.9';
}

function wp_safe_remote_post($url, $args) {
    if ($url !== sltr_update_api_url()) {
        throw new RuntimeException('Unexpected HTTP target.');
    }

    $GLOBALS['http_calls']++;

    return [
        'code' => 200,
        'body' => json_encode(
            $GLOBALS['incoming'],
            JSON_THROW_ON_ERROR
        ),
    ];
}

function wp_remote_retrieve_response_code($response) {
    return $response['code'];
}

function wp_remote_retrieve_body($response) {
    return $response['body'];
}

function is_wp_error($value): bool {
    return $value instanceof WP_Error;
}

function control(string $name, bool $result): void {
    echo $name, '=', $result ? 'PASS' : 'FAIL', PHP_EOL;

    if (!$result) {
        throw new RuntimeException($name);
    }

    $GLOBALS['controls']++;
}

$services = ABSPATH . 'includes/Application/Services/';

require_once $services . 'SigningKeyRing.php';
require_once $services . 'UpdateEnvelopeVerifier.php';
require_once $services . 'UpdateService.php';

$key = openssl_pkey_new([
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
    'private_key_bits' => 3072,
]);

if ($key === false) {
    throw new RuntimeException('Synthetic RSA creation failed.');
}

$details = openssl_pkey_get_details($key);

if (!is_array($details) || $details['bits'] !== 3072) {
    throw new RuntimeException('Unexpected synthetic RSA size.');
}

$pem = $details['key'];

$der = base64_decode(
    preg_replace(
        '/-----BEGIN PUBLIC KEY-----|-----END PUBLIC KEY-----|\s+/',
        '',
        $pem
    ),
    true
);

if ($der === false) {
    throw new RuntimeException('Synthetic public key decoding failed.');
}

$keyId = 'sha256:' . hash('sha256', $der);

$GLOBALS['options'][RING] = [
    'keys' => [
        'update' => [
            $keyId => [
                'public_key' => $pem,
                'not_before' => gmdate('c', time() - 600),
            ],
        ],
    ],
];

echo "SYNTHETIC_RSA_BITS=3072\n";

function envelope(
    int $sequence,
    string $version = '3.0.0',
    ?array $rollback = null
): array {
    global $key, $keyId;

    $payload = [
        'schema' => 'slotera-update/v1',
        'plugin' => 'slotera-booking',
        'channel' => 'stable',
        'version' => $version,
        'package_url' =>
            'https://e2e-fixture.getslotera.com/__never_publish__/test.zip',
        'package_sha256' => str_repeat('a', 64),
        'sequence' => $sequence,
        'issued_at' => gmdate('c', time() - 60),
        'expires_at' => gmdate('c', time() + 3600),
    ];

    if ($rollback !== null) {
        $payload['rollback'] = $rollback;
    }

    $bytes = json_encode($payload, JSON_THROW_ON_ERROR);

    if (!openssl_sign($bytes, $signature, $key, OPENSSL_ALGO_SHA256)) {
        throw new RuntimeException('Synthetic signing failed.');
    }

    return [
        'schema' => 'slotera-signed-update-envelope/v1',
        'algorithm' => 'RSA-SHA256',
        'key_id' => $keyId,
        'payload' => base64_encode($bytes),
        'signature' => base64_encode($signature),
    ];
}

function inject(array $incoming, bool $clearCache = true): bool {
    if ($clearCache) {
        $GLOBALS['cache'] = [];
    }

    $GLOBALS['incoming'] = $incoming;

    $transient = (object) [
        'checked' => [SLTR_PLUGIN_BASENAME => SLTR_VERSION],
        'response' => [],
    ];

    // New instance to exercise persisted in-memory option state.
    $result = (new UpdateService())->injectUpdate($transient);

    return isset($result->response[SLTR_PLUGIN_BASENAME]);
}

$e10 = envelope(10);

control('INITIAL_SEQUENCE_ACCEPTANCE', inject($e10));

control(
    'INITIAL_SEQUENCE_PERSISTED',
    get_option(ACCEPTANCE)['sequence'] === 10
);

$state10 = get_option(ACCEPTANCE);

control(
    'LOWER_SEQUENCE_REJECTION',
    !inject(envelope(9))
);

control(
    'LOWER_SEQUENCE_STATE_UNCHANGED',
    get_option(ACCEPTANCE) === $state10
);

control(
    'IDENTICAL_ENVELOPE_REACCEPTANCE',
    inject($e10)
);

control(
    'SAME_SEQUENCE_DIFFERENT_PAYLOAD_REJECTION',
    !inject(envelope(10, '3.1.0'))
);

control(
    'SAME_SEQUENCE_STATE_UNCHANGED',
    get_option(ACCEPTANCE) === $state10
);

$e11 = envelope(11);

control(
    'HIGHER_SEQUENCE_ACCEPTANCE',
    inject($e11)
    && get_option(ACCEPTANCE)['sequence'] === 11
);

$calls = $GLOBALS['http_calls'];

control(
    'VALID_CACHE_REVERIFICATION',
    inject([], false)
    && $GLOBALS['http_calls'] === $calls
);

$GLOBALS['cache'][CACHE] = ['envelope' => $e10];
$deletions = $GLOBALS['cache_deletions'];

control(
    'STALE_CACHE_REJECTION_AND_REMOVAL',
    !inject([], false)
    && $GLOBALS['cache_deletions'] === $deletions + 1
    && get_option(ACCEPTANCE)['sequence'] === 11
);

control(
    'UNAUTHORIZED_DOWNGRADE_REJECTION',
    !inject(envelope(12, '1.0.0'))
);

$wrongRollback = [
    'schema' => 'slotera-update-rollback/v1',
    'from_version' => '2.1.0',
    'reason' => 'Synthetic functional test',
];

control(
    'WRONG_SOURCE_VERSION_ROLLBACK_REJECTION',
    !inject(envelope(13, '1.0.0', $wrongRollback))
);

$validRollback = [
    'schema' => 'slotera-update-rollback/v1',
    'from_version' => SLTR_VERSION,
    'reason' => 'Synthetic functional test',
];

control(
    'EXACT_SOURCE_VERSION_ROLLBACK_ACCEPTANCE',
    inject(envelope(14, '1.0.0', $validRollback))
);

echo 'UPDATE_NORMAL_CONTROLS=',
    $GLOBALS['controls'], '/', $GLOBALS['controls'],
    '_PASS', PHP_EOL;

/*
 * Independent failed-persistence probe.
 * update_option deliberately returns false without changing state.
 */
$before = get_option(ACCEPTANCE);
$GLOBALS['write_failure'] = true;

$offered = inject(envelope(15, '3.0.0'));
$after = get_option(ACCEPTANCE);
$cached = get_site_transient(CACHE);

if ($after !== $before) {
    throw new RuntimeException('Persistence failure simulation invalid.');
}

echo "PERSISTENCE_FAILURE_SIMULATION=PASS\n";

$guard = !$offered && $cached === false;

echo 'UPDATE_PERSISTENCE_FAILURE_GUARD=',
    $guard ? 'PASS' : 'FAIL',
    PHP_EOL;

echo 'UPDATE_OFFERED_WITHOUT_PERSISTENCE=',
    $offered ? 'YES' : 'NO',
    PHP_EOL;

echo 'CACHE_CREATED_WITHOUT_PERSISTENCE=',
    $cached !== false ? 'YES' : 'NO',
    PHP_EOL;

echo "WORDPRESS_PERSISTENT_WRITES=0\n";
echo "NETWORK_TRANSPORT=STUB_ONLY\n";
echo "FIXTURE_EXECUTION=COMPLETE\n";

if (!$guard) {
    throw new RuntimeException(
        'Update accepted without persisted sequence.'
    );
}

control(
    'FAILED_PERSISTENCE_STATE_UNCHANGED',
    get_option(ACCEPTANCE) === $before
);

control(
    'FAILED_PERSISTENCE_NO_CACHE',
    get_site_transient(CACHE) === false
);

$GLOBALS['write_failure'] = false;

$retryEnvelope = envelope(15, '3.0.0');

control(
    'PERSISTENCE_RECOVERY_RETRY_ACCEPTANCE',
    inject($retryEnvelope)
    && get_option(ACCEPTANCE)['sequence'] === 15
);

control(
    'POST_RECOVERY_LOWER_SEQUENCE_REJECTION',
    !inject(envelope(14, '3.0.0'))
    && get_option(ACCEPTANCE)['sequence'] === 15
);

echo 'CANDIDATE_RUNTIME_CONTROLS=',
    $GLOBALS['controls'], '/', $GLOBALS['controls'],
    '_PASS', PHP_EOL;

echo "CANDIDATE_PERSISTENCE_GUARD=VERIFIED\n";

unset($key);