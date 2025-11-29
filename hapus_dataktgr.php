<?php 
    require("function.php");

    $id_kategori = $_GET['id_kategori'];

    // jika query hapus data yang ada di fungsi hapus_data() di function.php bernilai true (berhasil dihapus)
    // maka tampilkan alert bahwa data berhasil dihapus
    if(hapus_dataktgr($id_kategori) > 0){
        echo "
            <script>
                alert('Data berhasil dihapus dari database!');
                document.location.href = 'indexktgr.php';
            </script>
        ";
    }else{
        echo "
            <script>
                alert('Data gagal dihapus dari database!');
                document.location.href = 'indexktgr.php';
            </script>
        ";
    }
?>