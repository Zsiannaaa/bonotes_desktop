<?php

/**
 * DashboardController
 * 
 * Shows summary cards: total notes, categories, labels,
 * and recently updated notes.
 */
class DashboardController
{
    private NoteModel $noteModel;
    private CategoryModel $categoryModel;
    private LabelModel $labelModel;
    private ActivityLogModel $activityLogModel;

    public function __construct(
        NoteModel $noteModel,
        CategoryModel $categoryModel,
        LabelModel $labelModel,
        ActivityLogModel $activityLogModel
    ) {
        $this->noteModel = $noteModel;
        $this->categoryModel = $categoryModel;
        $this->labelModel = $labelModel;
        $this->activityLogModel = $activityLogModel;
    }

    /**
     * Show the dashboard.
     */
    public function index(): void
    {
        $totalNotes      = $this->noteModel->count();
        $totalCategories = $this->categoryModel->count();
        $totalLabels     = $this->labelModel->count();
        $recentNotes     = $this->noteModel->getRecent(6);
        $recentActivity  = $this->activityLogModel->getRecent(5);
        $pinnedNotes     = $this->noteModel->countPinned();

        layout('dashboard/index', [
            'totalNotes'      => $totalNotes,
            'totalCategories' => $totalCategories,
            'totalLabels'     => $totalLabels,
            'recentNotes'     => $recentNotes,
            'recentActivity'  => $recentActivity,
            'pinnedNotes'     => $pinnedNotes,
        ], 'Dashboard');
    }
}
