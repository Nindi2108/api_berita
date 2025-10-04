<?php

include "./koneksi.php";

header("content-type: application/json"); //set header nresponse json

$method = $_SERVER['REQUEST_METHOD']; //get request method

switch ($method) {
    case 'GET':
        $result = $koneksi->query("SELECT * FROM berita_db");
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);

        $judul  = $koneksi->real_escape_string($data['judul']);
        $konten = $koneksi->real_escape_string($data['konten']);


        $sql = "INSERT INTO berita_db (judul, konten) VALUES ('$judul', '$konten')";

         if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil dipublikasikan",
                "data"    => $data
            ]);

        } else {
            echo json_encode([
                "success" => false,
                "message" => "berita gagal dipublikasikan",
            ]);
        }

        break;

   case 'PUT':
    $data = json_decode(file_get_contents("php://input"), true);

    $id     = (int) $data['id'];
    $judul  = $koneksi->real_escape_string($data['judul']);
    $konten = $koneksi->real_escape_string($data['konten']);

    $sql = "UPDATE berita_db SET judul='$judul', konten='$konten' WHERE id=$id";

         if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil diperbaruhi",
                "data"    => $data
            ]);
            } else {
            echo json_encode([
                "success" => false,
                "message" => "berita gagal dipublikasikan",
            ]);
        }

        break;

    case "DELETE":
         if (isset($_GET['id'])){
            $id = (int) $_GET['id'];
        
         
         $sql = "DELETE FROM berita_db WHERE id=$id";
         
         if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil dihapus"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Berita gagal dihapus"
            ]);
        }

    } else {
        echo json_encode([
            "success" => false,
            "message" => "parameter id tidak ditemukan"
        ]);
    }
    break;

    default:
        echo json_encode([
          "succces" => false,
         "message" => "Metode tidak didukung"
    ]);
    break;
}
?> 