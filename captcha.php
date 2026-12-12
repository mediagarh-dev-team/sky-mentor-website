<?php
/**
 * Captcha image for the enquiry forms.
 *
 * Draws a short random code into a PNG and stores it in the session. The
 * enquiry endpoint compares the visitor's answer against that stored value.
 *
 * A captcha stops casual bots. The honeypot and the per-IP rate limit are
 * still in place behind it, so this is one layer of three, not the only one.
 */

session_start();

header('Content-Type: image/png');
// the image must never be cached, or the code would be reused
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Robots-Tag: noindex');

// Characters that cannot be confused with each other: no O/0, I/1/l, S/5.
$alphabet = 'ABCDEFGHJKMNPQRTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < 6; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}

// Store lower-case so the comparison can be case-insensitive.
$_SESSION['captcha']      = strtolower($code);
$_SESSION['captcha_time'] = time();

$width  = 150;
$height = 46;

// GD is standard on Hostinger, but degrade gracefully rather than fatally.
if (!function_exists('imagecreatetruecolor')) {
    // 1x1 transparent PNG; the form treats a missing image as "no captcha".
    echo base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    exit;
}

$img = imagecreatetruecolor($width, $height);

$bg = imagecolorallocate($img, 255, 255, 255);
imagefilledrectangle($img, 0, 0, $width, $height, $bg);

// Speckle the background so simple OCR has to work harder.
for ($i = 0; $i < 420; $i++) {
    $noise = imagecolorallocate($img, random_int(200, 245), random_int(200, 245), random_int(200, 245));
    imagesetpixel($img, random_int(0, $width), random_int(0, $height), $noise);
}

// A few wandering lines across the text.
for ($i = 0; $i < 4; $i++) {
    $line = imagecolorallocate($img, random_int(140, 200), random_int(140, 200), random_int(140, 200));
    imageline($img, 0, random_int(0, $height), $width, random_int(0, $height), $line);
}

// Draw each character separately, at its own angle and colour.
$x = 14;
for ($i = 0; $i < strlen($code); $i++) {
    $colour = imagecolorallocate($img, random_int(0, 90), random_int(0, 90), random_int(90, 160));
    $char   = $code[$i];

    // imagettftext needs a font file, which shared hosting may not have, so
    // use the built-in bitmap font and fake the variation with position.
    imagestring($img, 5, $x, random_int(8, 20), $char, $colour);
    $x += random_int(19, 23);
}

imagepng($img);
imagedestroy($img);
