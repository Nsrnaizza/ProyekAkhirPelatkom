{{--
  Template Bukti Reservasi PDF
  Dipanggil oleh : BookingController@pdf menggunakan PLUGIN DomPDF (barryvdh/laravel-dompdf)
  Catatan        : Gunakan tabel & inline CSS sederhana agar kompatibel dengan DomPDF.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Bukti Reservasi #{{ $booking->id }}</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 13px; color: #1f2d28; margin: 24px; }
    .box { border: 1px solid #cbd6d1; padding: 20px; }
    h2 { margin: 0 0 4px; color: #173f35; }
    .sub { color: #607069; font-size: 11px; margin-bottom: 16px; border-bottom: 2px solid #173f35; padding-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; }
    td { padding: 8px 0; border-bottom: 1px solid #e3eae6; }
    .label { width: 38%; color: #607069; }
    .value { text-align: right; font-weight: bold; color: #173f35; }
    .total td { border-top: 2px solid #173f35; border-bottom: 0; padding-top: 12px; font-size: 15px; }
    .note { margin-top: 18px; font-size: 11px; color: #607069; text-align: center; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Salon Melati</h2>
    <div class="sub">Bukti Reservasi &bull; Kode: SLN-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>

    <table>
      <tr>
        <td class="label">Nama</td>
        <td class="value">{{ $booking->customer_name ?? $booking->user->name }}</td>
      </tr>
      <tr>
        <td class="label">No. HP</td>
        <td class="value">{{ $booking->phone ?? '-' }}</td>
      </tr>
      <tr>
        <td class="label">Layanan</td>
        <td class="value">{{ $booking->service->name }}</td>
      </tr>
      <tr>
        <td class="label">Jadwal</td>
        <td class="value">{{ $booking->date->format('d-m-Y') }} pukul {{ $booking->time }}</td>
      </tr>
      @if($booking->note)
        <tr>
          <td class="label">Catatan</td>
          <td class="value">{{ $booking->note }}</td>
        </tr>
      @endif
      <tr>
        <td class="label">Status</td>
        <td class="value">{{ ucfirst($booking->status) }}</td>
      </tr>
      <tr class="total">
        <td class="label" style="color: #173f35; font-weight: bold;">Total Tagihan</td>
        <td class="value" style="color: #b83264;">Rp{{ number_format($booking->total, 0, ',', '.') }}</td>
      </tr>
    </table>

    <div class="note">
      Tunjukkan bukti reservasi ini saat tiba di Salon Melati. Pembayaran dilakukan di salon.
    </div>
  </div>
</body>
</html>
