<?php 
$conn = mysqli_connect("localhost", "root", "", "simbs");

// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
	$rows = [];
	while( $row = mysqli_fetch_assoc($result) ) {
		$rows[] = $row;
	}
	return $rows;
}

// fungsi untuk menambahkan data ke database
function tambah_data($data){
    global $conn;
    $nama_buku = $data['nama_buku'];
    $penulis = $data['penulis'];
    $deskripsi = $data['deskripsi'];
    $kategori = $data['kategori'];
    $gambar = upload_gambar($nama_buku);  // outputnya adalah nim_nama.eksentsi
    if( !$gambar ) {
        return false;
    }
    $query = "INSERT INTO buku (nama_buku, penulis, deskripsi, id_kategori, gambar)
                  VALUES ('$nama_buku', '$penulis', '$deskripsi', '$kategori', '$gambar')
                 ";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi untuk menghapus data dari database
function hapus_data($id_buku){
    global $conn;
    $query = "DELETE FROM buku WHERE id_buku = $id_buku";
    $result = mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);    
}

// fungsi untuk mengubah data dari database
function ubah_data($data){
    global $conn;
    $id_buku = $data['id_buku'];
    $nama_buku = $data['nama_buku'];
    $penulis = $data['penulis'];
    $deskripsi = $data['deskripsi'];
    $id_kategori = $data['kategori'];
    $gambar = $data['gambar'];
    if( !$gambar ) {
        return false;
    }
    $query = "UPDATE buku SET
                nama_buku = '$nama_buku',
                penulis = '$penulis',
                deskripsi = '$deskripsi',
                id_kategori = '$id_kategori',
                gambar = '$gambar'
              WHERE id_buku = $id_buku
             ";
     $result = mysqli_query($conn, $query);
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mencari data
function search_buku($keyword){
    global $conn;
    $query = "SELECT b.*, k.nama_kategori
            FROM buku b
            INNER JOIN kategori k ON b.id_kategori = k.id_kategori
			WHERE
			b.nama_buku LIKE '%$keyword%' OR
            b.penulis LIKE '%$keyword%'OR
            b.deskripsi LIKE '%$keyword%' OR
            k.nama_kategori LIKE '%$keyword%'
            ";
	return query($query);
}

// fungsi untuk upload gambar
function upload_gambar($nama_buku) {

    // setting gambar
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];


    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }
    // cek jika ukurannya terlalu besar
    // maks --> 2MB
    if( $ukuranFile > 2000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }
    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = $nama_buku . "_" . uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);
    return $namaFileBaru;
}

// function register($data_register){
//     global $conn;


//     // kita tampung dulu data-data yang dikirimkan dari file register.php melalui $data_register ke dalam variabel
   
//     $username = strtolower($data_register['username']);
//     $email = $data_register['email'];
//     $password = mysqli_real_escape_string($conn, $data_register['password']);
    


//     // cek username sudah ada atau belum
//     $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");


//     $result = mysqli_fetch_assoc($query);


//     if($result != NULL){
//         return "Username sudah terdaftar di database!";
//     }


//     if($password !== $confirm_password){
//         return "Konfirmasi password tidak sesuai!";
//     }


//     // enkripsi password
//     $password = password_hash($password, PASSWORD_DEFAULT);


//     // tambahkan userbaru ke database
//     mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");
   
//     return true;
// }

function register($data_register){
    global $conn;

   // tampung data
    $username = $data_register['username'];
    $email    = $data_register['email'];
    $password = mysqli_real_escape_string($conn, $data_register['password']);

    // cek username sudah ada atau belum
    $query  = "SELECT * FROM user WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $query);

    // jika ada user dengan username atau email tersebut
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        // cek username duplikat
        if($row['username'] == $username){
            return "Username sudah terdaftar!";
        }
        // cek email duplikat
        if($row['email'] == $email){
            return "Email sudah terdaftar. Gunakan email lain!";
        }
    }

    // cek panjang password
    if(strlen($password) < 8){
        return "Password harus lebih atau sama dengan 8!";
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (id_user, username, email, password) VALUES('', '$username', '$email', '$password')");

  return true;
}

// fungsi login
function login($data){
    global $conn;
    $username = $data['username'];
    $password = $data['password'];
    // cek username sudah ada atau belum
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    // Cek user ada atau tidak
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $row["password"])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            return true;
        } else {
            // echo "tidak masuk";
            return "Password salah!";
        }
    } else {
        return "Username tidak terdaftar!"; // username tidak ditemukan
    }

}
   

//-------------------------// FUNGSI KATEGORI//-----------------------------//

//ubah data kategori
function ubah_dataktgr($data){
    global $conn;
    $id_kategori = $data['id_kategori'];
    $nama_kategori = $data['nama_kategori'];

    $query = "UPDATE kategori SET
                nama_kategori = '$nama_kategori'
              WHERE id_kategori = $id_kategori
             ";
     $result = mysqli_query($conn, $query);
     return mysqli_affected_rows($conn); 
}

// menambahkan data kategori
function tambah_dataktgr($data){
    global $conn;
    $nama_kategori = $data['nama_kategori'];
    $query = "INSERT INTO kategori (nama_kategori)
                  VALUES ('$nama_kategori')
                 ";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi untuk menghapus data dari database
function hapus_dataktgr($id_kategori){
    global $conn;
    $query = "DELETE FROM kategori WHERE id_kategori = $id_kategori";
    $result = mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);    
}

function search_kategori($keyword){
    global $conn;
    $query = "SELECT*FROM kategori
			WHERE id_kategori LIKE '%$keyword%' OR
            nama_kategori LIKE '%$keyword%'";
	return query($query);
}
    

?>