<?PHP
//$base8->debug=true;
	$idProyecto=$_COOKIE['Obra'];
	$idSubContratoPartida=$_GET['idSubContratoPartida'];
	$fechaActual=date('Y-m-d');

//$script_body='onload="fechasValida()"';

$contenido.='<fieldset>
			<legend>Arriendos</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="25%" align="right">Valor: </td>
				<td align="left" width="75%" ><input type="text" id="valor" /></td>
			</tr> 
			<tr height="25">
				<td align="right">Fecha: </td>
				<td align="left"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'"/></td>
			</tr> 		
			<tr height="50">
				<td width="100%" align="center" colspan="2"><input type="button" id="Aceptar" class="boton" value="Aceptar" onClick="ingresarEstadoDePago('.$idSubContratoPartida.','.$idProyecto.')"/> </td>
			</tr> 
			</table>
			</fieldset>';

?>