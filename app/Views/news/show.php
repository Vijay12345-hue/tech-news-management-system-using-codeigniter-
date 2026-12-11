<hr>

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