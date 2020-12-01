<?php 
session_start();
require 'connect.php';
$b = $_GET['id'];
$b = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = "SELECT * 
FROM comment
WHERE id = $b";
$statement = $db->prepare($query); // Returns a PDOStatement object.
$statement->execute(); // The query is now executed.
$comment= $statement->fetchAll();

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
    <?php if(isset($_SESSION["role"])): ?>
      <?php if($_SESSION["role"] == 1): ?>
      <li><a href="new.php" >Add a team</a></li>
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
      <legend>Edit a Comment</legend>
      <?php foreach($comment as $comment1): ?>
        <p>
        <label for="name">User Name</label>
        <input name="name" id="name"  value="<?php echo $comment1['username']?>" />
      </p>
      <p>
        <label for="teamsId">Team Id</label>
        <input name="teamsId" id="teamsId" value="<?php echo $comment1['teamsId']?>"  />
      </p>
      <p>
        <label for="content">Content</label>
        <textarea name="content" id="content"><?php echo $comment1['content']?> </textarea>
      </p>
      <p>
        <input type="hidden" name="teamsid" value="<?php echo $comment1['teamsId'] ?>"/>
        <input type="hidden" name="id" value="<?php echo $comment1['id'] ?>"/>
        <input type="hidden" name="content" value="<?php echo $comment1['content'] ?>"/>
        <input type="submit" name="command" value="Disemvowel" />
        <input type="submit" name="command" value="Delete Comment" />
      </p>
    </fieldset>
  </form>
  <?php endforeach ?>
</div>
    </div> <!-- END div id="wrapper" -->
</body>
</html>
