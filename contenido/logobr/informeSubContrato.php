<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];

$fechaActual=date('Y-m-d');

$script_body='onload="fechasValida(); refrescarTablaInformeSubContrato(1)"';

$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
$UsuarioProy=$base6->GetOne($sql);	

$contenido.='
			 <div class="hero-unit">
			<p>Informe de Regularizaciones</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td valign="top" width="20%" align="right"> Proveedor: </td>
				<td valign="top" width="30%" align="left"><input type="hidden" id="idProveedor" > <input type="text" id="proveedor" onkeypress="autocompletar(11,this.value)" onkeyup="autocompletar(11,this.value)" onclick="autocompletar(11,this.value)"  /><p id="response2"></p></td>
			 	<td valign="top" width="20%" align="right"> Partida: </td>
				<td valign="top" width="30%" align="left"><input type="hidden" id="idPartida" > <input type="text" id="partida" onkeypress="autocompletar(9,this.value)" onkeyup="autocompletar(9,this.value)" onclick="autocompletar(9,this.value)"  /><p id="response3"></p></td>
			 </tr>
			 <tr height="25">
				<td valign="top" width="20%" align="right"> Desde: </td>
				<td valign="top" width="30%" align="left"><input name="start_date" id="start_date" onkeydown="return false"  value="'.$fechaActual.'"/></td>
				<td valign="top" width="20%" align="right"> Hasta: </td>
				<td valign="top" width="30%" align="left"><input name="end_date" id="end_date" onkeydown="return false" value="'.$fechaActual.'"/></td>
			</tr>
			<tr height="25">
				<td width="20%" align="right"> O.C: </td>
				<td width="30%" align="left"><input type="text" id="ordenCompra"></td>
			 	<td width="50%" align="center" colspan="2"><button class="btn btn-primary" id="generar" type="button" onclick="refrescarTablaInformeSubContrato(1)"><i class="icon-search icon-white"></i> Buscar</button></td>
			</tr>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="examinador"></div></td>
			 </tr>
			 </table>
			 </fieldset>';

?>