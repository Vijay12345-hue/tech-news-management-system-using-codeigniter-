
<?php
$errors = session()->getFlashdata('errors') ?? [];
$role = session()->get('user_role');

$allowedStatuses = ($role === 'author')
    ? ['draft', 'pending']
    : ['draft', 'pending', 'published'];

$selectedStatus = old('status', $news['status']);
?>

<h2>Edit News Article</h2>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="<?= site_url('news/' . $news['slug'] . '/update') ?>"
      method="post"
      enctype="multipart/form-data">

    <?= csrf_field() ?>

    <label for="title">Article Title</label><br>
    <input
        type="text"
        name="title"
        id="title"
        value="<?= esc(old('title', $news['title'])) ?>"
        required
    >

    <br><br>

    <label for="body">Article Content</label><br>
    <textarea name="body" id="body" rows="8" cols="50" required><?= esc(old('body', $news['body'])) ?></textarea>

    <br><br>

    <label for="category_id">Category</label><br>
    <select name="category_id" id="category_id" required>
        <?php foreach ($categories as $category): ?>
            <option
                value="<?= esc($category['id']) ?>"
                <?= old('category_id', $news['category_id']) == $category['id'] ? 'selected' : '' ?>
            >
                <?= esc($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <?php if (!empty($news['image'])): ?>
        <p>Current image:</p>
        <img
            src="<?= base_url('uploads/news/' . rawurlencode($news['image'])) ?>"
            alt="Current article image"
            width="180"
        >
        <br><br>
    <?php endif; ?>

    <label for="image">Replace Article Image</label><br>
    <input
        type="file"
        name="image"
        id="image"
        accept="image/jpeg,image/png,image/webp"
    >

    <br><br>

    <label for="status">Publishing Status</label><br>
    <select name="status" id="status" required>
        <?php foreach ($allowedStatuses as $status): ?>
            <option
                value="<?= esc($status) ?>"
                <?= $selectedStatus === $status ? 'selected' : '' ?>
            >
                <?= esc(ucwords(str_replace('_', ' ', $status))) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <button type="submit">Update Article</button>

    <a href="<?= site_url('news') ?>">Cancel</a>

</form>
