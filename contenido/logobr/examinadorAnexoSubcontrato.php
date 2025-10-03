<?php



$fechaFinal = date('Y-m-d');
$fechaInicio = date('Y-m-d', strtotime(date('Y-m-d')." -1 month"));

$script_body='onload="fechasValida(); refrescarTablaExaminadorAnexoSubContratoVisar(1)"';	
$contenido.='
			<div class="hero-unit">
			<p>Examinador Anexo Sub Contrato</p>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			    <td width="" align="left" >Busqueda:</td>
			    <td width="" align="left"><input name="busqueda" type="text" id="busqueda" title="Por: N° Subcontrato, Proveedor (Rut o Nombre)"></td>
				<td width="" align="left">Fecha Desde: </td>
				<td width="" align="left"><input name="start_date" id="start_date"  onkeydown="return false" value="'.$fechaInicio.'" title="Fecha Inicial de Busqueda"/></td>
				<td width="" align="left">Fecha Hasta: </td>
				<td width="" align="left"><input name="end_date" id="end_date"  onkeydown="return false" value="'.$fechaFinal.'" title="Fecha Final de Busqueda"/></td>
				<td width="" align="left"><button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaExaminadorAnexoSubContratoVisar(1)"><i class="icon-search icon-white"></i> Buscar</button>
				                          <button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>	</td>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center" colspan="7">
					<div id="detalle_examinadorAnexoSubcontrato"></div>
				</td>
			</tr>	
			</table>
			</div>';
			
			
			
			
			
			
			
			
			
			
?>