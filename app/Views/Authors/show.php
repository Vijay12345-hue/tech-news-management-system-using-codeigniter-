
<h2><?= esc($author['name']) ?></h2>

<?php if (! empty($author['photo'])): ?>
    <img
        src="<?= base_url('uploads/authors/' . $author['photo']) ?>"
        alt="<?= esc($author['name']) ?>"
        width="150"
    >
<?php endif; ?>

<p><?= esc($author['bio'] ?? '') ?></p>

<h3>Articles by <?= esc($author['name']) ?></h3>

<?php if (! empty($articles)): ?>

    <?php foreach ($articles as $article): ?>

        <h4><?= esc($article['title']) ?></h4>

        <a href="<?= site_url('news/' . $article['slug']) ?>">
            Read Article
        </a>

    <?php endforeach; ?>

<?php else: ?>

    <p>No published articles from this author yet.</p>

<?php endif; ?>

<p>
    <a href="<?= site_url('authors') ?>">Back to Authors</a>
</p>
