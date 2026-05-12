<?php
/* Connect to a MySQL database using driver invocation */
// UBAH DBNAME DI SINI
$dsn = 'mysql:dbname=if0_41764627_db_profile;host=sql311.infinityfree.com'; 
 $user = 'if0_41764627';
 $password = 'Friziadkaban';

 $dbh = null;

try {
    $dbh = new PDO($dsn, $user, $password);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo '<div style="color: red; padding: 20px;">';
    echo 'Koneksi Gagal: ' . $e->getMessage();
    echo '</div>';
    $dbh = null;
}
?>