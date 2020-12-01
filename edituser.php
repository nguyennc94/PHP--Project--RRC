<?php 
require 'connect.php';

$b = $_GET['id'];
$b = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = "SELECT * 
FROM users
WHERE id = $b";
$statement = $db->prepare($query); // Returns a PDOStatement object.
$statement->execute(); // The query is now executed.
$users = $statement->fetchAll();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit a team</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?1" />
</head>
<body>
    <div id="wrapper">
        <div id="header">
            <h1><a href="homepage.php">English Premier League</a></h1>
        </div> <!-- END div id="header" -->
<ul id="menu">
    <li><a href="homepage.php" >Home</a></li>
    <li><a href="categories.php" >Tournament</a></li>
    <li><a href="new.php" >Add a Team</a></li>
    <li><a href="userlist.php" >List of Users</a></li>
    <li id="log"> <a href="logout.php" >Sign out </a></li> 
</ul> <!-- END div id="menu" -->
<div id="all_teams">

  <form action="input.php" method="post">
  <?php foreach($users as $user): ?>
    <fieldset>
    <div class="container">
        <label for="uname"><b>Username</b></label>
        <input type="text" placeholder="Enter Username" name="uname" id="uname" value="<?php echo $user['username']?>" >
        
        <label for="name"><b>Fullname</b></label>
        <input type="text" placeholder="Enter Fullname" name="name" id="name" value="<?php echo $user['name']?>">
        
        <label for="role"><b>Role</b></label>
        <input type="text" placeholder="Enter Role 1 for admin or 2 for user" name="role" id="role" value="<?php echo $user['role']?>">

        <label for="password"><b>Password</b></label>
        <input type="password" placeholder="Enter Password" name="password" id="password" value="<?php echo $user['password']?>">

        <label for="password1"><b>Confirm Password</b></label>
        <input type="password" placeholder="Enter Password Again" name="password1" id="password1" value="<?php echo $user['password']?>">
        
        <input type="hidden" name="id" value="<?php echo $user['id'] ?>"/>
        <input type="submit" name="command" value="Update User" />
        <input type="submit" name="command" value="Delete User" onclick="return confirm('Did the user be no longer belong to team ?')" />
    </div>
    </fieldset>
  </form>
  <?php endforeach ?>
</div>
    </div> <!-- END div id="wrapper" -->
</body>
</html>
