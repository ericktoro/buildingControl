<?PHP
//$base8->debug=true;

    
	
	$procesocompra_id=$_GET['procesocompra_id'];
	$detalle_solicitud_id=$_GET['detalle_solicitud_id'];
	$opcion = 1;
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$fechaActual=date('Y-m-d');
	
	

    $contenido.='
			<br>
			<input name="" type="hidden" id="procesocompra_id" value="'.$procesocompra_id.'">
			<input name="" type="hidden" id="detalle_solicitud_id" value="'.$detalle_solicitud_id.'">
			<input name="" type="hidden" id="usuario" value="'.$nombreUsuario.'">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="40">
				<td align="center" width="100%" ><textarea id="comentario" rows="5" cols="56"></textarea></td>
			</tr> 
			<tr height="20">
				<td align="center" width="100%" >
				<button class="btn btn-primary" type="button" onclick="deshabilitarRecurso('.$opcion.');"><i class="icon-ok icon-white"></i> Aceptar</button></td>
			</tr> 
			</table>';
?>