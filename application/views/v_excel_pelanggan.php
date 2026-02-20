<?php 
// Header untuk memaksa browser mendownload file sebagai Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Member_CitraBoutique.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">
    <thead>
        <tr>
            <th colspan="5" style="font-size: 16px; font-weight: bold; text-align: center;">
                LAPORAN DATA MEMBER - CITRA BOUTIQUE
            </th>
        </tr>
        <tr>
            <th style="background-color: #C17070; color: white; width: 50px;">No</th>
            <th style="background-color: #C17070; color: white; width: 200px;">Nama Pelanggan</th>
            <th style="background-color: #C17070; color: white; width: 150px;">Nomor WhatsApp</th>
            <th style="background-color: #C17070; color: white; width: 300px;">Alamat</th>
            <th style="background-color: #C17070; color: white; width: 100px;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1; 
        foreach($pelanggan as $p): 
            // Menentukan kolom nama secara dinamis (sesuai database kamu)
            $nama = $p->nama_pembeli ?? $p->nama_pelanggan ?? $p->nama ?? '-';
            $wa = $p->whatsapp ?? $p->telp_penerima ?? '-';
            $alamat = $p->alamat_lengkap ?? $p->alamat ?? '-';
        ?>
        <tr>
            <td style="text-align: center;"><?= $no++; ?></td>
            <td><?= $nama; ?></td>
            <td>'<?= $wa; ?></td>
            <td><?= $alamat; ?></td>
            <td style="text-align: center;"><?= $p->status; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>