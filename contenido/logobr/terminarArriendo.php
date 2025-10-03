<?PHP
//$base8->debug=true;

    $idArriendo=$_GET['idArriendo'];
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql="SELECT arriendo_fhasta FROM `arriendo` WHERE arriendo_id = $idArriendo";
	$fechaTermino=$base8->GetOne($sql);
	//print $sql;	
	
	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="disabled=disabled"; }
else{ $accion=""; } 
	
	$script_body='onload="periodosDate();"';

$contenido.='<br><br>
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="40">
				<td width="40%" align="right">N. Guia Despacho Retiro: </td>
				<td align="center" width="60%" ><input type="text" id="numeroGuia" /></td>
			</tr> 
			<tr height="40">
				<td width="40%" align="right">Fecha Termino: </td>
				<td align="center" width="60%" ><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'" /></td>
			</tr> 
			<tr height="40">
				<td width="40%" align="right">Comentario: </td>
				<td align="center" width="60%" ><textarea id="comentario" rows="4" cols="16"></textarea></td>
			</tr> 
			<tr height="25">
				<td width="100%" align="center" colspan="2">
				      <button class="btn btn-primary" type="button" '.$accion.' id="buscar" onclick="arriendoTermino('.$idArriendo.',\''.$nombreUsuario.'\')"><i class="icon-ok icon-white"></i> Terminar</button>
				</td>
			</tr>
			</table>';
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?>