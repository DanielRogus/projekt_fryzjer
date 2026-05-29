<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezerwacja wizyty</title>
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

    <h1>Formularz rezerwacji</h1>

    <form action="zapisz.php" method="POST">

        <label>Imię i nazwisko</label>
        <input type="text" name="imie_nazwisko" required>

        <label>Adres e-mail</label>
        <input type="email" name="email" required>

        <label>Data wizyty</label>
        <input type="date" name="data_wizyty" required>

        <label>Godzina wizyty</label>
        <input type="time" name="godzina_wizyty" required>

        <label>Rodzaj usługi</label>

        <select name="usluga" required>
            <option value="Strzyżenie">Strzyżenie</option>
            <option value="Koloryzacja">Koloryzacja</option>
        </select>

        <button type="submit">Zarezerwuj</button>

    </form>

</div>

</body>
</html>