<?php
session_start();

$conn = new mysqli("localhost", "root", "", "nocturne_games");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dodaj'])) {
    $tytul = $_POST['tytul'];
    $opis = $_POST['opis'];
    $cena = $_POST['cena'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO ogloszenia (tytul, opis, cena, user_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $tytul, $opis, $cena, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: katalog.php");
    exit();
}

if (isset($_GET['kup'])) {
    $id = $_GET['kup'];
    $user_id = $_SESSION['user_id'];

    $check = $conn->prepare("SELECT user_id FROM ogloszenia WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->bind_result($owner);
    $check->fetch();
    $check->close();

    if ($owner != $user_id) {
        $stmt = $conn->prepare("UPDATE ogloszenia SET sprzedane = 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        header("Location: katalog.php");
        exit();
    }
}

$result = $conn->query("SELECT * FROM ogloszenia ORDER BY data_dodania DESC");
?>

<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <title>Nocturne Games</title>
    <link rel="stylesheet" href="style.css">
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

<h2>Dodaj ogłoszenie</h2>

<form method="POST">
    <input type="text" name="tytul" placeholder="Tytuł" required><br>
    <textarea name="opis" placeholder="Opis" required></textarea><br>
    <input type="number" step="0.01" name="cena" placeholder="Cena" required><br>
    <button type="submit" name="dodaj">Dodaj</button>
</form>

<hr>

<h2>Ogłoszenia</h2>

<div class="ogloszenia">

<?php while($row = $result->fetch_assoc()): ?>

<div class="ogloszenie">
    <h3><?php echo $row['tytul']; ?></h3>
    <p><?php echo $row['opis']; ?></p>
    <p class="cena"><?php echo $row['cena']; ?> zł</p>

    <?php
    if ($row['user_id'] == $_SESSION['user_id']) {
        echo "<p class='twoje'>Twoje ogłoszenie</p>";
    } elseif ($row['sprzedane'] == 1) {
        echo "<p class='sprzedane'>SPRZEDANE</p>";
    } else {
        echo "<a class='kup' href='katalog.php?kup=".$row['id']."'>Kup</a>";
    }
    ?>
</div>

<?php endwhile; ?>

</div>

</main>

<footer>
        <p>Rozpalamy noc Twojego relaksu — gry na wyciągnięcie ręki.</p>
        <p>&copy; 2026 Nocturne Games. <a href="polityka_prywatnosci.pdf">Polityka prywatności.</a></p>
    </footer>

</body>
</html>