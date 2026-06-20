<?php
declare(strict_types=1);

final class DashboardControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_login();
        $stats = (new Init())->dashboardStats();
        $this->render('dashboard', compact('stats'), 'Dashboard');
    }
}
