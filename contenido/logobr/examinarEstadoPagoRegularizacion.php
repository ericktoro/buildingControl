<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];

$fechaActual=date('Y-m-d');

$script_body='onload="fechasValida(); refrescarTablaInformeEstadosPagoRegularizacion(1)"';


$contenido.='<center><fieldset>
			 <legend>Historico de Precios</legend>';
			 
			 
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td valign="top" width="20%" align="right"> O.C: </td>
				<td valign="top" width="30%" align="left"><input type="text" id="ordenCompra"></td>
			 	<td valign="top" width="20%" align="right"> Partida: </td>
				<td valign="top" width="30%" align="left"><input type="hidden" id="idPartida" > <input type="text" id="partida" onkeypress="autocompletar(9,this.value)" onkeyup="autocompletar(9,this.value)" onclick="autocompletar(9,this.value)"  /><p id="response3"></p></td>
			 </tr>
			 <tr height="25">
				<td valign="top" width="20%" align="right"> Desde: </td>
				<td valign="top" width="30%" align="left"><input name="start_date" id="start_date" onkeydown="return false"  value="'.$fechaActual.'"/></td>
				<td valign="top" width="20%" align="right"> Hasta: </td>
				<td valign="top" width="30%" align="left"><input name="end_date" id="end_date" onkeydown="return false" value="'.$fechaActual.'" /></td>
			</tr>
			<tr height="25">
			 	<td width="100%" align="center" colspan="4"><input type="button" id="generar" class="boton" value="Aceptar" onclick="refrescarTablaInformeEstadosPagoRegularizacion(1)"/></td>
			</tr>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="examinador" class="div_ajax"></div></td>
			 </tr>
			 </table>
			 </fieldset>';

?>