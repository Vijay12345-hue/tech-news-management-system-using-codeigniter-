
<h2>Our Authors</h2>

<?php if (! empty($authors)): ?>

    <?php foreach ($authors as $author): ?>

        <h3><?= esc($author['name']) ?></h3>

        <p><?= esc($author['bio'] ?? '') ?></p>

        <a href="<?= site_url('authors/' . $author['slug']) ?>">
            View Profile
        </a>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>No authors available.</p>

<?php endif; ?>
