
<h2>Welcome, <?= esc($name) ?>!</h2>

<p><strong>Email:</strong> <?= esc($email) ?></p>
<p><strong>Role:</strong> <?= esc(ucfirst($role)) ?></p>

<hr>

<h3>Quick Access</h3>

<ul>
    <li>
        <a href="<?= site_url('news') ?>">View News Articles</a>
    </li>

    <?php if (in_array($role, ['author', 'editor', 'admin'], true)): ?>
        <li>
            <a href="<?= site_url('news/new') ?>">Create News Article</a>
        </li>
    <?php endif; ?>

    <?php if (in_array($role, ['editor', 'admin'], true)): ?>
        <li>
            <a href="<?= site_url('editor') ?>">Editor Review Dashboard</a>
        </li>
    <?php endif; ?>

    <?php if ($role === 'admin'): ?>
        <li>
            <a href="<?= site_url('admin/users') ?>">Manage Users</a>
        </li>

        <li>
            <a href="<?= site_url('categories') ?>">Manage Categories</a>
        </li>
    <?php endif; ?>

    <?php if ($role === 'author'): ?>
        <li>
            <a href="<?= site_url('my-articles') ?>">View My Articles</a>
        </li>
        <li>
            <a href="<?= site_url('authors') ?>">View Author Profiles</a>
        </li>
        <li>
        <a href="<?= site_url('my-articles') ?>">My Articles</a>
        </li>
    <?php endif; ?>
</ul>

<hr>

<p>
    <a href="<?= site_url('logout') ?>">Logout</a>
</p>
