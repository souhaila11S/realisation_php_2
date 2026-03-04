<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

if(isset($_POST['logout'])){
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>
<?php
if($user['role'] == "administrateur"){
    echo "Bienvenue Administrateur " . $user['name'];
}
elseif($user['role'] == "formateur"){
    echo "Bienvenue Formateur " . $user['name'];
}
else{
    echo "Bienvenue Apprenant " . $user['name'];
}
?>
</h2>

<form method="POST">
    <button type="submit" name="logout">Se déconnecter</button>
</form>

</body>
</html>