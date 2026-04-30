<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FACTURE - {{ $facture->Nfacture }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', Arial, sans-serif; font-size: 12px; color: #111; background: #f3f4f6; line-height: 1.5; }

        .print-btn-wrap { display: flex; justify-content: flex-end; padding: 12px 20px; background: #fff; border-bottom: 1px solid #ccc; }
        .print-btn-wrap button { padding: 7px 18px; background: #fff; color: #111; border: 1px solid #111; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit; }
        .print-btn-wrap button:hover { background: #f0f0f0; }

        .page { --pt: 14mm; --pr: 16mm; --pb: 20mm; --pl: 16mm; width: 210mm; min-height: 297mm; margin: 24px auto; background: #fff; padding: var(--pt) var(--pr) var(--pb) var(--pl); position: relative; display: flex; flex-direction: column; }
        .doc-image-header { margin: calc(-1 * var(--pt)) calc(-1 * var(--pr)) 12px calc(-1 * var(--pl)); }
        .doc-image-footer { margin-top: auto; margin-left: calc(-1 * var(--pl)); margin-right: calc(-1 * var(--pr)); margin-bottom: calc(-1 * var(--pb)); }
        .doc-image-header img, .doc-image-footer img { width: 100%; display: block; object-fit: fill; }

        .doc-header { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 12px; border-bottom: 2px solid #111; margin-bottom: 20px; }
        .header-fr { flex: 1; font-size: 10px; line-height: 1.7; }
        .header-fr .cabinet-name { font-size: 12.5px; font-weight: 700; color: #111; }
        .header-fr .doctor-name { font-size: 11px; font-weight: 600; }
        .header-fr .specialty { color: #555; font-size: 9.5px; }
        .header-logo { flex: 0 0 auto; padding: 0 14px; text-align: center; }
        .header-logo img { max-height: 75px; max-width: 130px; object-fit: contain; }
        .header-ar { flex: 1; font-size: 10px; line-height: 1.7; text-align: right; direction: rtl; }
        .header-ar .cabinet-name { font-size: 12.5px; font-weight: 700; color: #111; }
        .header-ar .doctor-name { font-size: 11px; font-weight: 600; }
        .header-ar .specialty { color: #555; font-size: 9.5px; }

        .doc-title-wrap { text-align: center; margin-bottom: 18px; }
        .doc-title { display: inline-block; font-size: 18px; font-weight: 700; letter-spacing: 3px; color: #111; border-bottom: 2px solid #111; padding-bottom: 3px; }

        .patient-card { display: flex; justify-content: space-between; gap: 16px; background: #fff; border: 1px solid #aaa; border-radius: 4px; padding: 12px 16px; margin-bottom: 20px; }
        .patient-col { flex: 1; }
        .patient-row { display: flex; gap: 6px; margin-bottom: 4px; font-size: 11px; }
        .patient-label { font-weight: 600; color: #333; min-width: 80px; }
        .patient-value { color: #111; font-weight: 500; }
        .doc-meta { text-align: right; font-size: 11px; }
        .doc-meta .meta-ref { font-size: 14px; font-weight: 700; color: #111; }
        .doc-meta .meta-date { color: #555; margin-top: 4px; }

        .section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #111; background: #fff; border-left: 3px solid #111; padding: 5px 10px; margin: 14px 0 6px 0; }

        .details-table { width: 100%; border-collapse: collapse; font-size: 11.5px; margin-bottom: 4px; }
        .details-table thead th { background: #fff; color: #111; padding: 7px 10px; font-weight: 700; font-size: 10.5px; letter-spacing: 0.4px; text-transform: uppercase; border-top: 2px solid #111; border-bottom: 2px solid #111; }
        .details-table thead th:first-child { text-align: left; }
        .details-table thead th:not(:first-child) { text-align: right; }
        .details-table tbody tr:nth-child(even) { background: #f5f5f5; }
        .details-table tbody td { padding: 7px 10px; border-bottom: 1px solid #ccc; }
        .details-table tbody td:first-child { text-align: left; font-weight: 500; }
        .details-table tbody td:not(:first-child) { text-align: right; }

        .totaux-wrap { display: flex; justify-content: flex-end; margin-top: 16px; }
        .totaux-table { width: 260px; border-collapse: collapse; font-size: 11.5px; }
        .totaux-table tr td { padding: 6px 10px; border-bottom: 1px solid #ccc; }
        .totaux-table tr td:first-child { color: #333; }
        .totaux-table tr td:last-child { text-align: right; font-weight: 600; }
        .totaux-table .row-total td { background: #fff; color: #111 !important; font-size: 13px; font-weight: 700; border-top: 2px solid #111; border-bottom: 2px solid #111; }
        .totaux-table .row-reste td { background: #fff; color: #111 !important; font-weight: 700; border-bottom: 2px solid #111; }
        .totaux-table .row-regle td { background: #fff; color: #111 !important; }

        .montant-lettres { margin-top: 16px; padding: 10px 14px; background: #fff; border: 1px dashed #aaa; border-radius: 4px; font-size: 11px; color: #111; }
        .montant-lettres strong { color: #111; }

        .signature-block { display: flex; justify-content: flex-end; margin-top: 32px; }
        .signature-inner { text-align: center; min-width: 160px; }
        .signature-label { font-size: 11px; font-weight: 600; color: #333; margin-bottom: 32px; }
        .signature-line { border-top: 1px solid #111; padding-top: 4px; font-size: 11px; font-style: italic; }

        .doc-footer { margin-top: auto; padding-top: 14px; border-top: 1px solid #ccc; text-align: center; font-size: 9.5px; color: #555; }

        @media print {
            html, body { margin: 0; padding: 0; background: #fff; }
            .print-btn-wrap { display: none !important; }
            .page {
                --pt: 14mm; --pr: 16mm; --pb: 20mm; --pl: 16mm;
                margin: 0 auto;
                box-shadow: none;
                width: 210mm;
                height: 297mm;
                min-height: unset;
            }
            @page { size: A4 portrait; margin: 0; }
            .details-table tbody tr { page-break-inside: avoid; }
            .totaux-wrap, .montant-lettres, .signature-block { page-break-inside: avoid; }
        }
        @media screen { .page { box-shadow: 0 4px 24px rgba(0,0,0,0.08); } }
    </style>
</head>
<body>

<div class="print-btn-wrap">
    <button onclick="window.print()">⎙ Imprimer</button>
</div>

<div class="page">
    @php
        use App\Models\Infocabinet;
        $cab = Infocabinet::first();
        $logoBase64 = null;
        if ($cab && $cab->logo && file_exists(public_path($cab->logo))) {
            try {
                $ext = strtolower(pathinfo($cab->logo, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg','jpeg']) ? 'image/jpeg' : ($ext === 'svg' ? 'image/svg+xml' : 'image/png');
                $logoBase64 = 'data:'.$mime.';base64,'.base64_encode(file_get_contents(public_path($cab->logo)));
            } catch (\Exception $e) {}
        }
        $enteteImageBase64 = null;
        if ($cab && !empty($cab->entete_image) && file_exists(public_path($cab->entete_image))) {
            try {
                $ext = strtolower(pathinfo($cab->entete_image, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg','jpeg']) ? 'image/jpeg' : 'image/png';
                $enteteImageBase64 = 'data:'.$mime.';base64,'.base64_encode(file_get_contents(public_path($cab->entete_image)));
            } catch (\Exception $e) {}
        }
        $piedImageBase64 = null;
        if ($cab && !empty($cab->pied_image) && file_exists(public_path($cab->pied_image))) {
            try {
                $ext = strtolower(pathinfo($cab->pied_image, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg','jpeg']) ? 'image/jpeg' : 'image/png';
                $piedImageBase64 = 'data:'.$mime.';base64,'.base64_encode(file_get_contents(public_path($cab->pied_image)));
            } catch (\Exception $e) {}
        }
    @endphp

    @if($enteteImageBase64)
    <div class="doc-image-header">
        <img src="{{ $enteteImageBase64 }}" alt="En-tête">
    </div>
    @else
    <div class="doc-header">
        <div class="header-fr">
            @if($cab && $cab->NomCabFr)<div class="cabinet-name">{{ $cab->NomCabFr }}</div>@endif
            @if($cab && $cab->DrFr)<div class="doctor-name">{{ $cab->DrFr }}</div>@endif
            @if($cab && $cab->Specialite1Fr)<div class="specialty">{{ $cab->Specialite1Fr }}</div>@endif
            @if($cab && $cab->AdresseFr1)<div>{{ $cab->AdresseFr1 }}</div>@endif
            @if($cab && $cab->AdresseFr2)<div>{{ $cab->AdresseFr2 }}</div>@endif
            @if($cab && $cab->ContactFR)<div>{{ $cab->ContactFR }}</div>@endif
        </div>
        <div class="header-logo">
            @if($logoBase64)<img src="{{ $logoBase64 }}" alt="Logo">@endif
        </div>
        <div class="header-ar">
            @if($cab && $cab->NomCabAr)<div class="cabinet-name">{{ $cab->NomCabAr }}</div>@endif
            @if($cab && $cab->DrAr)<div class="doctor-name">{{ $cab->DrAr }}</div>@endif
            @if($cab && $cab->Specialite1Ar)<div class="specialty">{{ $cab->Specialite1Ar }}</div>@endif
            @if($cab && $cab->AdresseL1AR)<div>{{ $cab->AdresseL1AR }}</div>@endif
            @if($cab && $cab->AdresseL2AR)<div>{{ $cab->AdresseL2AR }}</div>@endif
            @if($cab && $cab->ContactAR)<div>{{ $cab->ContactAR }}</div>@endif
        </div>
    </div>
    @endif

    <div style="flex:1; display:flex; flex-direction:column;">

    <div class="doc-title-wrap">
        <div class="doc-title">FACTURE</div>
    </div>

    <div class="patient-card">
        <div class="patient-col">
            <div class="patient-row">
                <span class="patient-label">N° Fiche</span>
                <span class="patient-value">{{ $facture->patient->IdentifiantPatient ?? '-' }}</span>
            </div>
            <div class="patient-row">
                <span class="patient-label">Patient</span>
                <span class="patient-value">{{ $facture->patient->Prenom ?? $facture->patient->Nom ?? '-' }}</span>
            </div>
            <div class="patient-row">
                <span class="patient-label">Téléphone</span>
                <span class="patient-value">{{ $facture->patient->Telephone1 ?? '-' }}</span>
            </div>
            <div class="patient-row">
                <span class="patient-label">Praticien</span>
                <span class="patient-value">Dr {{ $facture->medecin->Nom ?? '-' }}</span>
            </div>
        </div>
        <div class="doc-meta">
            <div class="meta-ref">Réf : {{ $facture->Nfacture }}</div>
            <div class="meta-date">{{ $facture->DtFacture->format('d/m/Y à H:i') }}</div>
        </div>
    </div>

    @php $detailsGroupes = $facture->getDetailsGroupesParType(); @endphp

    @if(count($detailsGroupes) > 1)
        @foreach($detailsGroupes as $section => $details)
            <div class="section-title">{{ $section }}</div>
            <table class="details-table">
                <thead><tr><th>Description</th><th>Montant (MRU)</th></tr></thead>
                <tbody>
                @foreach($details as $detail)
                    <tr>
                        <td>{{ $detail->Actes }}</td>
                        <td>{{ number_format($detail->PrixFacture, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endforeach
    @else
        <table class="details-table">
            <thead><tr><th>Description</th><th>Montant (MRU)</th></tr></thead>
            <tbody>
            @foreach($facture->details as $detail)
                <tr>
                    <td>{{ $detail->Actes }}</td>
                    <td>{{ number_format($detail->PrixFacture, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <div class="totaux-wrap">
        <table class="totaux-table">
            <tr class="row-total">
                <td>Total facture</td>
                <td>{{ number_format($facture->TotFacture, 2) }} MRU</td>
            </tr>
            @if($facture->ISTP == 1)
            <tr><td>Part assurance (PEC)</td><td>{{ number_format($facture->TotalPEC, 2) }} MRU</td></tr>
            <tr><td>Part patient</td><td>{{ number_format($facture->TotalfactPatient, 2) }} MRU</td></tr>
            <tr><td>Règlements PEC</td><td>{{ number_format($facture->ReglementPEC, 2) }} MRU</td></tr>
            <tr><td>Reste à payer PEC</td><td>{{ number_format($facture->TotalPEC - $facture->ReglementPEC, 2) }} MRU</td></tr>
            @endif
            <tr class="row-regle"><td>Total règlements</td><td>{{ number_format($facture->TotReglPatient, 2) }} MRU</td></tr>
            <tr class="row-reste">
                <td>Reste à payer</td>
                <td>{{ number_format($facture->ISTP == 1 ? ($facture->TotalfactPatient - $facture->TotReglPatient) : ($facture->TotFacture - $facture->TotReglPatient), 2) }} MRU</td>
            </tr>
        </table>
    </div>

    <div class="montant-lettres">
        Arrêté la présente facture à la somme de : <strong>{{ $facture->en_lettres ?? '' }}</strong>
    </div>

    <div class="signature-block">
        <div class="signature-inner">
            <div class="signature-label">Signature &amp; Cachet</div>
            <div class="signature-line">{{ $facture->medecin->Nom ?? '' }}</div>
        </div>
    </div>

    </div>{{-- fin contenu principal --}}

    @if($piedImageBase64)
    <div class="doc-image-footer">
        <img src="{{ $piedImageBase64 }}" alt="Pied de page">
    </div>
    @else
    <div class="doc-footer">
        @if($cab && $cab->piedPage){{ $cab->piedPage }}
        @else
            @if($cab && $cab->NomCabFr){{ $cab->NomCabFr }}@endif
            @if($cab && $cab->AdresseFr1) - {{ $cab->AdresseFr1 }}@endif
            @if($cab && $cab->ContactFR) - {{ $cab->ContactFR }}@endif
        @endif
    </div>
    @endif
</div>
</body>
</html>
