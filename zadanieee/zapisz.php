<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $imie_nazwisko = trim($_POST['imie_nazwisko']);
    $email = trim($_POST['email']);
    $data_wizyty = $_POST['data_wizyty'];
    $godzina_wizyty = $_POST['godzina_wizyty'];
    $usluga = $_POST['usluga'];

    if (
        empty($imie_nazwisko) ||
        empty($email) ||
        empty($data_wizyty) ||
        empty($godzina_wizyty) ||
        empty($usluga)
    ) {
        die("Wszystkie pola są wymagane.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Niepoprawny adres e-mail.");
    }

    $sql = "INSERT INTO wizyty 
    (imie_nazwisko, email, data_wizyty, godzina_wizyty, usluga)
    VALUES 
    ('$imie_nazwisko', '$email', '$data_wizyty', '$godzina_wizyty', '$usluga')";

    if (mysqli_query($conn, $sql)) {
        echo "Rezerwacja została dodana.<br><br>";
        echo "<a href='lista.php'>Zobacz listę wizyt</a>";
    } else {
        echo "Błąd: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}

?>