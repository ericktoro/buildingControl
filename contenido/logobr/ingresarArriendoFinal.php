<?PHP
//$base8->debug=true;

$idProyecto=$_COOKIE['Obra'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');

$sql = "SELECT arriendoperiodo_nombre, arriendoperiodo_id FROM arriendoperiodo ORDER BY arriendoperiodo_nombre";
$menu_periodo = $base8->Execute($sql);	

//////////////////////////////////////////////////////////////


$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="disabled=disabled"; }
else{ $accion=""; } 

$script_body='onload="fechas_arriendo(); periodosDate();"';

$contenido.='<br>
            <input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="40%" align="right">Nombre Arriendo: </td>
				<td align="left" width="60%" ><input type="text" id="nombreArriendo" /></td>
			</tr>
			<tr height="25">
				<td align="right">Guia Despacho: </td>
				<td align="left"><input type="text" id="gdespacho" /></td>
			</tr>
			<tr height="25">
				<td align="right">Orden de Compra: </td>
				<td align="left"><input type="text" id="ocompra" /></td>
			</tr> 
			<tr height="25">
				<td align="right">Periodo: </td>
				<td align="left">'.$menu_periodo->GetMenu('arriendoperiodo_id',$nombreMenu,true,'','','id="arriendoperiodo_id"').'</td>
			</tr> 
			<tr height="25">
				<td align="right">Desde: </td>
				<td align="left"><input  type="text" name="start_date" id="start_date" onkeydown="return false" value="'.$_POST['start_date'].'"/></td>
			</tr> 	
			<tr height="50">
				<td width="100%" align="center" colspan="2"><button class="btn btn-primary" type="button" '.$accion.' id="Aceptar" onclick="javascript:refrescarTablaArriendoDetalleOCFinal(1)"><i class="icon-ok icon-white"></i> Aceptar</button></td>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center"><div id="detalleOC"></div></td>
			</tr>
			</table>
			';

?>