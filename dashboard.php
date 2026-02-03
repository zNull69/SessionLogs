<?php
require 'required.php';

// Controllo sicurezza: Se non c'è sessione, rimanda al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Gestione click sul pulsante Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    logoutUtente();
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Area Riservata</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card text-center">
        <div class="card-header">
            Benvenuto!
        </div>
        <div class="card-body">
            <h1 class="card-title">Ciao, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            <p class="card-text">Hai effettuato l'accesso con successo.</p>
            
            <a href="dashboard.php?action=logout" class="btn btn-danger">Esci (Logout)</a>
        </div>
        <div class="card-footer text-muted">
            Sessione attiva
        </div>
    </div>
</div>

</body>
</html>