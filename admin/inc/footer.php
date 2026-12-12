<?php
/**
 * Closes the admin shell opened by layout.php.
 * Defined as a function so a page just calls admin_footer().
 */

function admin_footer(): void
{
    ?>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
// Confirm before anything destructive. Any control carrying data-confirm asks first.
document.addEventListener('click', function (e) {
  var el = e.target.closest('[data-confirm]');
  if (el && !window.confirm(el.dataset.confirm)) {
    e.preventDefault();
    e.stopPropagation();
  }
});

// Auto-fill the slug from the title, but stop as soon as the slug is edited
// by hand so an existing URL is never silently changed.
(function () {
  var title = document.getElementById('title');
  var slug  = document.getElementById('slug');
  if (!title || !slug) return;

  if (slug.value.trim() !== '') slug.dataset.touched = '1';
  slug.addEventListener('input', function () { slug.dataset.touched = '1'; });

  title.addEventListener('input', function () {
    if (slug.dataset.touched === '1') return;
    slug.value = title.value
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '');
  });
})();
</script>
</body>
</html>
    <?php
}
