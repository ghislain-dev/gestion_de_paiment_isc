<?php
declare(strict_types=1);

final class RecusControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $search = trim($_GET['q'] ?? '');
        $pagination = (new Recu())->paginate($search, page_param());
        $this->render('recu', compact('pagination', 'search'), 'Recus');
    }

    public function printAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $recu = (new Recu())->detail((int) ($_GET['id'] ?? 0));
        $this->render('impression_recu', compact('recu'), 'Impression recu');
    }

    public function verifyAction(): void
    {
        $code = $this->verificationCode($_GET['code'] ?? $_POST['code'] ?? '');
        $recu = $code ? (new Recu())->verify($code) : null;
        $this->render('verification_recu', compact('recu', 'code'), 'Verification recu');
    }

    public function scannerAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $this->render('scanner_qr', [], 'Scanner QR Code');
    }

    private function verificationCode(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }

        $parts = parse_url($value);
        if (is_array($parts) && isset($parts['query'])) {
            parse_str($parts['query'], $query);
            if (!empty($query['code'])) {
                return trim((string) $query['code']);
            }
        }

        return $value;
    }
}
