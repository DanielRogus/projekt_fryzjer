<?php
include 'db.php';

$sql = "SELECT * FROM wizyty ORDER BY data_wizyty ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista wizyt</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <nav>
        <ul>
            <li><a href="index.php">Strona główna</a></li>
            <li><a href="rezerwacja.php">Rezerwacja</a></li>
            <li><a href="lista.php">Lista wizyt</a></li>
        </ul>
    </nav>
</header>

<div class="container">

    <h1>Lista zarezerwowanych wizyt</h1>

    <table>

        <tr>
            <th>ID</th>
            <th>Imię i nazwisko</th>
            <th>Email</th>
            <th>Data</th>
            <th>Godzina</th>
            <th>Usługa</th>
            <th>Usuń</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['imie_nazwisko']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['data_wizyty']; ?></td>
            <td><?php echo $row['godzina_wizyty']; ?></td>
            <td><?php echo $row['usluga']; ?></td>

            <td>
                <a class="delete-btn" href="usun.php?id=<?php echo $row['id']; ?>">
                    Usuń
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>