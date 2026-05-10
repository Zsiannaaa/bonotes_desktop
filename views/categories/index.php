<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<?php
$notebookColors = ['#C8614A','#5B8C5A','#4A7FA5','#8B6BAE','#D4943A','#5E8B8B','#B05579','#3D7D6B','#C67C3A','#5A78AE'];
$notebookIcons  = ['book-open','book','notebook','note-pencil','books','stack','archive','files','bookmark','bookmark-simple'];
?>

<div class="notes-page-header">
    <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;background:var(--primary-light);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="ph-fill ph-book-open" style="font-size:18px;color:var(--primary);"></i>
        </div>
        <div>
            <h1>Notebooks</h1>
            <p><?= empty($categories) ? 'No notebooks yet' : count($categories) . ' notebook' . (count($categories) !== 1 ? 's' : '') ?></p>
        </div>
    </div>
    <a href="<?= url('/categories/create') ?>" class="btn-save-note"><i class="ph-bold ph-plus"></i> New Notebook</a>
</div>

<?php if (empty($categories)): ?>
<div class="empty-state empty-state-standalone">
    <i class="ph-fill ph-book-open" style="font-size:40px;color:var(--text-light);margin-bottom:12px;"></i>
    <p style="font-size:1rem;font-weight:600;color:var(--text);margin-bottom:6px;">No notebooks yet</p>
    <p>Create a notebook to organise your notes into groups.</p>
    <a href="<?= url('/categories/create') ?>" class="btn btn-primary" style="margin-top:14px;">Create your first notebook</a>
</div>
<?php else: ?>

<div class="notebooks-grid">
    <?php foreach ($categories as $i => $cat):
        $color = $notebookColors[$i % count($notebookColors)];
        $icon  = $notebookIcons[$i % count($notebookIcons)];
        $count = (int)$cat['note_count'];
    ?>
    <div class="notebook-card">
        <div class="notebook-card-cover" style="--nb-color: <?= $color ?>">
            <div class="notebook-cover-lines">
                <span></span><span></span><span></span>
            </div>
            <div class="notebook-cover-icon">
                <i class="ph-fill ph-<?= $icon ?>"></i>
            </div>
            <div class="notebook-card-count"><?= $count ?> note<?= $count !== 1 ? 's' : '' ?></div>
        </div>
        <div class="notebook-card-body">
            <div class="notebook-card-info">
                <h3 class="notebook-card-name"><?= h($cat['name']) ?></h3>
                <?php if (!empty($cat['description'])): ?>
                <p class="notebook-card-desc"><?= h($cat['description']) ?></p>
                <?php endif; ?>
            </div>
            <div class="notebook-card-actions">
                <a href="<?= url('/notes?category_id=' . $cat['id']) ?>" class="notebook-action-btn" title="View notes">
                    <i class="ph-bold ph-arrow-right"></i>
                </a>
                <a href="<?= url('/categories/' . $cat['id'] . '/edit') ?>" class="notebook-action-btn" title="Edit notebook">
                    <i class="ph-bold ph-pencil-simple"></i>
                </a>
                <form method="POST" action="<?= url('/categories/' . $cat['id'] . '/delete') ?>" class="inline-form" data-confirm="Delete &quot;<?= h($cat['name']) ?>&quot;? Notes will become Uncategorized.">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <button type="submit" class="notebook-action-btn notebook-action-danger" title="Delete notebook">
                        <i class="ph-bold ph-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <a href="<?= url('/categories/create') ?>" class="notebook-card notebook-card-add">
        <div class="notebook-add-inner">
            <span class="notebook-add-icon"><i class="ph-bold ph-plus"></i></span>
            <span class="notebook-add-label">New Notebook</span>
        </div>
    </a>
</div>
<?php endif; ?>
