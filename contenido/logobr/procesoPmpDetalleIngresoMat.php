<?php 
//$base8->debug=true;
include ("../../lib/config.php");
/*
$sql = "SELECT 
		  movimientobodegadetalle.movimientobodegadetalle_id,
		  movimientobodegadetalle.recurso_id,
		  movimientobodegadetalle.umedida_idbase,
		  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
		  movimientobodegadetalle.umedida_id,
		  movimientobodegadetalle.movimientobodegadetalle_cantidad,
		  movimientobodega.movimientobodega_fecha,
		  LOGABA.recursoumedida.recursoumedida_factor,
		  (movimientobodegadetalle.movimientobodegadetalle_cantidad * LOGABA.recursoumedida.recursoumedida_factor) AS result,
		  movimientobodega.proyecto_id,
		  `tipomovimiento`.tipomovimiento_es,
		  movimientobodegadetalle.movimientobodegadetalle_punitario
		FROM
		  movimientobodega
		  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
		  INNER JOIN LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = LOGABA.recursoumedida.recurso_id)
		  AND (movimientobodegadetalle.umedida_id = LOGABA.recursoumedida.umedida_id)
		  INNER JOIN `tipomovimiento` ON (movimientobodega.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
		WHERE
		  `tipomovimiento`.tipomovimiento_es = 'S' AND 
		  movimientobodegadetalle.movimientobodegadetalle_cantidad > 0";
*/
$sql= " SELECT 
		  `movimientobodega`.proyecto_id,
		  `movimientobodegadetalle`.recurso_id,
		  `movimientobodega`.movimientobodega_fecha,
		  `movimientobodega`.movimientobodega_id,
		  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_factor,
		  `movimientobodegadetalle`.movimientobodegadetalle_id,
		  movimientobodegadetalle.movimientobodegadetalle_punitario
		FROM
		  `movimientobodega`
		  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
		  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
		  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (`movimientobodegadetalle`.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
		  AND (`movimientobodegadetalle`.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
		WHERE
		  `tipomovimiento`.tipomovimiento_es = 'S'
		ORDER BY
		  `movimientobodega`.proyecto_id,
		  `movimientobodegadetalle`.recurso_id,
		  `movimientobodega`.movimientobodega_fecha,
		  `movimientobodega`.movimientobodega_id";

$resultados=$base8->GetArray($sql);


foreach($resultados as $result){

//$fecha=date("Y-m-d", strtotime($result['movimientobodega_fecha']." - 1 day"));
/*
$sql = "SELECT
		(
		SUM(
		  (movimientobodegadetalle.movimientobodegadetalle_cantidad * if(tipomovimiento.tipomovimiento_es = 'S', -1, 1)*
		  LOGABA.recursoumedida.recursoumedida_factor)*movimientobodegadetalle.movimientobodegadetalle_punitario
		  )
		/
		SUM(
		  movimientobodegadetalle.movimientobodegadetalle_cantidad * if(tipomovimiento.tipomovimiento_es = 'S', -1, 1)*
		  LOGABA.recursoumedida.recursoumedida_factor
		  )
		) AS result 	
		FROM
		  movimientobodegadetalle
		  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
		  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
		  INNER JOIN LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = LOGABA.recursoumedida.recurso_id)
		  AND (movimientobodegadetalle.umedida_id = LOGABA.recursoumedida.umedida_id)
		WHERE
		  movimientobodegadetalle.movimientobodegadetalle_cantidad > 0 AND
		  movimientobodega.proyecto_id = ".$result['proyecto_id']." AND
		  movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND
		  movimientobodega.movimientobodega_fecha <= '".$fecha."'";
$results=$base8->GetOne($sql);
*/
$results = $base8->GetOne("SELECT PMP_2(".$result['proyecto_id'].",".$result['recurso_id'].",'".$result['movimientobodega_fecha']."',".$result['movimientobodega_id'].")");

$precio =$results * $result['recursoumedida_factor'];

$sql="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = $precio WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
$base8->Execute($sql);

print $result['movimientobodegadetalle_punitario']." - ".$precio."<br>";

}




















?>