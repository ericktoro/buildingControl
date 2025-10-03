<?php
//$base8->debug=true;

$fechaFinal = date('Y-m-d');
$fechaInicio = date('Y-m-d', strtotime(date('Y-m-d')." -1 month"));

//$script_body='onload="fechasValida(); refrescarTablaObras(); refrescarTablaExaminadorSolicitudes(1)"';	
//$script_body='onload="fechasValida(); refrescarTablaObrasOC()"';
$script_body='onload="fechasValida()"';

$contenido.='
			<div class="hero-unit">
			<p>Examinador de Solicitudes</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			  <td align="left">N Folio:</td>
			  <td align="left"><input name="solicitudmaterial_id" type="text" id="solicitudmaterial_id" value="'.$_POST["solicitudmaterial_id"].'"></td>
			
				<td width="25%" align="left">Sin Ordenes de Compra</td>
	          <td width="25%" align="left"><input type="checkbox" id="ticket" value="1" /></td>
	  </a></td>
  			</tr>
			<tr height="25">
				<td width="25%" align="left">Fecha Desde: </td>
				<td width="25%" align="left"><input name="start_date" id="start_date"  onkeydown="return false" value="'.$fechaInicio.'"/></td>
				<td width="25%" align="left">Fecha Hasta: </td>
				<td width="25%" align="left"><input name="end_date" id="end_date"  onkeydown="return false" value="'.$fechaFinal.'"/></td>
			</tr> 
  			<tr height="25">
				<td width="25%" align="left">Partida: </td>
				<td width="25%" align="left"><input type="hidden" id="idPartida" size="10"> <input type="text" id="partida" onkeypress="autocompletar(6,this.value)" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)"  size="30"/><p id="response2"></p></td>
				<td width="25%" align="left">Material: </td>
				<td width="25%" align="left"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(3,this.value)" onkeyup="autocompletar(3,this.value)" onclick="autocompletar(3,this.value)"  /><p id="response"></p></td>
			</tr>
			<tr height="25">
			  <td align="center" colspan="4">
			  <button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaExaminadorSolicitudes(1)"><i class="icon-search icon-white"></i> Buscar</button>
			  <button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
				                          
			   </td>
			</tr>

			</table>';			
			
			$contenido.='<table width="100%"><tr><td align="center"><div id="detalle"></div></td></tr></table>
			
	  </div>';
/*
 * 			<tr height="25">
			  <td align="right" colspan="4">
			 <a href="#" onClick="refrescarTablaExaminadorSolicitudesExcel(1);"><img border="0" src="imagenes/xls.png" alt="Exportar a Excel" />
	   </td>
			</tr>
 */


?>