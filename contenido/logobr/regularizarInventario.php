<?
include("../../lib/config.php");



$sql=" SELECT 
				  `inventariodetalle`.recurso_codigo,
				  `inventariodetalle`.recurso_nombre,
				  `inventariodetalle`.umedida_corto,
				  `inventariodetalle`.inventariodetalle_punitario,
				  `inventariodetalle`.inventariodetalle_cantidad,
				  `inventariodetalle`.inventariodetalle_total,
				  `inventariodetalle`.tipomovimiento_codigo,
				  DATE_FORMAT(inventariodetalle.inventariodetalle_fechaumov, '%d-%m-%Y') As inventariodetalle_fechaumov,
				  SUM(`inventarioregularizacion`.inventarioregularizacion_cantidad) AS inventarioregularizacion_cantidad,
				  `inventariodetalle`.inventariodetalle_cantidad - SUM(`inventarioregularizacion`.inventarioregularizacion_cantidad) AS diferenciaCantidad,
				  SUM(`inventarioregularizacion`.inventarioregularizacion_cantidad) * `inventariodetalle`.inventariodetalle_punitario AS diferenciaValor,
				  `inventariodetalle`.inventariodetalle_codigo
				FROM
				  `inventarioregularizacion`
				  INNER JOIN `inventariodetalle` ON (`inventarioregularizacion`.inventariodetalle_codigo = `inventariodetalle`.inventariodetalle_codigo)
				  INNER JOIN `tiporegularizacion` ON (`inventarioregularizacion`.tiporegularizacion_codigo = `tiporegularizacion`.tiporegularizacion_codigo)
				WHERE
				  `inventariodetalle`.inventario_codigo = 1
				GROUP BY
				  `inventariodetalle`.recurso_codigo";			 
		// $results=$base8->GetArray($sql);	


        		foreach($results as $result){
					
					$sql="DELETE
						  FROM
						  `inventarioregularizacion`
					   	 WHERE
						  `inventarioregularizacion`.inventariodetalle_codigo = ".$result['inventariodetalle_codigo']."";
			//	    $base8->Execute($sql);
					print '<br>'.$sql;
					
				}














?>
