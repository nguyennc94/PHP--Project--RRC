<?php    
    session_start();
    require 'connect.php';

    $query = "SELECT * 
    FROM users";
    $statement = $db->prepare($query); // Returns a PDOStatement object.
    $statement->execute(); // The query is now executed.
    $users= $statement->fetchAll();

?>




<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Our User</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?2" />
</head>
<body>
    <div id="wrapper">
        <div id="header">
            <h1><a href="homepage.php">English Premier League Users</a></h1>
        </div>
<ul id="menu">
    <li><a href="homepage.php" >Home</a></li>
    <li><a href="categories.php" >Tournament</a></li>
    <li><a href="new.php" >Add a Team</a></li>
    <li><a href="userlist.php" >List of Users</a></li>
    <li id="log"> <a href="logout.php" >Sign out </a></li> 
</ul> 
    <div id="all_teams">
  
        <div class="teams_list">
        <?php foreach($users as $user): ?>
            <h2><a href="edituser.php?id=<?php echo $user['id']?>"><?php echo $user['username'] ?></a></h2>
        <?php endforeach ?>
        </br>
        <button><a href="newuser.php?">Add a user</a> </button>  
    </div>
    </div>
    </div> 
</body>
</html>