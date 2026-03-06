<?php
require 'db.php';
session_start();

// Verificare securitate
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$titlu = ''; $an = ''; $pret = ''; 
$editura_id = ''; $categorie_id = '';
$edit_state = false;
$id_to_edit = 0;

// --- 1. ADĂUGARE CARTE (INSERT) ---
if (isset($_POST['save'])) {
    $sql = "INSERT INTO Carte (titlu, an_aparitie, pret, EdituraID, CategorieID) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    // Ordinea parametrilor trebuie să corespundă cu cea din SQL
    try {
        $stmt->execute([
            $_POST['titlu'], 
            $_POST['an'], 
            $_POST['pret'], 
            $_POST['editura_id'], 
            $_POST['categorie_id']
        ]);
        header('Location: gestiune_carti.php');
    } catch (PDOException $e) {
        echo "Eroare: " . $e->getMessage();
    }
}

// --- 2. ACTUALIZARE CARTE (UPDATE) ---
if (isset($_POST['update'])) {
    $sql = "UPDATE Carte SET titlu=?, an_aparitie=?, pret=?, EdituraID=?, CategorieID=? WHERE CarteID=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $_POST['titlu'], 
        $_POST['an'], 
        $_POST['pret'], 
        $_POST['editura_id'], 
        $_POST['categorie_id'],
        $_POST['id']
    ]);
    header('Location: gestiune_carti.php');
}

// --- 3. ȘTERGERE CARTE (DELETE) ---
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM Carte WHERE CarteID = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: gestiune_carti.php');
}

// --- 4. PREGĂTIRE EDITARE ---
if (isset($_GET['edit'])) {
    $edit_state = true;
    $id_to_edit = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM Carte WHERE CarteID = ?");
    $stmt->execute([$id_to_edit]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $titlu = $row['titlu'];
    $an = $row['an_aparitie'];
    $pret = $row['pret'];
    $editura_id = $row['EdituraID'];
    $categorie_id = $row['CategorieID'];
}

// --- PRELUARE LISTE PENTRU DROPDOWN ---
// Avem nevoie de lista de edituri și categorii ca să le afișăm în formular
$edituri = $conn->query("SELECT EdituraID, nume FROM Editura")->fetchAll(PDO::FETCH_ASSOC);
$categorii = $conn->query("SELECT CategorieID, denumire FROM Categorie")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Gestiune Cărți</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f7fa; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #8B4513; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 10px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; color: white; margin-top: 10px; }
        .btn-save { background: #27ae60; }
        .btn-update { background: #e67e22; }
        .btn-back { background: #7f8c8d; text-decoration: none; display: inline-block; margin-bottom: 15px; }

        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #8B4513; color: white; }
    </style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="btn btn-back">← Înapoi la Dashboard</a>
    <h2>📚 Gestiune Cărți</h2>

    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo $id_to_edit; ?>">
        
        <div class="form-grid">
            <div class="form-group">
                <label>Titlu Carte</label>
                <input type="text" name="titlu" value="<?php echo $titlu; ?>" required>
            </div>
            
            <div class="form-group">
                <label>An Apariție</label>
                <input type="number" name="an" value="<?php echo $an; ?>" required>
            </div>

            <div class="form-group">
                <label>Preț (RON)</label>
                <input type="number" step="0.01" name="pret" value="<?php echo $pret; ?>" required>
            </div>

            <div class="form-group">
                <label>Editura</label>
                <select name="editura_id" required>
                    <option value="">-- Alege Editura --</option>
                    <?php foreach ($edituri as $ed): ?>
                        <option value="<?php echo $ed['EdituraID']; ?>" 
                            <?php if($ed['EdituraID'] == $editura_id) echo 'selected'; ?>>
                            <?php echo $ed['nume']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Categorie</label>
                <select name="categorie_id" required>
                    <option value="">-- Alege Categoria --</option>
                    <?php foreach ($categorii as $cat): ?>
                        <option value="<?php echo $cat['CategorieID']; ?>" 
                            <?php if($cat['CategorieID'] == $categorie_id) echo 'selected'; ?>>
                            <?php echo $cat['denumire']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <?php if ($edit_state): ?>
            <button type="submit" name="update" class="btn btn-update">Actualizează Carte</button>
            <a href="gestiune_carti.php" style="margin-left:10px; text-decoration:none; color:red;">Anulează</a>
        <?php else: ?>
            <button type="submit" name="save" class="btn btn-save">Adaugă Carte</button>
        <?php endif ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Titlu</th>
                <th>An</th>
                <th>Preț</th>
                <th>Editura</th>
                <th>Categorie</th> <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Aici facem un JOIN ca să vedem numele editurii, nu ID-ul ei
            $sql_show = "SELECT c.*, e.nume as NumeEditura, cat.denumire as NumeCategorie 
                         FROM Carte c 
                         LEFT JOIN Editura e ON c.EdituraID = e.EdituraID
                         LEFT JOIN Categorie cat ON c.CategorieID = cat.CategorieID";
            $stmt = $conn->query($sql_show);
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td><?php echo $row['titlu']; ?></td>
                    <td><?php echo $row['an_aparitie']; ?></td>
                    <td><?php echo $row['pret']; ?> Lei</td>
                    <td><?php echo $row['NumeEditura']; ?></td>
                    <td><?php echo $row['NumeCategorie']; ?></td>
                    <td>
                        <a href="gestiune_carti.php?edit=<?php echo $row['CarteID']; ?>" style="color:blue;">Edit</a> | 
                        <a href="gestiune_carti.php?delete=<?php echo $row['CarteID']; ?>" onclick="return confirm('Ștergi cartea?')" style="color:red;">Șterge</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>