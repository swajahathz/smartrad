<?php
// Shown by the ionCube Loader when the licence is expired, missing or not valid.
// Stays unencoded: it has to run without a licence.

function ioncube_event_handler($code, $params)
{
    $product = 'SmartRad';

    // key, colour, status label, title, text, next steps
    $renew = ['Contact your provider and ask for a renewal.', 'Install the new licence file you receive.', 'Press Try again. Service returns immediately.'];
    switch ($code) {
        case ION_LICENSE_EXPIRED:
        case ION_EXPIRED_FILE:
            list($key, $tone, $label, $title, $text, $steps) = ['license_expired', 'amber', 'Expired',
                'Your licence has expired',
                'This system is paused until the licence is renewed. Your data is safe and nothing has been deleted.', $renew];
            break;
        case ION_LICENSE_NOT_FOUND:
            list($key, $tone, $label, $title, $text, $steps) = ['license_missing', 'blue', 'Not installed',
                'No licence file found',
                'This system needs a licence file to run, and none is installed on this server.',
                ['Contact your provider for a licence file.', 'Install it on this server.', 'Press Try again.']];
            break;
        case ION_LICENSE_SERVER_INVALID:
        case ION_NO_PERMISSIONS:
            list($key, $tone, $label, $title, $text, $steps) = ['license_wrong_server', 'red', 'Wrong server',
                'This licence is for another server',
                'The installed licence does not match this server. This can happen after moving to a new server or changing its IP address.',
                ['Send your provider the IP address of this server.', 'Install the new licence file you receive.', 'Press Try again.']];
            break;
        case ION_CLOCK_SKEW:
            list($key, $tone, $label, $title, $text, $steps) = ['server_clock_wrong', 'blue', 'Clock error',
                'The server clock is wrong',
                'The licence cannot be checked because the date or time on this server is not correct.',
                ['Correct the date and time on the server.', 'Press Try again.']];
            break;
        default:
            list($key, $tone, $label, $title, $text, $steps) = ['license_invalid', 'red', 'Not verified',
                'The licence could not be verified',
                'The licence file or the software on this server is damaged or has been changed.',
                ['Contact your provider for a new copy.', 'Install it on this server.', 'Press Try again.']];
    }
    $fix = $steps[0];

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "\n$product: $title.\n$fix\n");
        if (!empty($params['license_file'])) fwrite(STDERR, "Licence file: {$params['license_file']}\n");
        exit(1);
    }

    while (ob_get_level() > 0) ob_end_clean();
    if (!headers_sent()) {
        http_response_code(403);
        header('Cache-Control: no-store');
    }

    $accept = isset($_SERVER['HTTP_ACCEPT']) ? $_SERVER['HTTP_ACCEPT'] : '';
    $ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strcasecmp($_SERVER['HTTP_X_REQUESTED_WITH'], 'XMLHttpRequest') === 0;
    if ($ajax || stripos($accept, 'text/html') === false) {
        if (!headers_sent()) header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => $key, 'message' => "$title. $fix"]);
        exit(1);
    }

    if (!headers_sent()) header('Content-Type: text/html; charset=utf-8');
    $e = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= $e("$title - $product") ?></title>
<style>
:root {
  color-scheme: light dark;
  --bg: #e6ecef; --card: #ffffff; --ink: #11242c; --soft: #4d626b; --line: #d5dfe3; --btn: #11242c; --on-btn: #ffffff;
  --panel: #0e2730; --panel-ink: #e9f1f3; --panel-soft: #9db4bc; --ring: #2b4c58;
}
@media (prefers-color-scheme: dark) {
  :root { --bg: #091418; --card: #132228; --ink: #e9f1f3; --soft: #a5b9c0; --line: #29404a; --btn: #e9f1f3; --on-btn: #0e2730; --panel: #0d1c22; }
}
.amber { --tone: #ffb84d; } .red { --tone: #ff8272; } .blue { --tone: #6cc4f5; }
* { box-sizing: border-box; }
body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px 16px; background: var(--bg); color: var(--ink); font: 16px/1.6 "Segoe UI", system-ui, -apple-system, Roboto, "Helvetica Neue", Arial, sans-serif; }
main { width: 100%; max-width: 920px; display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); background: var(--card); border-radius: 20px; overflow: hidden; box-shadow: 0 1px 2px rgb(9 20 24 / .08), 0 24px 60px -24px rgb(9 20 24 / .35); }

.panel { position: relative; background: var(--panel); color: var(--panel-ink); padding: 32px; display: flex; flex-direction: column; justify-content: space-between; gap: 24px; min-height: 480px; }
.product { margin: 0; font-size: 20px; font-weight: 700; }
.panel svg { display: block; width: 100%; max-width: 260px; margin: 0 auto; }
.sweep { transform-origin: 120px 120px; animation: sweep 7s linear infinite; }
@keyframes sweep { to { transform: rotate(360deg); } }
@media (prefers-reduced-motion: reduce) { .sweep { animation: none; } }
.status { margin: 0; font-size: 14px; color: var(--panel-soft); overflow-wrap: anywhere; }
.status strong { display: block; font-size: 18px; color: var(--tone); }

.body { padding: 44px 44px 40px; align-self: center; }
h1 { margin: 0 0 12px; font-size: 32px; line-height: 1.2; font-weight: 700; letter-spacing: -.01em; text-wrap: balance; }
.lead { margin: 0 0 28px; color: var(--soft); max-width: 46ch; }
h2 { margin: 0 0 10px; font-size: 16px; font-weight: 600; }
ol { margin: 0 0 28px; padding: 0; list-style: none; counter-reset: n; }
li { counter-increment: n; display: grid; grid-template-columns: 28px 1fr; gap: 12px; padding: 10px 0; border-top: 1px solid var(--line); }
li::before { content: counter(n); width: 26px; height: 26px; border-radius: 50%; border: 1px solid var(--line); display: grid; place-items: center; font-size: 14px; font-weight: 600; color: var(--soft); }
.retry { display: inline-flex; align-items: center; justify-content: center; min-height: 46px; padding: 8px 28px; border-radius: 10px; background: var(--btn); color: var(--on-btn); font-weight: 600; text-decoration: none; }
.retry:hover { opacity: .88; }
a:focus-visible { outline: 3px solid #2f9fd8; outline-offset: 2px; }

@media (max-width: 720px) {
  main { grid-template-columns: minmax(0, 1fr); border-radius: 16px; }
  .panel { min-height: 0; padding: 24px; gap: 16px; }
  .panel svg { max-width: 170px; }
  .body { padding: 28px 24px 28px; }
  h1 { font-size: 26px; }
  .retry { width: 100%; }
}
</style>
</head>
<body>
<main class="<?= $tone ?>">
<section class="panel">
<p class="product"><?= $e($product) ?></p>
<svg viewBox="0 0 240 240" fill="none" aria-hidden="true">
  <g stroke="var(--ring)" stroke-width="1.5"><circle cx="120" cy="120" r="112"/><circle cx="120" cy="120" r="84"/><circle cx="120" cy="120" r="56"/></g>
  <g class="sweep" stroke="var(--tone)" stroke-linecap="round">
    <path d="M120 8A112 112 0 0 1 217 64" stroke-width="4"/>
    <path d="M36 120A84 84 0 0 1 78 47.300" stroke-width="3" opacity=".55"/>
  </g>
  <circle cx="120" cy="120" r="38" fill="var(--tone)"/>
  <g stroke="#0e2730" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
<?php if ($key === 'license_expired' || $key === 'server_clock_wrong'): ?>
    <circle cx="120" cy="120" r="19"/><path d="M120 109v12l8 5"/>
<?php elseif ($key === 'license_missing'): ?>
    <path d="M109 101h15l9 9v28h-24z"/><path d="M116 124h9"/>
<?php else: ?>
    <path d="M110 110l20 20M130 110l-20 20"/>
<?php endif; ?>
  </g>
</svg>
<p class="status"><strong><?= $e($label) ?></strong></p>
</section>
<section class="body">
<h1><?= $e($title) ?></h1>
<p class="lead"><?= $e($text) ?></p>
<h2>What to do next</h2>
<ol>
<?php foreach ($steps as $step): ?><li><?= $e($step) ?></li>
<?php endforeach; ?>
</ol>
<a class="retry" href="">Try again</a>
</section>
</main>
</body>
</html>
<?php
    exit(1);
}
