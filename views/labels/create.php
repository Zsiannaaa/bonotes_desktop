<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<a href="<?= url('/labels') ?>" class="btn-back"><i class="ph-bold ph-arrow-left"></i> All Labels</a>

<h1 style="font-size: 1.6rem; font-weight: 700; margin-bottom: 4px; letter-spacing: -0.02em;">New Label</h1>
<p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 22px;">Create a label to tag your notes.</p>

<form method="POST" action="<?= url('/labels/store') ?>" class="form-card">
    <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">

    <div class="form-group">
        <label for="name">Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" class="input" required maxlength="100" autofocus>
    </div>

    <div class="form-group">
        <label for="color">Color</label>
        <div class="color-picker-row">
            <?php
            $colors = ['#C8614A', '#D35D47', '#E8A838', '#5B8C5A', '#6B8DA8', '#9B6DA8', '#3D8C7A', '#D47A38'];
            foreach ($colors as $color):
            ?>
                <label class="color-radio">
                    <input type="radio" name="color" value="<?= $color ?>" <?= $color === '#C8614A' ? 'checked' : '' ?>>
                    <span class="color-swatch" style="background: <?= $color ?>"></span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="form-actions">
        <a href="<?= url('/labels') ?>" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Create Label</button>
    </div>
</form>
