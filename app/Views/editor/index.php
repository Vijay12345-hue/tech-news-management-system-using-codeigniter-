
<h2>Editor Review Dashboard</h2>

<?php if (session()->getFlashdata('message')): ?>
    <p><?= esc(session()->getFlashdata('message')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<h3>Articles Awaiting Review</h3>

<?php if (!empty($articles)): ?>

    <?php foreach ($articles as $article): ?>

        <article>
            <h3><?= esc($article['title']) ?></h3>

            <p><?= esc($article['body']) ?></p>

            <p>Status: <?= esc($article['status']) ?></p>

            <form
                action="<?= site_url('editor/publish/' . $article['id']) ?>"
                method="post"
                style="display:inline;"
            >
                <?= csrf_field() ?>
                <button type="submit">Approve & Publish</button>
            </form>

            <form
                action="<?= site_url('editor/reject/' . $article['id']) ?>"
                method="post"
                style="display:inline;"
            >
                <?= csrf_field() ?>
                <button type="submit">Return to Draft</button>
            </form>

            <hr>
        </article>

    <?php endforeach; ?>

<?php else: ?>

    <p>No articles are waiting for review.</p>

<?php endif; ?>
