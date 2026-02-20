<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $p->id; ?> - Citra Boutique</title>
    <style>
        body { 
            font-family: 'Courier New', Courier, monospace; 
            padding: 20px; 
            color: #333; 
            background-color: #fff;
        }
        .invoice-box { 
            max-width: 600px; 
            margin: auto; 
            border: 1px solid #eee; 
            padding: 30px; 
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05); 
        }
        .header { 
            text-align: center; 
            border-bottom: 2px dashed #C17070; 
            padding-bottom: 20px; 
            margin-bottom: 20px; 
        }
        .header h1 { 
            color: #C17070; 
            margin: 0; 
            font-size: 28px; 
            letter-spacing: 2px;
        }
        .header p { margin: 5px 0 0; font-size: 12px; color: #777; }
        
        .info { 
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px; 
            font-size: 13px; 
            line-height: 1.6; 
        }
        .info-left { text-align: left; }
        .info-right { text-align: right; }

        .details { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details th { 
            background: #fdf2f2; 
            text-align: left; 
            padding: 10px; 
            border-bottom: 2px solid #eee;
            font-size: 14px;
        }
        .details td { 
            padding: 12px 10px; 
            border-bottom: 1px solid #eee; 
            vertical-align: top; 
            font-size: 13px;
        }

        .total { 
            text-align: right; 
            font-size: 20px; 
            font-weight: bold; 
            color: #C17070; 
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px double #eee;
        }
        
        .footer { 
            text-align: center; 
            margin-top: 40px; 
            font-size: 11px; 
            font-style: italic; 
            color: #999; 
            border-top: 1px solid #f9f9f9;
            padding-top: 20px;
        }

        /* Hilangkan tombol saat diprint */
        @media print { 
            .no-print { display: none; } 
            body { padding: 0; }
            .invoice-box { border: none; box-shadow: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="invoice-box">
        <div class="header">
            <h1>CITRA BOUTIQUE</h1>
            <p>Yogyakarta, Indonesia | WhatsApp: +62 8xx-xxxx-xxxx</p>
        </div>

        <div class="info">
            <div class="info-left">
                <strong>Kepada:</strong><br>
                <?php echo $p->nama_pembeli; ?><br>
                <?php echo $p->whatsapp_pembeli; ?><br>
                <span style="display:inline-block; max-width: 250px;"><?php echo $p->alamat_kirim; ?></span>
            </div>
            <div class="info-right">
                <strong>No. Pesanan:</strong> #<?php echo $p->id; ?><br>
                <strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($p->tanggal_pesan)); ?><br>
                <strong>Status:</strong> <?php echo strtoupper($p->status); ?>
            </div>
        </div>

        <table class="details">
            <thead>
                <tr>
                    <th>Deskripsi Produk & Rincian Belanja</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <?php 
                            // Membersihkan karakter ? dan merapikan teks belanja
                            $bersih = str_replace('?', '', $p->barang_teks);
                            echo nl2br(trim($bersih)); 
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            TOTAL: Rp <?php echo number_format($p->total_akhir, 0, ',', '.'); ?>
        </div>

        <div class="footer">
            Terima kasih telah mempercayai Citra Boutique!<br>
            Simpan invoice ini sebagai bukti pembayaran yang sah.<br>
            Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 30px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #C17070; color: white; border: none; border-radius: 5px;">Cetak Sekarang</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #f3f4f6; border: 1px solid #ddd; border-radius: 5px; margin-left: 10px;">Tutup Halaman</button>
    </div>

</body>
</html>