<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoNotes - Welcome</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset_url('/assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset_url('/assets/fonts/phosphor-bold.css') ?>">
</head>
<body class="welcome-page">
    <div class="welcome-shell">
        <div class="welcome-orb welcome-orb-a"></div>
        <div class="welcome-orb welcome-orb-b"></div>
        <section class="welcome-wizard" id="welcomeWizard">
            <article class="welcome-step is-active" data-step="1">
                <div class="welcome-brand-row">
                    <img src="<?= asset_url('/assets/images/LOGO2.png') ?>" alt="BoNotes Logo" class="welcome-logo">
                    <div class="welcome-brand-copy">
                        <p class="welcome-kicker">Welcome to</p>
                        <h1 class="welcome-title">BoNotes</h1>
                        <p class="welcome-subtitle">Your desktop-ready knowledge workspace</p>
                    </div>
                </div>
                <p class="welcome-description">
                    Capture ideas quickly, organize deeply, and stay focused with a clean,
                    professional notes experience built for your next desktop chapter.
                </p>
            </article>

            <article class="welcome-step" data-step="2">
                <p class="chapter-index">Chapter 01</p>
                <h2>Capture and Create</h2>
                <p>Write rich notes, save ideas fast, and keep momentum while thinking.</p>
            </article>

            <article class="welcome-step" data-step="3">
                <p class="chapter-index">Chapter 02</p>
                <h2>Organize with Structure</h2>
                <p>Use categories and labels to build a system that stays easy to navigate.</p>
            </article>

            <article class="welcome-step" data-step="4">
                <p class="chapter-index">Chapter 03</p>
                <h2>Track What Matters</h2>
                <p>Review updates, revisit important notes, and keep your best work close.</p>
            </article>

            <article class="welcome-step welcome-final-card" data-step="5">
                <h3>Ready to begin your workspace?</h3>
                <p>Open your dashboard and start building your first notebook flow.</p>
                <div class="welcome-features">
                    <div class="feature-chip"><i class="ph-bold ph-note"></i> Notes</div>
                    <div class="feature-chip"><i class="ph-bold ph-folder"></i> Categories</div>
                    <div class="feature-chip"><i class="ph-bold ph-tag"></i> Labels</div>
                </div>
                <a href="<?= url('/dashboard') ?>" class="btn btn-primary btn-lg welcome-btn">Get Started</a>
            </article>

            <div class="welcome-wizard-controls">
                <button type="button" class="btn btn-secondary welcome-nav-btn" id="welcomeBackBtn">Back</button>
                <div class="welcome-progress" id="welcomeProgress">1 / 5</div>
                <button type="button" class="btn btn-primary welcome-nav-btn" id="welcomeNextBtn">Next</button>
            </div>
        </section>
    </div>

    <script>
        (function () {
            var wizard = document.getElementById('welcomeWizard');
            if (!wizard) return;

            var steps = Array.prototype.slice.call(wizard.querySelectorAll('.welcome-step'));
            var backBtn = document.getElementById('welcomeBackBtn');
            var nextBtn = document.getElementById('welcomeNextBtn');
            var progress = document.getElementById('welcomeProgress');
            var current = 0;

            function render() {
                steps.forEach(function (step, idx) {
                    step.classList.toggle('is-active', idx === current);
                });

                var humanIndex = current + 1;
                progress.textContent = humanIndex + ' / ' + steps.length;

                backBtn.disabled = current === 0;
                nextBtn.style.display = current === steps.length - 1 ? 'none' : 'inline-flex';
            }

            backBtn.addEventListener('click', function () {
                if (current > 0) {
                    current -= 1;
                    render();
                }
            });

            nextBtn.addEventListener('click', function () {
                if (current < steps.length - 1) {
                    current += 1;
                    render();
                }
            });

            render();
        })();
    </script>
</body>
</html>
