<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Pemesanan - Manangel Homestay</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.5; font-size: 14px; }
        .header { text-align: center; border-bottom: 2px solid #213a2b; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #213a2b; margin: 0; font-size: 24px; }
        .header p { margin: 5px 0 0; color: #666; }
        .row { width: 100%; clear: both; margin-bottom: 20px; }
        .col-left { float: left; width: 50%; }
        .col-right { float: right; width: 50%; text-align: right; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .details-table th, .details-table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .details-table th { background-color: #f7f4ed; color: #213a2b; font-weight: bold; }
        .total-row th, .total-row td { background-color: #213a2b; color: #fff; font-weight: bold; font-size: 16px; border-color: #213a2b; }
        .footer { margin-top: 50px; text-align: center; color: #888; font-size: 12px; border-top: 1px solid #ddd; padding-top: 20px; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: #e0f2fe; color: #0284c7; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Manangel Homestay</h1>
        <p>Jl. Contoh Alamat No. 123, Kota Wisata, Indonesia</p>
        <p>Email: info@manangelhomestay.com | Tel: +62 812-3456-7890</p>
    </div>

    <div class="row">
        <div class="col-left">
            <strong>Detail Pemesan:</strong><br>
            Nama: {{ $booking->user->name }}<br>
            Email: {{ $booking->user->email }}
        </div>
        <div class="col-right">
            <strong>ID Pemesanan:</strong> #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}<br>
            <strong>Tanggal Pemesanan:</strong> {{ $booking->created_at->format('d M Y') }}<br>
            <strong>Status:</strong> <span class="badge">{{ strtoupper($booking->status) }}</span>
        </div>
    </div>

    <table class="details-table">
        <thead>
            <tr>
                <th>Detail Kamar & Menginap</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Tipe Kamar</td>
                <td><strong>{{ $booking->room->name }}</strong> ({{ $booking->room->type }})</td>
            </tr>
            <tr>
                <td>Tanggal Check-in</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal Check-out</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Durasi Menginap</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) ?: 1 }} Malam</td>
            </tr>
            <tr>
                <td>Jumlah Tamu</td>
                <td>{{ $booking->guest_count }} Orang</td>
            </tr>
            <tr>
                <td>Harga per Malam</td>
                <td>Rp {{ number_format($booking->room->price, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Metode Pembayaran</td>
                <td>{{ $booking->payment_method ?? 'Transfer Bank (VA)' }}</td>
            </tr>
            <tr class="total-row">
                <td>TOTAL PEMBAYARAN</td>
                <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Terima kasih telah memilih Manangel Homestay. Silakan tunjukkan invoice ini saat proses check-in.</p>
        <p>Invoice ini dibuat secara otomatis pada {{ now()->format('d M Y H:i') }}</p>
    </div>

</body>
</html>
