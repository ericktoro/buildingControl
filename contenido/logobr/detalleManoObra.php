
<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');
$fechaInicio = date('Y-m-d', strtotime(date('Y-m-d')." -1 month"));

$script_body='onload="refrescarTablaDetalleManoObra(1); fechasValida()"';	
//$script_body='onload="fechasValida(); refrescarTablaObrasOC()"';	


$contenido.='<div class="hero-unit">
            <p>Detalle Mano de Obra</p>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="20">
			  <td align="left" valign="center">Nombre:</td>
			  <td align="left" valign="center"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" name="recurso" value="'.$_POST["recurso"].'" onkeypress="autocompletar(14,this.value)" onkeyup="autocompletar(14,this.value)" onclick="autocompletar(14,this.value)"  size="30"/><p id="response"></p></td>
  			  <td align="left" valign="center">Desde: <input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaInicio.'" /></td>
			  <td align="left" valign="center">Hasta: <input name="end_date" id="end_date" onkeydown="return false" value="'.$fechaActual.'" /></td>
			  <td align="left" valign="center"></td>
			  <td align="left" valign="center"></td>
			</tr>
<tr height="20">
			  <td align="left" valign="center">Partida:</td>
			  <td align="left" valign="center"><input type="hidden" id="idPartida" size="10"> <input type="text" id="partida" name="partida" value="'.$_POST["partida"].'" onkeypress="autocompletar(6,this.value)" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)"  size="30"/><p id="response2"></p></td>
  			  <td align="left" valign="center"><input type="hidden" name="idProyecto" id="idProyecto"  value="'.$idProyecto.'"/></td>
			  <td align="left" valign="center"></td>
			  <td align="left" valign="center"></td>
			  <td align="left" valign="center"></td>
			</tr>
  			<tr height="20">
				<td width="25%" align="left" valign="center">Cargo:</td>
				<td width="25%" align="left" valign="center"><input type="hidden" id="idCargo" size="10"> <input type="text" id="cargo" name="cargo" value="'.$_POST["cargo"].'" onkeypress="autocompletar(15,this.value)" onkeyup="autocompletar(15,this.value)" onclick="autocompletar(15,this.value)"  size="30"/><p id="response3"></p></td>
				<td width="25%" valign="center"><button class="btn btn-primary" id="buscar" type="button" onClick="refrescarTablaDetalleManoObra(1);"><i class="icon-ok icon-white"></i> Buscar</button></td>
				<td width="25%" valign="center"><button class="btn btn-primary" id="limpiar" type="button" onClick="limpiarDetalleManoObra();"><i class="icon-ok icon-white"></i> Limpiar</button></td>
				<td align="left" valign="center"></td>
			  	<td align="left" valign="center"></td>
			</tr>
			</table>';
			
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td ><div id="examinador" class="div_ajax"></div></td>
			 </tr>
			 </table>
			
	  </div>';


?>