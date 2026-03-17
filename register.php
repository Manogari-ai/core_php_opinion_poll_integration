<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = [
        "email"=>$email,
        "password"=>$password
    ];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "http://127.0.0.1:8001/api/register/");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);

    curl_close($ch);

    if($response === false){
        $error = "API connection failed";
    }else{

        $result = json_decode($response,true);

        if(isset($result['user_id'])){

            $_SESSION['user_id'] = $result['user_id'];

            header("Location: index.php");
            exit;

        }else{

            $error = $result['error'] ?? "Register failed";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<button type="submit">Register</button>

</form>

<?php
if(isset($error)){
    echo "<p style='color:red;'>".$error."</p>";
}
?>

<p>Already have account? <a href="login.php">Login</a></p>

</body>
</html>