<?php

require "connect.php";
 
// Define variables and initialize with empty values
$captcha_err = $role_err = $fullname_err = $username_err = $password_err = $confirm_password_err = "";
 
// Processing form data when form is submitted
if (isset($_POST["submit"])){
 
    // Validate username
    if(empty(trim($_POST["uname"]))){
        $username_err = "Please enter a username.";
    } else{
        if(!empty($_POST['uname'])){
        $name  = $_POST['uname'];
        
        // Sanitize user input to escape HTML entities and filter out dangerous characters.
        $name= filter_input(INPUT_POST, 'uname', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        // Build uery and bind the sanitized values to the parameters
        $query = "SELECT* 
                  FROM users 
                  WHERE username = :username";
        $statement = $db->prepare($query);
        $statement->bindValue(':username', $name);
        $statement->execute();
        $count= $statement->rowCount() ;
        if($count == 1 ){
            $username_err = "This username is already taken.";
        }    

    }
    }

    
    // Validate password
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";   
    } else{
        $password = trim($_POST["password"]);
    }

    // Validate role
    if(empty(trim($_POST["role"]))){
        $role_err = "Please enter a role.";   
    }

    // Validate fullname
    if(empty(trim($_POST["name"]))){
        $fullname_err = "Please enter your name.";   
    }
    
    // Validate confirm password
    if(empty(trim($_POST["password1"]))){
        $confirm_password_err = "Please confirm password.";     
    } else{
        $confirm_password = trim($_POST["password1"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }
  

    
    // Check input errors before inserting in database
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err) && empty($fullname_err) && empty($role_err)){
        
        $uname = $_POST['uname'];
        $name = $_POST['name'];
        $role = $_POST['role'];
        $password = $_POST['password'];
        $password_hash = password_hash($password, PASSWORD_DEFAULT);


      // Sanitize user input to escape HTML entities and filter out dangerous characters
        $uname= filter_input(INPUT_POST, 'uname', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $name= filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $role= filter_input(INPUT_POST, 'role', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $password= filter_input(INPUT_POST, 'password', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        // Build the parameterized SQL query and bind sanitized values to the parameters
        $query     = "INSERT INTO users (name, username, password, role) values (:name, :username, :password, :role)";
        $statement = $db->prepare($query);   
        $statement->bindValue(':name', $name);
        $statement->bindValue(':username', $uname);
        $statement->bindValue(':password', $password_hash);
        $statement->bindValue(':role', $role);
  
        // Execute the INSERT prepared statement.
        $statement->execute();

        // Determine the primary key of the inserted row.
        $insert_id = $db->lastInsertId();
        
        // Back to homepage
        header("Location: http://localhost:31337/Project/login.php") ;
    }
    
   
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PREMIER LEAGUE</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?1" />
</head>
<body>
    <div id="wrapper1">
    <form method="post">

    <div class="container">
        <label for="uname"><b>Username</b></label>
        <input type="text" placeholder="Enter Username" name="uname" id="uname" >
        <span class="error"><?php echo $username_err?></span>

        <label for="name"><b>Fullname</b></label>
        <input type="text" placeholder="Enter Fullname" name="name" id="name" >
        <span class="error"><?php echo $fullname_err ?></span>

        <label for="role"><b>Role</b></label>
        <input type="text" placeholder="Enter Role 1 for admin or 2 for user" name="role" id="role" >
        <span class="error"><?php echo $role_err ?></span>

        <label for="password"><b>Password</b></label>
        <input type="password" placeholder="Enter Password" name="password" id="password" >
        <span class="error"><?php echo $password_err ?></span>

        <label for="password1"><b>Confirm Password</b></label>
        <input type="password" placeholder="Enter Password Again" name="password1" id="password1">
        <span class="error"><?php echo $confirm_password_err ?></span>


    <br>
         <input id = "but" type="submit" name="submit" value="Register" />
    </div>

    
</form>
    </div>
</body>
</html>
