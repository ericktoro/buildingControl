<?php 

	$sql="SELECT 
  		  ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id,
  		  recurso.recurso_nombre,
 		  umedida.umedida_nombre,
  		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_cantidad, 
  		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
		  FROM
  		  procesocompra
  		  LEFT OUTER JOIN detalleprocesocompra ON (procesocompra.procesocompra_id = detalleprocesocompra.procesocompra_id)
          LEFT OUTER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (detalleprocesocompra.detallesolicitudmaterial_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
          LEFT OUTER JOIN ".$prefijo."LOGOBR.solicitudmaterial ON (".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id)
          LEFT OUTER JOIN GESPRO.proyecto ON (".$prefijo."LOGOBR.solicitudmaterial.obra_id = GESPRO.proyecto.proyecto_codigo)
          INNER JOIN recurso ON (".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id = recurso.recurso_id)
          INNER JOIN recursoumedida ON (recurso.recurso_id = recursoumedida.recurso_id)
          INNER JOIN umedida ON (recursoumedida.umedida_id = umedida.umedida_id)
          WHERE
          recursoumedida.recursoumedida_tipo = 'P'
          AND ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id > 0
          AND procesocompra.procesocompra_id = $id
          
          UNION
          
		  SELECT 
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id,
		  recurso.recurso_nombre,
		  umedida.umedida_nombre,
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_cantidad, 
  		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
		  FROM
		  procesocompra
		  LEFT OUTER JOIN detalleprocesocompra ON (procesocompra.procesocompra_id = detalleprocesocompra.procesocompra_id)
		  LEFT OUTER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (detalleprocesocompra.detallesolicitudmaterial_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  LEFT OUTER JOIN ".$prefijo."LOGOBR.solicitudmaterial ON (".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id)
		  LEFT OUTER JOIN GESPRO.proyecto ON (".$prefijo."LOGOBR.solicitudmaterial.obra_id = GESPRO.proyecto.proyecto_codigo)
		  INNER JOIN `".$prefijo."LOGPRE`.`presupuestorecursos` ON (".$prefijo."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = `".$prefijo."LOGPRE`.`presupuestorecursos`.presupuestorecursos_id)
		  INNER JOIN `recurso` ON (`".$prefijo."LOGPRE`.`presupuestorecursos`.recurso_id = `recurso`.recurso_id)
		  INNER JOIN `recursoumedida` ON (`recurso`.recurso_id = `recursoumedida`.recurso_id)
		  INNER JOIN `umedida` ON (`recursoumedida`.umedida_id = `umedida`.umedida_id)
		  WHERE
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id = 0 AND 
		  procesocompra.procesocompra_id = $id AND 
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 1 AND 
		  `recursoumedida`.recursoumedida_tipo = 'P'  
  
		  UNION

		  SELECT 
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id,
		  recurso.recurso_nombre,
		  umedida.umedida_nombre,
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_cantidad, 
  		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
		  FROM
		  procesocompra
		  LEFT OUTER JOIN detalleprocesocompra ON (procesocompra.procesocompra_id = detalleprocesocompra.procesocompra_id)
		  LEFT OUTER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (detalleprocesocompra.detallesolicitudmaterial_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  LEFT OUTER JOIN ".$prefijo."LOGOBR.solicitudmaterial ON (".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id)
		  LEFT OUTER JOIN GESPRO.proyecto ON (".$prefijo."LOGOBR.solicitudmaterial.obra_id = GESPRO.proyecto.proyecto_codigo)
		  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos2 ON (".$prefijo."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos2.presupuestorecursos_id2)
		  INNER JOIN recurso ON (".$prefijo."LOGPRE.presupuestorecursos2.recurso_id = recurso.recurso_id)
		  INNER JOIN recursoumedida ON (recurso.recurso_id = recursoumedida.recurso_id)
		  INNER JOIN umedida ON (recursoumedida.umedida_id = umedida.umedida_id)
		  WHERE
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id = 0 AND 
		  procesocompra.procesocompra_id = $id AND 
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 2 AND 
		  recursoumedida.recursoumedida_tipo = 'P'
		  
		  UNION
		  
		  SELECT 
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id,
		  recurso.recurso_nombre,
		  umedida.umedida_nombre,
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_cantidad, 
  		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
		  FROM
		  procesocompra
		  LEFT OUTER JOIN detalleprocesocompra ON (procesocompra.procesocompra_id = detalleprocesocompra.procesocompra_id)
		  LEFT OUTER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (detalleprocesocompra.detallesolicitudmaterial_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  LEFT OUTER JOIN ".$prefijo."LOGOBR.solicitudmaterial ON (".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id)
		  LEFT OUTER JOIN GESPRO.proyecto ON (".$prefijo."LOGOBR.solicitudmaterial.obra_id = GESPRO.proyecto.proyecto_codigo)
		  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos3 ON (".$prefijo."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos3.presupuestorecursos_id3)
		  INNER JOIN recurso ON (".$prefijo."LOGPRE.presupuestorecursos3.recurso_id = recurso.recurso_id)
		  INNER JOIN recursoumedida ON (recurso.recurso_id = recursoumedida.recurso_id)
		  INNER JOIN umedida ON (recursoumedida.umedida_id = umedida.umedida_id)
		  WHERE
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id = 0 AND 
		  procesocompra.procesocompra_id = $id AND 
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 3 AND 
		  recursoumedida.recursoumedida_tipo = 'P'
		  ";
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");	












?>