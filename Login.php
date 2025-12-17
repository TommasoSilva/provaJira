<?php
session_start();
include("conn.php");
$sql = "SELECT * FROM utenti"; //--> va a prendere tutti i dati dalla tabella prodotti , * vuol dire seleziono tutto
$result = $conn ->query($sql);

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="post">
                <div class="col-md-12">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" name="Bottone1" class="btn btn-primary mt-3">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php


// Verifica della password con password_verify()
        //password_verify confronta la password in chiaro con l'hash memorizzato nel database
        if (password_verify($password, $utente["password"])) {
            $_SESSION["username"] = $utente["nome"];
            header("Location: Benvenuto.php");
        } else {
            $messaggio = "<div class='alert alert-danger mt-3'>❌ Password errata.</div>";
        }

// Cifratura della password
    //password_hash crea un hash sicuro della password:
    //$password è la password in chiaro fornita dall'utente
    //PASSWORD_DEFAULT utilizza l'algoritmo di hashing predefinito (attualmente Bcrypt)
    //PASSWORD_DEFAULT garantisce che l'algoritmo possa essere aggiornato in futuro senza modificare il codice
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

?>