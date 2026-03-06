<?php
session_start();
require 'db.php'; // Includem conexiunea comună

$loginSuccess = false;
$user = '';

// Procesare formular
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    
    if (!empty($user) && !empty($pass)) {
        try {
            // Folosind $conn din db.php
            $stmt = $conn->query("SELECT Username, Password FROM Users");
            $allUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($allUsers as $dbUser) {
                // Verificare simplă (recomandat hash în producție, dar ok pentru laborator)
                if (trim($dbUser['Username']) === $user && trim($dbUser['Password']) === $pass) {
                    $loginSuccess = true;
                    // SALVĂM UTILIZATORUL ÎN SESIUNE
                    $_SESSION['user'] = $user; 
                    break;
                }
            }
        } catch (PDOException $e) {
            die("Eroare la interogare: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $loginSuccess ? 'Acces Autorizat - Biblioteca Digitală' : 'Acces Respins - Biblioteca Digitală'; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Georgia', 'Times New Roman', serif;
        }

        body {
            background: 
                linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="books" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><rect fill="%23f8f9fa" x="0" y="0" width="20" height="20"/><path fill="%23e9ecef" d="M5,5 L15,5 L15,15 L5,15 Z M6,6 L6,14 L14,14 L14,6 Z M7,7 L13,7 L13,9 L7,9 Z M7,10 L13,10 L13,12 L7,12 Z"/></pattern></defs><rect fill="url(%23books)" width="100" height="100"/></svg>');
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .result-card {
            background: white;
            border-radius: 15px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.5);
            padding: 50px 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            position: relative;
        }

        .result-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, 
                <?php echo $loginSuccess ? '#27ae60, #2ecc71' : '#e74c3c, #c0392b'; ?>);
        }

        .status-icon {
            font-size: 80px;
            margin-bottom: 25px;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
        }

        .status-title {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .status-message {
            font-size: 18px;
            color: #7f8c8d;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 25px 0;
            border-left: 4px solid #8B4513;
        }

        .user-info strong {
            color: #2c3e50;
            font-size: 18px;
        }

        .action-buttons {
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 8px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
            color: white;
        }

        .btn-secondary {
            background: white;
            color: #8B4513;
            border-color: #8B4513;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.3);
        }

        .system-info {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 14px;
            color: #6c757d;
        }

        .book-stack {
            position: absolute;
            opacity: 0.1;
            font-size: 100px;
        }

        .book-left { top: 20px; left: 20px; }
        .book-right { bottom: 20px; right: 20px; }
    </style>
</head>
<body>
    <div class="result-card">
        <div class="book-stack book-left">📚</div>
        <div class="book-stack book-right">📖</div>
        
        <div class="status-icon">
            <?php echo $loginSuccess ? '✅' : '❌'; ?>
        </div>
        
        <h1 class="status-title">
            <?php echo $loginSuccess ? 'Acces Autorizat' : 'Acces Respins'; ?>
        </h1>
        
        <div class="status-message">
            <?php if ($loginSuccess): ?>
                Bine ați venit în sistemul Biblioteca Digitală pentru gestionarea editurilor
            <?php else: ?>
                Autentificarea a eșuat. Vă rugăm să verificați datele de acces.
            <?php endif; ?>
        </div>
        
        <?php if ($loginSuccess): ?>
            <div class="user-info">
                <strong>Editor:</strong> <?php echo htmlspecialchars($user); ?><br>
                <strong>Data acces:</strong> <?php echo date('d.m.Y H:i'); ?>
            </div>
        <?php endif; ?>
        
        <div class="action-buttons">
            <?php if ($loginSuccess): ?>
                <a href="dashboard.php" class="btn btn-primary">Acces Dashboard</a>
            <?php else: ?>
                <a href="index.php" class="btn btn-primary">Încercare din nou</a>
            <?php endif; ?>
        </div>
        
        <div class="system-info">
            Biblioteca Digitală Pro v1.0 • Sistem de evidență edituri • <?php echo date('Y'); ?>
        </div>
    </div>
</body>
</html>