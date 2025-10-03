<?php
$solicitudmaterial_id = $_GET['solicitudmaterial_id'];
$detallesolicitudmaterial_id = $_GET['detallesolicitudmaterial_id'];
$recurso_nombre = $_GET['recurso_nombre'];
$detallesolicitudmaterial_cantidad = $_GET['detallesolicitudmaterial_cantidad'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$contenido='
<br><br>

<input name="" type="hidden" id="solicitudmaterial_id" value="'.$solicitudmaterial_id.'">
<input name="" type="hidden" id="detallesolicitudmaterial_id" value="'.$detallesolicitudmaterial_id.'">
<input name="" type="hidden" id="recurso_nombre" value="'.$recurso_nombre.'">
<input name="" type="hidden" id="detallesolicitudmaterial_cantidad" value="'.$detallesolicitudmaterial_cantidad.'">
<input name="" type="hidden" id="usuario" value="'.$nombreUsuario.'">

<table width="100%" align="center">    
	<tr>
		<td align="left">Comentario :</td>
		
		<td align="left"><textarea name="" cols="30" rows="6" id="comentario"></textarea></td>
	</tr>
	<tr height="25">
		<td colspan="2" align="center"><input name="" type="button" value="Aceptar" onclick="eliminarRecursoSolicitudMaterial();"></td>
	</tr>
</table>

';
?>