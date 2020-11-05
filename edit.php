<?php 
require 'connect.php';
require 'authentication.php';
$b = $_GET['id'];
$query = "SELECT * 
FROM league
WHERE id = $b";
$statement = $db->prepare($query); // Returns a PDOStatement object.
$statement->execute(); // The query is now executed.
$league= $statement->fetchAll();

?>


<!DOCTYPE html>
<html>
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
    <li><a href="new.php" >Add a Team</a></li>
</ul> <!-- END div id="menu" -->
<div id="all_teams">

  <form action="input.php" method="post">
    <fieldset>
      <legend>Edit a Team</legend>
      <?php foreach($league as $league1): ?>
        <p>
        <label for="team">Team</label>
        <input name="team" id="team"  value="<?php echo $league1['teams']?>" />
      </p>
      <p>
        <label for="match">Match</label>
        <input name="match" id="match" value="<?php echo $league1['matches']?>"  />
      </p>
      <p>
        <label for="date">Date of Match</label>
        <input name="date" id="date" value="<?php echo $league1['dateOfMatch']?>" />
      </p>
      <p>
        <label for="position">Position</label>
        <input name="position" id="position" value="<?php echo $league1['position']?>" />
      </p>
      <p>
        <label for="description">Description</label>
        <textarea name="description" id="description"><?php echo $league1['description']?> </textarea>
      </p>
      <p>
        <input type="hidden" name="id" value="<?php echo $league1['id'] ?>"/>
        <input type="submit" name="command" value="Update" />
        <input type="submit" name="command" value="Delete" onclick="return confirm('Did the team be no longer belong to English Premier League ?')" />
      </p>
    </fieldset>
  </form>
  <?php endforeach ?>
</div>
    </div> <!-- END div id="wrapper" -->
</body>
</html>
