<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reçu de paiement</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">
@php
    $student  = $payment->enrollment->student;
    $school   = $payment->school;
    $balance  = $payment->enrollment->balance();
@endphp

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);">

      {{-- Header --}}
      <tr>
        <td style="background:#2563eb;padding:28px 32px;">
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td>
                <p style="margin:0;color:#bfdbfe;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Reçu de paiement</p>
                <p style="margin:4px 0 0;color:#ffffff;font-size:22px;font-weight:700;">{{ $school->name }}</p>
              </td>
              <td align="right">
                <p style="margin:0;color:#bfdbfe;font-size:12px;">Réf.</p>
                <p style="margin:4px 0 0;color:#ffffff;font-size:14px;font-weight:700;">{{ $payment->receipt_number }}</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      {{-- Body --}}
      <tr>
        <td style="padding:28px 32px;">

          <p style="margin:0 0 20px;color:#374151;font-size:15px;">
            Bonjour{{ $student->parent_name ? ' '.$student->parent_name : '' }},
          </p>
          <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">
            Nous accusons réception de votre paiement pour <strong style="color:#111827;">{{ $student->full_name }}</strong>.
            Voici le détail de la transaction :
          </p>

          {{-- Amount box --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#eff6ff;border-radius:10px;margin-bottom:24px;">
            <tr>
              <td style="padding:20px 24px;">
                <p style="margin:0;color:#3b82f6;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Montant encaissé</p>
                <p style="margin:4px 0 0;color:#1d4ed8;font-size:32px;font-weight:800;">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</p>
              </td>
            </tr>
          </table>

          {{-- Details --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
            @foreach ([
              ['Date',      $payment->paid_at->locale('fr')->isoFormat('D MMMM YYYY')],
              ['Libellé',   $payment->label],
              ['Méthode',   $payment->payment_method_label],
              ['Référence', $payment->receipt_number],
            ] as [$label, $value])
            <tr>
              <td style="padding:8px 0;border-bottom:1px solid #f3f4f6;color:#6b7280;font-size:13px;width:40%;">{{ $label }}</td>
              <td style="padding:8px 0;border-bottom:1px solid #f3f4f6;color:#111827;font-size:13px;font-weight:600;">{{ $value }}</td>
            </tr>
            @endforeach
          </table>

          {{-- Balance --}}
          @if ($balance > 0)
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#fef3c7;border-radius:10px;margin-bottom:24px;">
            <tr>
              <td style="padding:14px 20px;">
                <p style="margin:0;color:#92400e;font-size:13px;">
                  ⚠️ Solde restant à payer : <strong>{{ number_format($balance, 0, ',', ' ') }} FCFA</strong>
                </p>
              </td>
            </tr>
          </table>
          @else
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#d1fae5;border-radius:10px;margin-bottom:24px;">
            <tr>
              <td style="padding:14px 20px;">
                <p style="margin:0;color:#065f46;font-size:13px;">
                  ✅ Scolarité entièrement réglée pour cette période.
                </p>
              </td>
            </tr>
          </table>
          @endif

          <p style="margin:0;color:#9ca3af;font-size:12px;line-height:1.6;">
            Conservez ce reçu comme justificatif de paiement.<br>
            Pour toute question, contactez {{ $school->name }}.
          </p>
        </td>
      </tr>

      {{-- Footer --}}
      <tr>
        <td style="background:#f9fafb;padding:16px 32px;text-align:center;">
          <p style="margin:0;color:#9ca3af;font-size:11px;">
            Généré automatiquement par CashEdu · {{ $school->name }}
          </p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
