<?php
//$base8->debug=true;

$fechaFinal = date('Y-m-d');
$fechaInicio = date('Y-m-d', strtotime(date('Y-m-d')." -1 month"));

$script_body='onload="fechasValida(); refrescarTablaExaminadorEstadosDePago(1)"';

$contenido.='
			<div class="hero-unit">
			<p>Examinador de Estados de Pago (Subcontratos)</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			    <td width="16%" align="left" >Busqueda:</td>
			    <td width="17%" align="left"><input name="busqueda" type="text" id="busqueda" title="Por: N Subcontrato, Proveedor (Rut o Nombre)"></td>
				<td width="16%" align="left">Fecha Desde: </td>
				<td width="17%" align="left"><input name="start_date" id="start_date"  onkeydown="return false" value="'.$fechaInicio.'" title="Fecha Inicial de Busqueda"/></td>
				<td width="16%" align="left">Fecha Hasta: </td>
				<td width="17%" align="left"><input name="end_date" id="end_date"  onkeydown="return false" value="'.$fechaFinal.'" title="Fecha Final de Busqueda"/></td>
			</tr> 
			<tr height="50">
			  <td align="center" colspan="6">
			  <button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaExaminadorEstadosDePago(1)" title="Realizar Busqueda"><i class="icon-search icon-white"></i> Buscar</button></td>
			</tr>
			</table>';			
			
			$contenido.='<table width="100%"><tr><td align="center"><div id="detalle"></div></td></tr></table>
			
	  </div>';



?>