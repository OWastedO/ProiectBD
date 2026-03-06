<?php
require 'db.php';
session_start();

$nume = ''; $adresa = ''; $telefon = ''; $email = '';
$edit_state = false;
$id_to_edit = 0;

// INSERT
if (isset($_POST['save'])) {
    $sql = "INSERT INTO Editura (nume, adresa, telefon, email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_POST['nume'], $_POST['adresa'], $_POST['telefon'], $_POST['email']]);
    header('Location: gestiune_edituri.php');
}

// UPDATE
if (isset($_POST['update'])) {
    $sql = "UPDATE Editura SET nume=?, adresa=?, telefon=?, email=? WHERE EdituraID=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_POST['nume'], $_POST['adresa'], $_POST['telefon'], $_POST['email'], $_POST['id']]);
    header('Location: gestiune_edituri.php');
}

// DELETE
if (isset($_GET['delete'])) {
    // Atenție: Dacă editura are cărți, SQL Server va da eroare de Foreign Key.
    // E normal la un proiect simplu, sau poți șterge întâi cărțile.
    try {
        $stmt = $conn->prepare("DELETE FROM Editura WHERE EdituraID = ?");
        $stmt->execute([$_GET['delete']]);
    } catch (Exception $e) {
        echo "<script>alert('Nu poți șterge editura! Are cărți asociate.');</script>";
    }
    header('Location: gestiune_edituri.php');
}

// PRELUARE DATE PENTRU EDITARE
if (isset($_GET['edit'])) {
    $edit_state = true;
    $id_to_edit = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM Editura WHERE EdituraID = ?");
    $stmt->execute([$id_to_edit]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $nume = $row['nume']; $adresa = $row['adresa']; $telefon = $row['telefon']; $email = $row['email'];
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Gestiune Edituri</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f7fa; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        input { width: 100%; padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #8B4513; color: white; }
        .btn { cursor: pointer; padding: 10px; color: white; border: none; border-radius: 4px; }
        .btn-save { background-color: #28a745; }
        .btn-update { background-color: #ffc107; color: black; }
        .btn-back { background-color: #6c757d; text-decoration: none; display: inline-block; margin-bottom: 15px;}
    </style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="btn btn-back">← Înapoi</a>
    <h2>Gestiune Edituri</h2>

    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo $id_to_edit; ?>">
        <label>Nume:</label> <input type="text" name="nume" value="<?php echo $nume; ?>" required>
        <label>Adresa:</label> <input type="text" name="adresa" value="<?php echo $adresa; ?>">
        <label>Telefon:</label> <input type="text" name="telefon" value="<?php echo $telefon; ?>">
        <label>Email:</label> <input type="email" name="email" value="<?php echo $email; ?>">
        
        <?php if ($edit_state): ?>
            <button type="submit" name="update" class="btn btn-update">Actualizează</button>
            <a href="gestiune_edituri.php">Anulează</a>
        <?php else: ?>
            <button type="submit" name="save" class="btn btn-save">Adaugă</button>
        <?php endif ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nume</th>
                <th>Telefon</th>
                <th>Email</th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $stmt = $conn->query("SELECT * FROM Editura");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td><?php echo $row['nume']; ?></td>
                    <td><?php echo $row['telefon']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <a href="gestiune_edituri.php?edit=<?php echo $row['EdituraID']; ?>">Modifică</a> | 
                        <a href="gestiune_edituri.php?delete=<?php echo $row['EdituraID']; ?>" onclick="return confirm('Sigur?')">Șterge</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>