<?php
session_start();

// Připojení k databázi
$db = new PDO("sqlite:profile.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vytvoření tabulky (pokud neexistuje)
$db->exec("CREATE TABLE IF NOT EXISTS interests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
)");

// =====================
// PŘIDÁNÍ
// =====================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add"])) {
    $name = trim($_POST["name"]);

    if ($name === "") {
        $_SESSION["msg"] = "Pole nesmí být prázdné.";
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO interests (name) VALUES (?)");
            $stmt->execute([$name]);
            $_SESSION["msg"] = "Zájem byl přidán.";
        } catch (PDOException $e) {
            $_SESSION["msg"] = "Tento zájem už existuje.";
        }
    }

    header("Location: index.php");
    exit;
}

// =====================
// MAZÁNÍ
// =====================
if (isset($_GET["delete"])) {
    $stmt = $db->prepare("DELETE FROM interests WHERE id = ?");
    $stmt->execute([$_GET["delete"]]);

    $_SESSION["msg"] = "Zájem byl odstraněn.";

    header("Location: index.php");
    exit;
}

// =====================
// EDITACE
// =====================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit"])) {
    $id = $_POST["id"];
    $name = trim($_POST["name"]);

    if ($name === "") {
        $_SESSION["msg"] = "Pole nesmí být prázdné.";
    } else {
        try {
            $stmt = $db->prepare("UPDATE interests SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            $_SESSION["msg"] = "Zájem byl upraven.";
        } catch (PDOException $e) {
            $_SESSION["msg"] = "Tento zájem už existuje.";
        }
    }

    header("Location: index.php");
    exit;
}

// =====================
// NAČTENÍ DAT
// =====================
$stmt = $db->query("SELECT * FROM interests ORDER BY id DESC");
$interests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>IT Profil 6.0</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: auto; }
        input, button { padding: 8px; margin: 5px 0; }
        ul { list-style: none; padding: 0; }
        li { margin: 10px 0; }
    </style>
</head>
<body>

<h1>Moje zájmy</h1>

<?php
if (isset($_SESSION["msg"])) {
    echo "<p><strong>" . $_SESSION["msg"] . "</strong></p>";
    unset($_SESSION["msg"]);
}
?>

<!-- Přidání -->
<form method="POST">
    <input type="text" name="name" placeholder="Nový zájem">
    <button type="submit" name="add">Přidat</button>
</form>

<hr>

<ul>
<?php foreach ($interests as $i): ?>
    <li>
        <form method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?= $i['id'] ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($i['name']) ?>">
            <button name="edit">Upravit</button>
        </form>

        <a href="?delete=<?= $i['id'] ?>" onclick="return confirm('Opravdu smazat?')">Smazat</a>
    </li>
<?php endforeach; ?>
</ul>

</body>
</html>
