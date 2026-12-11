
<h2>User Management</h2>

<?php if (session()->getFlashdata('message')): ?>
    <p><?= esc(session()->getFlashdata('message')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<?php if (!empty($users)): ?>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Current Role</th>
            <th>Change Role</th>
            <th>Account Status</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= esc($user['id']) ?></td>
                <td><?= esc($user['name']) ?></td>
                <td><?= esc($user['email']) ?></td>
                <td><?= esc($user['role']) ?></td>

                <td>
                    <?php if ((int) $user['id'] !== (int) session()->get('user_id')): ?>
                        <form
                            action="<?= site_url('admin/users/' . $user['id'] . '/role') ?>"
                            method="post"
                        >
                            <?= csrf_field() ?>

                            <select name="role" required>
                                <?php
                                $roles = ['reader', 'author', 'editor', 'admin'];
                                foreach ($roles as $role):
                                ?>
                                    <option
                                        value="<?= esc($role) ?>"
                                        <?= $user['role'] === $role ? 'selected' : '' ?>
                                    >
                                        <?= esc(ucfirst($role)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit">Update</button>
                        </form>
                    <?php else: ?>
                        Your account
                    <?php endif; ?>
                </td>

                <td>
    <?= $user['is_active'] ? 'Active' : 'Inactive' ?>

    <?php if ((int) $user['id'] !== (int) session()->get('user_id')): ?>
        <form
            action="<?= site_url('admin/users/' . $user['id'] . '/status') ?>"
            method="post"
        >
            <?= csrf_field() ?>

            <button type="submit">
                <?= $user['is_active'] ? 'Deactivate' : 'Activate' ?>
            </button>
        </form>
    <?php endif; ?>
</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php else: ?>
    <p>No registered users found.</p>
<?php endif; ?>
