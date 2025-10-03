<?php
//$base->debug= true;
include ("../../lib/config.php");
	$fechaIngreso = date('Y-m-d H:i:s');
		  
	$sql="SELECT s.*
          FROM
          ".$prefijo."LOGOBR.solicitudmaterial s
          INNER JOIN ".$prefijo."LOGPRE.presupuestopartida pp ON (s.partida_id = pp.presupuestopartida_id)
          INNER JOIN ".$prefijo."LOGPRE.partida p ON (pp.partida_id = p.partida_codigo)
          WHERE s.obra_id = 17 or s.obra_id = 9999";	  
		  
	$results= $base8->GetArray($sql);
	
	foreach ($results as $result){
		
		$sql="SELECT MAX(tipovisacion_id) FROM solicitudmaterialvisacion WHERE solicitudmaterial_id = '".$result['solicitudmaterial_id']."'";
		$estado= $base8->GetOne($sql);
		
		$sql="SELECT usuario_id FROM solicitudmaterialvisacion WHERE solicitudmaterial_id = '".$result['solicitudmaterial_id']."'";
		$idUsuario= $base8->GetOne($sql);
		
		if($estado == 4){
			$sql="INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
				  VALUES ('".$result['solicitudmaterial_id']."', '6', '$idUsuario', '$fechaIngreso', 'Se Genera Proceso de Compra')";
			$base8->Execute($sql);
		}
		
	}

?>