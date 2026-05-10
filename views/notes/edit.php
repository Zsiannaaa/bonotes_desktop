<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<div class="note-editor-layout">
    <div class="note-editor-main">
        <div class="note-show-topbar">
            <a href="<?= url('/notes/' . $note['id']) ?>" class="note-back-btn"><i class="ph-bold ph-arrow-left"></i> Back to notes</a>
            <div class="note-show-topbar-actions">
                <button class="topbar-icon-btn" title="Share" data-copy-current-url><i class="ph-bold ph-share-network"></i></button>
                <form method="POST" action="<?= url('/notes/' . $note['id'] . '/toggle-pin') ?>" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                    <button type="submit" class="topbar-icon-btn" title="<?= $note['is_pinned'] ? 'Unpin' : 'Pin' ?>">
                        <i class="<?= $note['is_pinned'] ? 'ph-fill' : 'ph-bold' ?> ph-star"></i>
                    </button>
                </form>
                <button class="topbar-icon-btn" title="More" data-coming-soon="More edit actions are coming soon."><i class="ph-bold ph-dots-three"></i></button>
                <button type="submit" form="editNoteForm" class="btn-save-note"><i class="ph-bold ph-check"></i> Save Note</button>
            </div>
        </div>

        <form method="POST" action="<?= url('/notes/' . $note['id'] . '/update') ?>" id="editNoteForm">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">

            <div class="note-editor-content-wrap">
                <input type="text" name="title" class="note-editor-title" placeholder="Untitled" value="<?= h($note['title']) ?>" autofocus required maxlength="255">

                <div class="note-editor-meta-row">
                    <select name="category_id" class="note-editor-cat-select">
                        <option value="">No Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (int) $note['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                                <?= h($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php foreach ($labels as $label): ?>
                    <label class="note-editor-tag-chip" style="--chip-color: <?= h($label['color']) ?>">
                        <input type="checkbox" name="label_ids[]" value="<?= $label['id'] ?>" <?= in_array($label['id'], $noteLabelIds) ? 'checked' : '' ?>>
                        <?= h($label['name']) ?>
                    </label>
                    <?php endforeach; ?>
                    <a href="<?= url('/labels/create') ?>" class="note-editor-add-tag" title="Add tag"><i class="ph-bold ph-plus"></i></a>
                    <span class="note-editor-autosave"><i class="ph-bold ph-check-circle"></i> Saved <?= h(date('M j, Y \a\t g:i A', strtotime($note['updated_at']))) ?></span>
                </div>

                <div class="note-editor-format-bar" id="editorFormatBar">
                    <button type="button" class="fmt-btn fmt-text-btn" data-fmt="paragraph" title="Paragraph text">Text</button>
                    <div class="fmt-divider"></div>
                    <button type="button" class="fmt-btn" data-fmt="h1" title="Heading 1 (# )">H1</button>
                    <button type="button" class="fmt-btn" data-fmt="h2" title="Heading 2 (## )">H2</button>
                    <button type="button" class="fmt-btn" data-fmt="h3" title="Heading 3 (### )">H3</button>
                    <div class="fmt-divider"></div>
                    <button type="button" class="fmt-btn" data-fmt="bold" title="Bold (Ctrl+B)"><strong>B</strong></button>
                    <button type="button" class="fmt-btn" data-fmt="italic" title="Italic (Ctrl+I)"><em>I</em></button>
                    <button type="button" class="fmt-btn fmt-u" data-fmt="underline" title="Underline">U</button>
                    <div class="fmt-divider"></div>
                    <button type="button" class="fmt-btn" data-fmt="ul" title="Bullet list"><i class="ph-bold ph-list"></i></button>
                    <button type="button" class="fmt-btn" data-fmt="ol" title="Numbered list"><i class="ph-bold ph-list-numbers"></i></button>
                    <button type="button" class="fmt-btn" data-fmt="task" title="Checklist"><i class="ph-bold ph-check-square"></i></button>
                    <button type="button" class="fmt-btn" data-fmt="image" title="Insert image"><i class="ph-bold ph-image"></i></button>
                    <button type="button" class="fmt-btn" data-fmt="link" title="Insert link"><i class="ph-bold ph-link"></i></button>
                    <div class="fmt-divider"></div>
                    <select class="fmt-select fmt-btn-aa" data-fmt-menu title="Text tools" aria-label="Text tools">
                        <option value="">Aa</option>
                        <option value="code">Inline code</option>
                        <option value="codeblock">Code block</option>
                        <option value="strike">Strikethrough</option>
                        <option value="blockquote">Blockquote</option>
                    </select>
                    <select class="fmt-select fmt-btn-more" data-fmt-menu title="More tools" aria-label="More tools">
                        <option value="">...</option>
                        <option value="table">Table</option>
                        <option value="taskdone">Completed checklist</option>
                        <option value="hr">Divider</option>
                    </select>
                </div>

                <div class="note-editor-mode-tabs" role="tablist" aria-label="Editor mode">
                    <button type="button" class="note-editor-mode-btn active" data-editor-mode="write">Write</button>
                    <button type="button" class="note-editor-mode-btn" data-editor-mode="preview">Preview</button>
                </div>

                <div class="note-editor-pane active" id="noteWritePane">
                    <textarea name="content" class="note-editor-textarea" id="noteEditorContent" placeholder="Start writing...&#10;&#10;Supports Markdown: **bold**, *italic*, ++underline++, - [ ] checklist"><?= h($note['content'] ?? '') ?></textarea>
                </div>
                <div class="note-editor-pane note-editor-preview markdown-body" id="noteEditorPreview" aria-live="polite"></div>

                <div class="note-editor-status-bar">
                    <label class="note-editor-archive-toggle">
                        <span class="switch">
                            <input type="checkbox" name="status" value="archived" <?= $note['status'] === 'archived' ? 'checked' : '' ?>>
                            <span class="switch-slider"></span>
                        </span>
                        <span class="switch-label">Archive this note</span>
                    </label>
                    <span class="note-editor-word-count" id="wordCountDisplay">0 words</span>
                </div>
            </div>
        </form>
    </div>
</div>
