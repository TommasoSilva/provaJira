<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Libreria</title>
    </head>

    <?php
    include("Connessione.php");
    $sql = "SELECT * FROM autori"; //--> va a prendere tutti i dati dalla tabella prodotti , * vuol dire seleziono tutto
    $result = $conn ->query($sql);
    ?>

    <?php
    if(isset($_POST['Bottone1'])){

        $nome = $_POST["nome"];
        $cognome = $_POST["cognome"];
        $data_nascita = $_POST["data_nascita"];
        
        $sql = "INSERT INTO autori (nome, cognome, data_nascita)
            VALUES ('$nome', '$cognome', '$data_nascita')";
    
        if(mysqli_query($conn, $sql)){
            echo "dati inseriti con successo";
           header("Location: Biblioteca.php");
        }else{
            echo "dati NON inseriti con successo";
        }
    
        
    
    
    
    }
    
    
    ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container">
<div class="card shadow-sm mb-4">
<div class="card-body">
<form method="post">
<div class="col-md-12">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control" required>
</div>
<div class="row">
<div class="col-md-6">
<label class="form-label">Cognome</label>
<input type="text" name="cognome" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Data di nascita</label>
<input type="text" name="data_nascita" class="form-control" required>
</div>
<div class="col-12 text-end">
<button type="submit" name="Bottone1" class="btn btn-primary mt-3">Aggiungi Autore</button>
</div>
</form>
</div>
</div>
</div>
</div>

<table class="table">
<thead>
    
</thead>

  <?php while ($row = $result->fetch_assoc()): ?>


                    <tr>
                        <td> <?php echo ($row['id']); ?> </td>
                        <td> <?php echo ($row['nome']); ?> </td>
                        <td> <?php echo ($row['cognome']); ?> </td>
                        <td> <?php echo ($row['data_nascita']); ?> </td>
                    </tr>
                    <?php endwhile; ?>
  <tbody>
  </table>

<?php
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
?>

<?php
    include("Connessione.php");
    $sql = "SELECT * FROM utenti"; //--> va a prendere tutti i dati dalla tabella prodotti , * vuol dire seleziono tutto
    $result = $conn ->query($sql);
    ?>

    <?php
    if(isset($_POST['Bottone3'])){

        $nome = $_POST["nome"];
        $cognome = $_POST["cognome"];
        $classe = $_POST["classe"];
        $email = $_POST["email"];
        $sql = "INSERT INTO utenti (nome, cognome, classe, email)
            VALUES ('$nome', '$cognome', '$classe', '$email')";
    
        if(mysqli_query($conn, $sql)){
            echo "dati inseriti con successo";
           header("Location: Biblioteca.php");
        }else{
            echo "dati NON inseriti con successo";
        }
    
        
    
    
    
    }
    
    
    ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container">
<div class="card shadow-sm mb-4">
<div class="card-body">
<form method="post">
<div class="col-md-12">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control" required>
</div>
<div class="row">
<div class="col-md-6">
<label class="form-label">Cognome</label>
<input type="text" name="cognome" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Classe</label>
<input type="text" name="classe" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">E-mail</label>
<input type="text" name="email" class="form-control" required>
</div>
<div class="col-12 text-end">
<button type="submit" name="Bottone3" class="btn btn-primary mt-3">Aggiungi Utente</button>
</div>
</form>
</div>
</div>
</div>
</div>

<table class="table">
<thead>
    
</thead>

  <?php while ($row = $result->fetch_assoc()): ?>


                    <tr>
                        <td> <?php echo ($row['id']); ?> </td>
                        <td> <?php echo ($row['nome']); ?> </td>
                        <td> <?php echo ($row['cognome']); ?> </td>
                        <td> <?php echo ($row['classe']); ?> </td>
                        <td> <?php echo ($row['email']); ?> </td>
                    </tr>
                    <?php endwhile; ?>
  <tbody>
  </table>

<?php
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
?>

  <?php
    include("Connessione.php");
    $sql = "SELECT * FROM libri"; //--> va a prendere tutti i dati dalla tabella prodotti , * vuol dire seleziono tutto
    $result = $conn ->query($sql);
    ?>

    <?php
    if(isset($_POST['Bottone2'])){

        $titolo = $_POST["titolo"];
        $anno = $_POST["anno"];
        $isbn = $_POST["isbn"];
        $autore_id = $_POST["autore_id"];
        $categoria = $_POST["categoria"];
        $copie_totali = $_POST["copie_totali"];
        
        $sql = "INSERT INTO libri (titolo, anno, isbn, autore_id, categoria, copie_totali)
            VALUES ('$titolo', '$anno', '$isbn', '$autore_id', '$categoria', '$copie_totali')";
    
        if(mysqli_query($conn, $sql)){
            echo "dati inseriti con successo";
           header("Location: Biblioteca.php");
        }else{
            echo "dati NON inseriti con successo";
        }
    
        
    
    
    
    }
    
    
    ?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container">
<div class="card shadow-sm mb-4">
<div class="card-body">
<form method="post">
<div class="col-md-12">
<label class="form-label">Titolo</label>
<input type="text" name="titolo" class="form-control" required>
</div>
<div class="row">
<div class="col-md-6">
<label class="form-label">Anno</label>
<input type="text" name="anno" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">ISBN</label>
<input type="text" name="isbn" class="form-control" required>
</div>
<div class="col-md-12">
<label class="form-label">ID Autore</label>
<input type="text" name="autore_id" class="form-control" required>
</div>


<div class="col-md-6">
<label class="form-label">Categoria</label>
<input type="text" name="categoria" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Copie totali</label>
<input type="text" name="copie_totali" class="form-control" required>
</div>


<div class="col-12 text-end">
<button type="submit" name="Bottone2" class="btn btn-primary mt-3">Aggiungi Libro</button>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
<table class="table">
<thead>
    
</thead>

  <?php while ($row = $result->fetch_assoc()): ?>


                    <tr>
                        <td> <?php echo ($row['id']); ?> </td>
                        <td> <?php echo ($row['titolo']); ?> </td>
                        <td> <?php echo ($row['anno']); ?> </td>
                        <td> <?php echo ($row['isbn']); ?> </td>
                        <td> <?php echo ($row['autore_id']); ?> </td>
                        <td> <?php echo ($row['categoria']); ?> </td>
                        <td> <?php echo ($row['copie_totali']); ?> </td>
                    </tr>
                    <?php endwhile; ?>
  <tbody>
  </table>

  <?php
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
//aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa
?>

<?php

include("Connessione.php");
$sql = "SELECT * FROM prestiti";
$result = $conn->query($sql);


?>

<?php
    if(isset($_POST['Bottone4'])){

        $libro_id = $_POST["libro_id"];
        $utente_id = $_POST["utente_id"];
        $data_prestito = $_POST["data_prestito"];
        $data_restituzione_prevista = $_POST["data_restituzione_prevista"];
        $data_restituzione_effettiva = $_POST["data_restituzione_effettiva"];
        
        $sql = "INSERT INTO prestiti (libro_id, utente_id, data_prestito, data_restituzione_prevista, data_restituzione_effettiva)
            VALUES ('$libro_id', '$utente_id', '$data_prestito', '$data_restituzione_prevista', '$data_restituzione_effettiva')";
    
        if(mysqli_query($conn, $sql)){
            echo "dati inseriti con successo";
           header("Location: Biblioteca.php");
           
        }else{
            echo "dati NON inseriti con successo";
        }
    
        
    
    
    
    }
    
    
    ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container">
<div class="card shadow-sm mb-4">
<div class="card-body">
<form method="post">
<div class="col-md-12">
<label class="form-label">ID Libro</label>
<input type="text" name="libro_id" class="form-control" required>
</div>
<div class="row">
<div class="col-md-6">
<label class="form-label">ID Utente</label>
<input type="text" name="utente_id" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Data di prestito</label>
<input type="text" name="data_prestito" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Restituzione prevista</label>
<input type="text" name="data_restituzione_prevista" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Restituzione effettiva</label>
<input type="text" name="data_restituzione_effettiva" class="form-control" required>
</div>
<div class="col-12 text-end">
<button type="submit" name="Bottone4" class="btn btn-primary mt-3">Aggiungi Prestito</button>
</div>
</form>
</div>
</div>
</div>
</div>

<table class="table">
<thead>
    
</thead>

  <?php while ($row = $result->fetch_assoc()): ?>


                    <tr>
                        <td> <?php echo ($row['id']); ?> </td>
                        <td> <?php echo ($row['libro_id']); ?> </td>
                        <td> <?php echo ($row['utente_id']); ?> </td>
                        <td> <?php echo ($row['data_prestito']); ?> </td>
                        <td> <?php echo ($row['data_restituzione_prevista']); ?> </td>
                        <td> <?php echo ($row['data_restituzione_effettiva']); ?> </td>
                    </tr>
                    <?php endwhile; ?>

  <tbody>
  </table>




  </html>