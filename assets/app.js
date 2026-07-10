document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-nonnegative-decimal]').forEach((input) => {
        input.addEventListener('keydown', (event) => {
            if (['e', 'E', '+', '-'].includes(event.key)) {
                event.preventDefault();
            }
        });
    });
    const sidebar = document.getElementById('sidebar');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const toggle = document.getElementById('sidebarToggle');
    const appLoader = document.createElement('div');

    const addClasses = (element, classes) => {
        if (!element) {
            return;
        }
        element.classList.add(...classes.filter(Boolean));
    };

    const setLoading = (isLoading, message = 'Traitement en cours...') => {
        appLoader.querySelector('[data-loader-message]').textContent = message;
        appLoader.classList.toggle('show', Boolean(isLoading));
    };

    appLoader.className = 'app-loader';
    appLoader.innerHTML = `
        <div class="app-loader-card glass">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span data-loader-message>Traitement en cours...</span>
        </div>
    `;
    document.body.appendChild(appLoader);

    const closeSidebar = () => {
        if (!sidebar) {
            return;
        }
        sidebar.classList.remove('show');
        document.body.classList.remove('sidebar-open');
        if (sidebarBackdrop) {
            sidebarBackdrop.hidden = true;
        }
        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }
    };

    const openSidebar = () => {
        if (!sidebar) {
            return;
        }
        sidebar.classList.add('show');
        document.body.classList.add('sidebar-open');
        if (sidebarBackdrop) {
            sidebarBackdrop.hidden = false;
        }
        if (toggle) {
            toggle.setAttribute('aria-expanded', 'true');
        }
    };

    if (toggle && sidebar) {
        toggle.addEventListener('click', () => {
            if (sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    document.querySelectorAll('.sidebar .nav-link').forEach((link) => {
        link.addEventListener('click', closeSidebar);
    });

    const confirmModal = document.createElement('div');
    confirmModal.className = 'modal fade';
    confirmModal.tabIndex = -1;
    confirmModal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-box">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" data-confirm-message>Confirmer cette action ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-field" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger rounded-field" data-confirm-accept>Confirmer</button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(confirmModal);

    const bootstrapConfirmModal = window.bootstrap ? new window.bootstrap.Modal(confirmModal) : null;
    const confirmMessage = confirmModal.querySelector('[data-confirm-message]');
    const confirmAccept = confirmModal.querySelector('[data-confirm-accept]');
    let pendingConfirmation = null;

    const askConfirmation = (message, callback) => {
        pendingConfirmation = callback;
        confirmMessage.textContent = message || 'Confirmer cette action ?';
        if (bootstrapConfirmModal) {
            bootstrapConfirmModal.show();
        } else if (window.confirm(confirmMessage.textContent)) {
            callback();
        }
    };

    if (confirmAccept) {
        confirmAccept.addEventListener('click', () => {
            const callback = pendingConfirmation;
            pendingConfirmation = null;
            if (bootstrapConfirmModal) {
                bootstrapConfirmModal.hide();
            }
            if (callback) {
                callback();
            }
        });
    }

    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            if (element.dataset.confirmed === '1') {
                delete element.dataset.confirmed;
                return;
            }

            event.preventDefault();
            askConfirmation(element.getAttribute('data-confirm'), () => {
                element.dataset.confirmed = '1';
                if (element.tagName === 'A' && element.href) {
                    window.location.href = element.href;
                    return;
                }
                element.click();
            });
        });
    });

    document.querySelectorAll('form a.btn').forEach((link) => {
        if (!link.hasAttribute('data-confirm') && link.textContent.trim().toLowerCase().startsWith('annuler')) {
            link.setAttribute('data-confirm', 'Annuler la saisie en cours ?');
            link.addEventListener('click', (event) => {
                if (link.dataset.confirmed === '1') {
                    delete link.dataset.confirmed;
                    return;
                }

                event.preventDefault();
                askConfirmation(link.getAttribute('data-confirm'), () => {
                    window.location.href = link.href;
                });
            });
        }
    });

    const enhanceBaseUi = () => {
        document.querySelectorAll('.page-card').forEach((element) => addClasses(element, ['card', 'rounded-box']));
        document.querySelectorAll('.stat-card').forEach((element) => addClasses(element, ['stats', 'rounded-box']));
        document.querySelectorAll('.btn').forEach((element) => addClasses(element, ['rounded-field']));
        document.querySelectorAll('.form-control').forEach((element) => addClasses(element, ['input', 'rounded-field']));
        document.querySelectorAll('.form-select').forEach((element) => addClasses(element, ['select', 'rounded-field']));
        document.querySelectorAll('.alert').forEach((element) => addClasses(element, ['alert', 'rounded-box']));
        document.querySelectorAll('.badge').forEach((element) => addClasses(element, ['badge', 'rounded-selector']));

        document.querySelectorAll('.badge.text-bg-success').forEach((element) => addClasses(element, ['badge-success']));
        document.querySelectorAll('.badge.text-bg-danger').forEach((element) => addClasses(element, ['badge-error']));
        document.querySelectorAll('.badge.text-bg-warning').forEach((element) => addClasses(element, ['badge-warning']));
        document.querySelectorAll('.badge.text-bg-primary').forEach((element) => addClasses(element, ['badge-primary']));
        document.querySelectorAll('.badge.text-bg-secondary').forEach((element) => addClasses(element, ['badge-neutral']));

        document.querySelectorAll('select').forEach((select) => {
            if (select.options.length > 8 && !select.hasAttribute('data-searchable-select')) {
                select.setAttribute('data-searchable-select', '');
                select.setAttribute('data-placeholder', select.getAttribute('data-placeholder') || 'Rechercher');
            }
        });
    };

    const badgeCellStatuses = () => {
        const statuses = {
            actif: 'badge-success',
            active: 'badge-success',
            valide: 'badge-success',
            paye: 'badge-success',
            payé: 'badge-success',
            solvable: 'badge-success',
            inactif: 'badge-neutral',
            invalide: 'badge-error',
            restant: 'badge-warning',
            impaye: 'badge-warning',
            impayé: 'badge-warning',
            insolvable: 'badge-error',
        };

        document.querySelectorAll('td').forEach((cell) => {
            if (cell.children.length > 0) {
                return;
            }

            const value = cell.textContent.trim();
            const key = value.toLowerCase();
            if (!statuses[key]) {
                return;
            }

            cell.innerHTML = `<span class="badge rounded-selector ${statuses[key]}">${value}</span>`;
        });
    };

    const enhanceTables = () => {
        let tableIndex = 0;
        document.querySelectorAll('table').forEach((table) => {
            if (table.closest('.receipt')) {
                return;
            }

            addClasses(table, ['table', 'table-zebra']);
            table.querySelectorAll('tbody tr').forEach((row) => {
                row.setAttribute('data-searchable-row', '');
            });

            if (!table.id) {
                table.id = `dynamic-table-${++tableIndex}`;
            }

            const wrapper = table.closest('.table-responsive');
            if (wrapper) {
                addClasses(wrapper, ['table-shell', 'rounded-box']);
            }

            const hasSearch = document.querySelector(`[data-table-search="${table.id}"]`);
            const rowCount = table.querySelectorAll('tbody tr').length;
            const isPrintableReport = table.closest('.no-print') || table.closest('.receipt');
            if (hasSearch || rowCount < 6 || isPrintableReport) {
                return;
            }

            const toolbar = document.createElement('div');
            toolbar.className = 'table-dynamic-toolbar no-print';
            toolbar.innerHTML = `
                <label class="input input-bordered rounded-field d-flex align-items-center gap-2">
                    <i class="bi bi-search"></i>
                    <input type="search" class="grow border-0 bg-transparent p-0" data-table-search="${table.id}" placeholder="Recherche dynamique">
                </label>
            `;

            (wrapper || table).before(toolbar);
        });
    };

    const enhanceForms = () => {
        let clickedSubmitter = null;

        document.addEventListener('click', (event) => {
            const submitter = event.target.closest('button[type="submit"], input[type="submit"], button:not([type])');
            if (submitter && submitter.form) {
                clickedSubmitter = submitter;
            }
        });

        document.querySelectorAll('form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.submitted === '1') {
                    event.preventDefault();
                    return;
                }

                form.dataset.submitted = '1';
                if ((form.method || 'get').toLowerCase() === 'post') {
                    setLoading(true, 'Enregistrement en cours...');
                    form.querySelectorAll('button, input[type="submit"]').forEach((button) => {
                        button.disabled = true;
                    });

                    if (clickedSubmitter && clickedSubmitter.tagName === 'BUTTON') {
                        clickedSubmitter.dataset.originalText = clickedSubmitter.innerHTML;
                        clickedSubmitter.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Traitement...';
                    }
                }
            });
        });
    };

    enhanceBaseUi();
    enhanceTables();
    badgeCellStatuses();
    enhanceForms();

    const photoInput = document.querySelector('[data-photo-input]');
    const photoPreview = document.querySelector('[data-photo-preview]');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) {
                return;
            }

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                photoInput.value = '';
                window.alert('Formats acceptes: JPG, JPEG, PNG, WEBP.');
                return;
            }

            photoPreview.src = URL.createObjectURL(file);
        });
    }

    if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
        window.jQuery('[data-searchable-select]').each((index, element) => {
            const placeholder = element.getAttribute('data-placeholder') || 'Selectionner';

            window.jQuery(element).select2({
                placeholder,
                allowClear: !element.required,
                width: '100%',
                language: {
                    noResults: () => 'Aucun resultat',
                    searching: () => 'Recherche...',
                },
            });
        });
    }

    const eligibleStudentsSelect = document.querySelector('[data-eligible-students-select]');
    const academicYearInput = document.querySelector('[data-academic-year-input]');
    const emptyEligibleStudents = document.querySelector('[data-empty-eligible-students]');

    if (eligibleStudentsSelect && academicYearInput) {
        academicYearInput.addEventListener('change', async () => {
            const year = academicYearInput.value.trim();
            const params = new URLSearchParams({
                module: 'inscriptions',
                action: 'eligibleStudents',
                anneeAcademique: year,
            });
            const inscriptionId = eligibleStudentsSelect.getAttribute('data-current-inscription-id');
            if (inscriptionId) {
                params.set('id', inscriptionId);
            }

            const response = await fetch(`index.php?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) {
                return;
            }

            const result = await response.json();
            eligibleStudentsSelect.innerHTML = '<option value="">Selectionner</option>';
            result.data.forEach((student) => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = student.label;
                eligibleStudentsSelect.appendChild(option);
            });
            if (emptyEligibleStudents) {
                emptyEligibleStudents.classList.toggle('d-none', result.data.length > 0);
            }

            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
                window.jQuery(eligibleStudentsSelect).val('').trigger('change.select2');
            }
        });
    }

    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const table = document.getElementById(input.getAttribute('data-table-search') || '');
        if (!table) {
            return;
        }

        input.addEventListener('input', () => {
            const query = input.value.trim().toLowerCase();
            table.querySelectorAll('[data-searchable-row]').forEach((row) => {
                row.classList.toggle('d-none', query !== '' && !row.textContent.toLowerCase().includes(query));
            });
        });
    });

    const reinscriptionSource = document.querySelector('[data-reinscription-source]');
    if (reinscriptionSource) {
        const previewStudent = document.querySelector('[data-reinscription-preview-student]');
        const previewPromotion = document.querySelector('[data-reinscription-preview-promotion]');
        const refreshReinscriptionPreview = () => {
            const option = reinscriptionSource.selectedOptions[0];
            if (!option || !option.value) {
                if (previewStudent) {
                    previewStudent.textContent = 'Selectionnez un etudiant.';
                }
                if (previewPromotion) {
                    previewPromotion.textContent = '';
                }
                return;
            }
            if (previewStudent) {
                previewStudent.textContent = option.getAttribute('data-student') || option.textContent;
            }
            if (previewPromotion) {
                previewPromotion.textContent = option.getAttribute('data-promotion') || '';
            }
        };

        refreshReinscriptionPreview();
        reinscriptionSource.addEventListener('change', refreshReinscriptionPreview);
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
            window.jQuery(reinscriptionSource).on('select2:select select2:clear', refreshReinscriptionPreview);
        }
    }

    if (document.querySelector('[data-auto-print]')) {
        window.setTimeout(() => window.print(), 350);
    }

    const scannerPanel = document.querySelector('[data-qr-scanner]');
    if (scannerPanel) {
        const state = scannerPanel.querySelector('[data-scanner-state]');
        const verifyUrl = scannerPanel.getAttribute('data-verify-url') || 'index.php?module=recus&action=verify';
        let redirecting = false;

        const setScannerState = (message, type = 'muted') => {
            if (!state) {
                return;
            }
            const icon = type === 'success'
                ? '<i class="bi bi-check-circle-fill"></i>'
                : (type === 'danger' ? '<i class="bi bi-exclamation-triangle-fill"></i>' : '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>');
            state.className = `scanner-state text-${type}`;
            state.innerHTML = `${icon} ${message}`;
        };

        const extractReceiptCode = (value) => {
            const text = String(value || '').trim();
            if (!text) {
                return '';
            }

            try {
                const scannedUrl = new URL(text, window.location.origin);
                return (scannedUrl.searchParams.get('code') || text).trim();
            } catch (error) {
                return text;
            }
        };

        const buildVerificationUrl = (code) => {
            const separator = verifyUrl.includes('?') ? '&' : '?';
            return `${verifyUrl}${separator}code=${encodeURIComponent(code)}`;
        };

        const redirectToReceipt = (decodedText) => {
            if (redirecting) {
                return;
            }

            const code = extractReceiptCode(decodedText);
            if (!code) {
                setScannerState('QR Code illisible. Reessayez avec un meilleur cadrage.', 'danger');
                return;
            }

            redirecting = true;
            setScannerState('QR Code detecte. Ouverture de la verification...', 'success');
            window.location.href = buildVerificationUrl(code);
        };

        if (!window.Html5Qrcode) {
            setScannerState('Scanner indisponible. Verifiez votre connexion puis rechargez la page.', 'danger');
        } else {
            const scanner = new Html5Qrcode('receipt-qr-reader');
            const config = {
                fps: 10,
                qrbox: (viewfinderWidth, viewfinderHeight) => {
                    const minDimension = Math.min(viewfinderWidth, viewfinderHeight);
                    const preferredSize = Math.floor(minDimension * 0.72);
                    const size = Math.max(120, Math.min(preferredSize, minDimension - 16));
                    return { width: size, height: size };
                },
                aspectRatio: 1,
            };

            Html5Qrcode.getCameras()
                .then((cameras) => {
                    if (!cameras.length) {
                        throw new Error('No camera');
                    }

                    const backCamera = cameras.find((camera) => /back|rear|environment|arriere/i.test(camera.label));
                    const cameraId = backCamera ? backCamera.id : cameras[0].id;
                    return scanner.start(
                        cameraId,
                        config,
                        (decodedText) => {
                            scanner.stop().catch(() => {});
                            redirectToReceipt(decodedText);
                        },
                        () => {}
                    );
                })
                .then(() => {
                    if (!redirecting) {
                        setScannerState('Camera active. Placez le QR Code dans le cadre.', 'muted');
                    }
                })
                .catch((error) => {
                    const message = error && error.message === 'No camera'
                        ? 'Aucune camera detectee sur cet appareil.'
                        : 'Impossible d\'ouvrir la camera. Autorisez l\'acces camera ou utilisez la camera du telephone.';
                    setScannerState(message, 'danger');
                });
        }
    }

    const paymentInscriptionSelect = document.querySelector('[data-payment-inscription-select]');
    const paymentFraisSelect = document.querySelector('[data-payment-frais-select]');
    const emptyPaymentFrais = document.querySelector('[data-empty-payment-frais]');
    const paymentCurrencySelect = document.querySelector('[data-payment-currency]');
    const paymentRateGroup = document.querySelector('[data-payment-rate-group]');
    const paymentRateInput = document.querySelector('[data-payment-rate]');
    const paymentAmountInput = document.querySelector('[data-payment-amount]');
    const paymentWarning = document.querySelector('[data-payment-warning]');
    const paymentSubmit = document.querySelector('[data-payment-submit]');
    let paymentDetails = null;
    let paymentDetailsRequestId = 0;

    if (paymentInscriptionSelect && paymentFraisSelect) {
        const formatAmount = (value, devise) => {
            const amount = Number.isFinite(value) ? value : 0;
            return `${amount.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ${devise}`;
        };

        const numericValue = (input) => {
            if (!input) {
                return 0;
            }
            return parseFloat(String(input.value || '').replace(',', '.')) || 0;
        };

        const summaryElement = (name) => document.querySelector(`[data-payment-summary="${name}"]`);

        const setSummary = (name, value) => {
            const element = summaryElement(name);
            if (element) {
                element.value = value;
            }
        };

        const setWarning = (message) => {
            if (!paymentWarning) {
                return;
            }
            paymentWarning.textContent = message || '';
            addClasses(paymentWarning, ['alert', 'alert-warning', 'rounded-box']);
            paymentWarning.classList.toggle('d-none', !message);
        };

        const resetPaymentSummary = () => {
            setSummary('total', formatAmount(0, 'USD'));
            setSummary('paidTotal', formatAmount(0, 'USD'));
            setSummary('paidUsd', formatAmount(0, 'USD'));
            setSummary('paidCdf', formatAmount(0, 'CDF/FC'));
            setSummary('remainingTotal', formatAmount(0, 'USD'));
            setSummary('remainingUsd', formatAmount(0, 'USD'));
            setSummary('remainingCdf', formatAmount(0, 'CDF/FC'));
            setSummary('equivalentUsd', formatAmount(0, 'USD'));
            setWarning('');
            if (paymentSubmit) {
                paymentSubmit.disabled = false;
            }
        };

        const selectedCurrency = () => paymentCurrencySelect ? paymentCurrencySelect.value : 'USD';

        const refreshRateField = () => {
            if (!paymentRateInput || !paymentRateGroup) {
                return;
            }
            const isUsd = selectedCurrency() === 'USD';
            paymentRateGroup.classList.toggle('d-none', isUsd);
            paymentRateInput.readOnly = isUsd;
            if (isUsd) {
                paymentRateInput.value = '1';
            }
        };

        const refreshPaymentSummary = () => {
            refreshRateField();
            if (!paymentDetails) {
                resetPaymentSummary();
                return;
            }

            const rate = selectedCurrency() === 'USD' ? 1 : numericValue(paymentRateInput);
            const amount = numericValue(paymentAmountInput);
            const totalUsd = parseFloat(paymentDetails.totalUsd) || 0;
            const paidUsdEquivalent = parseFloat(paymentDetails.paidUsdEquivalent) || 0;
            const paidUsd = parseFloat(paymentDetails.paidUsd) || 0;
            const paidCdf = parseFloat(paymentDetails.paidCdf) || 0;
            const remainingUsd = Math.max(0, parseFloat(paymentDetails.remainingUsd) || 0);
            const equivalentUsd = selectedCurrency() === 'USD' ? amount : (rate > 0 ? amount / rate : 0);
            const canConvertToCdf = rate > 0;
            let warning = '';

            setSummary('total', formatAmount(totalUsd, 'USD'));
            setSummary('paidTotal', formatAmount(paidUsdEquivalent, 'USD'));
            setSummary('paidUsd', formatAmount(paidUsd, 'USD'));
            setSummary('paidCdf', formatAmount(paidCdf, 'CDF/FC'));
            setSummary('remainingTotal', formatAmount(remainingUsd, 'USD'));
            setSummary('remainingUsd', formatAmount(remainingUsd, 'USD'));
            setSummary('remainingCdf', canConvertToCdf ? formatAmount(remainingUsd * rate, 'CDF/FC') : formatAmount(0, 'CDF/FC'));
            setSummary('equivalentUsd', formatAmount(equivalentUsd, 'USD'));

            if (paymentDetails.isSettled || remainingUsd <= 0.0001) {
                warning = 'Ce frais est deja solde.';
            } else if (selectedCurrency() === 'CDF' && rate <= 0) {
                warning = 'Veuillez saisir un taux de change superieur a zero.';
            } else if (equivalentUsd > remainingUsd + 0.0001) {
                warning = 'Le montant converti depasse le montant restant a payer.';
            }

            setWarning(warning);
            if (paymentSubmit) {
                paymentSubmit.disabled = Boolean(warning);
            }
        };

        const loadPaymentDetails = async () => {
            const idInscription = paymentInscriptionSelect.value;
            const idFrais = paymentFraisSelect.value;
            paymentDetails = null;
            resetPaymentSummary();

            if (!idInscription || !idFrais) {
                return;
            }

            const requestId = ++paymentDetailsRequestId;
            const params = new URLSearchParams({
                module: 'paiements',
                action: 'details',
                idInscription,
                idFrais,
            });

            try {
                const response = await fetch(`index.php?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                const result = await response.json();
                if (requestId !== paymentDetailsRequestId) {
                    return;
                }
                if (!response.ok || !result.success) {
                    setWarning(result.message || 'Impossible de charger les informations du frais.');
                    if (paymentSubmit) {
                        paymentSubmit.disabled = true;
                    }
                    return;
                }
                paymentDetails = result.data;
                refreshPaymentSummary();
            } catch (error) {
                if (requestId === paymentDetailsRequestId) {
                    setWarning('Impossible de charger les informations du frais.');
                    if (paymentSubmit) {
                        paymentSubmit.disabled = true;
                    }
                }
            }
        };

        const refreshPaymentFrais = () => {
            const inscriptionOption = paymentInscriptionSelect.selectedOptions[0];
            const promotionId = inscriptionOption ? inscriptionOption.getAttribute('data-promotion-id') : '';
            const anneeAcademique = inscriptionOption ? inscriptionOption.getAttribute('data-annee-academique') : '';
            const selectedOption = paymentFraisSelect.selectedOptions[0];
            let firstAvailableValue = '';
            let availableCount = 0;

            Array.from(paymentFraisSelect.options).forEach((option) => {
                if (!option.value) {
                    option.hidden = false;
                    option.disabled = false;
                    return;
                }

                const isAvailable = Boolean(promotionId && anneeAcademique)
                    && option.getAttribute('data-promotion-id') === promotionId
                    && option.getAttribute('data-annee-academique') === anneeAcademique;

                option.hidden = !isAvailable;
                option.disabled = !isAvailable;

                if (isAvailable) {
                    availableCount += 1;
                    firstAvailableValue = firstAvailableValue || option.value;
                }
            });

            const selectedOptionIsAvailable = Boolean(selectedOption && selectedOption.value && !selectedOption.disabled);
            paymentFraisSelect.value = selectedOptionIsAvailable ? selectedOption.value : (firstAvailableValue || '');
            paymentFraisSelect.disabled = availableCount === 0;

            if (emptyPaymentFrais) {
                emptyPaymentFrais.classList.toggle('d-none', !promotionId || availableCount > 0);
            }

            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
                window.jQuery(paymentFraisSelect).trigger('change.select2');
            }

            loadPaymentDetails();
        };

        refreshPaymentFrais();
        refreshPaymentSummary();
        paymentInscriptionSelect.addEventListener('change', refreshPaymentFrais);
        paymentFraisSelect.addEventListener('change', loadPaymentDetails);
        if (paymentCurrencySelect) {
            paymentCurrencySelect.addEventListener('change', refreshPaymentSummary);
        }
        if (paymentRateInput) {
            paymentRateInput.addEventListener('input', refreshPaymentSummary);
        }
        if (paymentAmountInput) {
            paymentAmountInput.addEventListener('input', refreshPaymentSummary);
        }
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
            window.jQuery(paymentInscriptionSelect).on('select2:select select2:clear', refreshPaymentFrais);
            window.jQuery(paymentFraisSelect).on('select2:select select2:clear', loadPaymentDetails);
        }
    }
});
