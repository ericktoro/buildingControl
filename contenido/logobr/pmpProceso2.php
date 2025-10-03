<?php 
include("../../lib/config.php");

$sql="SELECT DISTINCT(`proyecto`.proyecto_codigo) AS proyecto_codigo
	  FROM `LOGPRE`.`presupuesto`
  	  INNER JOIN `proyecto` ON (`LOGPRE`.`presupuesto`.proyecto_codigo = `proyecto`.proyecto_codigo)";
$obras = $base6->GetArray($sql);

$x=0;

foreach ($obras as $obra){
	
	$sql="	SELECT 
			  movimientobodegadetalle.recurso_id
			FROM
			  movimientobodega
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN `tipomovimiento` ON (movimientobodega.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
			WHERE
			  movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND 
			  `tipomovimiento`.tipomovimiento_es = 'E' AND 
			movimientobodegadetalle.recurso_id = 108722			  
			GROUP BY
			  movimientobodegadetalle.recurso_id ";
	$recursos = $base8->GetArray($sql);

	foreach ($recursos as $recurso){
		
		$sql="	SELECT 
				  movimientobodegadetalle.recurso_id,
				  movimientobodega.movimientobodega_id,
				  movimientobodega.movimientobodega_fecha,
				  movimientobodega.movimientobodega_digitacion,
				  `tipomovimiento`.tipomovimiento_es,
				  movimientobodegadetalle.umedida_idbase,
				  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
				  movimientobodegadetalle.umedida_id,
				  movimientobodegadetalle.movimientobodegadetalle_cantidad,
				  movimientobodegadetalle.movimientobodegadetalle_punitario,
				  movimientobodegadetalle.moneda_id,
				  movimientobodegadetalle.movimientobodegadetalle_equivalencia,
				  movimientobodegadetalle.movimientobodega_id,
				  movimientobodegadetalle.movimientobodegadetalle_id
				FROM
				  movimientobodega
				  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
				  INNER JOIN `tipomovimiento` ON (movimientobodega.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
				WHERE
				  movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND 
				  movimientobodegadetalle.recurso_id = ".$recurso['recurso_id']." AND
				  `tipomovimiento`.tipomovimiento_es = 'E' 
				ORDER BY
				  movimientobodega.movimientobodega_fecha,
				  movimientobodega.movimientobodega_digitacion";
	$results = $base8->GetArray($sql);
	
		foreach ($results as $result){
	    
			$sql="  SELECT `LOGABA`.`recursoumedida`.recursoumedida_factor
				    FROM `LOGABA`.`recursoumedida`
					WHERE `LOGABA`.`recursoumedida`.recurso_id = ".$result['recurso_id']." AND 
					  `LOGABA`.`recursoumedida`.umedida_id = ".$result['umedida_idbase'];
			$factorPrincipal = $base8->GetOne($sql);
			
			$sql="  SELECT `LOGABA`.`recursoumedida`.recursoumedida_factor
				    FROM `LOGABA`.`recursoumedida`
					WHERE `LOGABA`.`recursoumedida`.recurso_id = ".$result['recurso_id']." AND 
					  `LOGABA`.`recursoumedida`.umedida_id = ".$result['umedida_id'];
			$factorSecundario = $base8->GetOne($sql);
			
			
			
			     if($result['umedida_idbase'] == $result['umedida_id']){
				 /*
					$sql ="SELECT CASE
						         WHEN (sum(if (tipomovimiento.tipomovimiento_es = 'S',
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase) *(
						         movimientobodegadetalle.movimientobodegadetalle_punitario /
						         `LOGABA`.`recursoumedida`.recursoumedida_factor)) / sum(if (
						         tipomovimiento.tipomovimiento_es = 'S',
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase))) /
						       (SELECT LOGABA.recursoumedida.recursoumedida_factor FROM
						       LOGABA.recursoumedida WHERE LOGABA.recursoumedida.recurso_id = ".$result['recurso_id']."
						       AND LOGABA.recursoumedida.umedida_id = ".$result['umedida_id'].") != '' 
							   THEN (sum(if (
						       tipomovimiento.tipomovimiento_es = 'S',
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase) *(
						       movimientobodegadetalle.movimientobodegadetalle_punitario *
						       `LOGABA`.`recursoumedida`.recursoumedida_factor)) / sum(if (
						       tipomovimiento.tipomovimiento_es = 'S',
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase))) *
						       (SELECT LOGABA.recursoumedida.recursoumedida_factor FROM
						       LOGABA.recursoumedida WHERE LOGABA.recursoumedida.recurso_id = ".$result['recurso_id']."
						       AND LOGABA.recursoumedida.umedida_id = ".$result['umedida_id'].") ELSE (SELECT
						       movimientobodegadetalle.movimientobodegadetalle_punitario 
						      FROM
								  movimientobodegadetalle
								  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id =
								  movimientobodega.movimientobodega_id)
								  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id =
								  tipomovimiento.tipomovimiento_id)
								  INNER JOIN LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id =
								  LOGABA.recursoumedida.recurso_id)
								  AND (movimientobodegadetalle.umedida_id = LOGABA.recursoumedida.umedida_id)
				
						       WHERE movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
						       movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
						       movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."'  AND 
							   movimientobodegadetalle.umedida_id = ".$result['umedida_id']." AND 
							   tipomovimiento.tipomovimiento_es = 'S'
						       HAVING MAX(movimientobodegadetalle.`movimientobodegadetalle_id`))
						       END As Total
						FROM movimientobodegadetalle
						     INNER JOIN movimientobodega ON (
						     movimientobodegadetalle.movimientobodega_id =
						     movimientobodega.movimientobodega_id)
						     INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id =
						     tipomovimiento.tipomovimiento_id)
						     INNER JOIN `LOGABA`.`recursoumedida` ON (
						     movimientobodegadetalle.recurso_id = `LOGABA`.`recursoumedida`.recurso_id)
						     AND (movimientobodegadetalle.umedida_id =
						     `LOGABA`.`recursoumedida`.umedida_id)
						WHERE movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
						      movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
						      movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."'";
					*/
					 $sql ="SELECT 
							  (LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM recursoumedida
							   WHERE recursoumedida.umedida_id = ".$result['umedida_id']." AND recursoumedida.recurso_id = ".$result['recurso_id'].")
							
							FROM
							  LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND 
							  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
							  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."' AND
							  LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MAX(LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
										  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
										  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."' )
							ORDER BY
							  LOGOBR.movimientobodega.movimientobodega_fecha";
					 $pmp = $base2->GetOne($sql);
					 
					 
					 if($pmp == ''){
					 
					  $sql ="SELECT 
							  (LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM recursoumedida
							   WHERE recursoumedida.umedida_id = ".$result['umedida_id']." AND recursoumedida.recurso_id = ".$result['recurso_id'].")
							
							FROM
							  LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND 
							  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
							  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  LOGOBR.movimientobodega.movimientobodega_fecha > '".$result['movimientobodega_fecha']."' AND
							  LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MIN(LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
										  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
										  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  LOGOBR.movimientobodega.movimientobodega_fecha > '".$result['movimientobodega_fecha']."' )
							ORDER BY
							  LOGOBR.movimientobodega.movimientobodega_fecha";
							$pmp = $base2->GetOne($sql);							
							
														
					 }				 					 
					 
					 $es="igual";
					 $cantidad = $result['movimientobodegadetalle_cantidadbase'];
				}
				else{
				    /*
					$sql ="SELECT CASE
						         WHEN (sum(if (tipomovimiento.tipomovimiento_es = 'S',
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase) *(
						         movimientobodegadetalle.movimientobodegadetalle_punitario *
						         `LOGABA`.`recursoumedida`.recursoumedida_factor)) / sum(if (
						         tipomovimiento.tipomovimiento_es = 'S',
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						         movimientobodegadetalle.movimientobodegadetalle_cantidadbase))) /
						       (SELECT LOGABA.recursoumedida.recursoumedida_factor FROM
						       LOGABA.recursoumedida WHERE LOGABA.recursoumedida.recurso_id = ".$result['recurso_id']."
						       AND LOGABA.recursoumedida.umedida_id = ".$result['umedida_id'].") != '' 
						       THEN (sum(if (
						       tipomovimiento.tipomovimiento_es = 'S',
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase) *(
						       movimientobodegadetalle.movimientobodegadetalle_punitario *
						       `LOGABA`.`recursoumedida`.recursoumedida_factor)) / sum(if (
						       tipomovimiento.tipomovimiento_es = 'S',
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase * - 1,
						       movimientobodegadetalle.movimientobodegadetalle_cantidadbase))) /
						       (SELECT LOGABA.recursoumedida.recursoumedida_factor FROM
						       LOGABA.recursoumedida WHERE LOGABA.recursoumedida.recurso_id = ".$result['recurso_id']."
						       AND LOGABA.recursoumedida.umedida_id = ".$result['umedida_id'].") ELSE (SELECT
						       movimientobodegadetalle.movimientobodegadetalle_punitario 
						      FROM
								  movimientobodegadetalle
								  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id =
								  movimientobodega.movimientobodega_id)
								  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id =
								  tipomovimiento.tipomovimiento_id)
								  INNER JOIN LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id =
								  LOGABA.recursoumedida.recurso_id)
								  AND (movimientobodegadetalle.umedida_id = LOGABA.recursoumedida.umedida_id)
				
						       WHERE movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
						       movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
						       movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."'  AND 
							   movimientobodegadetalle.umedida_id = ".$result['umedida_id']." AND 
							   tipomovimiento.tipomovimiento_es = 'S'
						       HAVING MAX(movimientobodegadetalle.`movimientobodegadetalle_id`))
						       END As Total
						FROM movimientobodegadetalle
						     INNER JOIN movimientobodega ON (
						     movimientobodegadetalle.movimientobodega_id =
						     movimientobodega.movimientobodega_id)
						     INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id =
						     tipomovimiento.tipomovimiento_id)
						     INNER JOIN `LOGABA`.`recursoumedida` ON (
						     movimientobodegadetalle.recurso_id = `LOGABA`.`recursoumedida`.recurso_id)
						     AND (movimientobodegadetalle.umedida_id =
						     `LOGABA`.`recursoumedida`.umedida_id)
						WHERE movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
						      movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
						      movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."'";
					 */
					 $sql ="SELECT 
					          IF(LOGOBR.movimientobodegadetalle.umedida_id = LOGOBR.movimientobodegadetalle.umedida_idbase,

								  (LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario ) /
									(SELECT recursoumedida.recursoumedida_factor
								   FROM recursoumedida
								   WHERE recursoumedida.umedida_id = ".$result['umedida_id']." AND recursoumedida.recurso_id = ".$result['recurso_id']." ),
								   LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario
					  		  )

							FROM
							  LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND 
							  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
							  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."' AND
							  LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MAX(LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
										  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
										  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."' )
							ORDER BY
							  LOGOBR.movimientobodega.movimientobodega_fecha";
					 
					 $pmp = $base2->GetOne($sql);
					 
					 if($pmp == ''){
					 
					  $sql ="SELECT 
					          IF(LOGOBR.movimientobodegadetalle.umedida_id = LOGOBR.movimientobodegadetalle.umedida_idbase,

								  (LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario ) /
									(SELECT recursoumedida.recursoumedida_factor
								   FROM recursoumedida
								   WHERE recursoumedida.umedida_id = ".$result['umedida_id']." AND recursoumedida.recurso_id = ".$result['recurso_id']." ),
								   LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario
					  		  )

							FROM
							  LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND 
							  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
							  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  LOGOBR.movimientobodega.movimientobodega_fecha > '".$result['movimientobodega_fecha']."' AND
							  LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MIN(LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  LOGOBR.movimientobodega.proyecto_id = ".$obra['proyecto_codigo']." AND
										  LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
										  LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  LOGOBR.movimientobodega.movimientobodega_fecha > '".$result['movimientobodega_fecha']."' )
							ORDER BY
							  LOGOBR.movimientobodega.movimientobodega_fecha";
					 
					 $pmp = $base2->GetOne($sql);
					 
					 
					 }
					 
					 $es="NO igual";
					 $cantidad = $result['movimientobodegadetalle_cantidad'] / $factorSecundario;
					
				}	
			
			//if($x == 4515 ){ print '<br>'.$sql.'<br>'; }			
				//if($es == "NO igual")	{									
				print '<br>'.$x.' - '.$result['recurso_id'].' - '.$result['umedida_idbase'].' - '.$factorPrincipal.' - '.$result['umedida_id'].' - '.$factorSecundario.' OBRA:'.$obra['proyecto_codigo'].' - '.$result['movimientobodegadetalle_punitario'].' - '.$pmp.' - '.$result['movimientobodega_fecha'].' - '.$result['movimientobodegadetalle_id'].' - '.$es.' - '.$result['movimientobodegadetalle_cantidadbase'].' - '.$cantidad;
				//}
				/*
				$sql = "UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = '$pmp'
				        WHERE movimientobodegadetalle_id = ".$result['movimientobodegadetalle_id'];
						*/
               // $base8->Execute($sql);
			   if($es == "NO igual")	{
			   $sql = "UPDATE movimientobodegadetalle SET movimientobodegadetalle_cantidadbase = '$cantidad'
				        WHERE movimientobodegadetalle_id = ".$result['movimientobodegadetalle_id'];
                //$base8->Execute($sql);
				}
				
			$x++;
		}
		
	}	
	
}



?>