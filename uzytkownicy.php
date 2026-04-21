<?php
$conn = new mysqli("localhost", "root", "", "nocturne_games");
?>

<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nocturne Games</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

    <header>
        <h1>Nocturne Games</h1>
        <nav>
        <ul>
            <li><a href="glowny.html">Strona główna</a></li>
            <li><a href="katalog.php">Gry</a></li>
            <li><a href="https://wiki.leagueoflegends.com/en-us/Nocturne">O nas</a></li>
            <li><a href="uzytkownicy.php">Użytkownicy</a></li>
            <li><a href="logowanie.php">Wyloguj się</a></li>
        </ul>
        </nav>
    </header>

    <main>
    <h2>Lista użytkowników</h2>

    <?php
    $conn = new mysqli("localhost", "root", "", "nocturne_games");

    if ($conn->connect_error) {
        die("Błąd połączenia: " . $conn->connect_error);
    }

    $sql = "SELECT nazwa, mail, data_utworzenia FROM uzytkownicy";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<table cellpadding='10'>";
        echo "<tr><th>Nazwa</th><th>Email</th><th>Data utworzenia</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nazwa']) . "</td>";
            echo "<td>" . htmlspecialchars($row['mail']) . "</td>";
            echo "<td>" . htmlspecialchars($row['data_utworzenia']) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Brak użytkowników w bazie.</p>";
    }

    $conn->close();
    ?>
</main>

    <footer>
        <p>Rozpalamy noc Twojego relaksu — gry na wyciągnięcie ręki.</p>
        <p>&copy; 2026 Nocturne Games. <a href="polityka_prywatnosci.pdf">Polityka prywatności.</a></p>
    </footer>
    
</body>
</html>