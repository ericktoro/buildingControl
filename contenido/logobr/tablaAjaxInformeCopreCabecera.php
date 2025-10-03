<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
     
	 if (isset($_REQUEST['capitulo']))
     {
          $capitulo = $_REQUEST['capitulo'];
         // print $capitulo;
     }
	 if (isset($_REQUEST['partida']))
     {
          $partida = $_REQUEST['partida'];
         // partida;
     }
	 if (isset($_REQUEST['columna']))
     {
          $columna = $_REQUEST['columna'];
         // columna;
     }
     
?>
<div id="div1"><?=$capitulo;?> - <?=$partida;?> - <?=$columna;?></div>


<?php      
     
}

?>