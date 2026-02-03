<?php
    session_start(); // Avvia la sessione PHP

    // Funzione di Registrazione
    function registraUtente($conn, $username, $email, $password) {
        // Pulizia input
        $user = $conn->real_escape_string($username);
        $mail = $conn->real_escape_string($email);
        // Hashing della password
        $pwd_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utenti (username, email, password) VALUES ('$user', '$mail', '$pwd_hash')";

        if ($conn->query($sql) === TRUE) {
            return "Registrazione avvenuta con successo! Ora puoi accedere.";
        } else {
            return "Errore: " . $conn->error;
        }
    }

    // Funzione di Login
    function loginUtente($conn, $email, $password,) {
        $mail = $conn->real_escape_string($email);
        
        $sql = "SELECT id, username, password FROM utenti WHERE email = '$mail'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            // Verifica se la password inserita corrisponde all'hash nel DB
            if (password_verify($password, $row['password'])) {
                // Setta le variabili di sessione
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];

                header("Location: dashboard.php");
                exit();
            } else {
                return "Password errata.";
            }
        } else {
            return "Nessun utente trovato con questa email.";
        }
    }

    // Funzione di Logout
    function logoutUtente() {
        // Rimuove tutte le variabili di sessione
        session_unset();
        // Distrugge la sessione
        session_destroy();

        // Cancella il cookie settando la scadenza al passato
        if (isset($_COOKIE['user_login'])) {
            setcookie("user_login", "", time() - 3600, "/");
        }

        // Reindirizza al login
        header("Location: login.php");
        exit();
    }

    // Controllo automatico per Login tramite Cookie (se la sessione è scaduta ma il cookie c'è)
    function checkCookieLogin($conn) {
        if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_login'])) {
            $id = $conn->real_escape_string($_COOKIE['user_login']);
            $sql = "SELECT id, username FROM utenti WHERE id = '$id'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header("Location: dashboard.php"); // Auto-login e redirect
                exit();
            }
        }
    }
?>