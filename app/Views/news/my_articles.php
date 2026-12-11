<p>
    <a href="<?= site_url('news/new') ?>">Create New Article</a>
</p>

<?php if (!empty($articles)): ?>

    <?php foreach ($articles as $article): ?>

        <div>
            <h3><?= esc($article['title']) ?></h3>

            <p>
                <strong>Status:</strong>
                <?= esc(ucfirst($article['status'])) ?>
            </p>

            <p>
                <?= esc(substr($article['body'], 0, 150)) ?>...
            </p>

            <a href="<?= site_url('news/' . $article['slug']) ?>">
                View Article
            </a>

            <a href="<?= site_url('news/' . $article['slug'] . '/edit') ?>">
                Edit
            </a>

            <form
                action="<?= site_url('news/' . $article['slug'] . '/delete') ?>"
                method="post"
                onsubmit="return confirm('Are you sure you want to delete this article?');"
                style="display:inline;"
            >
                <?= csrf_field() ?>
                <button type="submit">Delete</button>
            </form>

            <hr>
        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>You have not created any articles yet.</p>

<?php endif; ?>
