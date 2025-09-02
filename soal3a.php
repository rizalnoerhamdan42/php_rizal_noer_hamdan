
<?php
    include 'soal3b.php'; // koneksi ke database
    include 'soal3c.php'; // logic function
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Person & Hobi</title>
</head>
<body>
    <h2>Daftar Person & Hobinya</h2>

    <!-- Form Search -->
    <form method="get">
        <input type="text" name="keyword" placeholder="Cari nama / alamat / hobi"
               value="<?php echo htmlspecialchars($keyword); ?>">
        <input type="submit" value="SEARCH">
    </form>

    <br>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
        </tr>
        <?php if(count($data)>0){ ?>
            <?php foreach ($data as $person): ?>
                <tr>
                    <td><?php echo htmlspecialchars($person['nama']); ?></td>
                    <td><?php echo htmlspecialchars($person['alamat']); ?></td>
                    <td><?php echo htmlspecialchars(implode(", ", $person['hobi'])); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php } else { ?>
                <tr>
                    <td colspan="999" align="center"> 
                        <font style="font-weight: 600">DATA TIDAK DITEMUKAN</font>
                    </td>
                </tr>
        <?php } ?>
    </table>
</body>
</html>
