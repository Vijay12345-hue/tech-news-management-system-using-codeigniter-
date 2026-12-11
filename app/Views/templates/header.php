
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'TechNews') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .pagination {
    justify-content: center;
    gap: 5px;
    flex-wrap: wrap;
}

.pagination .page-link {
    border-radius: 6px;
    color: #172554;
    border: 1px solid #dee2e6;
}

.pagination .active .page-link {
    background-color: #172554;
    border-color: #172554;
    color: white;
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
}

/* Pagination boxes */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.pagination .page-item {
    margin: 0;
}

.pagination .page-link {
    min-width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #dce2eb;
    border-radius: 8px !important;
    background: #ffffff;
    color: #172554;
    font-weight: 600;
    box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    transition: all 0.2s ease;
}

.pagination .page-link:hover {
    background: #eaf0ff;
    border-color: #172554;
    color: #172554;
}

.pagination .page-item.active .page-link {
    background: #172554;
    border-color: #172554;
    color: #ffffff;
}

.pagination .page-item.disabled .page-link {
    background: #f1f3f6;
    color: #adb5bd;
    border-color: #e5e7eb;
}

    </style>
    
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="<?= site_url('/') ?>">
            TechNews
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('news') ?>">News</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('authors') ?>">Authors</a>
                </li>

                <?php if (session()->get('isLoggedIn')): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('dashboard') ?>">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('logout') ?>">
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('login') ?>">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('register') ?>">
                            Register
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<main class="container main-content">

    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('message')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="content-card">
