<?php

/**
 * DemoController
 * 
 * Shows the relationship demo page explaining 
 * CASCADE, SET NULL, and RESTRICT with examples.
 */
class DemoController
{
    /**
     * Show the relationship demo explanation page.
     */
    public function index(): void
    {
        layout('demo/relationships', [], 'Relationship Demo');
    }
}
