<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

// --- PRELUARE VARIABILE ---

// 1. Parametru pentru SIMPLU (Anul)
$an_simplu = isset($_GET['an_simplu']) ? trim($_GET['an_simplu']) : ''; 

// 2. Parametru pentru COMPLEX (Preț Maxim)
// Dacă nu este setat, punem 1000 implicit
$pret_maxim = (isset($_GET['pret_maxim']) && is_numeric($_GET['pret_maxim'])) ? $_GET['pret_maxim'] : 1000; 
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Rapoarte Proiect</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f7fa; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { background: white; padding: 20px; margin-bottom: 30px; border-radius: 10px; border-left: 5px solid #2980b9; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h2 { text-align:center; color: #2c3e50; margin-bottom: 30px;}
        h3 { color: #2c3e50; font-size: 18px; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; display: flex; justify-content: space-between; align-items: center;}
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        
        .filters { background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; gap: 20px; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .filter-group { display: flex; flex-direction: column; }
        input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { padding: 10px 20px; background: #8B4513; color: white; border: none; border-radius: 5px; cursor: pointer; height: 100%; margin-top: auto;}
        .btn-back { background: #7f8c8d; text-decoration: none; display: inline-block; margin-bottom: 15px; color: white; padding: 10px; border-radius: 5px;}
    </style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="btn-back">← Înapoi la Dashboard</a>
    <h2>📊 Rapoarte Finale</h2>
    
    <form method="get" class="filters">
        <div class="filter-group">
            <label>🔎 Filtru Simplu (An Apariție):</label>
            <input type="text" name="an_simplu" placeholder="ex: 1940" value="<?php echo htmlspecialchars($an_simplu); ?>">
        </div>
        <div class="filter-group">
            <label>💰 Filtru Complex (Preț Maxim):</label>
            <input type="number" name="pret_maxim" step="0.01" placeholder="ex: 50" value="<?php echo htmlspecialchars($pret_maxim); ?>">
        </div>
        <div class="filter-group">
            <label>&nbsp;</label>
            <button type="submit" class="btn">Aplică Filtrele</button>
        </div>
        <div class="filter-group">
            <label>&nbsp;</label>
            <a href="rapoarte.php" class="btn" style="background:#7f8c8d; text-align:center; padding-top:10px; text-decoration:none;">Reset</a>
        </div>
    </form>

    <div class="card" style="border-left-color: #3498db;">
        <h3>1. Catalog Complet</h3>
        <table>
            <tr><th>Titlu</th><th>An</th><th>Preț</th><th>Editura</th><th>Categorie</th></tr>
            <?php
            $sql = "SELECT c.titlu, c.an_aparitie, c.pret, e.nume as Editura, cat.denumire as Categorie 
                    FROM Carte c
                    LEFT JOIN Editura e ON c.EdituraID = e.EdituraID
                    LEFT JOIN Categorie cat ON c.CategorieID = cat.CategorieID";
            
            if ($an_simplu != '') {
                $sql .= " WHERE c.an_aparitie = '$an_simplu'";
            }
            
            $stmt = $conn->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $ed = $row['Editura'] ? $row['Editura'] : '-';
                $cat = $row['Categorie'] ? $row['Categorie'] : '-';
                echo "<tr><td>{$row['titlu']}</td><td>{$row['an_aparitie']}</td><td>{$row['pret']}</td><td>{$ed}</td><td>{$cat}</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #3498db;">
        <h3>2. Autorii Cărților</h3>
        <table>
            <tr><th>Carte</th><th>Autor</th><th>Procent</th></tr>
            <?php
            $stmt = $conn->query("SELECT c.titlu, a.nume, a.prenume, ac.procent_vanzari FROM Carte c JOIN Autor_Carte ac ON c.CarteID = ac.CarteID JOIN Autor a ON ac.AutorID = a.AutorID");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>{$row['titlu']}</td><td>{$row['nume']} {$row['prenume']}</td><td>{$row['procent_vanzari']}%</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #3498db;">
        <h3>3. Disponibilitate în Librării</h3>
        <table>
            <tr><th>Librărie</th><th>Oraș</th><th>Carte</th><th>Preț Raft</th></tr>
            <?php
            $stmt = $conn->query("SELECT l.nume, l.oras, c.titlu, lc.pret_librarie FROM Librarie l JOIN Librarie_Carte lc ON l.LibrarieID = lc.LibrarieID JOIN Carte c ON lc.CarteID = c.CarteID");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>{$row['nume']}</td><td>{$row['oras']}</td><td>{$row['titlu']}</td><td>{$row['pret_librarie']}</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #3498db;">
        <h3>4. Edituri și Cărțile lor</h3>
        <table>
            <tr><th>Editura</th><th>Carte</th></tr>
            <?php
            $stmt = $conn->query("SELECT e.nume, c.titlu FROM Editura e LEFT JOIN Carte c ON e.EdituraID = c.EdituraID ORDER BY e.nume");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>{$row['nume']}</td><td>" . ($row['titlu'] ? $row['titlu'] : '-') . "</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #3498db;">
        <h3>5. Cărți pe Categorii</h3>
        <table>
            <tr><th>Categorie</th><th>Descriere</th><th>Titlu Carte</th></tr>
            <?php
            $stmt = $conn->query("SELECT cat.denumire, cat.descriere, c.titlu FROM Categorie cat JOIN Carte c ON cat.CategorieID = c.CategorieID");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>{$row['denumire']}</td><td>{$row['descriere']}</td><td>{$row['titlu']}</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #3498db;">
        <h3>6. Autori în Librării</h3>
        <table>
            <tr><th>Librărie</th><th>Autor Vândut</th></tr>
            <?php
            $stmt = $conn->query("SELECT DISTINCT l.nume as Librarie, a.nume as Autor FROM Librarie l JOIN Librarie_Carte lc ON l.LibrarieID = lc.LibrarieID JOIN Carte c ON lc.CarteID = c.CarteID JOIN Autor_Carte ac ON c.CarteID = ac.CarteID JOIN Autor a ON ac.AutorID = a.AutorID");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>{$row['Librarie']}</td><td>{$row['Autor']}</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #8e44ad;">
        <h3>1. Edituri Accesibile</h3>
        <p>Afișează editurile care au publicat cărți sub <?php echo htmlspecialchars($pret_maxim); ?> RON.</p>
        
        <table>
            <tr><th>Nume Editură</th></tr>
            <?php
            $pret_safe = floatval($pret_maxim);
            $sql = "SELECT nume FROM Editura 
                    WHERE EdituraID IN (
                        SELECT EdituraID FROM Carte WHERE pret < " . $pret_safe . "
                    )";
            
            $stmt = $conn->query($sql);
            $gasit = false;
            
            if ($stmt) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $gasit = true;
                    echo "<tr><td>{$row['nume']}</td></tr>";
                }
            }
            
            if (!$gasit) {
                echo "<tr><td style='color:red;'>Nicio editură găsită cu cărți sub $pret_safe RON.</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #8e44ad;">
        <h3>2. Preț Mediu per Categorie</h3>
        <table>
            <tr><th>Categorie</th><th>Preț Mediu</th></tr>
            <?php
            $sql = "SELECT cat.denumire, 
                           (SELECT AVG(c.pret) FROM Carte c WHERE c.CategorieID = cat.CategorieID) as PretMediu 
                    FROM Categorie cat";
            $stmt = $conn->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $medie = $row['PretMediu'] ? number_format($row['PretMediu'], 2) : "0.00";
                echo "<tr><td>{$row['denumire']}</td><td>{$medie} Lei</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #8e44ad;">
        <h3>3. Cărți Scumpe (Peste medie)</h3>
        <table>
            <tr><th>Titlu</th><th>Preț</th></tr>
            <?php
            $sql = "SELECT titlu, pret FROM Carte 
                    WHERE pret > (SELECT AVG(pret) FROM Carte)";
            $stmt = $conn->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>{$row['titlu']}</td><td>{$row['pret']} Lei</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card" style="border-left-color: #8e44ad;">
        <h3>4. Valoare Stoc Librării</h3>
        <table>
            <tr><th>Librărie</th><th>Valoare Totală</th></tr>
            <?php
            $sql = "SELECT l.nume, 
                           (SELECT SUM(lc.pret_librarie) FROM Librarie_Carte lc WHERE lc.LibrarieID = l.LibrarieID) as ValoareTotala
                    FROM Librarie l";
            $stmt = $conn->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $val = $row['ValoareTotala'] ? number_format($row['ValoareTotala'], 2) : "0.00";
                echo "<tr><td>{$row['nume']}</td><td>{$val} Lei</td></tr>";
            }
            ?>
        </table>
    </div>

</div>
</body>
</html>