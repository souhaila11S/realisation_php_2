<?php
session_start();

$users = [
    ["name"=>"Ahmed","password"=>"admin123","role"=>"administrateur","active"=>true],
    ["name"=>"Sara","password"=>"pass456","role"=>"formateur","active"=>true],
    ["name"=>"Leila","password"=>"test789","role"=>"apprenant","active"=>false],
    ["name"=>"Alae","password"=>"test309","role"=>"apprenant","active"=>true]
];

$message = "";

if(isset($_POST['login'])){

    $name = $_POST['name'];
    $password = $_POST['password'];
    $found = false;

    foreach($users as $user){

        if($user['name'] == $name && $user['password'] == $password){

            $found = true;

            if($user['active'] == false){
                $message = "⛔ Compte désactivé";
            }else{
                $_SESSION['user'] = $user;
                header("Location: dashboard.php");
                exit();
            }
        }
    }

    if(!$found){
        $message = "❌ Identifiants incorrects";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Page d'authentification</h2>

<form method="POST">
    <label for="">Name :</label><br>
    <input type="text" name="name" required><br><br>
    <label for="">Password :</label><br>
    <input type="password" name="password"  required><br><br>
    <button type="submit" name="login">Se connecter</button>
</form>

<p><?php echo $message; ?></p>

</body>
</html>