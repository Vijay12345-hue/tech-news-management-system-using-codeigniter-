
<h2><?= esc($news['title']) ?></h2>

<p><?= esc($news['body']) ?></p>

<hr>

<h3>Manage Article</h3>

<a href="<?= site_url('news/' . $news['slug'] . '/edit') ?>">
    Edit Article
</a>

<form action="<?= site_url('news/' . $news['slug'] . '/delete') ?>"
      method="post"
      style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this article?');">

    <?= csrf_field() ?>

    <button type="submit">Delete Article</button>

</form>

<br><br>

<a href="<?= site_url('news') ?>">Back to News Archive</a>
