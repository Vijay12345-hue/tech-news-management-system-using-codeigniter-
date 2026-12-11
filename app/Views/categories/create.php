
<h2>Add New Category</h2>

<?php if (session()->getFlashdata('errors')): ?>
    <ul>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="<?= site_url('categories/store') ?>" method="post">
    <?= csrf_field() ?>

    <label>Category Name</label><br>
    <input type="text" name="name"
           value="<?= esc(old('name')) ?>" required>

    <br><br>

    <label>Description</label><br>
    <textarea name="description" rows="4" cols="40"><?= esc(old('description')) ?></textarea>

    <br><br>

    <button type="submit">Save Category</button>
    <a href="<?= site_url('categories') ?>">Cancel</a>
</form>
