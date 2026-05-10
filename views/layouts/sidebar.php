<aside class="sidebar">
    <?php $currentPath = request_path(); ?>
    <div class="sidebar-brand">
        <a href="<?= url('/dashboard') ?>" class="sidebar-logo">
            <img src="<?= asset_url('/assets/images/LOGO2.png') ?>" alt="BoNotes" class="sidebar-logo-img">
            <span class="sidebar-logo-text">BoNotes</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <a href="<?= url('/dashboard') ?>" class="nav-item <?= $currentPath === '/dashboard' ? 'active' : '' ?>">
            <i class="ph-fill ph-squares-four"></i> Dashboard
        </a>
        <a href="<?= url('/notes') ?>" class="nav-item <?= ($currentPath === '/notes' && ($_GET['status'] ?? '') !== 'archived') || preg_match('#^/notes(/create)?$#', $currentPath) ? 'active' : '' ?>">
            <i class="ph-fill ph-file-text"></i> All Notes
        </a>
        <a href="<?= url('/notes/favorites') ?>" class="nav-item <?= str_starts_with($currentPath, '/notes/favorites') ? 'active' : '' ?>">
            <i class="ph-fill ph-star"></i> Favorites
        </a>
        <a href="<?= url('/categories') ?>" class="nav-item <?= str_starts_with($currentPath, '/categories') ? 'active' : '' ?>">
            <i class="ph-fill ph-book-open"></i> Notebooks
        </a>
        <a href="<?= url('/labels') ?>" class="nav-item <?= str_starts_with($currentPath, '/labels') ? 'active' : '' ?>">
            <i class="ph-fill ph-tag"></i> Tags
        </a>
        <a href="<?= url('/notes?status=archived') ?>" class="nav-item <?= ($currentPath === '/notes' && ($_GET['status'] ?? '') === 'archived') ? 'active' : '' ?>">
            <i class="ph-fill ph-archive"></i> Archive
        </a>
        <a href="<?= url('/relationship-demo') ?>" class="nav-item <?= str_starts_with($currentPath, '/relationship-demo') ? 'active' : '' ?>">
            <i class="ph-fill ph-gear-six"></i> Settings
        </a>
    </nav>

    <?php
    global $pdo;
    $sidebarCategories = [];
    try {
        if (isset($pdo)) {
            $stmt = $pdo->query("SELECT c.id, c.name, c.color, COUNT(n.id) AS note_count FROM categories c LEFT JOIN notes n ON c.id = n.category_id GROUP BY c.id ORDER BY note_count DESC LIMIT 5");
            $sidebarCategories = $stmt->fetchAll();
        }
    } catch (\Throwable $e) {}
    ?>

    <?php if (!empty($sidebarCategories)): ?>
    <div class="sidebar-section">
        <div class="sidebar-section-header">
            <span>My Notebooks</span>
            <a href="<?= url('/categories/create') ?>" class="sidebar-section-add" title="New notebook"><i class="ph-bold ph-plus"></i></a>
        </div>
        <?php foreach ($sidebarCategories as $sc): ?>
        <a href="<?= url('/notes?category_id=' . $sc['id']) ?>" class="sidebar-category-item">
            <span class="sidebar-cat-dot" style="background: <?= h($sc['color'] ?? '#C8614A') ?>"></span>
            <span class="sidebar-cat-name"><?= h($sc['name']) ?></span>
            <span class="sidebar-cat-count"><?= (int)$sc['note_count'] ?></span>
        </a>
        <?php endforeach; ?>
        <a href="<?= url('/categories') ?>" class="sidebar-view-all">View all <i class="ph-bold ph-arrow-right"></i></a>
    </div>
    <?php endif; ?>

    <div class="sidebar-upgrade">
        <div class="sidebar-upgrade-icon"><i class="ph-bold ph-sparkle"></i></div>
        <div class="sidebar-upgrade-title">Upgrade to Pro</div>
        <div class="sidebar-upgrade-desc">Unlock unlimited notes, advanced search, and more.</div>
    <a href="<?= url('/notes/create') ?>" class="sidebar-upgrade-btn">Upgrade now <i class="ph-bold ph-arrow-right"></i></a>
    </div>
</aside>
