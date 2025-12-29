<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "insta_clone");
if (!$conn) {
    die("Koneksi database gagal");
}
