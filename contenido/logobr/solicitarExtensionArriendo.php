<?PHP
//$base8->debug=true;

    $idArriendo=$_GET['idArriendo'];
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql=" SELECT 
			  arriendo.arriendo_fhasta,
			  `".$prefijo."LOGABA`.`detallecotizacion`.material_id,
			  `".$prefijo."LOGABA`.`detallecotizacion`.umedida_id,
			  `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_cantidad,
			  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			  `".$prefijo."LOGABA`.`umedida`.umedida_nombre,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto
			FROM
			  arriendo
			  INNER JOIN `".$prefijo."LOGABA`.`detalleordencompra` ON (arriendo.detalleordencompra_id = `".$prefijo."LOGABA`.`detalleordencompra`.detalleordencompra_id)
			  INNER JOIN `".$prefijo."LOGABA`.`detallecotizacion` ON (`".$prefijo."LOGABA`.`detalleordencompra`.detallecotizacion_id = `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_id)
			  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`".$prefijo."LOGABA`.`detallecotizacion`.material_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`".$prefijo."LOGABA`.`detallecotizacion`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			WHERE arriendo_id = $idArriendo";
	$resultado=$base8->GetRow($sql);
	//print $sql;	

$contenido.='<br><br>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="40">
				<td width="40%" align="right">Recurso :</td>
				<td align="left" width="60%" >'.$resultado['recurso_nombre'].'</td>
			</tr> 
			<tr height="40">
				<td width="40%" align="right">Cantidad a Solicitar :</td>
				<td align="left" width="60%" ><input type="text" id="umedida" value="'.$resultado['umedida_nombre'].'" size="3" disabled="disabled" /> <input type="text" id="cantidad" size="13" value="1" /></td>
			</tr> 
			<tr height="40">
				<td width="40%" align="right">Comentario: </td>
				<td align="left" width="60%" ><textarea id="comentario" rows="4" cols="16"></textarea></td>
			</tr> 
			<tr height="25">
				<td width="100%" align="center" colspan="2">
				        <button class="btn btn-primary" type="button" onclick="arriendoSolicitud('.$idArriendo.',\''.$nombreUsuario.'\')"><i class="icon-ok icon-white"></i> Solicitar</button>
				</td>
			</tr>
			</table>';
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?>