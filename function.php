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

    $id_buku = $data['id_buku'];
    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $tanggal_input = date('Y-m-d');{
    }



    $query = "INSERT INTO buku (id_buku, judul_buku, penulis, penerbit, tahun_terbit, tanggal_input)
                  VALUES ('$id_buku', '$judul_buku', '$penulis', '$penerbit', '$tahun_terbit', '$tanggal_input')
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


    $id_buku = $data['id'];
    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $tanggal_input = date('Y-m-d');{
    }


    $query = "UPDATE buku SET
                id_buku = '$id_buku',
                judul_buku = '$judul_buku',
                penulis = '$penulis',
                penerbit = '$penerbit',
                tahun_terbit = '$tahun_terbit',
                tanggal_input = '$tanggal_input'
              WHERE id_buku = $id_buku
             ";


     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn);
}


// fungsi untuk mencari data
function search_data($keyword){
    global $conn;
    $query = "SELECT * FROM buku WHERE 
                judul_buku LIKE '%$keyword%' OR 
                penulis LIKE '%$keyword%' OR 
                penerbit LIKE '%$keyword%'";
    return query($query);
}


// if (isset($_GET["keyword"])) {
//     $keyword = $_GET["keyword"];

//     $buku = query("
//         SELECT * FROM buku 
//         WHERE 
//         nama_produk LIKE '%$keyword%' OR
//         kategori LIKE '%$keyword%' OR
//         deskripsi LIKE '%$keyword%' OR
//         id_produk LIKE '%$keyword%'
//     ");
// } else {
//     // Jika tidak mencari, tampilkan semua data
//     $produk = query("SELECT * FROM produk");
// }

// fungsi untuk register
function register($data){
    global $conn;


    $username = strtolower($data['username']);
    $email = $data['email'];
    $password = mysqli_real_escape_string($conn, $data['password']);


    // query untuk ngecek username yang diinputkan oleh user di database
    $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    $result = mysqli_fetch_assoc($query);


    if($result != NULL){
        return "Username sudah terdaftar!";
    }

{
    }


    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);


    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");


    return true;
}

// fungsi untuk login
function login($data){
    global $conn;


    $username = $data['username'];
    $password = $data['password'];


    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);


    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);


        if(password_verify($password, $row['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            return true;
        } else {
           
            return "Password salah!";
        }


    }else{
        return "Username tidak terdaftar!";
    }
}


?>
