<?php
session_start();
include '../DIMMSConfig.php';
$templateDir = $DIMMSLocation.'/itemTemplates';
$searchedTemplate = $_REQUEST['template'];
//scan through all the directories

function scanForTemplate($dir,$name)
{
	global $searchedTemplate;
	
	if ($dh = opendir($dir)){
	while (($file = readdir($dh)) !== false){
		if($file === '.' || $file === '..')
		{
			continue;
		}
		if(is_dir($dir.'/'.$file))
		{
			scanForTemplate($dir.'/'.$file,$file);
		}
		else
		{
			$templatesJson = json_decode(file_get_contents($dir.'/'.$file));	

			foreach($templatesJson  as $template){
				if($template->name === $searchedTemplate)
				{
					echo json_encode($template);
					closedir($dh);
					die();
				}
			}
		}
		
  }
  closedir($dh);

}
}

if (is_dir($templateDir)){
	scanForTemplate($templateDir,'');
}
else
{
	echo 'LOOT LIST DIRECTORY NOT A DIRECTORY';
}

echo 'LOOT LIST NOT FOUND';


?>