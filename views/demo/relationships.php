<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<div class="page-header">
    <h1>Database Relationship Rules</h1>
    <p>Understanding CASCADE, SET NULL, and RESTRICT in BoNotes</p>
</div>

<div class="demo-grid">
    <!-- CASCADE -->
    <div class="demo-card demo-cascade">
        <div class="demo-card-header">
            <span class="demo-rule-badge">CASCADE</span>
            <h2><i class="ph-bold ph-arrows-clockwise"></i> ON DELETE CASCADE</h2>
        </div>
        <div class="demo-card-body">
            <p><strong>Definition:</strong> When a parent record is deleted, all related child records are automatically deleted.</p>
            
            <h3>Used In BoNotes:</h3>
            
            <div class="demo-example">
                <h4>1. notes → note_label_links</h4>
                <p>When you <strong>delete a note</strong>, its label links are automatically removed.</p>
                <div class="demo-flow">
                    <span class="flow-item"><i class="ph-bold ph-trash"></i> Delete Note</span>
                    <span class="flow-arrow">→</span>
                    <span class="flow-item"><i class="ph-bold ph-x"></i> Label links auto-deleted</span>
                </div>
                <pre class="demo-sql">FOREIGN KEY (note_id) REFERENCES notes(id)
    ON DELETE CASCADE</pre>
            </div>

            <div class="demo-example">
                <h4>2. notes → activity_logs</h4>
                <p>When you <strong>delete a note</strong>, all activity logs for that note are also removed.</p>
                <div class="demo-flow">
                    <span class="flow-item"><i class="ph-bold ph-trash"></i> Delete Note</span>
                    <span class="flow-arrow">→</span>
                    <span class="flow-item"><i class="ph-bold ph-x"></i> Activity logs auto-deleted</span>
                </div>
                <pre class="demo-sql">FOREIGN KEY (note_id) REFERENCES notes(id)
    ON DELETE CASCADE</pre>
            </div>

            <div class="demo-tip">
                <strong><i class="ph-bold ph-lightbulb"></i> Tip:</strong> Try deleting a note from the Notes page. Check that its label links and activity logs are gone — that's CASCADE in action!
            </div>
        </div>
    </div>

    <!-- SET NULL -->
    <div class="demo-card demo-setnull">
        <div class="demo-card-header">
            <span class="demo-rule-badge">SET NULL</span>
            <h2><i class="ph-bold ph-arrows-clockwise"></i> ON DELETE SET NULL</h2>
        </div>
        <div class="demo-card-body">
            <p><strong>Definition:</strong> When a parent record is deleted, the foreign key in child records is set to NULL. Child records are preserved.</p>
            
            <h3>Used In BoNotes:</h3>
            
            <div class="demo-example">
                <h4>categories → notes</h4>
                <p>When you <strong>delete a category</strong>, notes that belonged to it become <em>Uncategorized</em> (category_id becomes NULL).</p>
                <div class="demo-flow">
                    <span class="flow-item"><i class="ph-bold ph-trash"></i> Delete Category</span>
                    <span class="flow-arrow">→</span>
                    <span class="flow-item"><i class="ph-bold ph-check"></i> Notes remain</span>
                    <span class="flow-arrow">→</span>
                    <span class="flow-item"><i class="ph-bold ph-note"></i> Notes become Uncategorized</span>
                </div>
                <pre class="demo-sql">FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE SET NULL</pre>
            </div>

            <div class="demo-tip">
                <strong><i class="ph-bold ph-lightbulb"></i> Tip:</strong> Try deleting a category that has notes. The notes will survive and show as "Uncategorized" — that's SET NULL!
            </div>
        </div>
    </div>

    <!-- RESTRICT -->
    <div class="demo-card demo-restrict">
        <div class="demo-card-header">
            <span class="demo-rule-badge">RESTRICT</span>
            <h2><i class="ph-bold ph-prohibit"></i> ON DELETE RESTRICT</h2>
        </div>
        <div class="demo-card-body">
            <p><strong>Definition:</strong> Deletion is <strong>blocked</strong> if child records still reference the parent. The database throws an error, protecting your data.</p>
            
            <h3>Used In BoNotes:</h3>
            
            <div class="demo-example">
                <h4>labels → note_label_links</h4>
                <p>You <strong>cannot delete a label</strong> if any notes are still using it.</p>
                <div class="demo-flow">
                    <span class="flow-item"><i class="ph-bold ph-trash"></i> Try to delete label</span>
                    <span class="flow-arrow">→</span>
                    <span class="flow-item"><i class="ph-bold ph-magnifying-glass"></i> Database checks</span>
                    <span class="flow-arrow">→</span>
                    <span class="flow-item error-flow"><i class="ph-bold ph-prohibit"></i> BLOCKED if notes exist</span>
                </div>
                <pre class="demo-sql">FOREIGN KEY (label_id) REFERENCES labels(id)
    ON DELETE RESTRICT</pre>
            </div>

            <div class="demo-tip">
                <strong><i class="ph-bold ph-lightbulb"></i> Tip:</strong> Go to Labels, find a label used by notes, and try to delete it. You'll see the RESTRICT rule block the deletion!
            </div>
        </div>
    </div>
</div>

<div class="demo-summary">
    <h2>Quick Comparison</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Rule</th>
                <th>What Happens</th>
                <th>Child Records</th>
                <th>Used For</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>CASCADE</strong></td>
                <td>Child records auto-deleted</td>
                <td><i class="ph-bold ph-x"></i> Deleted</td>
                <td>notes → label_links, notes → activity_logs</td>
            </tr>
            <tr>
                <td><strong>SET NULL</strong></td>
                <td>Foreign key becomes NULL</td>
                <td><i class="ph-bold ph-check"></i> Preserved (orphaned)</td>
                <td>categories → notes</td>
            </tr>
            <tr>
                <td><strong>RESTRICT</strong></td>
                <td>Deletion blocked entirely</td>
                <td><i class="ph-bold ph-check"></i> Protected</td>
                <td>labels → note_label_links</td>
            </tr>
        </tbody>
    </table>
</div>
