<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rappel de frais scolaires</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">
@php
    $student = $enrollment->student;
    $school  = $student->school;
    $balance = $enrollment->balance();
    $due     = $enrollment->totalDue();
    $paid    = $enrollment->totalPaid();
    $percent = $due > 0 ? min(100, round(($paid / $due) * 100)) : 100;
@endphp

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);">

      {{-- Header --}}
      <tr>
        <td style="background:#f59e0b;padding:28px 32px;">
          <p style="margin:0;color:#fef3c7;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Rappel de paiement</p>
          <p style="margin:4px 0 0;color:#ffffff;font-size:22px;font-weight:700;">{{ $school->name }}</p>
        </td>
      </tr>

      {{-- Body --}}
      <tr>
        <td style="padding:28px 32px;">

          <p style="margin:0 0 20px;color:#374151;font-size:15px;">
            Bonjour{{ $student->parent_name ? ' '.$student->parent_name : '' }},
          </p>
          <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">
            Nous vous contactons au sujet des frais scolaires de <strong style="color:#111827;">{{ $student->full_name }}</strong>
            pour l'année {{ $enrollment->academicYear->label }}.
            Un solde reste en attente de règlement.
          </p>

          {{-- Balance box --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#fef3c7;border-radius:10px;margin-bottom:24px;">
            <tr>
              <td style="padding:20px 24px;">
                <p style="margin:0;color:#92400e;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Solde restant à payer</p>
                <p style="margin:4px 0 0;color:#78350f;font-size:32px;font-weight:800;">{{ number_format($balance, 0, ',', ' ') }} FCFA</p>
              </td>
            </tr>
          </table>

          {{-- Summary --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
            @foreach ([
              ['Total des frais',  number_format($due, 0, ',', ' ') . ' FCFA'],
              ['Déjà réglé',       number_format($paid, 0, ',', ' ') . ' FCFA'],
              ['Restant',          number_format($balance, 0, ',', ' ') . ' FCFA'],
              ['Taux de paiement', $percent . ' %'],
            ] as [$label, $value])
            <tr>
              <td style="padding:8px 0;border-bottom:1px solid #f3f4f6;color:#6b7280;font-size:13px;width:50%;">{{ $label }}</td>
              <td style="padding:8px 0;border-bottom:1px solid #f3f4f6;color:#111827;font-size:13px;font-weight:600;">{{ $value }}</td>
            </tr>
            @endforeach
          </table>

          <p style="margin:0 0 8px;color:#374151;font-size:14px;line-height:1.6;">
            Nous vous invitons à régulariser votre situation dans les meilleurs délais.
            Pour effectuer un paiement ou obtenir un échéancier, veuillez contacter l'administration de l'école.
          </p>

          <p style="margin:0;color:#9ca3af;font-size:12px;line-height:1.6;margin-top:24px;">
            Ce message est envoyé automatiquement par {{ $school->name }}.<br>
            Si vous pensez avoir reçu ce message par erreur, veuillez ignorer cet e-mail.
          </p>
        </td>
      </tr>

      {{-- Footer --}}
      <tr>
        <td style="background:#f9fafb;padding:16px 32px;text-align:center;">
          <p style="margin:0;color:#9ca3af;font-size:11px;">
            {{ $school->name }} · Géré avec CashEdu
          </p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
