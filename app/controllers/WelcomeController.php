<?php

/**
 * WelcomeController
 * 
 * Simple landing page with "Get Started" button.
 * No login, no registration — just a welcome screen.
 */
class WelcomeController
{
    /**
     * Show the welcome/landing page.
     */
    public function index(): void
    {
        render('welcome/index', [
            'title' => APP_NAME . ' - Welcome'
        ]);
    }
}
