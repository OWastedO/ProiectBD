<?php
session_start();
// Dacă intri fără login, te trimite înapoi. Poți comenta linia asta cât testezi.
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Proiect</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f7fa; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: white; padding: 30px; border-radius: 15px; text-align: center; border-top: 5px solid #8B4513; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn { display: inline-block; padding: 10px 20px; background: #8B4513; color: white; text-decoration: none; border-radius: 5px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📚 Panou Control</h2>
            <div>Utilizator: <?php echo $_SESSION['user']; ?> | <a href="index.php" style="color:red;">Ieșire</a></div>
        </div>

        <div class="grid">
            <div class="card">
                <h3>🏢 Gestiune Edituri</h3>
                <p>Adaugă, Modifică, Șterge Edituri</p>
                <a href="gestiune_edituri.php" class="btn">Deschide</a>
            </div>

            <div class="card">
                <h3>📖 Gestiune Cărți</h3>
                <p>Adaugă, Modifică, Șterge Cărți</p>
                <a href="gestiune_carti.php" class="btn">Deschide</a>
            </div>

            <div class="card" style="grid-column: span 2; border-top-color: #2980b9;">
                <h3>📊 Rapoarte (Cerința Interogări)</h3>
                <p>JOIN-uri și Funcții Complexe</p>
                <a href="rapoarte.php" class="btn" style="background: #2980b9;">Vezi Rapoarte</a>
            </div>
        </div>
    </div>
</body>
</html>