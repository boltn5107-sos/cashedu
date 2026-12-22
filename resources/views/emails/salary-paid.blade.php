<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Salaire enregistré</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">
@php
    $staff  = $salaryPayment->staff;
    $school = $staff->school;
    $period = \Carbon\Carbon::createFromFormat('Y-m', $salaryPayment->period)->locale('fr')->isoFormat('MMMM YYYY');
@endphp

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);">

      {{-- Header --}}
      <tr>
        <td style="background:#7c3aed;padding:28px 32px;">
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td>
                <p style="margin:0;color:#ede9fe;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Paiement de salaire</p>
                <p style="margin:4px 0 0;color:#ffffff;font-size:22px;font-weight:700;">{{ $staff->full_name }}</p>
                <p style="margin:4px 0 0;color:#c4b5fd;font-size:13px;">{{ ucfirst($period) }}</p>
              </td>
              <td align="right">
                <p style="margin:0;color:#ede9fe;font-size:12px;">Réf.</p>
                <p style="margin:4px 0 0;color:#ffffff;font-size:14px;font-weight:700;">{{ $salaryPayment->receipt_ref }}</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      {{-- Body --}}
      <tr>
        <td style="padding:28px 32px;">

          <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">
            Le salaire du mois de <strong style="color:#111827;">{{ $period }}</strong> pour
            <strong style="color:#111827;">{{ $staff->full_name }}</strong> ({{ $staff->role }}) a bien été enregistré.
          </p>

          {{-- Net paid box --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f3ff;border-radius:10px;margin-bottom:24px;">
            <tr>
              <td style="padding:20px 24px;">
                <p style="margin:0;color:#7c3aed;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Net payé</p>
                <p style="margin:4px 0 0;color:#4c1d95;font-size:32px;font-weight:800;">{{ number_format($salaryPayment->net_paid, 0, ',', ' ') }} FCFA</p>
              </td>
            </tr>
          </table>

          {{-- Details --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
            @foreach ([
              ['Salaire de base',   number_format($salaryPayment->base_salary, 0, ',', ' ') . ' FCFA'],
              ['Avance déduite',    number_format($salaryPayment->advance_deducted, 0, ',', ' ') . ' FCFA'],
              ['Autres déductions', number_format($salaryPayment->other_deductions, 0, ',', ' ') . ' FCFA'],
              ['Net payé',          number_format($salaryPayment->net_paid, 0, ',', ' ') . ' FCFA'],
              ['Méthode',           str_replace('_', ' ', $salaryPayment->payment_method)],
              ['Référence',         $salaryPayment->receipt_ref],
              ['Date',              \Carbon\Carbon::parse($salaryPayment->paid_at)->locale('fr')->isoFormat('D MMMM YYYY')],
            ] as [$label, $value])
            <tr>
              <td style="padding:8px 0;border-bottom:1px solid #f3f4f6;color:#6b7280;font-size:13px;width:45%;">{{ $label }}</td>
              <td style="padding:8px 0;border-bottom:1px solid #f3f4f6;color:#111827;font-size:13px;font-weight:600;">{{ $value }}</td>
            </tr>
            @endforeach
          </table>

          @if ($salaryPayment->deduction_reason)
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border-radius:8px;margin-bottom:16px;">
            <tr>
              <td style="padding:12px 16px;">
                <p style="margin:0;color:#6b7280;font-size:12px;">Motif déduction : <span style="color:#374151;">{{ $salaryPayment->deduction_reason }}</span></p>
              </td>
            </tr>
          </table>
          @endif

          <p style="margin:0;color:#9ca3af;font-size:12px;line-height:1.6;">
            Ce justificatif a été généré automatiquement par CashEdu pour {{ $school->name }}.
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
