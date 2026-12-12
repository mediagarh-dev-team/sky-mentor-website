<?php
/**
 * Shared 404 body. Callers set the status code before requiring this.
 */
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php require __DIR__ . '/gtag.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Page not found | Sky Mentors Academy</title>
<meta name="robots" content="noindex, follow">
<link rel="icon" href="<?= asset('img/fevi-270x270.jpg') ?>" sizes="any">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<?php require __DIR__ . '/header.php'; ?>

<main id="main">
  <section class="section-pad">
    <div class="container text-center" style="max-width:640px">
      <p class="text-uppercase fw-bold" style="letter-spacing:.14em;color:var(--orange-ink)">404</p>
      <h1 style="font-size:clamp(1.8rem,4vw,2.6rem)">We could not find that page</h1>
      <p class="lede">
        The link may be out of date, or the page may have moved. Try the blog for our
        latest DGCA and CPL guides, or get in touch and we will point you the right way.
      </p>
      <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
        <a href="<?= url('/') ?>" class="btn btn-brand btn-lg">Back to home</a>
        <a href="<?= url('/blog/') ?>" class="btn btn-outline-secondary btn-lg">Read the blog</a>
        <a href="<?= url('/contact-us/') ?>" class="btn btn-outline-secondary btn-lg">Contact us</a>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
