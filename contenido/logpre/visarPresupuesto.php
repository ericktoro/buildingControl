<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	
	//print $sql;
$script_body='onload="refrescarTablaPresupuestoVisar(1)"';	

$contenido.='<fieldset>
			<legend>Presupuestos</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="33%" align="right" valign="top">Busqueda: </td>
				<td align="center" valign="top" width="33%" ><input type="text" id="busqueda" /></td>
				<td width="33%" align="left" valign="top"><input type="button" id="buscar" class="boton" value="Buscar" onClick="refrescarTablaPresupuestoVisar(1)"/> 
				<input type="button" name="aceptar" id="refrescar" class="boton" value="Limpiar" onclick="javascript:history.go(0);" /></td>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center" colspan="7"><div id="detalle" class="div_ajax"></div></td>
			</tr>	
			</table>
			</fieldset>';
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?>