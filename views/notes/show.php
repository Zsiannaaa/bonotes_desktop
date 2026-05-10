<?php
$flash = getFlash();
$contentHtml = renderNoteMarkdown($note['content'] ?? '');
$wordCount = str_word_count(strip_tags($note['content'] ?? ''));
$charCount = strlen($note['content'] ?? '');
$readTime = max(1, ceil($wordCount / 200));
?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<div class="note-show-layout">
    <div class="note-show-main">
        <div class="note-show-topbar">
            <a href="<?= url('/notes') ?>" class="note-back-btn"><i class="ph-bold ph-arrow-left"></i> Back to notes</a>
            <div class="note-show-topbar-actions">
                <button class="topbar-icon-btn" onclick="copyNoteContent()" title="Copy content"><i class="ph-bold ph-copy"></i></button>
                <form method="POST" action="<?= url('/notes/' . $note['id'] . '/toggle-pin') ?>" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <button type="submit" class="topbar-icon-btn" title="<?= $note['is_pinned'] ? 'Unpin' : 'Pin' ?>">
                        <i class="<?= $note['is_pinned'] ? 'ph-fill ph-push-pin-slash' : 'ph-bold ph-star' ?>"></i>
                    </button>
                </form>
                <button class="topbar-icon-btn" onclick="toggleDetailsPanel()" title="Details"><i class="ph-bold ph-sidebar-simple"></i></button>
                <button class="topbar-icon-btn" title="More options" data-coming-soon="More note actions are coming soon."><i class="ph-bold ph-dots-three"></i></button>
                <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>" class="btn-save-note"><i class="ph-bold ph-pencil-simple"></i> Edit Note</a>
            </div>
        </div>

        <div class="note-show-content-wrap">
            <h1 class="note-show-title"><?= h($note['title']) ?></h1>

            <div class="note-show-meta-row">
                <?php if ($note['category_name']): ?>
                    <span class="note-show-cat-badge"><?= h($note['category_name']) ?></span>
                <?php endif; ?>
                <?php foreach ($labels as $lbl): ?>
                    <span class="note-show-tag"><?= h($lbl['name']) ?></span>
                <?php endforeach; ?>
                <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>" class="note-show-tag-add" title="Add tag"><i class="ph-bold ph-plus"></i></a>
                <span class="note-show-save-status"><i class="ph-bold ph-check-circle"></i> Saved</span>
                <span class="note-show-save-date"><?= h(formatDate($note['updated_at'])) ?></span>
            </div>

            <div class="note-show-body" id="noteContent">
                <?php if (empty($note['content'])): ?>
                    <p class="note-empty-state">This note is empty. <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>">Start writing</a></p>
                <?php else: ?>
                    <div class="markdown-body"><?= $contentHtml ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <aside class="note-details-panel" id="noteDetailsPanel">
        <div class="note-details-tabs">
            <button class="note-details-tab active" id="tabDetails" onclick="switchTab('details')">Details</button>
            <button class="note-details-tab" id="tabActivity" onclick="switchTab('activity')">Activity</button>
            <button class="note-details-close" onclick="toggleDetailsPanel()" title="Close"><i class="ph-bold ph-x"></i></button>
        </div>

        <div id="panelDetails" class="note-panel-content">
            <div class="note-info-section">
                <div class="note-info-title">Note Information</div>
                <div class="note-info-row"><span>Created</span><span><?= h(formatDate($note['created_at'])) ?></span></div>
                <div class="note-info-row"><span>Last edited</span><span><?= h(formatDate($note['updated_at'])) ?></span></div>
                <div class="note-info-row"><span>Note ID</span><span class="note-info-id">note_<?= h($note['id']) ?></span></div>
                <div class="note-info-row"><span>Word count</span><span><?= number_format($wordCount) ?> words</span></div>
                <div class="note-info-row"><span>Characters</span><span><?= number_format($charCount) ?> characters</span></div>
                <div class="note-info-row"><span>Read time</span><span><?= $readTime ?> min read</span></div>
            </div>

            <div class="note-info-section">
                <div class="note-info-title">Categories</div>
                <div class="note-info-tags-row">
                    <?php if ($note['category_name']): ?>
                        <span class="note-details-cat-badge"><?= h($note['category_name']) ?></span>
                    <?php else: ?>
                        <span class="note-details-empty">No category</span>
                    <?php endif; ?>
                    <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>" class="note-details-add-btn" title="Edit"><i class="ph-bold ph-plus"></i></a>
                </div>
            </div>

            <div class="note-info-section">
                <div class="note-info-title">Tags</div>
                <div class="note-info-tags-row">
                    <?php foreach ($labels as $lbl): ?>
                        <span class="note-details-tag"><?= h($lbl['name']) ?></span>
                    <?php endforeach; ?>
                    <?php if (empty($labels)): ?>
                        <span class="note-details-empty">No tags</span>
                    <?php endif; ?>
                    <a href="<?= url('/notes/' . $note['id'] . '/edit') ?>" class="note-details-add-btn" title="Add tag"><i class="ph-bold ph-plus"></i></a>
                </div>
            </div>

            <div class="note-info-section">
                <div class="note-info-title">Reminders</div>
                <div class="note-details-reminder-row">
                    <span class="note-details-empty">Add reminder</span>
                    <button class="note-details-add-btn" title="Add reminder" data-coming-soon="Reminders are coming soon."><i class="ph-bold ph-calendar"></i></button>
                </div>
            </div>

            <div class="note-info-section">
                <div class="note-details-row-spaced">
                    <span class="note-info-title" style="margin-bottom:0">Add to Favorites</span>
                    <form method="POST" action="<?= url('/notes/' . $note['id'] . '/toggle-pin') ?>" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                        <button type="submit" class="note-details-toggle <?= $note['is_pinned'] ? 'is-on' : '' ?>">
                            <span class="toggle-knob"></span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="note-info-section">
                <div class="note-info-title">Move to Archive</div>
                <form method="POST" action="<?= url('/notes/' . $note['id'] . '/update') ?>" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <input type="hidden" name="title" value="<?= h($note['title']) ?>">
                    <input type="hidden" name="content" value="<?= h($note['content'] ?? '') ?>">
                    <input type="hidden" name="category_id" value="<?= h($note['category_id'] ?? '') ?>">
                    <input type="hidden" name="status" value="<?= $note['status'] === 'archived' ? 'active' : 'archived' ?>">
                    <?php foreach ($labels as $lbl): ?>
                        <input type="hidden" name="label_ids[]" value="<?= (int) $lbl['id'] ?>">
                    <?php endforeach; ?>
                    <button type="submit" class="note-archive-btn">
                        <?= $note['status'] === 'archived' ? 'Unarchive Note' : 'Archive Note' ?>
                    </button>
                </form>
            </div>

            <div class="note-info-section note-danger-section">
                <form method="POST" action="<?= url('/notes/' . $note['id'] . '/delete') ?>" data-confirm="Delete this note? This cannot be undone.">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <button type="submit" class="note-delete-btn"><i class="ph-bold ph-trash"></i> Delete Note</button>
                </form>
            </div>
        </div>

        <div id="panelActivity" class="note-panel-content" style="display:none;">
            <div class="note-info-section">
                <div class="note-info-title">Activity Log</div>
                <?php if (!empty($activityLogs)): ?>
                    <?php foreach ($activityLogs as $log): ?>
                    <div class="activity-log-item">
                        <span class="activity-action"><?= h($log['action']) ?></span>
                        <span class="activity-desc"><?= h($log['description']) ?></span>
                        <span class="activity-time"><?= h(formatDate($log['created_at'])) ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="note-details-empty">No activity yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </aside>
</div>
