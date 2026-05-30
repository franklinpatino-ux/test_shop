<?php session_start(); 
include "connection.php"; 
$error = ""; 
if($_SERVER['REQUEST_METHOD'] == 'POST'){ 
    $username = $_POST['username']; 
    $password = $_POST['password']; 
    $query = "SELECT * FROM users 
    WHERE username=? AND password=?"; 
    $stmt = $conn->prepare($query); 
    $stmt->execute([$username, $password]); 
    if($stmt->rowCount() > 0){ 
        $_SESSION['user'] = $username; 
        header("Location: index.php"); e
        xit(); 
        }else{ 
            $error = "Usuario incorrecto"; 
            } 
            } 
        ?> 
        <!DOCTYPE html> 
        <html> 
            <head> 
                <title>Login</title> 
                <link rel="stylesheet" href="style.css"> 
            </head> 
            <body> 
                <div class="login-container"> 
                    <h2>Iniciar Sesión</h2> 
                    <form method="POST"> 
                        <input type="text" name="username" placeholder="Usuario" required> 
                        <input type="password" name="password" placeholder="Contraseña" required> 
                        <button type="submit"> Ingresar </button> 
                    </form> 
                    <p> 
                        <?php echo $error; 
                        ?> 
                    </p> 
                </div> 
            </body> 
            </html>