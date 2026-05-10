<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1>Labels</h1>
        <p><?= empty($labels) ? 'No labels' : count($labels) . ' label' . (count($labels) !== 1 ? 's' : '') ?></p>
    </div>
    <a href="<?= url('/labels/create') ?>" class="btn btn-primary"><i class="ph-bold ph-plus"></i> New Label</a>
</div>

<p class="hint-text"><i class="ph-fill ph-tag"></i> Labels use <strong>RESTRICT</strong> - a label cannot be deleted if attached to notes.</p>

<?php if (empty($labels)): ?>
    <div class="empty-state empty-state-standalone">
        <p>No labels yet.</p>
        <a href="<?= url('/labels/create') ?>" class="btn btn-primary">Create your first label</a>
    </div>
<?php else: ?>
    <div class="labels-grid">
        <?php foreach ($labels as $label): ?>
            <div class="label-card">
                <div class="label-card-color" style="background: <?= h($label['color']) ?>"></div>
                <div class="label-card-body">
                    <h3><?= h($label['name']) ?></h3>
                    <span class="text-muted">Used in <?= $label['note_count'] ?> note(s)</span>
                </div>
                <div class="label-card-actions">
                    <form method="POST" action="<?= url('/labels/' . $label['id'] . '/delete') ?>" class="inline-form" data-confirm="Delete label <?= h($label['name']) ?>? If linked to notes, deletion will be blocked.">
                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                        <button type="submit" class="btn btn-sm btn-danger"><i class="ph-bold ph-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
