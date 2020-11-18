<?php 
session_start();

?>


<!DOCTYPE html>
<html>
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
      <legend> New League is coming</legend>
      <p>
        <label for="league">Tournament Name</label>
        <input name="league" id="league" />
      </p>
      <p> 
            <h4>SELECT TEAMS ARE GOING TO JOIN TO THE COMPETITION</h4> 
              
            <select name = 'teamcategories[]' multiple size = 20>   
                <option value = 'Liverpool'>Liverpool</option> 
                <option value = 'Leicester City'>Leicester City</option> 
                <option value = 'Tottenham Hostpur '>Tottenham Hostpur</option> 
                <option value = 'Everton'>Everton </option> 
                <option value = 'Southampton'>Southampton</option> 
                <option value = 'Wolverhampton Wanderers'>Wolverhampton Wanderers</option> 
                <option value = 'Chelsea'> Chelsea</option>
                <option value = 'Aston Villa'>Aston Villa</option>
                <option value = 'Arsenal'>Arsenal </option>
                <option value = 'Manchester City'>Manchester City </option>
                <option value = 'Newcastle United'>Newcastle United </option>
                <option value = 'Leeds United'>Leeds United </option>
                <option value = 'Crystal Palace'>Crystal Palace </option>
                <option value = 'West Ham United'>West Ham United </option>
                <option value = 'Manchester United'>Manchester United </option>
                <option value = 'Brighton and Hove Albion'>Brighton and Hove Albion </option>
                <option value = 'Fulham'>Fulham </option>
                <option value = 'West Bromwich Albion'>West Bromwich Albion </option>
                <option value = 'Sheffield United'>Sheffield United </option>
                <option value = 'Burnley'>Burnley</option>
            </select> 
      </p>
      <p>
    </br>   
    
        <input type="submit" name="command" value="Add a Tournament" />
      </p>
    </fieldset>
  </form>
</div>
        
        </div>