<?
include("../../lib/config.php");

$sql="SELECT p.procesocompra_id,
					  s.obra_id
			FROM
						  LOGABA.procesocompra p
						  INNER JOIN LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
						  INNER JOIN LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
						  INNER JOIN LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
						  INNER JOIN GESPRO.proyecto pr ON (s.obra_id = pr.proyecto_codigo)
		   GROUP BY p.procesocompra_id";
	 $results=$base2->GetArray($sql);
	 
	 foreach($results as $result){
	 
	 $sql="UPDATE procesocompra SET proyecto_codigo = '".$result['obra_id']."' WHERE procesocompra_id = ".$result['procesocompra_id']."";
	 $base2->Execute($sql);
	 print '<br>'.$sql;
	 
	 }


?>
