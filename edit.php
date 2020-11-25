<?php 
session_start();
require 'connect.php';

$b = $_GET['id'];
$b = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = "SELECT * 
FROM teams
WHERE id = $b";
$statement = $db->prepare($query); // Returns a PDOStatement object.
$statement->execute(); // The query is now executed.
$team= $statement->fetchAll();

$query1 = "SELECT * 
FROM tournament";
$statement1 = $db->prepare($query1); // Returns a PDOStatement object.
$statement1->execute(); // The query is now executed.
$tour= $statement1->fetchAll();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit a team</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?3" />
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
      <legend>Edit a Team</legend>
      <?php foreach($team as $team1): ?>
        <p>
        <label for="team">Team</label>
        <input name="team" id="team"  value="<?php echo $team1['teamname']?>" />
      </p>
      <p>
        <label for="match">Match</label>
        <input name="match" id="match" value="<?php echo $team1['matches']?>"  />
      </p>
      <p>
        <label for="date">Date of Match</label>
        <input name="date" id="date" value="<?php echo $team1['dateOfMatch']?>" />
      </p>
      <p>
        <label for="position">Position</label>
        <input name="position" id="position" value="<?php echo $team1['position']?>" />
      </p>
      
        <p id="label">Select competitions for the team</p> 
            <!--Using multiple to select multiple value-->
            <select name = "tour[]" multiple size = 6>   
                <?php foreach($tour as $tour1): ?>
                <option value = "<?php echo $tour1['leaguename'] ?>"><?php echo $tour1['leaguename'] ?></option> 
                <?php endforeach ?>
            </select> 
               
      <p>
        <label for="description">Description</label>
        <textarea name="description" id="description"><?php echo $team1['description']?> </textarea>
      </p>
      <p>
        <input type="hidden" name="id" value="<?php echo $team1['id'] ?>"/>
        <input type="submit" name="command" value="Update" />
        <input type="submit" name="command" value="Delete" onclick="return confirm('Did the team be no longer belong to English Premier League ?')" />
      </p>
    </fieldset>
  </form>
  <?php endforeach ?>
</div>
    </div> <!-- END div id="wrapper" -->
    <script src="ckeditor5-build-classic/ckeditor.js"></script>
    <script>
    ClassicEditor.create(document.getElementById('description'));
    </script>
</body>
</html>
