<?php

include 'db.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM wizyty WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: lista.php");
    } else {
        echo "Błąd usuwania.";
    }
}

?>