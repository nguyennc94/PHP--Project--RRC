<?php 
require 'authentication.php';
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
    <li><a href="newpost.php" class='active'>New Post</a></li>
</ul> <!-- END div id="menu" -->
<div id="all_blogs">
  <form action="inputnewpost.php" method="post">
    <fieldset>
      <legend>Out New Team</legend>
      <p>
        <label for="team">Team</label>
        <input name="team" id="team" />
      </p>
      <p>
        <label for="match">Match</label>
        <input name="match" id="match" />
      </p>
      <p>
        <label for="date">Data of Match</label>
        <input name="date" id="date" />
      </p>
      <p>
        <label for="position">position</label>
        <input name="position" id="position" />
      </p>
      <p>
        <label for="description">Description</label>
        <textarea name="description" id="description"></textarea>
      </p>
      <p>
        <input type="submit" name="command" value="Create" />
      </p>
    </fieldset>
  </form>
</div>
        
        </div>