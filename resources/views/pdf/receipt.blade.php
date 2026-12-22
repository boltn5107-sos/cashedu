<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11pt;
        color: #1a1a1a;
        background: #fff;
        padding: 20px 24px;
    }

    /* ---- En-tête école ---- */
    .header {
        border-bottom: 3px solid #2563eb;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }
    .header table { width: 100%; }
    .school-name {
        font-size: 15pt;
        font-weight: bold;
        color: #2563eb;
    }
    .school-meta {
        font-size: 9pt;
        color: #555;
        margin-top: 3px;
    }
    .receipt-label {
        text-align: right;
        font-size: 10pt;
        color: #555;
    }
    .receipt-number {
        font-size: 14pt;
        font-weight: bold;
        color: #1a1a1a;
        font-family: 'Courier New', monospace;
    }
    .receipt-date {
        font-size: 9pt;
        color: #666;
        margin-top: 4px;
    }

    /* ---- Titre reçu ---- */
    .title-bar {
        background: #2563eb;
        color: #fff;
        text-align: center;
        font-size: 12pt;
        font-weight: bold;
        padding: 7px 0;
        letter-spacing: 1px;
        margin-bottom: 16px;
        border-radius: 3px;
    }

    /* ---- Sections ---- */
    .section-title {
        font-size: 8pt;
        font-weight: bold;
        color: #2563eb;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 3px;
    }

    .section { margin-bottom: 14px; }

    .row { margin-bottom: 5px; }
    .row table { width: 100%; }
    .label-cell {
        color: #666;
        font-size: 10pt;
        width: 40%;
    }
    .value-cell {
        font-weight: 600;
        font-size: 10pt;
        text-align: right;
    }

    /* ---- Montant total ---- */
    .amount-box {
        background: #eff6ff;
        border: 2px solid #2563eb;
        border-radius: 6px;
        padding: 12px 16px;
        margin: 14px 0;
        text-align: center;
    }
    .amount-label { font-size: 9pt; color: #555; }
    .amount-value {
        font-size: 20pt;
        font-weight: bold;
        color: #2563eb;
        margin-top: 2px;
    }
    .amount-words {
        font-size: 9pt;
        color: #666;
        margin-top: 4px;
        font-style: italic;
    }

    /* ---- Solde ---- */
    .balance-row {
        font-size: 10pt;
        margin-top: 8px;
    }
    .balance-row table { width: 100%; }

    /* ---- Signatures ---- */
    .signatures {
        margin-top: 20px;
    }
    .signatures table { width: 100%; }
    .sig-box {
        text-align: center;
        font-size: 9pt;
        color: #555;
    }
    .sig-line {
        border-top: 1px solid #ccc;
        margin: 30px 10px 4px;
    }

    /* ---- Pied de page ---- */
    .footer {
        margin-top: 20px;
        border-top: 1px dashed #ccc;
        padding-top: 8px;
        text-align: center;
        font-size: 8pt;
        color: #999;
    }
    .badge-paid {
        display: inline-block;
        background: #d1fae5;
        color: #065f46;
        font-size: 8pt;
        font-weight: bold;
        padding: 2px 10px;
        border-radius: 20px;
        border: 1px solid #6ee7b7;
    }
</style>
</head>
<body>

{{-- En-tête --}}
<div class="header">
    <table><tr>
        <td style="width:60%">
            <div class="school-name">{{ $payment->school->name }}</div>
            <div class="school-meta">
                {{ $payment->school->city }}
                @if($payment->school->phone) · {{ $payment->school->phone }}@endif
                @if($payment->school->email) · {{ $payment->school->email }}@endif
            </div>
        </td>
        <td style="width:40%; text-align:right; vertical-align:top">
            <div class="receipt-label">REÇU N°</div>
            <div class="receipt-number">{{ $payment->receipt_number }}</div>
            <div class="receipt-date">{{ $payment->paid_at->locale('fr')->isoFormat('D MMMM YYYY') }}</div>
        </td>
    </tr></table>
</div>

{{-- Titre --}}
<div class="title-bar">REÇU DE PAIEMENT</div>

{{-- Élève --}}
<div class="section">
    <div class="section-title">Élève</div>
    <table style="width:100%">
        <tr>
            <td class="label-cell">Nom complet</td>
            <td class="value-cell">{{ $payment->enrollment->student->full_name }}</td>
        </tr>
        <tr>
            <td class="label-cell">Matricule</td>
            <td class="value-cell" style="font-family:'Courier New',monospace">{{ $payment->enrollment->student->matricule }}</td>
        </tr>
        <tr>
            <td class="label-cell">Classe</td>
            <td class="value-cell">{{ $payment->enrollment->classRoom->name }}</td>
        </tr>
        @if($payment->enrollment->student->parent_name)
        <tr>
            <td class="label-cell">Parent / Tuteur</td>
            <td class="value-cell">{{ $payment->enrollment->student->parent_name }}</td>
        </tr>
        @endif
    </table>
</div>

{{-- Paiement --}}
<div class="section">
    <div class="section-title">Détails du paiement</div>
    <table style="width:100%">
        <tr>
            <td class="label-cell">Objet</td>
            <td class="value-cell">{{ $payment->label }}</td>
        </tr>
        <tr>
            <td class="label-cell">Mode de paiement</td>
            <td class="value-cell">{{ $payment->payment_method_label }}</td>
        </tr>
        <tr>
            <td class="label-cell">Enregistré par</td>
            <td class="value-cell">{{ $payment->recorder?->name ?? '—' }}</td>
        </tr>
    </table>
</div>

{{-- Montant --}}
<div class="amount-box">
    <div class="amount-label">MONTANT REÇU</div>
    <div class="amount-value">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</div>
</div>

{{-- Solde restant --}}
@php
    $balance = $payment->enrollment->balance();
    $totalPaid = $payment->enrollment->totalPaid();
    $totalDue = $payment->enrollment->totalDue();
@endphp
<table style="width:100%; font-size:10pt; border-top:1px solid #e5e7eb; padding-top:8px">
    <tr>
        <td style="color:#666">Total annuel</td>
        <td style="text-align:right">{{ number_format($totalDue, 0, ',', ' ') }} FCFA</td>
        <td style="width:30%; text-align:right">
            @if($balance <= 0)
            <span class="badge-paid">SOLDÉ</span>
            @endif
        </td>
    </tr>
    <tr>
        <td style="color:#666">Total payé</td>
        <td style="text-align:right; font-weight:600; color:#059669">{{ number_format($totalPaid, 0, ',', ' ') }} FCFA</td>
        <td></td>
    </tr>
    @if($balance > 0)
    <tr>
        <td style="color:#dc2626; font-weight:600">Reste à payer</td>
        <td style="text-align:right; font-weight:700; color:#dc2626">{{ number_format($balance, 0, ',', ' ') }} FCFA</td>
        <td></td>
    </tr>
    @endif
</table>

{{-- Signatures --}}
<div class="signatures">
    <table>
        <tr>
            <td class="sig-box" style="width:50%">
                <div class="sig-line"></div>
                <div>Signature du parent</div>
            </td>
            <td class="sig-box" style="width:50%">
                <div class="sig-line"></div>
                <div>Cachet / Signature école</div>
            </td>
        </tr>
    </table>
</div>

{{-- Pied de page --}}
<div class="footer">
    Ce reçu est un document officiel — Conservez-le pour tout recours · Généré par CashEdu
</div>

</body>
</html>
