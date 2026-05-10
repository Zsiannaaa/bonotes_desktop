<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<?php
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$greetingEmoji = $hour < 12 ? '☀️' : ($hour < 18 ? '👋' : '🌙');
$pinnedCount = $pinnedNotes ?? 0;
?>

<div class="dash-hero">
    <div class="dash-hero-left">
        <h1 class="dash-greeting"><?= $greeting ?> <span><?= $greetingEmoji ?></span></h1>
        <p class="dash-subtext">Here's what's happening with your notes today.</p>
    </div>
    <a href="<?= url('/notes?sort=updated') ?>" class="dash-analytics-btn"><i class="ph-bold ph-chart-bar"></i> View analytics <i class="ph-bold ph-caret-right"></i></a>
</div>

<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-card-icon" style="background: rgba(200,97,74,0.1); color: var(--primary);">
            <i class="ph-fill ph-file-text"></i>
        </div>
        <div class="stat-card-body">
            <div class="stat-card-label">Total Notes</div>
            <div class="stat-card-value"><?= $totalNotes ?></div>
            <div class="stat-card-sub"><i class="ph-bold ph-trend-up"></i> This week</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background: rgba(200,97,74,0.08); color: var(--primary);">
            <i class="ph-fill ph-folder-open"></i>
        </div>
        <div class="stat-card-body">
            <div class="stat-card-label">Categories</div>
            <div class="stat-card-value"><?= $totalCategories ?></div>
            <div class="stat-card-sub">Organized</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background: rgba(200,97,74,0.08); color: var(--primary);">
            <i class="ph-fill ph-push-pin"></i>
        </div>
        <div class="stat-card-body">
            <div class="stat-card-label">Pinned Notes</div>
            <div class="stat-card-value"><?= $pinnedCount ?></div>
            <div class="stat-card-sub">Quick access</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background: rgba(200,97,74,0.08); color: var(--primary);">
            <i class="ph-fill ph-activity"></i>
        </div>
        <div class="stat-card-body">
            <div class="stat-card-label">Recent Activity</div>
            <div class="stat-card-value">Today</div>
            <div class="stat-card-sub stat-card-sub-accent"><?= count($recentActivity ?? []) ?> notes edited</div>
        </div>
    </div>
</div>

<div class="dash-notes-section">
    <div class="dash-notes-header">
        <h2>Recent Notes</h2>
        <div class="dash-notes-filters">
            <span class="dash-filter-pill active">All Notes</span>
            <span class="dash-filter-pill">Last modified <i class="ph-bold ph-caret-down"></i></span>
        </div>
        <div class="dash-view-toggle">
            <button class="dash-view-btn active" id="dashViewGrid" title="Grid view"><i class="ph-bold ph-grid-four"></i></button>
            <button class="dash-view-btn" id="dashViewList" title="List view"><i class="ph-bold ph-list"></i></button>
        </div>
    </div>

    <?php if (empty($recentNotes)): ?>
        <div class="empty-state empty-state-standalone">
            <p>No notes yet.</p>
            <a href="<?= url('/notes/create') ?>" class="btn btn-primary btn-sm">Create your first note</a>
        </div>
    <?php else: ?>
    <div class="dash-notes-grid" id="dashNotesGrid">
        <?php foreach ($recentNotes as $note): ?>
        <div class="dash-note-card <?= $note['is_pinned'] ? 'is-pinned' : '' ?>" data-note-id="<?= $note['id'] ?>" data-note-title="<?= h($note['title']) ?>" data-note-content="<?= h(notePreviewText($note['content'] ?? '', 300)) ?>" data-note-category="<?= h($note['category_name'] ?? 'Uncategorized') ?>" data-note-date="<?= h(formatDate($note['updated_at'])) ?>">
            <div class="dash-note-card-body">
                <div class="dash-note-card-top">
                    <h3 class="dash-note-title"><?= h($note['title']) ?></h3>
                    <?php if ($note['is_pinned']): ?>
                        <span class="dash-note-pin"><i class="ph-fill ph-push-pin"></i></span>
                    <?php endif; ?>
                </div>
                <p class="dash-note-snippet"><?= h(notePreviewText($note['content'] ?? '', 110)) ?></p>
                <div class="dash-note-footer">
                    <?php if ($note['category_name']): ?>
                    <span class="dash-note-cat-dot" style="background: var(--primary)"></span>
                    <span class="dash-note-cat"><?= h($note['category_name']) ?></span>
                    <?php else: ?>
                    <span class="dash-note-cat text-muted">Uncategorized</span>
                    <?php endif; ?>
                    <span class="dash-note-date"><?= h(date('M j, Y', strtotime($note['updated_at']))) ?></span>
                    <div class="dash-note-menu" onclick="event.preventDefault(); event.stopPropagation();">
                        <button class="dash-note-menu-btn" onclick="toggleNoteMenu(this)"><i class="ph-bold ph-dots-three"></i></button>
                        <div class="dash-note-dropdown">
                            <a href="<?= url('/notes/' . $note['id']) ?>"><i class="ph-bold ph-eye"></i> View</a>
                            <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>"><i class="ph-bold ph-pencil-simple"></i> Edit</a>
                            <form method="POST" action="<?= url('/notes/' . $note['id'] . '/toggle-pin') ?>" class="inline-form">
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                <button type="submit"><i class="<?= $note['is_pinned'] ? 'ph-fill' : 'ph-bold' ?> ph-push-pin"></i> <?= $note['is_pinned'] ? 'Unpin' : 'Pin' ?></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="dash-view-all">
        <a href="<?= url('/notes') ?>" class="dash-view-all-link">View all notes <i class="ph-bold ph-arrow-right"></i></a>
    </div>
    <?php endif; ?>
</div>

<div class="dash-preview-panel" id="dashPreviewPanel">
    <div class="dash-preview-topbar">
        <div class="dash-preview-nav">
            <button class="dash-preview-nav-btn" title="Previous"><i class="ph-bold ph-caret-left"></i></button>
            <button class="dash-preview-nav-btn" title="Next"><i class="ph-bold ph-caret-right"></i></button>
        </div>
        <div class="dash-preview-actions">
            <button class="dash-preview-action-btn" title="More options" data-coming-soon="More preview actions are coming soon."><i class="ph-bold ph-dots-three"></i></button>
            <button class="dash-preview-close" id="dashPreviewClose" title="Close"><i class="ph-bold ph-x"></i></button>
        </div>
    </div>
    <div class="dash-preview-meta-row">
        <span class="dash-preview-cat-badge" id="previewCat">Work</span>
        <span class="dash-preview-date" id="previewDate"></span>
    </div>
    <h2 class="dash-preview-title" id="previewTitle"></h2>
    <div class="dash-preview-body" id="previewBody"></div>
    <div class="dash-preview-footer">
        <a href="<?= url('/notes') ?>" class="btn btn-primary btn-sm" id="previewEditLink"><i class="ph-bold ph-pencil-simple"></i> Edit Note</a>
    </div>
</div>
