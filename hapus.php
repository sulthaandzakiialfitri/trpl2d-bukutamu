<?php
include "koneksi.php";
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "DELETE FROM tamu WHERE id = $id";
        $sql = $koneksi->query($query);
        if ($sql) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($koneksi);
        }
    } else {
        echo "ID not provided.";
    }