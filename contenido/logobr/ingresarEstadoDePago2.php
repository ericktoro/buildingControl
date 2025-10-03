<?PHP
//$base8->debug=true;
	$idProyecto=$_COOKIE['Obra'];
	$idSubContratoPartida=$_GET['idSubContratoPartida'];
	$fechaActual=date('Y-m-d');
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
//print $idSubContratoPartida;
//$script_body='onload="fechas_arriendo()"';

$contenido.='<br><br>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td align="right">Fecha: </td>
				<td align="left"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'"/></td>
			</tr> 		
			<tr height="50">
				<td width="100%" align="center" colspan="2"><button class="btn btn-primary" id="Aceptar"  type="button" onclick="ingresarEstadoDePago('.$idSubContratoPartida.','.$idProyecto.',\''.$nombreUsuario.'\')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
			</tr> 
			</table>';

?>