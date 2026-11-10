<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
session_start();
if (!isset($_SESSION['success'])) {
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation - Armoni</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #000;
            color: #fff;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }
        .container {
            padding: 40px;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 300;
        }
        p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.8;
        }
        .btn {
            background: #fff;
            color: #000;
            padding: 12px 30px;
            text-decoration: none;
            border: none;
            font-size: 14px;
            cursor: pointer;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Demande envoyée</h1>
        <p>Nous vous recontactons sous 48h.</p>
        <a href="../../index.php" class="btn">Retour</a>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "../../index.php";
        }, 5000);
    </script>
</body>
</html>
<?php
unset($_SESSION['success']);
?>