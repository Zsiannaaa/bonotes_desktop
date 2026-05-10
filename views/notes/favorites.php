<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<div class="notes-page-header">
    <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;background:rgba(200,97,74,0.12);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="ph-fill ph-star" style="font-size:18px;color:var(--primary);"></i>
        </div>
        <div>
            <h1>Favorites</h1>
            <p><?= count($notes) ?> starred note<?= count($notes) !== 1 ? 's' : '' ?></p>
        </div>
    </div>
</div>

<div class="notes-toolbar-row">
    <form method="GET" action="<?= url('/notes/favorites') ?>" class="notes-search-wrap">
        <i class="ph-bold ph-magnifying-glass notes-search-icon"></i>
        <input type="text" name="search" id="searchInput" class="notes-search-input"
               placeholder="Search favorites..." value="<?= h($search) ?>" autocomplete="off">
        <?php if ($search): ?>
        <a href="<?= url('/notes/favorites') ?>" class="notes-search-clear" title="Clear"><i class="ph-bold ph-x"></i></a>
        <?php endif; ?>
    </form>

    <div class="notes-toolbar-right">
        <form method="GET" action="<?= url('/notes/favorites') ?>" style="display:flex;gap:8px;align-items:center;">
            <?php if ($search): ?><input type="hidden" name="search" value="<?= h($search) ?>"><?php endif; ?>
            <select name="sort" class="notes-select" onchange="this.form.submit()">
                <option value="updated" <?= $sort === 'updated' ? 'selected' : '' ?>>Last updated</option>
                <option value="oldest"  <?= $sort === 'oldest'  ? 'selected' : '' ?>>Oldest first</option>
                <option value="title"   <?= $sort === 'title'   ? 'selected' : '' ?>>A to Z</option>
            </select>
        </form>
        <div class="notes-view-toggle">
            <button class="notes-view-btn active" id="notesViewGrid" title="Grid view"><i class="ph-bold ph-grid-four"></i></button>
            <button class="notes-view-btn" id="notesViewList" title="List view"><i class="ph-bold ph-list"></i></button>
        </div>
        <a href="<?= url('/notes/create') ?>" class="btn btn-primary btn-sm"><i class="ph-bold ph-plus"></i> New Note</a>
    </div>
</div>

<?php if (empty($notes)): ?>
<div class="empty-state empty-state-standalone">
    <i class="ph-fill ph-star" style="font-size:40px;color:var(--text-light);margin-bottom:12px;"></i>
    <?php if ($search): ?>
        <p>No favorites match "<strong><?= h($search) ?></strong>"</p>
        <a href="<?= url('/notes/favorites') ?>" class="btn btn-secondary btn-sm">Clear search</a>
    <?php else: ?>
        <p style="font-size:1rem;font-weight:600;color:var(--text);margin-bottom:6px;">No favorites yet</p>
        <p>Star a note to save it here for quick access.</p>
        <a href="<?= url('/notes') ?>" class="btn btn-secondary btn-sm" style="margin-top:12px;">Browse all notes</a>
    <?php endif; ?>
</div>
<?php else: ?>

<div class="notes-grid-new" id="notesGrid">
    <?php foreach ($notes as $note):
        $colors = ['#C8614A','#5B8C5A','#4A7FA5','#8B6BAE','#D4943A','#5E8B8B','#B05579'];
        $catColor = $colors[($note['category_id'] ?? 0) % count($colors)];
        $snippet = notePreviewText($note['content'] ?? '', 140);
    ?>
    <div class="note-card-new is-pinned">
        <a href="<?= url('/notes/' . $note['id']) ?>" class="note-card-link">
            <div class="note-card-inner-new">
                <div class="note-card-top-new">
                    <span class="note-card-title-new"><?= h($note['title']) ?></span>
                    <span class="note-pin-icon" title="Favorited"><i class="ph-fill ph-star" style="color:var(--primary);"></i></span>
                </div>
                <p class="note-card-snippet-new <?= empty($note['content']) ? 'note-card-empty' : '' ?>">
                    <?= $snippet ?: 'No content yet...' ?>
                </p>
                <div class="note-card-footer-new">
                    <div class="note-card-cat-row">
                        <span class="note-cat-dot" style="background:<?= $catColor ?>"></span>
                        <span class="note-cat-label"><?= h($note['category_name'] ?? 'Uncategorized') ?></span>
                    </div>
                    <?php if (!empty($note['labels'])): ?>
                    <div class="note-label-dots">
                        <?php foreach (array_slice($note['labels'], 0, 4) as $lbl): ?>
                        <span class="note-label-dot" style="background:<?= h($lbl['color']) ?>" title="<?= h($lbl['name']) ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <span class="note-card-date"><?= h(date('M j', strtotime($note['updated_at']))) ?></span>
                </div>
            </div>
        </a>
        <div class="note-card-menu">
            <button class="note-card-menu-btn" data-dropdown-toggle="note-menu-<?= $note['id'] ?>" type="button">
                <i class="ph-bold ph-dots-three-vertical"></i>
            </button>
            <div class="note-card-dropdown" id="note-menu-<?= $note['id'] ?>">
                <a href="<?= url('/notes/' . $note['id']) ?>"><i class="ph-bold ph-eye"></i> View</a>
                <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>"><i class="ph-bold ph-pencil-simple"></i> Edit</a>
                <form method="POST" action="<?= url('/notes/' . $note['id'] . '/toggle-pin') ?>" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <button type="submit"><i class="ph-fill ph-star"></i> Unstar</button>
                </form>
                <form method="POST" action="<?= url('/notes/' . $note['id'] . '/delete') ?>" data-confirm="Delete this note permanently?" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <button type="submit" class="danger"><i class="ph-bold ph-trash"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
