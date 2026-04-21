<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'nocturne_games');

$conn->set_charset("utf8");

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: logowanie.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $nazwa = trim($_POST['nazwa']);
    $haslo = trim($_POST['haslo']);

    $stmt = $conn->prepare("SELECT id, haslo FROM uzytkownicy WHERE nazwa = ?");
    $stmt->bind_param("s", $nazwa);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hash);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($haslo, $hash)) {
        $_SESSION['user_id'] = $id;
        $_SESSION['nazwa'] = $nazwa;
        header("Location: glowny.html");
        exit();
    } else {
        $error = "Niepoprawne dane logowania.";
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $nazwa = trim($_POST['nazwa']);
    $mail = trim($_POST['mail']);
    $haslo = trim($_POST['haslo']);

    $check = $conn->prepare("SELECT id FROM uzytkownicy WHERE nazwa = ? OR mail = ?");
    $check->bind_param("ss", $nazwa, $mail);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Użytkownik o takiej nazwie lub mailu już istnieje.";
    } else {
        $hash = password_hash($haslo, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO uzytkownicy (nazwa, mail, haslo) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nazwa, $mail, $hash);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['nazwa'] = $nazwa;
            header("Location: glowny.html");
            exit();
        } else {
            $error = "Nie udało się utworzyć konta.";
        }
        $stmt->close();
    }
    $check->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <title>Nocturne Games</title>
    <link rel="stylesheet" href="styl1.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>
    <main>
        <h2>Witaj w portalu ogłoszeniowym Nocturne Games!</h2>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <div class="formularze">
            <form action="logowanie.php" method="post" class="formularz">
                <h3>Zaloguj się</h3>
                <input type="text" name="nazwa" placeholder="Nazwa użytkownika" required>
                <input type="password" name="haslo" placeholder="Hasło" required>
                <button type="submit" name="login">Zaloguj</button>
            </form>

            <form action="logowanie.php" method="post" class="formularz">
                <h3>Utwórz nowe konto</h3>
                <input type="text" name="nazwa" placeholder="Nazwa użytkownika" required>
                <input type="email" name="mail" placeholder="Adres e-mail" required>
                <input type="password" name="haslo" placeholder="Hasło" required>
                <button type="submit" name="register">Zarejestruj się</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy;2026 Nocturne Games. <a href="regulamin.html">Regulamin portalu.</a></p>
    </footer>
</body>
</html>
