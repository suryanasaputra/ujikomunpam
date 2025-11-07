<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur Apotek</title>
    <style>
        @page {
            size: A4;
            margin: 1.5cm;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f7f7f7;
            color: #000;
            margin: 0;
            padding: 20px;
        }

        .faktur {
            width: 21cm;
            max-width: 100%;
            background: #fff;
            margin: auto;
            padding: 20px 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .info div {
            width: 48%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }

        table th {
            background: #eee;
        }

        .total {
            margin-top: 10px;
            width: 50%;
            float: right;
            border: 1px solid #000;
            border-collapse: collapse;
        }

        .total td {
            border: 1px solid #000;
            padding: 6px 8px;
        }

        .note {
            clear: both;
            margin-top: 40px;
            font-size: 12px;
            line-height: 1.4em;
        }

        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }

        .signature div {
            text-align: center;
        }

        @media print {
            body {
                background: white;
                margin: 0;
            }

            .faktur {
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="faktur">
        <header>
            <h2>Faktur Penjualan Apotek</h2>
        </header>

        <div class="info">
            <div>
                <strong>Nama Pelanggan:</strong> <?= $customer->nama_customer; ?><br>
                <strong>No. Telp:</strong> <?= $customer->telepon; ?><br>
                <strong>Alamat:</strong> <?= $customer->alamat; ?>
            </div>
            <div style="text-align:right">
                <strong>Kasir:</strong> <?= $faktur->user; ?><br>
                <strong>Tanggal:</strong> <?= date('d F Y, H:i:s', strtotime($faktur->tgl_faktur)); ?><br>
                <strong>No. Faktur:</strong> <?= $faktur->no_faktur; ?><br>
                <strong>Pembayaran:</strong> <?= strtoupper($faktur->metode_bayar); ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total = 0;
                foreach ($detail as $d):
                    $subtotal = $d->qty * $d->price;
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $d->nama_produk; ?></td>
                        <td><?= $d->qty; ?></td>
                        <td><?= number_format($d->price, 0, ',', '.'); ?></td>
                        <td><?= number_format($subtotal, 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <table class="total">
            <tr>
                <td><strong>Total</strong></td>
                <td><?= number_format($total, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>PPN (<?= $faktur->ppn; ?>%)</td>
                <td><?= number_format(($total * $faktur->ppn / 100), 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>DP</td>
                <td><?= number_format($faktur->dp, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td><strong>Grand Total</strong></td>
                <td><strong><?= number_format($faktur->grand_total, 0, ',', '.'); ?></strong></td>
            </tr>
        </table>

        <div class="note">
            <p>Terima kasih telah berkunjung ke apotek kami.<br>
                Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.</p>
        </div>

        <div class="signature">
            <div>Penerima / Pembeli</div>
            <div><?= strtoupper($faktur->id_perusahaan); ?></div>
        </div>
    </div>
</body>

</html>