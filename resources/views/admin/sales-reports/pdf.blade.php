<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan REPUFF PADANG</title>
    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #172033;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #64748b;
            margin-top: 5px;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }

        .summary td {
            width: 33.33%;
            background: #f1f5f9;
            padding: 12px;
            border: 1px solid #e2e8f0;
        }

        .summary-label {
            color: #64748b;
            font-size: 9px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: bold;
            margin-top: 6px;
        }

        h3 {
            margin-bottom: 8px;
        }

        table.detail {
            width: 100%;
            border-collapse: collapse;
        }

        table.detail th,
        table.detail td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        table.detail th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .number {
            text-align: right !important;
            white-space: nowrap;
        }

        .muted {
            color: #64748b;
        }

        .footer {
            margin-top: 16px;
            color: #64748b;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">REPUFF PADANG</div>
        <div class="subtitle">CARI ENAKNYA, BUKAN HARGANYA.</div>
        <h2>LAPORAN PENJUALAN</h2>
        <div>
            Periode:
            {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
            -
            {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
        </div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">TOTAL PESANAN</div>
                <div class="summary-value">
                    {{ number_format($totalOrders, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">PESANAN DIBAYAR</div>
                <div class="summary-value">
                    {{ number_format($totalPaidOrders, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">PEMBAYARAN DITERIMA</div>
                <div class="summary-value">
                    Rp{{ number_format($revenue, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <h3>Rincian Transaksi</h3>

    <table class="detail">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Pesanan / Tanggal</th>
                <th>Nama Pembeli</th>
                <th>Rincian Produk</th>
                <th class="number">Subtotal</th>
                <th class="number">Ongkir</th>
                <th class="number">Total</th>
                <th>Status Pesanan</th>
                <th>Status Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        <strong>{{ $order->order_number }}</strong><br>
                        <span class="muted">
                            {{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}
                        </span>
                    </td>

                    <td>
                        {{ $order->recipient_name }}<br>
                        <span class="muted">{{ $order->phone }}</span>
                    </td>

                    <td>
                        @forelse ($order->items as $item)
                            {{ $item->product_name }}<br>
                            {{ $item->quantity }} x
                            Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                            <br><br>
                        @empty
                            -
                        @endforelse
                    </td>

                    <td class="number">
                        Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                    </td>

                    <td class="number">
                        Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
                    </td>

                    <td class="number">
                        <strong>
                            Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                        </strong>
                    </td>

                    <td>{{ ucfirst($order->status) }}</td>
                    <td>{{ ucfirst($order->payment_status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d/m/Y H:i') }}.
        Dokumen ini dibuat otomatis oleh sistem REPUFF PADANG.
    </div>
</body>
</html>