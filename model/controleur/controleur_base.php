<?php
declare(strict_types=1);

abstract class BaseControleur
{
    protected string $module;

    public function __construct(string $module = '')
    {
        $this->module = $module;
    }

    protected function render(string $view, array $data = [], string $title = 'Gestion des paiements'): void
    {
        if (is_logged_in()) {
            no_cache_headers();
        }

        extract($data);
        include __DIR__ . '/../../view/layout/header.php';
        include __DIR__ . '/../../view/layout/sidebar.php';
        if (is_logged_in()) {
            echo '<main class="content">';
            $this->flashBlock();
        }
        include __DIR__ . '/../../view/pages/' . $view . '.php';
        if (is_logged_in()) {
            echo '</main>';
        }
        include __DIR__ . '/../../view/layout/footer.php';
    }

    protected function flashBlock(): void
    {
        foreach (['success' => 'success', 'error' => 'danger'] as $type => $class) {
            $message = flash($type);
            if ($message) {
                echo '<div class="alert alert-' . $class . ' alert-dismissible fade show" role="alert">';
                echo e($message);
                echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            }
        }
    }

    protected function backToIndex(): never
    {
        redirect('index.php', ['module' => $this->module]);
    }
}
