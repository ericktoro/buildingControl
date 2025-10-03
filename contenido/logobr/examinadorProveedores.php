<?php
//$base8->debug=true;

//$fechaFinal = date('Y-m-d');
//$fechaInicio = date('Y-m-d', strtotime(date('Y-m-d')." - 3 month"));

//$script_body='onload="fechasValida(); refrescarTablaObras(); refrescarTablaExaminadorSolicitudes(1)"';	
//$script_body='onload="fechasValida(); refrescarTablaObrasOC()"';
$script_body='onload="refrescarTablaExaminadorProveedores(1)"';

$sql="  SELECT 
		  ".$prefijo."LOGPRE.partida.partida_nombre,
		  ".$prefijo."LOGPRE.partida.partida_codigo
		FROM
		  ".$prefijo."LOGPRE.presupuestopartida
		  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  INNER JOIN `subcontratodetalle` ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = `subcontratodetalle`.presupuestopartida_id)
		  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
		GROUP BY
		  `".$prefijo."LOGPRE`.`partida`.partida_codigo
		ORDER BY
		  `".$prefijo."LOGPRE`.`partida`.partida_nombre" ;
$menu_partidas = $base8->Execute($sql);	
//print $sql; 
$contenido.='
			<div class="hero-unit">
			<p>Examinador de Proveedores</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			  <td align="left">Rut o Nombre:</td>
			  <td align="left"><input name="nombre" type="text" id="nombre" size="40"></td>
			
				<td width="25%" align="left">Partidas</td>
	          <td width="25%" align="left">'.$menu_partidas->GetMenu('partida_codigo',$partida_nombre,true,'','','id="partida_codigo"').'</td>
	         </td>
  			  			
			<tr height="25">
			  <td align="center" colspan="4">
			   <button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaExaminadorProveedores(1)"><i class="icon-search icon-white"></i> Buscar</button>			                         
			   </td>
			</tr>

			</table>';			
			
$contenido.='<table width="100%"><tr><td align="center"><div id="detalle"></div></td></tr></table>
			
	  </div>';



?>