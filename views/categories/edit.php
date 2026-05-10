<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<a href="<?= url('/categories') ?>" class="btn-back"><i class="ph-bold ph-arrow-left"></i> All Notebooks</a>

<h1 style="font-size: 1.6rem; font-weight: 700; margin-bottom: 4px; letter-spacing: -0.02em;">Edit Notebook</h1>
<p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 22px;">Update this notebook.</p>

<form method="POST" action="<?= url('/categories/' . $category['id'] . '/update') ?>" class="form-card">
    <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">

    <div class="form-group">
        <label for="name">Notebook name <span class="required">*</span></label>
        <input type="text" id="name" name="name" class="input" required maxlength="100" value="<?= h($category['name']) ?>" autofocus>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="input textarea" rows="3"><?= h($category['description'] ?? '') ?></textarea>
    </div>

    <div class="form-actions">
        <a href="<?= url('/categories') ?>" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Notebook</button>
    </div>
</form>
