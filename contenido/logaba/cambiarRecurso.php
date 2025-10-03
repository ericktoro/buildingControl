<?php


$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$detalle_solicitud_id = $_GET['detalle_solicitud_id'];
$idProceso = $_GET['idProceso'];
if($idProceso>0){
	
$script_body='onload="refrescarTablaCambiarRecurso(1)"';
$contenido.='
<input name="" type="hidden" id="detalle_solicitud_id" value="'.$detalle_solicitud_id.'" />
<input name="" type="hidden" id="idProceso" value="'.$idProceso.'" />
<fieldset>
<legend>Cambiar Recurso</legend>
	<table align="center">
	<tr>
		<td align="left">Nombre :</td>
		<td align="left"><input name="" type="text"   id="buscar"></td>
		<td align="left"><input name="" type="button" value="Buscar" onclick="refrescarTablaCambiarRecurso(1)"></td>
	</tr>
	</table>
<br>
<div id="div_ajax">




</div>
</fieldset>';
}
?>
