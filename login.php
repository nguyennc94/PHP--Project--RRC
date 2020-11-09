
<?php
require "connect.php";
session_start();
  
// Define variables and initialize with empty values
$username_err = $password_err = "";
 
// Processing form data when form is submitted
if (isset($_POST["submit"])){
 
    // Check if username is empty
    if(empty(trim($_POST["uname"]))){
        $username_err = "Please enter username.";
    } 
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
      
        $name  = $_POST['uname'];
        $pas = $_POST['password'];
        // Sanitize user input to escape HTML entities and filter out dangerous characters.
        $name= filter_input(INPUT_POST, 'uname', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $pas= filter_input(INPUT_POST, 'password', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        // Build the parameterized SQL query and bind the sanitized values to the parameters
        $query = "SELECT* 
                  FROM users 
                  WHERE username = :username
                  AND password = :password";
        $statement = $db->prepare($query);
        $statement->bindValue(':password', $pas);
        $statement->bindValue(':username', $name);
        $statement->execute();
        $user= $statement->fetchAll();
        $count= $statement->rowCount() ;

        if($count == 1 ){
                
                foreach($user as $user1){
                    $_SESSION['username'] = $user1['username'] ;   
                    $_SESSION['role'] = $user1['role'];
                    $_SESSION['userId'] = $user1['id'];
                    header("location: homepage.php");
                }                          
            } else{
               
                $password_err = "The invalid password.";
                $username_err = "The invalid username.";
            }
        }
    }
    

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>PREMIER LEAGUE</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?2" />
</head>
<body>
    <div id="wrapper1">
    <h1 id="head">English Premier League Users</h1>
    <form method="post">

    <div class="container">
        <label for="uname"><b>Username</b></label>
        <input type="text" placeholder="Enter Username" name="uname" id="uname">
        <span class="error"><?php echo $username_err?></span>

        <label for="psw"><b>Password</b></label>
        <input type="password" placeholder="Enter Password" name="password" id="password">
        <span class="error"><?php echo $password_err?></span>
    </br>
        <input id = "but" type="submit" name="submit" value="Sign in" /> 
    </div>

    
</form>
<div class="container1">
<form action="http://localhost:31337/Project/register.php" method="post">
<button id="but">Register</a></button>
</div>
</form >
    </div>
</body>
</html>
