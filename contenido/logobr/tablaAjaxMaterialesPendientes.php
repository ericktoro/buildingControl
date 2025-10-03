<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
     $idProyecto=$_COOKIE['Obra'];
	 
		 if (isset($_REQUEST['idProyecto']) )
     {
         $idProyecto = $_REQUEST['idProyecto'];
		 
	 }
	 
	 	
    
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
		

     
	
  $sql="SELECT 		
		  `detallecotizacion`.material_id,		
		  `ordencompra`.ordencompra_id,		
		  SUM(`detallecotizacion`.detallecotizacion_cantidad) cantidad,		
		  `umedida`.umedida_corto,		
		  `recurso`.recurso_nombre,		
		  `ordencompra`.procesocompra_id		
		FROM		
		  ".$prefijo."LOGABA.`detalleordencompra`		
		  INNER JOIN ".$prefijo."LOGABA.`ordencompra` ON (`detalleordencompra`.ordencompra_id = `ordencompra`.ordencompra_id)		
		  INNER JOIN ".$prefijo."LOGABA.`detallecotizacion` ON (`detalleordencompra`.detallecotizacion_id = `detallecotizacion`.detallecotizacion_id)		
		  INNER JOIN ".$prefijo."LOGABA.`umedida` ON (`detallecotizacion`.umedida_id = `umedida`.umedida_id)		
		  INNER JOIN ".$prefijo."LOGABA.`recurso` ON (`detallecotizacion`.material_id = `recurso`.recurso_id)		
		  INNER JOIN `".$prefijo."LOGOBR`.`detallesolicitudmaterial` ON (`detallecotizacion`.detallesolicitudmaterial_id = `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id)
		  INNER JOIN `".$prefijo."LOGOBR`.`solicitudmaterial` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id = `".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
    	WHERE		
		  `ordencompra`.ordencompra_estado = 0 AND		
		  `".$prefijo."LOGOBR`.`solicitudmaterial`.obra_id = '".$idProyecto."'		
		GROUP BY		
		  `detallecotizacion`.material_id,		
		  `ordencompra`.ordencompra_id		
		HAVING `ordencompra`.ordencompra_id NOT IN (SELECT		
		  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id		
		FROM		
		  `".$prefijo."LOGOBR`.`movimientobodegadetalle`		
		  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodega` ON (`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id)		
		  )";

  
	//print $sql;
	 $resultado=$base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	
	

	?>


	
<table width="100%" cellpadding="0" cellspacing="0">
			<tr>
				<th width="5%">Folio</th>
				<th width="5%">N&deg; Orden</th>
				<th width="5%">Cantidad</th>
				<th width="2%">UM</th>
				<th width="30%">Recurso</th>
				
				
			</tr>
			
<?php 

	foreach ($results as $result){	
		
		?>
			<tr height="25" >
				<td class="total" align="center"><?=$result['material_id'];?></td>	
				<td class="total" align="center"><?=$result['ordencompra_id'];?></td>
				<td class="total" align="right"><?=number_format($result['cantidad'],2,',',"");?></td>
				<td class="total" align="center"><?=$result['umedida_corto'];?></td>
				<td class="total" align="left"><?=$result['recurso_nombre'];?></td>
					
			</tr>
			
<?php		}
			
?>
			
			
			</tbody></table>
			<table width="100%"><tr><td align="center"><?=$cuenta_registros;?> Registros Encontrados</td></tr></tbody></table>
<? 
include_once('paginacionTablaAjaxMaterialesPendientes.php'); 
}
?>
