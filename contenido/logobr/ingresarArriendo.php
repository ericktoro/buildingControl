<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
$sql = "SELECT arriendoperiodo_nombre, arriendoperiodo_id FROM arriendoperiodo ORDER BY arriendoperiodo_nombre";
$menu_periodo = $base8->Execute($sql);	

$script_body='onload="fechas_arriendo()"';

$contenido.='<fieldset>
			<legend>Arriendos</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="25%" align="right">Nombre Arriendo: </td>
				<td align="left" width="75%" ><input type="text" id="nombreArriendo" /></td>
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
				<td align="left"><input name="start_date" id="start_date" class="date-pick" onkeydown="return false" value="'.$_POST['start_date'].'"/></td>
			</tr> 
			<tr height="25">
				<td align="right">Hasta: </td>
				<td align="left"><input name="end_date" id="end_date" class="date-pick" onkeydown="return false" value="'.$_POST['end_date'].'" /></td>
			</tr>			
			<tr height="50">
				<td width="100%" align="center" colspan="2"><input type="button" id="Aceptar" class="boton" value="Aceptar" onClick="refrescarTablaArriendoDetalleOC(1)"/> </td>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center"><div id="detalleOC"></div></td>
			</tr>
			</table>
			</fieldset>';

?>