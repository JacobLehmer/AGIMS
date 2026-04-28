<?php

$itemTemplatesDir =  $DIMMSLocation.'/itemTemplates';

function scanItemDir($dir,$name)
{
	?>
	<li><span class="listCaret directory" onclick="toggleCaret(this);"><?php echo $name ?></span>
	<ul class="nestedList">
	<?php
	if ($dh = opendir($dir)){
    while (($file = readdir($dh)) !== false){
		if($file === '.' || $file === '..')
		{
			continue;
		}
		if(is_dir($dir.'/'.$file))
		{
			scanItemDir($dir.'/'.$file,$file);
		}
		else
		{
			$itemTemplateJson = json_decode(file_get_contents($dir.'/'.$file));
			?>
		
		<div class="standardBackground" data-unrefreshedFilename='<?php echo $dir.'/'.$file?>' >
		<li><span class="refreshSpan" onclick="refreshJavascriptObjectItem(this);"></span> <input class="filenameInput" type='text' value='<?php echo $file?>' ></input></li>
		<?php
				
		foreach($itemTemplateJson  as $template){
		?>
		<li><span class="listCaret objectName" onclick="toggleCaret(this);"><?php echo $template->name ?></span>
		<ul class="nestedList">
			<?php
			foreach ($template as $key => $value) {
				?>
				<li class="standardBackground listItemContent"><input class="inputkey" type="text"   value='<?php echo $key ?>'/><span class="spacer" ></span> 
				<input class="inputvalue" type="text" <?php if($key === 'name'){ ?> onchange="updateSpanName(this)" <?php } ?>  value='<?php echo $value ?>' ></input>
				</li>
				<?php
			}
			?>
			<li class="standardBackground"><span class="addtemplateField" onclick="addTemplateField(this);"> Add</span></li>
			
			
		</ul></li>
		
		<?php
			}
			?>
		<li class="standardBackground"><span class="addtemplateField" onclick="addTemplateJsonObject(this);"> Add</span></li>
			
			</div><?php
		}	
    }
	?>
	<li class="standardBackground"><span class="addtemplateField" onclick="addNewFileTemplate(this);" data-directory=<?php echo $dir ?>> Add File</span></li>
	<li class="standardBackground"><span class="addtemplateField" onclick="addNewDirectory(this);" data-directory=<?php echo $dir ?>> Add Directory</span></li>

	<?php
    closedir($dh);
  }
  ?></ul></li><?php
}

if (is_dir($itemTemplatesDir)){
	?><ul class="listTop"><?php
	scanItemDir($itemTemplatesDir,'Templates');
	?></ul><?php
}
else
{
	?>
	<label class="alert"> No Item Templates Found at <?php echo  $itemTemplatesDir ?> </label>
	<?php
}

?>
