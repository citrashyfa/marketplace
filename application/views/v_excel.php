<?php 
// Supaya angka 0 di depan nomor WA gak ilang (misal: 0812...)
header("Content-type: application/vnd-ms-excel");
?>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pembeli</th>
            <th>Username</th>
            <th>WhatsApp</th>
            <th>Alamat</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($pelanggan as $p): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $p->nama_pembeli; ?></td>
            <td><?php echo $p->username; ?></td>
            <td>'<?php echo $p->whatsapp; ?></td> <td><?php echo $p->alamat; ?></td>
            <td><?php echo $p->status; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>