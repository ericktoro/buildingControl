<?php
//$base8->debug= true;
include ("../../lib/config.php");

	$sql="  SELECT 
			  movimientobodegadetalle.movimientobodegadetalle_id,
			  `movimientobodega`.movimientobodega_fecha
			FROM
			  `movimientobodega`
			  INNER JOIN movimientobodegadetalle ON (`movimientobodega`.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			WHERE
			  movimientobodegadetalle.partida_id > 0 AND 
			  movimientobodegadetalle.moneda_id = 2 AND 
			  movimientobodegadetalle.movimientobodegadetalle_equivalencia = 1";
	$results= $base8->GetArray($sql);
	
	foreach ($results as $result){
		
		$sql="SELECT ufvalor FROM uf WHERE uffecha = '".$result['movimientobodega_fecha']."'";
		$uf= $base11->GetOne($sql);
		
		//print '<br>uf:'.$uf;
			$sql="UPDATE movimientobodegadetalle SET movimientobodegadetalle_equivalencia = '$uf' WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
			$base8->Execute($sql);
		
	}

?>