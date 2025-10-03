<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	
	//print $sql;
$script_body='onload="refrescarTablaAvancePartida(1)"';	

$contenido.='<div class="hero-unit">
            <p>Avances</p>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="33%" align="right" valign="top">Partida: </td>
				<td align="center" valign="top" width="33%" ><input type="hidden" id="idPartida" size="10"> <input type="text" class="input-large" id="partida" onkeypress="autocompletar(6,this.value)" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)"  size="30"/><p id="response2"></p></td>
				<td width="33%" align="left" valign="top"><button class="btn btn-primary" type="button" id="buscar" onclick="refrescarTablaAvancePartida()"><i class="icon-search icon-white"></i> Buscar</button>
				<button class="btn btn-primary" type="button" id="refrescar" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button></td>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center"><div id="detalle"></div></td>
			</tr>
			</table>
			</div>';

?>