<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql="DELETE FROM manoobratemp WHERE usuario_id = '$nombreUsuario'";
	$base8->Execute($sql);
	//print $sql;
	
	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
	
	if($cuenta_registros == 0){ $accion="disabled=disabled"; }
	else{ $accion=""; } 
	
	if($cuenta_registros > 0){
	
$script_body='onload="fechaCargar(); refrescarTablaManoObra(); periodosDate();"';	
	}
$contenido.='<fieldset>
			<legend>Control Mano de Obra</legend>
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="50%" align="right">Fecha: </td>
				<td width="50%" align="left"><input id="start_date" type="text" value="'.$fechaActual.'"></td>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center"><div id="detalle"></div></td>
			</tr>
			<tr height="25">
				<td width="100%" align="center"><div id="detalleIngresado"></div></td>
			</tr>
			</table>
			</fieldset>';

?>