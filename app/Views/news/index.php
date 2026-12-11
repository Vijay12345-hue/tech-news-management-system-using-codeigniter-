
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Latest Technology News</h2>
        <p class="text-muted mb-0">Explore the latest articles and updates.</p>
    </div>
</div>

<!-- Search and category navigation -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= site_url('news') ?>" method="get">
            <div class="row g-2">

                <div class="col-md-5">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search articles by title..."
                        value="<?= esc($search ?? '') ?>"
                    >
                </div>

                <div class="col-md-4">
                    <select name="category_id" class="form-select">
                        <option value="">All Categories</option>

                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= esc($category['id']) ?>"
                                <?= (string) ($categoryId ?? '') === (string) $category['id'] ? 'selected' : '' ?>
                            >
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        Search
                    </button>

                    <a href="<?= site_url('news') ?>"
                       class="btn btn-outline-secondary">
                        Clear
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- Article cards -->
<div class="row g-4">

    <?php if (!empty($news_list)): ?>

        <?php foreach ($news_list as $article): ?>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">

                    <?php if (!empty($article['image'])): ?>
                        <img
                            src="<?= base_url('uploads/news/' . rawurlencode(basename($article['image']))) ?>"
                            class="card-img-top"
                            alt="<?= esc($article['title']) ?>"
                            style="height: 190px; object-fit: cover;"
                        >
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 190px;">
                            <span class="text-muted">No image available</span>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            <?= esc($article['title']) ?>
                        </h5>

                        <p class="text-muted small mb-2">
                            <?= esc(date('d M Y', strtotime($article['created_at']))) ?>
                        </p>

                        <p class="card-text text-secondary">
                            <?= esc(substr(strip_tags($article['body']), 0, 120)) ?>...
                        </p>

                        <div class="mt-auto">
                            <a
                                href="<?= site_url('news/' . $article['slug']) ?>"
                                class="btn btn-outline-primary btn-sm"
                            >
                                Read More →
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="col-12">
            <div class="alert alert-info text-center">
                No articles found. Try another search or category.
            </div>
        </div>

    <?php endif; ?>

</div>

<!-- Centered pagination -->
<?php if (!empty($news_list) && $pager->getPageCount() > 1): ?>
    <div class="d-flex justify-content-center mt-5">
        <?= $pager->links() ?>
    </div>
<?php endif; ?>
