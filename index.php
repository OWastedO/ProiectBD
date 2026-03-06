<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digitală - Sistem Edituri</title>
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

        .library-card {
            background: white;
            border-radius: 15px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.5);
            padding: 50px 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .library-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #8B4513, #D2691E, #CD853F);
        }

        .library-logo {
            margin-bottom: 40px;
        }

        .book-icon {
            font-size: 60px;
            color: #8B4513;
            margin-bottom: 15px;
            filter: drop-shadow(0 5px 15px rgba(139, 69, 19, 0.3));
        }

        .library-logo h1 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .library-logo .subtitle {
            font-size: 14px;
            color: #7f8c8d;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
        }

        .library-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .library-input:focus {
            outline: none;
            border-color: #8B4513;
            background: white;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        .library-input::placeholder {
            color: #adb5bd;
        }

        .library-btn {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .library-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 69, 19, 0.3);
        }

        .library-btn:active {
            transform: translateY(0);
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e9ecef;
        }

        .feature-item {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-3px);
        }

        .feature-icon {
            font-size: 20px;
            color: #8B4513;
            margin-bottom: 8px;
        }

        .feature-text {
            font-size: 12px;
            color: #495057;
            font-weight: 500;
        }

        .copyright {
            margin-top: 25px;
            color: #6c757d;
            font-size: 12px;
        }

        .book-decoration {
            position: absolute;
            opacity: 0.1;
            font-size: 120px;
            z-index: 0;
        }

        .book-1 { top: -30px; left: -30px; color: #8B4513; }
        .book-2 { bottom: -30px; right: -30px; color: #D2691E; }

        @media (max-width: 480px) {
            .library-card {
                padding: 30px 20px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="library-card">
        <div class="book-decoration book-1">📚</div>
        <div class="book-decoration book-2">📖</div>
        
        <div class="library-logo">
            <div class="book-icon">📚</div>
            <h1>Biblioteca Digitală</h1>
            <div class="subtitle">Sistem de Evidență Edituri</div>
        </div>
        
        <form method="post" action="login.php" id="loginForm">
            <div class="form-group">
                <label class="form-label">Utilizator</label>
                <input type="text" name="username" class="library-input" 
                       placeholder="Introduceți numele de utilizator" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Parolă</label>
                <input type="password" name="password" class="library-input" 
                       placeholder="Introduceți parola" required>
            </div>
            
            <button type="submit" class="library-btn">
                Acces Sistem
            </button>
        </form>
        
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <div class="feature-text">Rapoarte Edituri</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📈</div>
                <div class="feature-text">Analiză Vânzări</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔍</div>
                <div class="feature-text">Căutare Avansată</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🛡️</div>
                <div class="feature-text">Securitate Date</div>
            </div>
        </div>
        
        <div class="copyright">
            &copy; 2024 Biblioteca Digitală. Toate drepturile rezervate.
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let valid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = '#dc3545';
                    input.style.background = '#fff5f5';
                } else {
                    input.style.borderColor = '#e9ecef';
                    input.style.background = '#f8f9fa';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Vă rugăm să completați toate câmpurile obligatorii.');
            }
        });

        // Efect de focus îmbunătățit
        document.querySelectorAll('.library-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.background = 'white';
                this.style.borderColor = '#8B4513';
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.style.background = '#f8f9fa';
                    this.style.borderColor = '#e9ecef';
                }
            });
        });
    </script>
</body>
</html>