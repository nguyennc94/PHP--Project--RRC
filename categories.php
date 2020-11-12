<?php 
session_start();
require 'connect.php';

   
    $query = "SELECT * 
    FROM tournament";
    $statement = $db->prepare($query); // Returns a PDOStatement object.
    $statement->execute(); // The query is now executed.
    $tour= $statement->fetchAll();


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>PREMIER LEAGUE</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?1" />
</head>
<body>
    <div id="wrapper">
        <div id="header">
            <h1><a href="homepage.php">Welcome To The Best Scoccer League In The World </a></h1>
        </div> 
        <ul id="menu">  
            <li><a href="homepage.php">Home</a></li>
            <li><a href="categories.php" >Tournament</a></li>
            <?php if(isset($_SESSION["role"])): ?>
            <?php if($_SESSION["role"] == 1): ?>
            <li><a href="new.php" >Add a team</a></li>
            <li><a href="userlist.php" >List of Users</a></li>
            <?php endif ?>
            <?php endif ?> 
            <?php if(isset($_SESSION["username"])): ?>
            <span id="wel"> Welcome Back <?php echo $_SESSION["username"] ?></span><li id="log"> <a href="logout.php" >Sign out </a></li> 
            <?php endif ?>
            <?php if(!isset($_SESSION["username"])): ?>
            <li id="log"> <a href="login.php" >Sign in </a></li>
            <?php endif ?>
        </ul> 
        <div id="all_teams">
        
        <?php foreach($tour as $tour1): ?>
        <div class="teams_list">
            <h2><a href="showleague.php?leaguename=<?php echo $tour1['leaguename']?>"><?php echo $tour1['leaguename'] ?></a></h2>
            
        </div>
        <?php endforeach ?>
        <form action="newtournament.php" method="post">
        <?php if(isset($_SESSION["role"])): ?>
        <?php if($_SESSION["role"] == 1): ?>
            </br> 
            <input type="submit" name="command" value="Add a Tournament" />
        <?php endif ?>
        <?php endif ?> 
        </form>
    </div>
    
    </div>
</body>
</html>
