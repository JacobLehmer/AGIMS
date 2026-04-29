<!DOCTYPE html>
<html>
<head>
  <link href='https://fonts.googleapis.com/css?family=MedievalSharp' rel='stylesheet'>
  <link rel="stylesheet" href="../styles/medevalNotebook_Responsive.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body>

<?php
session_start();
if(isset($_SESSION['currentCharacter']))
{
	?>
	<div class="gridDisplayRow">
		<form action="/character.php">
		<input type="submit" value="Back To Inventory"></input>
		<input type="hidden" name="name" value="<?php echo $_SESSION['currentCharacter']->name ?>"></input>
		</form>
	</div>
	<?php
}
?>


<h1>Introduction</h1>
<p>
    This game is an attempt to speed up normal TTRPG combat, by making the turns simpler, and hopefully make the combat more fun. This is an asymmetric game wherein the players are facing Units composed of a minimum of a single model up to any number. A unit may compose of 5 goblins for instance. A unit will take their turn at once, but during movement each model has to stay within 2 inches to remain cohesive. If the unit loses cohesion, the smaller group runs off the battlefield. It is the GM's choice which model is removed when a unit takes damage. Some abilities can change this.
</p>
<h1>Dice Rolling</h1>
    <ul class="normalList">
        <li>Game is a d6 system </li>
        <li>d6 d3 and d2 are all normal six sided dice, a d3 is 1,2 on a d6 is 1, 3,4 is a 2 and 5,6 is 3. A d2 1,2,3 is 1 and 4,5,6 is 2</li>
        <li>Game uses roll under for determining checks. I.E. To succeed in a check of a 5 difficulty, you need to roll under a 5. These checks are based on your characters attributes.</li>
    </ul>
<h1>Combat</h1>
	<ul class="normalList">

        <li> The game requires models, each model has a base. 
        </li>
		<li> <b>Engagement</b> To be within melee range the bases have to be within one inch. This 1 inch around the base is the engagement. Some creatures have larger than 1 inch, effects and abilities can change this engagement zone. Moving through engagement triggers effects.
        </li>
		<li><b>Movement</b>  Everything has movement as specified on the stat block in inches. Models can only move up to their movement in any combinations of line segments as measured with tape measure. Under normal circumstances models cannot move through other models. 
        </li>
		<li> <b>Wounds</b>  Everything has health specified in wounds, any damage will remove one wound. Larger damage will remove more. The number of wounds is specified in the stat block.
        </li>
		<li> <b>Attacking</b>  An attack can be taken on your turn, the type of attack is a choice. When an attack is made a d6 is rolled and the appropriate attack stat is consulted, if successful, this is a hit. Once a hit is made the target makes the appropriate save. AP reduces the save of the target. AP can completely negate a save if the save is brought too low. 
        </li>
		<li> <b>Restrictions</b>  Ranged attacks cannot be made while in hostile engagement. Some abilities can change this. Ranged attacks can be made while allies are in engagement with you.
        </li>
		<li> <b>Turn Order</b>  All players and all NPC units place a unique dice into an opaque container, and the GM will draw one. It is that unit or players turn at that point. Some abilities will allow for multiple dice in the bag, for multiple turns a round or to have a higher probability to go sooner. 
        </li>
		<li> <b>Magic</b> Magical spells use <i>Whats</i>. The spell describes how many <i>Whats</i> it takes. Magical Cantrips do not take <i>Whats</i>. Wearing anything beyond clothes causes spells to use an additional <i>What</i>. Armor levels are listed in the character creation section.
		</li>
	</ul>
<h2>Cover</h2>
<p>
    Cover is not optional. If something is in the way of a ranged target, there is a 50\% chance that the obstacle will be hit instead of the target. This is one layer of cover. This is performed by first rolling a ranged attack and if the ranged attack will hit, roll a d2. If the d2 is 2 the target is hit, otherwise the cover is hit, and the cover will take damage. Cover can be friends or foe. Don't shoot your friends.
</p>
<p>
    Friendly targets within engagement are not counted as cover to friendly shots. This also applies to static cover as well. Friends and static cover do not hamper shooting.
</p>
<p>
    Cover stacks. More obstacles means more layers. Each subsequent layer repeats the cover calculation. for example if there are 2 rocks in front of your target, first calculate if you will hit, then roll a d2 to see if you hit the first rock, a 1 will cause you to hit the first rock. If you roll a 2 then you make the calculation again for the second rock or the target.
</p>
<p>
    Intentionally taking cover behind something static, a choice during the movement phase, counts as 2 layers of cover. Intentionally using someone as cover, friendly or foe counts as two layers of cover. Using a specific fortification like an arrow loop counts as 3 layers of cover. These choices can stack. 
</p>
<h2>Specific Melee Attacks</h2>
<ul class="normalList">
        <li> <b>Standing Attack</b> A simple standing attack. Attack a unit within engagement range.
        </li>
		<li> <b>Charge Attack</b> Violently charge into a unit. If an enemy unit is 6 inches away or less attempt a charge by rolling a d6 the distance of that result is the distance you have to move towards the charge target. If the result of the charge roll places you within engagement of the target then the charge is successful, even if the charge roll is more than needed. If the charge is not successful you must move the distance rolled towards the target. A charge attack always has one AP and one additional damage to the target.
        </li>
		<li> <b>Cleave Attack</b> Fancy footwork allows attacking multiple targets at once. When a cleave attack is performed the attacker must move one inch while remaining within engagement of at least one model. The distance moved has to be in a line without backtracking. For each model that started in engagement of the attacker, each model that moved through engagement with the attacker, and each model the attacker ends near a standing attack is performed. 
        </li>
		<li> <b>Disengage</b> Disengage the target. The attacker moves backward out of engagement with the attacker, to a maximum of 2 inches, performing a light attack. A light attack is similar to a standing attack but never has AP.
		</li>
</ul>    
<h1>Character Creation</h1>
<p>
    Character creation is performed by rolling stats for each of the three columns (offensive, saves, and peaceful), for each column roll 4 d3 and add one to each number, these values are then able to be distributed to the column at will. Speed is the agility save in inches plus four. Wounds is the body save. Carry Weight is  Different stats affect what traits can be taken and their respective power. At level one, a player is able to take 2 combat traits from the trait list and 2 non-combat traits. Each level players can pick another trait.
</p>

</body>