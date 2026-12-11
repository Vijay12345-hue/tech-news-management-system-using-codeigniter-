
<h2>Category Management</h2>

<?php if (session()->getFlashdata('message')): ?>
    <p><?= esc(session()->getFlashdata('message')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<p>
    <a href="<?= site_url('categories/create') ?>">
        + Add New Category
    </a>
</p>

<?php if (! empty($categories)): ?>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= esc($category['id']) ?></td>
                <td><?= esc($category['name']) ?></td>
                <td><?= esc($category['slug']) ?></td>
                <td><?= esc($category['description'] ?? '') ?></td>
                <td>
                    <a href="<?= site_url('categories/' . $category['id'] . '/edit') ?>">
                        Edit
                    </a>

                    <form action="<?= site_url('categories/' . $category['id'] . '/delete') ?>"
                          method="post"
                          style="display:inline;"
                          onsubmit="return confirm('Delete this category?');">

                        <?= csrf_field() ?>
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php else: ?>
    <p>No categories found.</p>
<?php endif; ?>

<p><a href="<?= site_url('news') ?>">Back to News</a></p>
