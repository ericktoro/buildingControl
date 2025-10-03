<?PHP
include ("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
         // print $opcion;
	 }
	 if (isset($_REQUEST['query'])) 
     {
          $query = $_REQUEST['query'];
         // print $query;
	 }
	 $fecha=date('Y-m-d');
	    $TAMANO_PAGINA = 6;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	
	
	if($query == 1){
	
			  
	$sql="SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion,
			  procesocompra.usuario_id,
			  procesocompra.procesocompra_fecha,
			  TO_DAYS('$fecha') - TO_DAYS(procesocompra.procesocompra_fecha) AS diasTotales
			FROM
			  procesocompra
			  INNER JOIN procesocompravisacion ON (procesocompra.procesocompra_id = procesocompravisacion.procesocompra_id) ";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }	
	$sql.="	GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 7";		  
	
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

	}
	
	if($query == 2){
	 
	  $sql="SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion,
			  procesocompra.usuario_id,
			  procesocompra.procesocompra_fecha,
			  TO_DAYS('$fecha') - TO_DAYS(procesocompra.procesocompra_fecha) AS diasTotales
			FROM
			  procesocompra
			  INNER JOIN procesocompravisacion ON (procesocompra.procesocompra_id = procesocompravisacion.procesocompra_id) ";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }	
	$sql.="	GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 8";		 
 	 $sql.=" OR MAX(procesocompravisacion.tipovisacion_id) = 12 "; 
	 $sql.=" OR MAX(procesocompravisacion.tipovisacion_id) = 14 "; 
	
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");	
	
	}
	if($query == 3){
			  
	$sql="SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion,
			  procesocompra.usuario_id,
			  procesocompra.procesocompra_fecha,
			  TO_DAYS('$fecha') - TO_DAYS(procesocompra.procesocompra_fecha) AS diasTotales
			FROM
			  procesocompra
			  INNER JOIN procesocompravisacion ON (procesocompra.procesocompra_id = procesocompravisacion.procesocompra_id) ";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }	
	$sql.="	GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 9";			  
			  
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");	
	}
	
	if($query == 4){
			  
	 $sql="SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion,
			  procesocompra.usuario_id,
			  procesocompra.procesocompra_fecha,
			  TO_DAYS('$fecha') - TO_DAYS(procesocompra.procesocompra_fecha) AS diasTotales
			FROM
			  procesocompra
			  INNER JOIN procesocompravisacion ON (procesocompra.procesocompra_id = procesocompravisacion.procesocompra_id) ";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }	
	$sql.="	GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 10";	
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	}
	
	
	if($query == 5){
	$sql = "SELECT procesocompravisacion.procesocompra_id,
			   MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion,
			   procesocompra.usuario_id,
			   procesocompra.procesocompra_fecha,
			  TO_DAYS('2010-08-16') - TO_DAYS(procesocompra.procesocompra_fecha) AS diasTotales,
			  (SELECT COUNT(procesocompra_id) FROM ordencompra
      		   WHERE ordencompra.`procesocompra_id` = `procesocompra`.`procesocompra_id`) AS cantidad
			FROM procesocompra
			   INNER JOIN procesocompravisacion ON (procesocompra.procesocompra_id =
			   procesocompravisacion.procesocompra_id)";
	if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }				
	$sql.="	GROUP BY procesocompravisacion.procesocompra_id,
					 procesocompra.usuario_id,
					 procesocompra.procesocompra_fecha
			HAVING (tipovisacion = 11 OR tipovisacion = 13) AND cantidad = 0";	
	
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	}
	
	if($query == 6){
	$sql="SELECT DISTINCT 
		  (procesocompra.procesocompra_id) AS procesocompra_id,
		  procesocompra.usuario_id,
		  ordencompra.ordencompra_id,
		  ordencompra.ordencompra_fecha,
		  TO_DAYS('$fecha') - TO_DAYS(ordencompra.ordencompra_fecha) AS diasTotales
		FROM
		  procesocompra
		  INNER JOIN ordencompra ON (procesocompra.procesocompra_id = ordencompra.procesocompra_id)
		WHERE ordencompra.ordencompra_estado = 0";
	if($opcion != '0'){ $sql.=" AND procesocompra.usuario_id = '$opcion' "; }
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	}
	
	if($query == 7){
	$sql="SELECT DISTINCT 
		  (procesocompra.procesocompra_id) AS procesocompra_id,
		  procesocompra.usuario_id,
		  ordencompra.ordencompra_id,
		  ordencompra.ordencompra_fecha,
		  TO_DAYS('$fecha') - TO_DAYS(ordencompra.ordencompra_fecha) AS diasTotales
		FROM
		  procesocompra
		  INNER JOIN ordencompra ON (procesocompra.procesocompra_id = ordencompra.procesocompra_id)		WHERE ordencompra.ordencompra_estado = 1";
	if($opcion != '0'){ $sql.=" AND procesocompra.usuario_id = '$opcion' "; }
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	}
	//}
	//print $sql;
	if($query == 1 || $query == 2 || $query == 3 || $query == 4 || $query == 5){
?>
            <fieldset>
			<legend>Procesos de Compra</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<th width="40%" align="center">Obra</th>
				<th width="15%" align="center">Folio</th>
				<th width="30%" align="center">Encargado</th>
				<th width="15%" align="center">Dias</th>
			</tr>
<?php 
	foreach ($results as $result){

	$sql="SELECT 
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
			FROM
			  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`
			  INNER JOIN `detalleprocesocompra` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = `detalleprocesocompra`.detallesolicitudmaterial_id)
			  INNER JOIN `".$prefijo."LOGOBR`.`solicitudmaterial` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id = `".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `".$prefijo."GESPRO`.`proyecto` ON (`".$prefijo."LOGOBR`.`solicitudmaterial`.obra_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
			WHERE
			  `detalleprocesocompra`.procesocompra_id = ".$result['procesocompra_id']."
			GROUP BY
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre";
	$obra=$base2->GetOne($sql);
?>		
		   <tr height="25">
				<td class="total" align="left" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['procesocompra_id'];?>)"><?=$obra;?></td>
				<td class="total" align="center" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['procesocompra_id'];?>)"><?=$result['procesocompra_id'];?></td>
				<td class="total" align="center" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['procesocompra_id'];?>)"><?=$result['usuario_id'];?></td>
				<td class="total" align="center" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['procesocompra_id'];?>)"><?=$result['diasTotales'];?></td>
			</tr>
		
<?php 		
	}
?>
			<tr height="25">
				<th width="100%" align="center" colspan="4">Cantidad de Registros: <?=$cuenta_registros;?></th>
			</tr>
			</table>
<? include_once('paginacionTablaAjaxExaminProcCompraDer1.php'); ?>			
			</fieldset>			
<?php 
	}
	
	///////////////////////////////O.C
	
if($query == 6 || $query == 7){
?>
            <fieldset>
			<legend>Ordenes de Compra</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<th width="40%" align="center">Obra</th>
				<th width="15%" align="center">P.C. / O.C</th>
				<th width="30%" align="center">Encargado</th>
				<th width="15%" align="center">Dias</th>
			</tr>
<?php 
	foreach ($results as $result){
	
	$sql="SELECT 
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
			FROM
			  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`
			  INNER JOIN `detalleprocesocompra` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = `detalleprocesocompra`.detallesolicitudmaterial_id)
			  INNER JOIN `".$prefijo."LOGOBR`.`solicitudmaterial` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id = `".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `".$prefijo."GESPRO`.`proyecto` ON (`".$prefijo."LOGOBR`.`solicitudmaterial`.obra_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
			WHERE
			  `detalleprocesocompra`.procesocompra_id = ".$result['procesocompra_id']."
			GROUP BY
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre";
	$obra=$base2->GetOne($sql);
?>		
		   <tr height="25">
				<td class="total" align="left" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['ordencompra_id'];?>)"><?=$obra;?></td>
				<td class="total" align="center" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['ordencompra_id'];?>)"><?=$result['procesocompra_id'];?> / <?=$result['ordencompra_id'];?></td>
				<td class="total" align="center" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['ordencompra_id'];?>)"><?=$result['usuario_id'];?></td>
				<td class="total" align="center" onClick="refrescaTablas(3,<?=$query?>,1,<?=$result['ordencompra_id'];?>)"><?=$result['diasTotales'];?></td>
			</tr>
		
<?php 		
	}
?>
			<tr height="25">
				<th width="100%" align="center" colspan="4">Cantidad de Registros: <?=$cuenta_registros;?></th>
			</tr>
			</table>
<? include_once('paginacionTablaAjaxExaminProcCompraDer1.php'); ?>			
			</fieldset>			
<?php 
	}
	
	
	
}
?>