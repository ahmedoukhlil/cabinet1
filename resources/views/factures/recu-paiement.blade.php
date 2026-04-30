<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REÇU DE PAIEMENT</title>
    <link rel="stylesheet" href="{{ asset('css/print.css') }}">
    <style>
        .facture-title { text-align: center; font-size: 22px; font-weight: bold; margin-top: 10px; margin-bottom: 28px; letter-spacing: 2px; }
        .a5 .facture-title { font-size: 18px; margin-bottom: 20px; }
        .bloc-patient { margin: 0 0 10px 0; }
        .bloc-patient-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .bloc-patient-table td { padding: 2px 8px; font-size: 12px; }
        .a5 .bloc-patient-table td { font-size: 10px; padding: 1px 4px; }
        .bloc-patient-table .label { font-weight: bold; color: #222; width: 80px; }
        .bloc-patient-table .value { color: #222; }
        .bloc-patient-table .ref-cell { text-align: right; padding: 2px 4px; }
        .bloc-patient-table .ref-label { font-weight: bold; padding-right: 3px; display: inline; }
        .bloc-patient-table .ref-value { display: inline; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        .details-table th, .details-table td { border: 1px solid #222; font-size: 12px; padding: 6px 8px; }
        .a5 .details-table th, .a5 .details-table td { font-size: 10px; padding: 4px 6px; }
        .details-table th { background: #f4f6fa; text-align: center; }
        .details-table td { text-align: center; }
        .details-table th:first-child, .details-table td:first-child { text-align: left; }
        .details-table th:last-child, .details-table td:last-child { width: 40%; text-align: right; }
        .totaux-table { width: 40%; border-collapse: collapse; margin-top: 0; margin-bottom: 0; margin-left: auto; }
        .totaux-table td { border: 1px solid #222; font-size: 12px; padding: 6px 8px; text-align: right; }
        .a5 .totaux-table td { font-size: 10px; padding: 4px 6px; }
        .montant-lettres { margin-top: 18px; font-size: 12px; clear: both; text-align: left; }
        .a5 .montant-lettres { font-size: 10px; margin-top: 12px; }
        .bloc-patient-table .praticien-value { padding-left: 2px !important; }
        .signature-block { margin-top: 40px; margin-bottom: 40px; text-align: right; padding-right: 20px; }
        .signature-title { font-weight: bold; margin-bottom: 25px; }
        .signature-name { font-style: italic; }
    </style>
</head>
<body>
<div class="print-controls" style="max-width:210mm; margin:10px auto;">
    <button onclick="setFormat('A4')" class="btn-primary">A4</button>
    <button onclick="setFormat('A5')" class="btn-primary">A5</button>
    <button onclick="window.print()">Imprimer</button>
</div>
<div class="page a4" id="documentContainer">
    @include('partials.recu-header')
    <div style="flex:1; display:flex; flex-direction:column;">
    <div class="facture-title">REÇU DE PAIEMENT</div>
    <div class="bloc-patient">
        <table class="bloc-patient-table">
            <tr>
                <td class="label">N° Fiche :</td>
                <td class="value">{{ $facture->patient->IdentifiantPatient ?? 'N/A' }}</td>
                <td class="ref-cell" colspan="2">
                    <span class="ref-label">Réf :</span>
                    <span class="ref-value">{{ $facture->Nfacture ?? 'N/A' }}</span>
                </td>
            </tr>
            <tr>
                <td class="label">Nom Patient :</td>
                <td class="value">{{ $facture->patient->Prenom ?? 'N/A' }}</td>
                <td class="ref-cell" colspan="2">
                    <span class="ref-label">Date :</span>
                    <span class="ref-value">{{ $facture->DtFacture ? $facture->DtFacture->format('d/m/Y H:i') : 'N/A' }}</span>
                </td>
            </tr>
            <tr>
                <td class="label">Téléphone :</td>
                <td class="value">{{ $facture->patient->Telephone1 ?? 'N/A' }}</td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td class="label">Praticien :</td>
                <td class="value">{{ $facture->medecin->Nom ?? '' }}</td>
                <td colspan="2"></td>
            </tr>
        </table>
    </div>
    @php
        $detailsGroupes = $facture->getDetailsGroupesParType();
    @endphp
    
    @if(count($detailsGroupes) > 1)
        {{-- Affichage par sections si plusieurs types --}}
        @foreach($detailsGroupes as $section => $details)
            <div class="section-header" style="margin-top: 15px; margin-bottom: 10px; font-weight: bold; font-size: 14px; color: #111; border-bottom: 2px solid #111; padding-bottom: 5px;">
                {{ $section }}
            </div>
            <table class="details-table" style="margin-bottom: 20px;">
                <thead>
                <tr>
                    <th>Description</th>
                    <th>Montant</th>
                </tr>
                </thead>
                <tbody>
                @foreach($details as $detail)
                    <tr>
                        <td>{{ $detail->Actes ?? 'N/A' }}</td>
                        <td>{{ number_format($detail->PrixFacture ?? 0, 2) }} MRU</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endforeach
    @else
        {{-- Affichage simple si un seul type ou pas de type --}}
        <table class="details-table">
            <thead>
            <tr>
                <th>Description</th>
                <th>Montant</th>
            </tr>
            </thead>
            <tbody>
            @foreach($facture->details as $detail)
                <tr>
                    <td>{{ $detail->Actes ?? 'N/A' }}</td>
                    <td>{{ number_format($detail->PrixFacture ?? 0, 2) }} MRU</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
    <table class="totaux-table">
        <tr>
            <td>Total consultation</td>
            <td>{{ number_format($facture->TotFacture ?? 0, 2) }} MRU</td>
        </tr>
    </table>
    <div class="montant-lettres">
        Arrêté la présente consultation à la somme de : <strong>{{ $facture->en_lettres ?? '' }}</strong>
    </div>

    <div class="signature-block">
        <div class="signature-title">Signature</div>
        <div class="signature-name">{{ $facture->medecin->Nom ?? 'Non spécifié' }}</div>
    </div>
    </div>{{-- flex:1 content wrapper --}}

    @include('partials.recu-footer')
</div>

<script>
function setFormat(fmt) {
    const page = document.getElementById('documentContainer');
    page.classList.toggle('a4', fmt === 'A4');
    page.classList.toggle('a5', fmt === 'A5');
}
</script>
</body>
</html> 