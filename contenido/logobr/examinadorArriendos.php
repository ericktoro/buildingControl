<?php
//$base8->debug=true;

$fechaFinal = date('Y-m-d');
$fechaInicio = date('Y-m-d', strtotime(date('Y-m-d')." - 3 month"));

//$script_body='onload="fechasValida(); refrescarTablaObras(); refrescarTablaExaminadorSolicitudes(1)"';	
//$script_body='onload="fechasValida(); refrescarTablaObrasOC()"';
$script_body='onload="fechasValida()"';

$contenido.='
			<div class="hero-unit">
			<p>Examinador de Arriendos</p>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			  <td align="left">N Folio:</td>
			  <td align="left"><input name="arriendo_id" type="text" id="arriendo_id" value="'.$_POST["arriendo_id"].'"></td>
			
				<td width="25%" align="left">Estado</td>
	          <td width="25%" align="left"><select id="estado">
											  <option value="0" selected="selected">Todos</option>
											  <option value="1">Activos</option>
											  <option value="2">Terminados</option>
											</select></td>
	  </a></td>
  			</tr>
			<tr height="25">
				<td width="25%" align="left">Fecha Desde: </td>
				<td width="25%" align="left"><input name="start_date" id="start_date"  onkeydown="return false" value="'.$fechaInicio.'"/></td>
				<td width="25%" align="left">Fecha Hasta: </td>
				<td width="25%" align="left"><input name="end_date" id="end_date"  onkeydown="return false" value="'.$fechaFinal.'"/></td>
			</tr> 
  			
			<tr height="35">
			  <td align="center" colspan="4">
			        <button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaExaminadorArriendos(1)"><i class="icon-search icon-white"></i> Buscar</button>
				    <button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button> 
			   </td>
			</tr>

			</table>';			
			
			$contenido.='<table width="100%"><tr><td align="center"><div id="detalle"></div></td></tr></table>
			
	  </div>';



?>