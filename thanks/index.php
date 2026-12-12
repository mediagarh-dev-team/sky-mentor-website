<?php require __DIR__ . '/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php require __DIR__ . '/../includes/gtag.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Thank you | Sky Mentors Academy</title>
<!-- A confirmation page has nothing worth ranking, and indexing it would
     let it compete with the real pages that sent the visitor here. -->
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="<?= asset('img/fevi-270x270.jpg') ?>" sizes="any">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main id="main">
  <section class="section-pad">
    <div class="container text-center" style="max-width:640px">
      <div class="mb-3" style="display:inline-flex;align-items:center;justify-content:center;width:64px;height:64px;border-radius:999px;background:var(--surface-2)">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--navy)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
      </div>
      <h1 style="font-size:clamp(1.8rem,4vw,2.6rem)">Thank you</h1>
      <p class="lede">
        Your request has been received. Our admissions team will call you within one working day.
        For anything urgent, call us on <a href="tel:+917023022520">+91 70230 22520</a>.
      </p>
      <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
        <a href="<?= url('/') ?>" class="btn btn-brand btn-lg">Back to home</a>
        <a href="<?= url('/blog/') ?>" class="btn btn-outline-secondary btn-lg">Read the blog</a>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
