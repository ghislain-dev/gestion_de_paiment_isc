<?php
declare(strict_types=1);

final class AccueilControleur extends BaseControleur
{
    public function indexAction(): void
    {
        $this->render('accueil', [], 'Accueil');
    }
}
