/**
 * BoNotes — CalmNotes Design System JS
 */

document.addEventListener('DOMContentLoaded', () => {
    initDarkMode();
    initFlashDismiss();
    initConfirmModal();
    initConfirmForms();
    initGlobalSearch();
    initKeyboardShortcuts();
    initDropdownMenus();
    initNoteDetailsPanel();
    initToastNoteEditor();
    initWordCount();
    initFormatBar();
    initEditorPreview();
    initDashPreviewPanel();
    initNotesViewToggle();
    initDashViewToggle();
    initComingSoonActions();
    initShareButtons();
});

let toastNoteEditor = null;

function baseUrl() {
    const base = window.BONOTES_BASE_URL || '/';
    return base === '/' ? '' : base.replace(/\/+$/, '');
}

function appUrl(path) {
    const normalized = String(path || '/').startsWith('/') ? path : `/${path}`;
    return `${baseUrl()}${normalized}`;
}

// ============================================================
// Dark Mode
// ============================================================
function initDarkMode() {
    const btn = document.getElementById('themeToggleBtn');
    const html = document.documentElement;
    const STORAGE_KEY = 'bonotes-theme';

    function applyTheme(theme) {
        if (theme === 'dark') {
            html.setAttribute('data-theme', 'dark');
        } else {
            html.removeAttribute('data-theme');
        }
        localStorage.setItem(STORAGE_KEY, theme);
        updateIcon(theme);
    }

    function updateIcon(theme) {
        const icon = document.getElementById('themeIcon');
        if (!icon) return;
        icon.className = icon.className.replace(/ph-\S+/g, '').trim();
        icon.classList.add('ph-fill', theme === 'dark' ? 'ph-moon' : 'ph-sun');
    }

    const saved = localStorage.getItem(STORAGE_KEY) || 'light';
    updateIcon(saved);

    if (btn) {
        btn.addEventListener('click', () => {
            const current = html.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            applyTheme(current === 'dark' ? 'light' : 'dark');
        });
    }
}

// ============================================================
// Flash message auto-dismiss
// ============================================================
function initFlashDismiss() {
    document.querySelectorAll('.flash').forEach(flash => {
        setTimeout(() => {
            flash.style.transition = 'opacity 0.4s ease';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 400);
        }, 4500);
    });
}

// ============================================================
// Confirm Modal
// ============================================================
let confirmCallback = null;

function initConfirmModal() {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.id = 'confirmModal';
    overlay.innerHTML = `
        <div class="modal-dialog">
            <h3 id="modalTitle">Are you sure?</h3>
            <p id="modalMessage"></p>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="modalCancel">Cancel</button>
                <button class="btn btn-danger" id="modalConfirm">Delete</button>
            </div>
        </div>`;
    document.body.appendChild(overlay);

    document.getElementById('modalCancel').addEventListener('click', hideModal);
    document.getElementById('modalConfirm').addEventListener('click', () => {
        hideModal();
        if (confirmCallback) confirmCallback();
    });
    overlay.addEventListener('click', e => { if (e.target === overlay) hideModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') hideModal(); });
}

function showConfirm(message, cb) {
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('confirmModal').classList.add('active');
    confirmCallback = cb;
    document.getElementById('modalConfirm').focus();
}

function hideModal() {
    document.getElementById('confirmModal').classList.remove('active');
    confirmCallback = null;
}

function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();
            showConfirm(form.getAttribute('data-confirm'), () => {
                form.removeAttribute('data-confirm');
                form.submit();
            });
        });
    });
    document.querySelectorAll('form[onsubmit]').forEach(form => {
        const match = form.getAttribute('onsubmit')?.match(/confirm\('(.+?)'\)/);
        if (match) {
            form.removeAttribute('onsubmit');
            form.setAttribute('data-confirm', match[1]);
            form.addEventListener('submit', e => {
                e.preventDefault();
                showConfirm(match[1], () => form.submit());
            });
        }
    });
}

// ============================================================
// Global Search
// ============================================================
function initGlobalSearch() {
    const search = document.getElementById('globalSearch');
    if (!search) return;

    search.addEventListener('keydown', e => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const query = search.value.trim();
        const target = query ? appUrl(`/notes?search=${encodeURIComponent(query)}`) : appUrl('/notes');
        window.location.href = target;
    });
}

// ============================================================
// Keyboard Shortcuts
// ============================================================
function initKeyboardShortcuts() {
    document.addEventListener('keydown', e => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            const s = document.getElementById('globalSearch') || document.getElementById('topbarSearch') || document.getElementById('searchInput');
            if (s) { s.focus(); s.select(); }
        }
        if ((e.metaKey || e.ctrlKey) && e.key === 's') {
            const saveBtn = document.querySelector('.btn-save-note');
            if (saveBtn) { e.preventDefault(); saveBtn.click(); }
        }
        const ta = document.getElementById('noteEditorContent');
        if (ta && document.activeElement === ta) {
            if ((e.metaKey || e.ctrlKey) && e.key === 'b') {
                e.preventDefault();
                insertMarkdown(ta, 'bold', document.querySelector('.fmt-btn[data-fmt="bold"]'));
            }
            if ((e.metaKey || e.ctrlKey) && e.key === 'i') {
                e.preventDefault();
                insertMarkdown(ta, 'italic', document.querySelector('.fmt-btn[data-fmt="italic"]'));
            }
            if ((e.metaKey || e.ctrlKey) && e.key === 'u') {
                e.preventDefault();
                insertMarkdown(ta, 'underline', document.querySelector('.fmt-btn[data-fmt="underline"]'));
            }
        }
    });
}

// ============================================================
// Dropdown Menus (3-dot menus on note cards)
// ============================================================
function initDropdownMenus() {
    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-dropdown-toggle]');
        if (btn) {
            e.stopPropagation();
            const targetId = btn.getAttribute('data-dropdown-toggle');
            const dropdown = document.getElementById(targetId);
            if (!dropdown) return;
            const isOpen = dropdown.classList.contains('open');
            closeAllDropdowns();
            if (!isOpen) {
                dropdown.classList.add('open');
            }
            return;
        }
        closeAllDropdowns();
    });
}

function closeAllDropdowns() {
    document.querySelectorAll('.note-card-dropdown.open, .dash-note-dropdown.open').forEach(d => {
        d.classList.remove('open');
    });
}

function toggleNoteMenu(btn) {
    const menu = btn?.closest('.note-card-menu, .dash-note-menu');
    const dropdown = menu?.querySelector('.note-card-dropdown, .dash-note-dropdown');
    if (!dropdown) return;

    const isOpen = dropdown.classList.contains('open');
    closeAllDropdowns();
    if (!isOpen) dropdown.classList.add('open');
}

// ============================================================
// Note Details Panel (show page)
// ============================================================
function initNoteDetailsPanel() {
    const toggleBtn = document.getElementById('detailsPanelToggle');
    const panel = document.getElementById('noteDetailsPanel');
    const closeBtn = document.getElementById('noteDetailsPanelClose');
    if (!panel) return;

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            panel.classList.toggle('hidden');
        });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', () => panel.classList.add('hidden'));
    }

    const tabs = document.querySelectorAll('.note-details-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const target = tab.getAttribute('data-tab');
            document.querySelectorAll('.note-panel-tab-content').forEach(c => {
                c.style.display = c.id === target ? 'block' : 'none';
            });
        });
    });
}

function toggleDetailsPanel() {
    const panel = document.getElementById('noteDetailsPanel');
    if (panel) panel.classList.toggle('hidden');
}

function switchTab(tabName) {
    const tabs = {
        details: {
            button: document.getElementById('tabDetails'),
            panel: document.getElementById('panelDetails')
        },
        activity: {
            button: document.getElementById('tabActivity'),
            panel: document.getElementById('panelActivity')
        }
    };

    Object.values(tabs).forEach(tab => {
        tab.button?.classList.remove('active');
        if (tab.panel) tab.panel.style.display = 'none';
    });

    tabs[tabName]?.button?.classList.add('active');
    if (tabs[tabName]?.panel) tabs[tabName].panel.style.display = 'block';
}

// ============================================================
// Word Count (editor pages)
// ============================================================
function initWordCount() {
    const textarea = document.getElementById('noteEditorContent');
    const display = document.getElementById('wordCountDisplay');
    if (!textarea || !display) return;

    function update() {
        const source = toastNoteEditor ? toastNoteEditor.getMarkdown() : textarea.value;
        const text = source.trim();
        const words = text ? text.split(/\s+/).length : 0;
        const chars = source.length;
        display.textContent = `${words} word${words !== 1 ? 's' : ''} / ${chars} char${chars !== 1 ? 's' : ''}`;
    }
    update();
    textarea.addEventListener('input', update);
    if (toastNoteEditor) {
        toastNoteEditor.on('change', update);
    }
}

// ============================================================
// Editor Preview
// ============================================================
function initEditorPreview() {
    if (toastNoteEditor) return;
    const textarea = document.getElementById('noteEditorContent');
    const preview = document.getElementById('noteEditorPreview');
    const writePane = document.getElementById('noteWritePane');
    const modeButtons = document.querySelectorAll('[data-editor-mode]');
    if (!textarea || !preview || !writePane || !modeButtons.length) return;

    function updatePreview() {
        preview.innerHTML = renderMarkdownPreview(textarea.value);
    }

    function setMode(mode) {
        modeButtons.forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-editor-mode') === mode);
        });
        writePane.classList.toggle('active', mode === 'write');
        preview.classList.toggle('active', mode === 'preview');
        if (mode === 'preview') updatePreview();
        if (mode === 'write') textarea.focus();
    }

    textarea.addEventListener('input', updatePreview);
    modeButtons.forEach(btn => {
        btn.addEventListener('click', () => setMode(btn.getAttribute('data-editor-mode')));
    });

    updatePreview();
}

function renderMarkdownPreview(markdown) {
    if (!markdown.trim()) return '';

    const lines = markdown.replace(/\r\n/g, '\n').split('\n');
    const html = [];
    let inUl = false;
    let inOl = false;
    let inCode = false;
    let codeLines = [];
    let paragraph = [];

    function closeLists() {
        if (inUl) { html.push('</ul>'); inUl = false; }
        if (inOl) { html.push('</ol>'); inOl = false; }
    }

    function closeParagraph() {
        if (paragraph.length) {
            html.push(`<p>${formatInline(paragraph.join(' '))}</p>`);
            paragraph = [];
        }
    }

    lines.forEach(line => {
        if (line.trim().startsWith('```')) {
            if (inCode) {
                html.push(`<pre><code>${escapeHtml(codeLines.join('\n'))}</code></pre>`);
                codeLines = [];
                inCode = false;
            } else {
                closeParagraph();
                closeLists();
                inCode = true;
            }
            return;
        }

        if (inCode) {
            codeLines.push(line);
            return;
        }

        const trimmed = line.trim();
        if (!trimmed) {
            closeParagraph();
            closeLists();
            return;
        }

        if (/^---+$/.test(trimmed)) {
            closeParagraph();
            closeLists();
            html.push('<hr>');
            return;
        }

        const heading = trimmed.match(/^(#{1,3})\s+(.+)$/);
        if (heading) {
            closeParagraph();
            closeLists();
            const level = heading[1].length;
            html.push(`<h${level}>${formatInline(heading[2])}</h${level}>`);
            return;
        }

        if (trimmed.startsWith('> ')) {
            closeParagraph();
            closeLists();
            html.push(`<blockquote>${formatInline(trimmed.slice(2))}</blockquote>`);
            return;
        }

        const task = trimmed.match(/^- \[([ xX])\]\s+(.+)$/);
        if (task) {
            closeParagraph();
            if (!inUl) { closeLists(); html.push('<ul>'); inUl = true; }
            const checked = task[1].toLowerCase() === 'x' ? ' checked' : '';
            html.push(`<li class="task-list-item"><input type="checkbox"${checked} disabled> ${formatInline(task[2])}</li>`);
            return;
        }

        const bullet = trimmed.match(/^[-*+]\s+(.+)$/);
        if (bullet) {
            closeParagraph();
            if (!inUl) { closeLists(); html.push('<ul>'); inUl = true; }
            html.push(`<li>${formatInline(bullet[1])}</li>`);
            return;
        }

        const ordered = trimmed.match(/^\d+\.\s+(.+)$/);
        if (ordered) {
            closeParagraph();
            if (!inOl) { closeLists(); html.push('<ol>'); inOl = true; }
            html.push(`<li>${formatInline(ordered[1])}</li>`);
            return;
        }

        closeLists();
        paragraph.push(trimmed);
    });

    if (inCode) {
        html.push(`<pre><code>${escapeHtml(codeLines.join('\n'))}</code></pre>`);
    }
    closeParagraph();
    closeLists();
    return html.join('\n');
}

function formatInline(text) {
    return escapeHtml(text)
        .replace(/!\[([^\]]*)\]\(([^)]+)\)/g, '<img alt="$1" src="$2">')
        .replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2">$1</a>')
        .replace(/`([^`]+)`/g, '<code>$1</code>')
        .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
        .replace(/\*([^*]+)\*/g, '<em>$1</em>')
        .replace(/\+\+(.+?)\+\+/g, '<u>$1</u>')
        .replace(/~~(.+?)~~/g, '<del>$1</del>');
}

function escapeHtml(value) {
    return value
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// ============================================================
// Format Bar (toolbar buttons insert markdown)
// ============================================================
function initFormatBar() {
    if (toastNoteEditor) return;
    const textarea = document.getElementById('noteEditorContent');
    if (!textarea) return;
    let savedSelection = { start: textarea.selectionStart, end: textarea.selectionEnd };

    function rememberSelection() {
        savedSelection = { start: textarea.selectionStart, end: textarea.selectionEnd };
    }

    function restoreSelection() {
        textarea.focus();
        textarea.setSelectionRange(savedSelection.start, savedSelection.end);
    }

    ['keyup', 'mouseup', 'select', 'focus', 'input'].forEach(eventName => {
        textarea.addEventListener(eventName, rememberSelection);
    });

    document.querySelectorAll('.fmt-btn[data-fmt]').forEach(btn => {
        // mousedown fires before the textarea loses focus; this keeps selection intact.
        btn.addEventListener('mousedown', e => {
            e.preventDefault();
        });
        btn.addEventListener('click', e => {
            e.preventDefault();
            const fmt = btn.getAttribute('data-fmt');
            if (fmt === 'image') {
                triggerImageUpload(textarea);
                return;
            }
            restoreSelection();
            insertMarkdown(textarea, fmt, btn);
            rememberSelection();
        });
    });

    document.querySelectorAll('[data-fmt-menu]').forEach(select => {
        select.addEventListener('mousedown', rememberSelection);
        select.addEventListener('change', () => {
            if (!select.value) return;
            restoreSelection();
            insertMarkdown(textarea, select.value, select);
            rememberSelection();
            select.value = '';
        });
    });

    // Image upload via hidden file input
    const fileInput = document.getElementById('fmtImageInput');
    if (fileInput) {
        fileInput.addEventListener('change', () => {
            handleImageUpload(fileInput, textarea);
            fileInput.value = '';
        });
    }
}

function insertMarkdown(textarea, fmt, btn) {
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const selected = textarea.value.substring(start, end);
    const placeholder = selected || getPlaceholder(fmt);

    switch (fmt) {
        case 'paragraph':
            replaceSelectedLines(textarea, lines => lines.map(stripLineFormatting));
            break;
        case 'h1':
            replaceSelectedLines(textarea, lines => setHeading(lines, '# '));
            break;
        case 'h2':
            replaceSelectedLines(textarea, lines => setHeading(lines, '## '));
            break;
        case 'h3':
            replaceSelectedLines(textarea, lines => setHeading(lines, '### '));
            break;
        case 'bold':
            wrapSelection(textarea, '**', '**', placeholder);
            break;
        case 'italic':
            wrapSelection(textarea, '*', '*', placeholder);
            break;
        case 'underline':
            wrapSelection(textarea, '++', '++', placeholder);
            break;
        case 'strike':
            wrapSelection(textarea, '~~', '~~', placeholder);
            break;
        case 'code':
            if (selected.includes('\n')) {
                wrapBlock(textarea, '```\n', '\n```', selected || 'code');
            } else {
                wrapSelection(textarea, '`', '`', placeholder);
            }
            break;
        case 'codeblock':
            wrapBlock(textarea, '```\n', '\n```', selected || 'code');
            break;
        case 'blockquote':
            replaceSelectedLines(textarea, lines => togglePrefix(lines, '> '));
            break;
        case 'ul':
            replaceSelectedLines(textarea, lines => togglePrefix(lines, '- '));
            break;
        case 'ol':
            replaceSelectedLines(textarea, toggleOrderedList);
            break;
        case 'task':
            replaceSelectedLines(textarea, lines => togglePrefix(lines, '- [ ] '));
            break;
        case 'taskdone':
            replaceSelectedLines(textarea, lines => togglePrefix(lines, '- [x] '));
            break;
        case 'link':
            insertLink(textarea, selected);
            break;
        case 'hr':
            insertBlock(textarea, '\n---\n');
            break;
        case 'table':
            insertBlock(textarea, '\n| Column | Column |\n|---|---|\n| Value | Value |\n');
            break;
        default:
            return;
    }

    textarea.focus();
    textarea.dispatchEvent(new Event('input'));

    if (btn) {
        const bar = btn.closest('.note-editor-format-bar, .note-show-format-bar');
        if (bar) {
            bar.querySelectorAll('.fmt-btn').forEach(b => b.classList.remove('fmt-active'));
            btn.classList.add('fmt-active');
        }
    }
}

function getPlaceholder(fmt) {
    const placeholders = {
        link: 'link text',
        code: 'code',
        codeblock: 'code',
        table: '',
        hr: '',
    };
    return placeholders[fmt] ?? 'text';
}

function wrapSelection(textarea, before, after, fallback) {
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const selected = textarea.value.substring(start, end);
    const source = selected || fallback;

    if (selected.startsWith(before) && selected.endsWith(after)) {
        const unwrapped = selected.slice(before.length, selected.length - after.length);
        textarea.setRangeText(unwrapped, start, end, 'select');
        return;
    }

    textarea.setRangeText(before + source + after, start, end, 'select');
    if (!selected) {
        textarea.setSelectionRange(start + before.length, start + before.length + source.length);
    }
}

function wrapBlock(textarea, before, after, fallback) {
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const selected = textarea.value.substring(start, end) || fallback;
    textarea.setRangeText(before + selected + after, start, end, 'select');
}

function insertBlock(textarea, text) {
    const start = textarea.selectionStart;
    const needsLead = start > 0 && textarea.value[start - 1] !== '\n';
    const insert = (needsLead ? '\n' : '') + text.replace(/^\n/, '');
    textarea.setRangeText(insert, start, textarea.selectionEnd, 'end');
}

function insertLink(textarea, selected) {
    const url = window.prompt('Paste a URL', 'https://');
    if (!url) return;
    const label = selected || 'link text';
    textarea.setRangeText(`[${label}](${url})`, textarea.selectionStart, textarea.selectionEnd, 'select');
}

function replaceSelectedLines(textarea, transform) {
    const originalStart = textarea.selectionStart;
    const originalEnd = textarea.selectionEnd;
    const value = textarea.value;
    const lineStart = value.lastIndexOf('\n', originalStart - 1) + 1;
    let lineEnd = value.indexOf('\n', originalEnd);
    if (lineEnd === -1) lineEnd = value.length;

    const block = value.substring(lineStart, lineEnd);
    const lines = block.split('\n');
    const next = transform(lines).join('\n');

    textarea.setRangeText(next, lineStart, lineEnd, 'select');
}

function stripLineFormatting(line) {
    return line
        .replace(/^\s{0,3}#{1,6}\s+/, '')
        .replace(/^\s{0,3}>\s?/, '')
        .replace(/^\s*(?:[-*+]\s+|\d+\.\s+|- \[[ xX]\]\s+)/, '');
}

function setHeading(lines, prefix) {
    return lines.map(line => {
        const stripped = stripLineFormatting(line);
        return stripped.trim() ? prefix + stripped : prefix.trim();
    });
}

function togglePrefix(lines, prefix) {
    const allPrefixed = lines.every(line => line.trim() === '' || line.startsWith(prefix));
    return lines.map(line => {
        if (line.trim() === '') return line;
        return allPrefixed ? line.slice(prefix.length) : prefix + stripLineFormatting(line);
    });
}

function toggleOrderedList(lines) {
    const orderedPattern = /^\s*\d+\.\s+/;
    const allOrdered = lines.every(line => line.trim() === '' || orderedPattern.test(line));
    let index = 1;

    return lines.map(line => {
        if (line.trim() === '') return line;
        if (allOrdered) return line.replace(orderedPattern, '');
        return `${index++}. ${stripLineFormatting(line)}`;
    });
}

// ============================================================
// Image Upload
// ============================================================
function triggerImageUpload(textarea) {
    let input = document.getElementById('fmtImageInput');
    if (!input) {
        input = document.createElement('input');
        input.type = 'file';
        input.id = 'fmtImageInput';
        input.accept = 'image/*';
        input.style.display = 'none';
        document.body.appendChild(input);
        input.addEventListener('change', () => {
            handleImageUpload(input, textarea);
            input.value = '';
        });
    }
    input.click();
}

function handleImageUpload(input, textarea) {
    const file = input.files[0];
    if (!file) return;

    const maxMb = 5;
    if (file.size > maxMb * 1024 * 1024) {
        showToast('Image too large (max 5 MB)');
        return;
    }

    const placeholder = `![Uploading ${file.name}...]()`;
    const pos = textarea.selectionStart;
    textarea.setRangeText('\n' + placeholder + '\n', pos, pos, 'end');
    textarea.focus();
    textarea.dispatchEvent(new Event('input'));

    const form = new FormData();
    form.append('image', file);

    fetch(appUrl('/notes/upload-image'), { method: 'POST', body: form })
        .then(r => r.json())
        .then(data => {
            if (data.url) {
                const mdImage = `![${file.name}](${data.url})`;
                textarea.value = textarea.value.replace(placeholder, mdImage);
                textarea.dispatchEvent(new Event('input'));
                showToast('Image uploaded');
            } else {
                textarea.value = textarea.value.replace('\n' + placeholder + '\n', '');
                showToast(data.error || 'Upload failed');
            }
        })
        .catch(() => {
            textarea.value = textarea.value.replace('\n' + placeholder + '\n', '');
            showToast('Upload failed');
        });
}

// ============================================================
// Dashboard Preview Panel
// ============================================================
function initDashPreviewPanel() {
    const panel = document.getElementById('dashPreviewPanel');
    if (!panel) return;
    const cards = Array.from(document.querySelectorAll('.dash-note-card[data-note-id]'));
    let currentIndex = -1;

    function renderCard(card) {
        if (!card || !panel) return;
        const id = card.getAttribute('data-note-id');
        const title = card.querySelector('.dash-note-title')?.textContent || '';
        const snippet = card.querySelector('.dash-note-snippet')?.textContent || '';
        const cat = card.querySelector('.dash-note-cat')?.textContent || '';
        const date = card.querySelector('.dash-note-date')?.textContent || '';

        panel.querySelector('.dash-preview-title').textContent = title;
        panel.querySelector('.dash-preview-body').textContent = snippet;
        panel.querySelector('.dash-preview-cat-badge').textContent = cat || 'Uncategorized';
        panel.querySelector('.dash-preview-date').textContent = date;

        const openLink = panel.querySelector('.dash-preview-open');
        if (openLink) openLink.href = appUrl('/notes/' + id);
        const editLink = panel.querySelector('.dash-preview-edit, #previewEditLink');
        if (editLink) editLink.href = appUrl('/notes/' + id + '/edit');

        panel.classList.add('open');
    }

    cards.forEach((card, idx) => {
        card.addEventListener('click', e => {
            if (e.target.closest('[data-dropdown-toggle]') || e.target.closest('.dash-note-dropdown')) return;
            currentIndex = idx;
            renderCard(card);
        });
    });

    const closeBtn = document.getElementById('dashPreviewClose');
    if (closeBtn) closeBtn.addEventListener('click', () => panel.classList.remove('open'));

    const navBtns = panel.querySelectorAll('.dash-preview-nav-btn');
    if (navBtns.length >= 2) {
        navBtns[0].addEventListener('click', () => {
            if (!cards.length) return;
            currentIndex = currentIndex <= 0 ? cards.length - 1 : currentIndex - 1;
            renderCard(cards[currentIndex]);
        });
        navBtns[1].addEventListener('click', () => {
            if (!cards.length) return;
            currentIndex = currentIndex >= cards.length - 1 ? 0 : currentIndex + 1;
            renderCard(cards[currentIndex]);
        });
    }
}

// ============================================================
// Notes page view toggle (grid / list)
// ============================================================
function initNotesViewToggle() {
    const gridBtn = document.getElementById('notesViewGrid') || document.getElementById('notesGridBtn');
    const listBtn = document.getElementById('notesViewList') || document.getElementById('notesListBtn');
    const grid = document.querySelector('.notes-grid-new');
    if (!grid) return;

    if (gridBtn) gridBtn.addEventListener('click', () => {
        grid.classList.remove('list-view');
        gridBtn.classList.add('active');
        if (listBtn) listBtn.classList.remove('active');
    });
    if (listBtn) listBtn.addEventListener('click', () => {
        grid.classList.add('list-view');
        listBtn.classList.add('active');
        if (gridBtn) gridBtn.classList.remove('active');
    });
}

// ============================================================
// Dashboard notes view toggle (grid / list)
// ============================================================
function initDashViewToggle() {
    const gridBtn = document.getElementById('dashViewGrid') || document.getElementById('gridViewBtn');
    const listBtn = document.getElementById('dashViewList') || document.getElementById('listViewBtn');
    const grid = document.querySelector('.dash-notes-grid');
    if (!grid) return;

    if (gridBtn) gridBtn.addEventListener('click', () => {
        grid.style.gridTemplateColumns = '';
        gridBtn.classList.add('active');
        if (listBtn) listBtn.classList.remove('active');
    });
    if (listBtn) listBtn.addEventListener('click', () => {
        grid.style.gridTemplateColumns = '1fr';
        listBtn.classList.add('active');
        if (gridBtn) gridBtn.classList.remove('active');
    });
}

// ============================================================
// Copy to clipboard
// ============================================================
function copyNoteContent() {
    const body = document.getElementById('noteContent');
    if (!body) return;
    const text = body.textContent.trim();
    if (!text) return;
    navigator.clipboard.writeText(text).then(() => showToast('Copied to clipboard'));
}

// ============================================================
// Toast
// ============================================================
function showToast(message) {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('show'));
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 200);
    }, 2200);
}

function initComingSoonActions() {
    document.querySelectorAll('[data-coming-soon]').forEach(el => {
        el.addEventListener('click', e => {
            e.preventDefault();
            e.stopPropagation();
            showToast(el.getAttribute('data-coming-soon') || 'Coming soon');
        });
    });
}

function initShareButtons() {
    document.querySelectorAll('[data-copy-current-url]').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            const url = window.location.href;
            navigator.clipboard.writeText(url)
                .then(() => showToast('Link copied'))
                .catch(() => showToast('Could not copy link'));
        });
    });
}

function initToastNoteEditor() {
    const textarea = document.getElementById('noteEditorContent');
    if (!textarea || !window.toastui || !window.toastui.Editor) return;

    const mount = document.createElement('div');
    mount.id = 'toastNoteEditor';
    mount.className = 'toast-note-editor';
    textarea.parentNode.insertBefore(mount, textarea);
    textarea.style.display = 'none';

    const formatBar = document.getElementById('editorFormatBar');
    if (formatBar) formatBar.style.display = 'none';
    const modeTabs = document.querySelector('.note-editor-mode-tabs');
    if (modeTabs) modeTabs.style.display = 'none';
    const previewPane = document.getElementById('noteEditorPreview');
    if (previewPane) previewPane.style.display = 'none';

    toastNoteEditor = new window.toastui.Editor({
        el: mount,
        height: '430px',
        previewStyle: 'tab',
        initialEditType: 'wysiwyg',
        usageStatistics: false,
        hideModeSwitch: true,
        initialValue: textarea.value || '',
        toolbarItems: [
            ['heading', 'bold', 'italic', 'strike'],
            ['hr', 'quote'],
            ['ul', 'ol', 'task'],
            ['table', 'image', 'link'],
            ['code', 'codeblock']
        ],
        hooks: {
            addImageBlobHook: async (blob, callback) => {
                const form = new FormData();
                form.append('image', blob);
                try {
                    const res = await fetch(appUrl('/notes/upload-image'), { method: 'POST', body: form });
                    const data = await res.json();
                    if (data.url) {
                        callback(data.url, blob.name || 'image');
                        showToast('Image uploaded');
                        return false;
                    }
                    showToast(data.error || 'Upload failed');
                } catch (e) {
                    showToast('Upload failed');
                }
                return false;
            }
        }
    });

    const form = textarea.closest('form');
    if (form) {
        form.addEventListener('submit', () => {
            textarea.value = toastNoteEditor.getMarkdown();
        });
    }

    toastNoteEditor.on('change', () => {
        textarea.value = toastNoteEditor.getMarkdown();
        textarea.dispatchEvent(new Event('input'));
    });
}
