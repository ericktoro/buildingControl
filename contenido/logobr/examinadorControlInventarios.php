<?php
//$base8->debug=true;

$fechaFinal = date('Y-m-d');
$fechaInicio = date('Y-m-d', strtotime(date('Y-m-d')." -1 month"));

$script_body='onload="fechasValida(); refrescarTablaExaminadorControlInventario(1)"';

$contenido.='
			<div class="hero-unit">
			<p>Examinador de Inventarios</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			    <td width="16%" align="right" >Busqueda:</td>
			    <td width="17%" align="left"><input name="busqueda" type="text" id="busqueda" title="Por: N FOLIO: "></td>
				<td width="16%" align="right">Fecha Desde: </td>
				<td width="17%" align="left"><input name="start_date" id="start_date"  onkeydown="return false" value="'.$fechaInicio.'" title="Fecha Inicial de Busqueda"/></td>
				<td width="16%" align="right">Fecha Hasta: </td>
				<td width="17%" align="left"><input name="end_date" id="end_date"  onkeydown="return false" value="'.$fechaFinal.'" title="Fecha Final de Busqueda"/></td>
			</tr> 
			<tr height="50">
			  <td align="center" colspan="6">
			  <button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaExaminadorControlInventario(1)"><i class="icon-search icon-white"></i> Buscar</button></td>
			</tr>
			</table>';			
			
			$contenido.='<table width="100%"><tr><td align="center"><div id="detalle"></div></td></tr></table>
			
	  </div>';



?>