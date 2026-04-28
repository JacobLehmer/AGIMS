<?php
session_start();
include "standardHeader.php";

?>

<html>
<head>
  <title>Dungeons and Dragons Inventory Management System</title>
  <link rel="icon" type="image/x-icon" href="/DDIMSIcon.ico">
</head>
<body>

<?php
unset($_SESSION['currentCharacter']);
$characters = json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/characters.json"));

?>
<form action = "/character.php" method="get">
<input type="hidden" name="campaign" value="<?php echo $_SESSION['defaultCampaignName']	?>">
<?php

foreach($characters  as $character){
	?>
	<input type="submit" name="name" value="<?php echo $character->name; ?>">
	<?php
}

?>

</form>