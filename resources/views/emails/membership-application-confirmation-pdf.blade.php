<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 38px 42px;
        }

        body {
            color: #23352f;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.55;
        }

        .header {
            border-bottom: 3px solid #17684f;
            padding-bottom: 14px;
        }

        .brand {
            color: #17684f;
            font-size: 17px;
            font-weight: bold;
        }

        .subtitle {
            color: #63766e;
        }

        .reference {
            background: #f0f6f2;
            border: 1px solid #dce8df;
            margin-top: 20px;
            padding: 12px 15px;
        }

        .reference-label {
            color: #63766e;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .reference-number {
            color: #17684f;
            font-size: 17px;
            font-weight: bold;
        }

        h1 {
            color: #173c34;
            font-size: 20px;
            margin: 22px 0 10px;
        }

        h2 {
            color: #17684f;
            font-size: 13px;
            margin: 22px 0 8px;
        }

        .notice {
            background: #fff8e6;
            border-left: 3px solid #d3a52e;
            margin: 16px 0;
            padding: 10px 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .summary th,
        .summary td {
            border-bottom: 1px solid #e4ebe6;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }

        .summary th {
            color: #63766e;
            font-weight: normal;
            width: 34%;
        }

        .qr-section {
            margin-top: 24px;
        }

        .qr-cell {
            text-align: center;
            vertical-align: middle;
            width: 180px;
        }

        .qr-code {
            height: 140px;
            width: 140px;
        }

        .qr-description {
            color: #63766e;
            font-size: 9px;
        }

        .footer {
            border-top: 1px solid #dce8df;
            color: #63766e;
            font-size: 9px;
            margin-top: 26px;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">{{ __('CREDS/ASBL') }}</div>
        <div class="subtitle">{{ __('Centre de Recherche en Environnement et Développement Social') }}</div>
    </div>

    <div class="reference">
        <div class="reference-label">{{ __('NUMÉRO DE SUIVI DU DOSSIER') }}</div>
        <div class="reference-number">{{ $trackingNumber }}</div>
    </div>

    <h1>{{ __('Confirmation de réception de votre demande') }}</h1>
    <p>{{ __('Bonjour :name,', ['name' => $application->first_name]) }}</p>
    <p>
        {{ __('Le CREDS confirme la réception de votre demande d’affiliation. Ce document récapitule quelques éléments de votre candidature ; il ne vaut pas acceptation de celle-ci.') }}
    </p>

    <div class="notice">
        {{ __('Conservez ce reçu et votre numéro de suivi pour toute correspondance concernant votre dossier.') }}
    </div>

    <h2>{{ __('Récapitulatif de la candidature') }}</h2>
    <table class="summary">
        <tbody>
            <tr>
                <th scope="row">{{ __('Nom du candidat') }}</th>
                <td>{{ $application->full_name }}</td>
            </tr>
            @if ($application->candidate_type === 'organization' && $application->organization_name)
                <tr>
                    <th scope="row">{{ __('Organisation') }}</th>
                    <td>{{ $application->organization_name }}</td>
                </tr>
            @endif
            <tr>
                <th scope="row">{{ __('Type de candidat') }}</th>
                <td>{{ $candidateTypeLabel }}</td>
            </tr>
            <tr>
                <th scope="row">{{ __('Catégorie d’affiliation') }}</th>
                <td>{{ $membershipCategoryLabel }}</td>
            </tr>
            <tr>
                <th scope="row">{{ __('Profession') }}</th>
                <td>{{ $application->profession }}</td>
            </tr>
            <tr>
                <th scope="row">{{ __('Adresse e-mail') }}</th>
                <td>{{ $application->email }}</td>
            </tr>
            <tr>
                <th scope="row">{{ __('Date de réception') }}</th>
                <td>{{ $createdAt ?? '—' }}</td>
            </tr>
        </tbody>
    </table>

    @if ($expertiseAreaLabels !== [])
        <h2>{{ __('Domaines d’intérêt déclarés') }}</h2>
        <p>{{ implode(', ', $expertiseAreaLabels) }}</p>
    @endif

    <table class="qr-section">
        <tbody>
            <tr>
                <td class="qr-cell">
                    <img class="qr-code" src="{{ $qrCodeDataUri }}" alt="{{ __('QR code du numéro de suivi') }}">
                    <div class="qr-description">{{ __('Ce QR code contient uniquement le numéro de suivi.') }}</div>
                </td>
                <td>
                    <strong>{{ __('Suivi de votre demande') }}</strong>
                    <p>
                        Indiquez la référence {{ $trackingNumber }} lorsque vous contactez
                        l’administration du CREDS au sujet de votre candidature.
                    </p>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        CREDS/ASBL — Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }}.
    </div>
</body>
</html>
