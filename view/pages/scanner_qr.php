<div class="scanner-page">
    <div class="scanner-header">
        <div>
            <h1 class="h4 mb-1">Scanner un recu</h1>
            <p class="text-muted mb-0">Dirigez la camera vers le QR Code du recu. Le resultat s'ouvre automatiquement.</p>
        </div>
        <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'recus'])) ?>">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <div
        class="scanner-panel"
        data-qr-scanner
        data-verify-url="<?= e(url('index.php', ['module' => 'recus', 'action' => 'verify'])) ?>"
    >
        <div id="receipt-qr-reader" class="scanner-reader"></div>
        <div class="scanner-state" data-scanner-state>
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            Preparation de la camera...
        </div>
        <div class="scanner-help">
            <i class="bi bi-phone"></i>
            Sur Android ou iPhone, le QR imprime peut aussi etre ouvert directement avec l'application Camera du telephone.
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
