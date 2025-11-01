<?php 
require 'config.php'; 
session_start();  

$message = "";  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {     
    $username = $_POST['username'];     
    $password = $_POST['password'];      

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");     
    $stmt->execute([$username]);     
    $user = $stmt->fetch();      

    if ($user && password_verify($password, $user['password'])) {         
        $_SESSION['user'] = $user['username'];         
        header("Location: admin.php"); // redirection après login         
        exit;     
    } else {         
        $message = "Nom d'utilisateur ou mot de passe incorrect.";     
    } 
} 
?>  

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login - Administration</title>
   <link rel="stylesheet" href="assets/css/style.css">
</head>
<style>
/* Style pour le formulaire de connexion admin */
.login-container {
    max-width: 400px;
    margin: 100px auto;
    padding: 40px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.login-container h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
    font-size: 28px;
    font-weight: 600;
    letter-spacing: -0.5px;
}

/* Message d'erreur */
.error-message {
    background: #fee;
    color: #c53030;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    border: 1px solid #fed7d7;
    font-size: 14px;
    text-align: center;
}

/* Style des champs de saisie */
.login-container input[type="text"],
.login-container input[type="password"] {
    width: 100%;
    padding: 15px;
    margin-bottom: 20px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    box-sizing: border-box;
    background: #f8fafc;
}

.login-container input[type="text"]:focus,
.login-container input[type="password"]:focus {
    outline: none;
    border-color: #4299e1;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
}

/* Options supplémentaires */
.extra-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    font-size: 14px;
}

.extra-options label {
    display: flex;
    align-items: center;
    color: #666;
    cursor: pointer;
}

.extra-options input[type="checkbox"] {
    margin-right: 8px;
    margin-bottom: 0;
    width: auto;
    transform: scale(1.1);
}

.extra-options a {
    color: #4299e1;
    text-decoration: none;
    transition: color 0.3s ease;
}

.extra-options a:hover {
    color: #2b6cb0;
    text-decoration: underline;
}

/* Bouton de connexion */
.login-container button {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.login-container button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.login-container button:active {
    transform: translateY(0);
}

/* Style du body pour centrer le formulaire */
body {
    margin: 0;
    padding: 20px;
     color: #b0516c;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Responsive */
@media (max-width: 480px) {
    .login-container {
        margin: 50px auto;
        padding: 30px 20px;
        max-width: 350px;
    }
    
    .extra-options {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>
<body>
    <div class="login-container">
        <h2>Connexion Admin</h2>
        <?php if($message): ?>
            <p class="error-message"><?= $message ?></p>
        <?php endif; ?>
        
        <form method="post" action="">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            <input type="password" name="password" placeholder="Mot de passe" required>

            <div class="extra-options">
                <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
                <a href="#">Mot de passe oublié ?</a>
            </div>

            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
