<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<div class="notes-page-header">
    <div>
        <h1><?= $status === 'archived' ? 'Archive' : 'All Notes' ?></h1>
        <p><?= empty($notes) ? 'No notes yet' : count($notes) . ' note' . (count($notes) !== 1 ? 's' : '') ?></p>
    </div>
</div>

<div class="notes-toolbar-row">
    <form method="GET" action="<?= url('/notes') ?>" class="notes-search-wrap" id="searchForm">
        <i class="ph-bold ph-magnifying-glass notes-search-icon"></i>
        <input type="text" name="search" id="searchInput" placeholder="Search notes... (Ctrl+K)" value="<?= h($search) ?>" class="notes-search-input" autocomplete="off">
        <?php if ($search): ?>
            <a href="<?= url('/notes') ?>" class="notes-search-clear" title="Clear"><i class="ph-bold ph-x"></i></a>
        <?php endif; ?>
        <?php if ($selectedCategory): ?><input type="hidden" name="category_id" value="<?= $selectedCategory ?>"><?php endif; ?>
        <?php if ($sort !== 'updated'): ?><input type="hidden" name="sort" value="<?= h($sort) ?>"><?php endif; ?>
        <?php if ($status): ?><input type="hidden" name="status" value="<?= h($status) ?>"><?php endif; ?>
    </form>

    <div class="notes-toolbar-right">
        <form method="GET" action="<?= url('/notes') ?>" id="sortForm">
            <?php if ($search): ?><input type="hidden" name="search" value="<?= h($search) ?>"><?php endif; ?>
            <?php if ($selectedCategory): ?><input type="hidden" name="category_id" value="<?= $selectedCategory ?>"><?php endif; ?>
            <?php if ($status): ?><input type="hidden" name="status" value="<?= h($status) ?>"><?php endif; ?>
            <select name="sort" class="notes-select" onchange="document.getElementById('sortForm').submit()">
                <option value="updated" <?= $sort === 'updated' ? 'selected' : '' ?>>Last modified</option>
                <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest first</option>
                <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>Title A–Z</option>
            </select>
        </form>
        <form method="GET" action="<?= url('/notes') ?>" id="catForm">
            <?php if ($search): ?><input type="hidden" name="search" value="<?= h($search) ?>"><?php endif; ?>
            <?php if ($sort !== 'updated'): ?><input type="hidden" name="sort" value="<?= h($sort) ?>"><?php endif; ?>
            <?php if ($status): ?><input type="hidden" name="status" value="<?= h($status) ?>"><?php endif; ?>
            <select name="category_id" class="notes-select" onchange="document.getElementById('catForm').submit()">
                <option value="">All Notes</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $selectedCategory === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= h($cat['name']) ?> (<?= $cat['note_count'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
        <div class="notes-view-toggle">
            <button class="notes-view-btn active" id="notesViewGrid" title="Grid"><i class="ph-bold ph-grid-four"></i></button>
            <button class="notes-view-btn" id="notesViewList" title="List"><i class="ph-bold ph-list"></i></button>
        </div>
    </div>
</div>

<?php if (empty($notes)): ?>
    <div class="empty-state empty-state-standalone">
        <i class="ph-bold ph-file-plus" style="font-size:40px;color:var(--border);margin-bottom:12px;"></i>
        <p><?= $status === 'archived' ? 'No archived notes found.' : 'No notes found.' ?></p>
        <a href="<?= url('/notes/create') ?>" class="btn btn-primary">Create your first note</a>
    </div>
<?php else: ?>
    <div class="notes-grid-new" id="notesGridContainer">
        <?php foreach ($notes as $note): ?>
            <div class="note-card-new <?= $note['is_pinned'] ? 'is-pinned' : '' ?> <?= $note['status'] === 'archived' ? 'is-archived' : '' ?>">
                <a href="<?= url('/notes/' . $note['id']) ?>" class="note-card-link">
                    <div class="note-card-inner-new">
                        <div class="note-card-top-new">
                            <h3 class="note-card-title-new"><?= h($note['title']) ?></h3>
                            <?php if ($note['is_pinned']): ?><span class="note-pin-icon"><i class="ph-fill ph-push-pin"></i></span><?php endif; ?>
                        </div>
                        <?php if (!empty($note['content'])): ?>
                            <p class="note-card-snippet-new"><?= h(notePreviewText($note['content'], 120)) ?></p>
                        <?php else: ?>
                            <p class="note-card-snippet-new note-card-empty">No content yet</p>
                        <?php endif; ?>
                        <div class="note-card-footer-new">
                            <div class="note-card-cat-row">
                                <?php if ($note['category_name']): ?>
                                    <span class="note-cat-dot" style="background:var(--primary)"></span>
                                    <span class="note-cat-label"><?= h($note['category_name']) ?></span>
                                <?php else: ?>
                                    <span class="note-cat-label text-muted">Uncategorized</span>
                                <?php endif; ?>
                                <?php if (!empty($note['labels'])): ?>
                                    <div class="note-label-dots">
                                        <?php foreach ($note['labels'] as $lbl): ?>
                                            <span class="note-label-dot" style="background:<?= h($lbl['color']) ?>" title="<?= h($lbl['name']) ?>"></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <span class="note-card-date"><?= h(date('M j, Y', strtotime($note['updated_at']))) ?></span>
                        </div>
                    </div>
                </a>
                <div class="note-card-menu" onclick="event.preventDefault();event.stopPropagation();">
                    <button class="note-card-menu-btn" onclick="toggleNoteMenu(this)" title="Options"><i class="ph-bold ph-dots-three"></i></button>
                    <div class="note-card-dropdown">
                        <a href="<?= url('/notes/' . $note['id']) ?>"><i class="ph-bold ph-eye"></i> View</a>
                        <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>"><i class="ph-bold ph-pencil-simple"></i> Edit</a>
                        <form method="POST" action="<?= url('/notes/' . $note['id'] . '/toggle-pin') ?>" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                            <button type="submit"><i class="<?= $note['is_pinned'] ? 'ph-fill' : 'ph-bold' ?> ph-push-pin"></i> <?= $note['is_pinned'] ? 'Unpin' : 'Pin' ?></button>
                        </form>
                        <form method="POST" action="<?= url('/notes/' . $note['id'] . '/delete') ?>" class="inline-form" data-confirm="Delete this note permanently?">
                            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                            <button type="submit" class="danger"><i class="ph-bold ph-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
