<?php
// --- 1. PENGATURAN KONEKSI ---
// Sesuaikan ServerName dengan yang ada di SSMS kamu (lihat di Object Explorer)
$serverName = "ARYA\CINTA21"; 
$connectionInfo = array("Database" => "tes", "UID" => "", "PWD" => "");
$conn = sqlsrv_connect($serverName, $connectionInfo);

// Cek jika koneksi gagal
if ($conn === false) {
    die("<pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}

// --- 2. QUERY DATA ---
// Mengambil data dari tabel [sql]
$sql = "SELECT IdPinjam, IdKoleksi, IdAnggota, TglPinjam, TglKembali FROM [sql]";
$query = sqlsrv_query($conn, $sql);

if ($query === false) {
    die("<pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perpustakaan - VSC</title>
    <style>
        /* --- 3. CSS UNTUK TAMPILAN RAPI --- */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f9f9f9; }
        h2 { color: #333; text-align: center; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border: 1px solid #eee; text-align: left; }
        th { background-color: #0078D4; color: white; text-transform: uppercase; font-size: 14px; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #f1f7ff; }
        .status-null { color: #d9534f; font-style: italic; font-size: 13px; }
    </style>
</head>
<body>

    <h2>Daftar Transaksi Peminjaman Buku</h2>

    <table>
        <thead>
            <tr>
                <th>ID Pinjam</th>
                <th>ID Koleksi</th>
                <th>ID Anggota</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo $row['IdPinjam']; ?></td>
                <td><?php echo $row['IdKoleksi']; ?></td>
                <td><?php echo $row['IdAnggota']; ?></td>
                
                <td><?php echo $row['TglPinjam'] ? $row['TglPinjam']->format('d M Y') : '-'; ?></td>
                
                <td>
                    <?php 
                        if ($row['TglKembali']) {
                            echo $row['TglKembali']->format('d M Y');
                        } else {
                            echo '<span class="status-null">Belum Dikembalikan</span>';
                        }
                    ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>