<?php
include_once("bootstrap.inc.php");

if (!@$_SESSION["userID"])
{
  header("Location: ".ROOT_URL."login");
  exit();
}

if (!$isAdmin)
{
  header("Location: ".ROOT_URL);
  exit();
}

$TITLE = "admin";
$BODYCLASS = "admin";
include_once("header.inc.php");


$items = SQLLib::SelectRows("SELECT * FROM admins");
echo "<h2>Current admins/moderators</h2>\n";
echo "<table id='adminAdminList'>\n";
foreach($items as $item)
{
  if (!$item->name && $sceneID)
  {
    if($data = $sceneID->User($item->sceneID))
    {
      SQLLib::UpdateRow("admins",array("name"=>$data["user"]["display_name"]),"sceneID=".(int)$item->sceneID);
      $item->name = $data["user"]["display_name"];
    }
  }
  printf("<tr>\n");
  printf("  <td>%s</td>\n",_html($item->name));
  printf("</tr>\n");
}
echo "</table>\n";

include_once("footer.inc.php");
?>