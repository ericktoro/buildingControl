<?php 

	$sql="SELECT 
		  `detallecotizacion`.detallecotizacion_cantidad,
		  `recurso`.recurso_nombre,
		  `umedida`.umedida_nombre
		  FROM
		  procesocompra
		  INNER JOIN detalleprocesocompra ON (procesocompra.procesocompra_id = detalleprocesocompra.procesocompra_id)
		  INNER JOIN detalleordencompra ON (detalleprocesocompra.detalleprocesocompra_id = detalleordencompra.detalleprocesocompra_id)
		  INNER JOIN ordencompra ON (detalleordencompra.ordencompra_id = ordencompra.ordencompra_id)
		  INNER JOIN `detallecotizacion` ON (detalleordencompra.detallecotizacion_id = `detallecotizacion`.detallecotizacion_id)
		  INNER JOIN `recurso` ON (`detallecotizacion`.material_id = `recurso`.recurso_id)
		  INNER JOIN `recursoumedida` ON (`recurso`.recurso_id = `recursoumedida`.recurso_id)
		  INNER JOIN `umedida` ON (`recursoumedida`.umedida_id = `umedida`.umedida_id)
		  WHERE
		  ordencompra.ordencompra_id = $id AND 
		  `recursoumedida`.recursoumedida_tipo = 'P'
		  ";
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");	


?>