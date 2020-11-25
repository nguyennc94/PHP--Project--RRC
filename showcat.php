<?php    
    session_start();
    require 'connect.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Welcome a New Team Joining the League</title>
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
    <?php if(isset($_SESSION["role"])): ?>
    <?php if($_SESSION["role"] == 1): ?>
    <li><a href="new.php" >Add a Team</a></li>
    <li><a href="userlist.php" >List of Users</a></li>
    <?php endif ?>
    <?php endif ?>
    <?php if(isset($_SESSION["username"])): ?>
    <li id="log"> <a href="logout.php" >Sign out </a></li> 
    <?php endif ?>
</ul> <!-- END div id="menu" -->
<div id="all_teams">
  <form action="input.php" method="post">
    <fieldset>
      <legend> Edit the exsiting tournament</legend>
      <p>
      
        <label for="league">Tournament Name</label>
        <input name="league" id="league" value="<?php echo $_GET['leaguename']?>"/>
        <input type="hidden" name="tname" value="<?php echo $_GET['leaguename'] ?>"/>
      </p>
    
      <p>
        <input type="submit" name="command" value="Update a Tournament" />
      </p>
    </fieldset>
  </form>
</div>
        
        </div>
    </body>
  </html>