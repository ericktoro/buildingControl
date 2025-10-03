<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];

$fechaActual=date('Y-m-d');

//$script_body='onload="fechasValida(); refrescarTablaObrasIHP()"';
$script_body='onload="fechasValida()"';

$contenido.='<div class="hero-unit">
			<p>Historico de Precios</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr >
				<td width="20%" align="right"> Proveedor: </td>
				<td width="30%" align="left"><input type="hidden" id="idProveedor" > <input type="text" id="proveedor" onkeypress="autocompletar(20,this.value)" onkeyup="autocompletar(20,this.value)" onclick="autocompletar(20,this.value)" /><p id="response2"></p></td>
			 	<td width="20%" align="right"> Partida: </td>
				<td width="30%" align="left"><input type="hidden" id="idPartida" > <input type="text" id="partida" onkeypress="autocompletar(17,this.value)" onkeyup="autocompletar(17,this.value)" onclick="autocompletar(17,this.value)"  /><p id="response3"></p></td>
			 </tr>
			 <tr >
				<td width="20%" align="right"> Desde: </td>
				<td width="30%" align="left"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'"/></td>
				<td width="20%" align="right"> Hasta: </td>
				<td width="30%" align="left"><input name="end_date" id="end_date" onkeydown="return false" value="'.$fechaActual.'"/></td>
			</tr>
			<tr >
				<td width="20%" align="right"> Recurso: </td>
				<td width="30%" align="left"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(19,this.value)" onkeyup="autocompletar(19,this.value)" onclick="autocompletar(19,this.value)"  /><p id="response4"></p></td>
				<td width="20%" align="right"> </td>
				<td width="30%" align="left"><a href="#" onClick="IntroducirCookie(0)">Todas las Obras</a></td>
			</tr>
			<tr >
				<td width="50%" align="center" colspan="4"><button class="btn btn-primary" id="generar" type="button" onclick="refrescarTablaInformeHistoricoPrecios(1)"><i class="icon-search icon-white"></i> Buscar</button></td>
			</tr>
			</table>';

$contenido.='<div id="examinador"></div>
			 </div>';

?>