<?
//$base2->debug=true;
$id_get=$_GET['id_get'];

$script_body='onload="vaciarTemporalAnalisis('.$id_get.'); refrescarTablaAnalisisPrecio('.$id_get.')"';

$contenido.='<div id="analisisPrecio"></div>';


?>