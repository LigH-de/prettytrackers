<?php
header("Content-type: text/plain; charset=utf-8");
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
if(($trackerfile = file("trackers.txt")) === false) die("File trackers.txt missing.");

$_trackers = array();
foreach($trackerfile as $line)
{
	if((strlen($line) > 5) && is_array($_url = parse_url($line)))
	{
		$scheme = $_url["scheme"];
		$host = $_url["host"];
		if(!empty($host))
		{
			if(!is_array($_trackers[$host])) $_trackers[$host] = array();
			$_trackers[$host][$scheme] = trim($line);
		}
	}
}
ksort($_trackers);
$_newtrackers = array();
foreach($_trackers as $host => $_urls)
{
	ksort($_urls);
	foreach($_urls as $scheme => $url)
	{
		$_newtrackers[] = $url;
	}
	$_newtrackers[] = "";
}
# file_put_contents("trackers.txt", implode(PHP_EOL, $_newtrackers));
echo implode(PHP_EOL, $_newtrackers);
?>