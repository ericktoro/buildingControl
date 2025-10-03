<?
include("../../lib/config.php");
//$base8->debug=true;

$sql =" SELECT 
		  `movimientobodega`.tipomovimiento_id,
		  `movimientobodega`.movimientobodega_fecha,
		  `movimientobodega`.ordencompra_id,
		  `movimientobodega`.movimientobodega_id,
		  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id,
		  `".$prefijo."LOGABA`.`ordencompra`.cotizacion_id,
		  `".$prefijo."LOGABA`.`cotizacion`.cotizacion_id,
		  `movimientobodegadetalle`.recurso_id,
		  `".$prefijo."LOGABA`.`cotizacion`.moneda_id,
		  `movimientobodegadetalle`.moneda_id as moneda_1,
		  `movimientobodegadetalle`.movimientobodegadetalle_equivalencia,
		  `movimientobodegadetalle`.movimientobodegadetalle_id
		FROM
		  `movimientobodega`
		  INNER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (`movimientobodega`.ordencompra_id = `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id)
		  INNER JOIN `".$prefijo."LOGABA`.`cotizacion` ON (`".$prefijo."LOGABA`.`ordencompra`.cotizacion_id = `".$prefijo."LOGABA`.`cotizacion`.cotizacion_id)
		  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
		WHERE
		  `movimientobodega`.tipomovimiento_id = 'ECOC'";
/*

$sql= "SELECT 
		  movimientobodega.tipomovimiento_id,
		  movimientobodega.movimientobodega_fecha,
		  movimientobodega.movimientobodega_id,
		  movimientobodegadetalle.recurso_id,
		  movimientobodegadetalle.movimientobodegadetalle_id,
		  movimientobodega.proyecto_id,
		  movimientobodega.movimientobodega_digitacion
		FROM
		  movimientobodega
		  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
		WHERE
		  movimientobodega.tipomovimiento_id LIKE 'S%' AND
		  movimientobodegadetalle.recurso_id = 108216 AND 
		  movimientobodega.proyecto_id = 1026
		ORDER BY
		  movimientobodega.proyecto_id,
		  movimientobodegadetalle.recurso_id,
		  movimientobodega.movimientobodega_fecha,
		  movimientobodega.movimientobodega_digitacion";
*/
/*	$sql="SELECT
		      (movimientobodegadetalle.movimientobodegadetalle_cantidad * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor) * movimientobodegadetalle.movimientobodegadetalle_punitario
			  AS suma,		
		      movimientobodegadetalle.movimientobodegadetalle_cantidad * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor
		      AS cantidad,
		      tipomovimiento.tipomovimiento_es,
		      movimientobodega.movimientobodega_fecha,
		      movimientobodegadetalle.movimientobodega_id		
		FROM
		  movimientobodegadetalle
		  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
		  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
		  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
		  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)		WHERE
		  movimientobodegadetalle.recurso_id = 108216 AND 
		  movimientobodega.proyecto_id = 1039 AND 
		  movimientobodega.movimientobodega_fecha <= '2009-10-30' AND 
 		  movimientobodegadetalle.movimientobodegadetalle_id < 20180
		ORDER BY
		  movimientobodega.proyecto_id,
		  movimientobodegadetalle.recurso_id,
		  movimientobodega.movimientobodega_fecha,
		  movimientobodegadetalle.movimientobodegadetalle_id";*/
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);
	 //$sumaFinal=1;
	 //$cantidadFinal=1;
	 foreach ($results as $result){
/*
if($result['tipomovimiento_es'] == 'E')	{	
$sql="	SELECT
		      (movimientobodegadetalle.movimientobodegadetalle_cantidad * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor) * movimientobodegadetalle.movimientobodegadetalle_punitario
			  AS suma,		
		      movimientobodegadetalle.movimientobodegadetalle_cantidad * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor
		      AS cantidad		
		FROM
		  movimientobodegadetalle
		  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
		  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
		  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
		  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
		WHERE
		  movimientobodegadetalle.movimientobodegadetalle_cantidad > 0 AND
		  movimientobodega.proyecto_id = 1039 AND
		  movimientobodegadetalle.recurso_id = 108216 AND
		  movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."' AND
		  movimientobodega.movimientobodega_id < '".$result['movimientobodega_id']."'";
$resultado=$base8->GetRow($sql);

$sumaFinal = $sumaFinal + $result['suma'];
$cantidadFinal = $cantidadFinal + $result['cantidad'];

}*/
//if($result['tipomovimiento_es'] == 'S')	{	
/*$sql="	SELECT
		      (movimientobodegadetalle.movimientobodegadetalle_cantidad * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor) * movimientobodegadetalle.movimientobodegadetalle_punitario
			  AS suma,		
		      movimientobodegadetalle.movimientobodegadetalle_cantidad * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor
		      AS cantidad 		
		FROM
		  movimientobodegadetalle
		  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
		  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
		  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
		  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
		WHERE
		  movimientobodegadetalle.movimientobodegadetalle_cantidad > 0 AND
		  movimientobodega.proyecto_id = 1039 AND
		  movimientobodegadetalle.recurso_id = 108216 AND
		  movimientobodega.movimientobodega_fecha <= '".$result['movimientobodega_fecha']."' AND
		  movimientobodega.movimientobodega_id < '".$result['movimientobodega_id']."'";
//print '<br>'.$sql;*/
//$resultado=$base8->GetRow($sql);
/*
$sumaFinal = $sumaFinal - $result['suma'];
$cantidadFinal = $cantidadFinal - $result['cantidad'];
if($sumaFinal>0){ $pmp = $sumaFinal / $cantidadFinal; }
else{ $pmp = 0; }
*/
//$sql="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = '$pmp' WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
//$base8->Execute($sql);

//}
	// $pmp = $sumaFinal / $cantidadFinal;
//	print "</br>TIPO:".$result['tipomovimiento_es']." - $:".$sumaFinal." - CANTIDAD:".$cantidadFinal." - ID: ".$result['movimientobodega_id']." - FECHA: ".$result['movimientobodega_fecha']." - SUMA: ".$pmp;
	
	 	/*
	 	if($result['moneda_id'] != $result['moneda_1']){
	 		$moneda = $result['moneda_id'];
	 		$sql ="UPDATE movimientobodegadetalle SET moneda_id = $moneda WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	 		$base8->Execute($sql);
	 		$count++;
	 	}	 		 	
	 	*/
	 	if($result['moneda_id'] == 1){
	 		$sql ="UPDATE movimientobodegadetalle SET movimientobodegadetalle_equivalencia = 1 WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	 		//$base8->Execute($sql);
	 		$count++;
	 	}
	 	
	    if($result['moneda_id'] == 3){
	    	$sql="SELECT movimientobodegadetalle_punitario FROM movimientobodegadetalle WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	    	$punitario=$base8->GetOne($sql);
	    	
	    	$valors = $punitario * 550;
	    	
	 		$sql ="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = '$valors',
	 		       movimientobodegadetalle_equivalencia = 550 WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	 		//$base8->Execute($sql);
	 		$count++;
	 	}	 	
	 	
	    if($result['moneda_id'] == 2){
	    	
	    	$sql="SELECT ufvalor FROM uf WHERE uffecha = '".$result['movimientobodega_fecha']."'";
	    	$equivalencia=$base11->GetOne($sql);
	    	
	    	$sql="SELECT movimientobodegadetalle_punitario FROM movimientobodegadetalle WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	    	$punitario=$base8->GetOne($sql);
	    	
	    	$valors = $punitario * $equivalencia;
	    	
	 		$sql ="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = '$valors', 
	 		       movimientobodegadetalle_equivalencia = $equivalencia WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	 		//$base8->Execute($sql);
	 		$count++;
	 		print '<br>'.$equivalencia.' - '.$valors.' - '.$result['moneda_id'].' - '.$result['movimientobodegadetalle_id'];
	 	}
	 	
	    /*
	        $sql ="SELECT movimientobodegadetalle_punitario, movimientobodegadetalle_equivalencia FROM movimientobodegadetalle WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	        $detalleMov=$base8->GetRow($sql);
	        
	        $punitario=$detalleMov['movimientobodegadetalle_punitario'] * $detalleMov['movimientobodegadetalle_equivalencia'];
	 		$punitario=round($punitario);
	        
	        $sql ="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = '$punitario', moneda_id = 1 WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	 		$base8->Execute($sql);
	 		$count++;
	 	     print "</br>Precio Unitario:".$detalleMov['movimientobodegadetalle_punitario']." - Equivalencia:".$detalleMov['movimientobodegadetalle_equivalencia']." - Precio Final:".$punitario;
	 	*/
/*
	 	$pmp = $base8->GetOne("SELECT PMP_2(".$result['proyecto_id'].",".$result['recurso_id'].",'".$result['movimientobodega_fecha']."','".$result['movimientobodega_digitacion']."')");
	 	$sql="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = '$pmp', moneda_id = 1 WHERE movimientobodegadetalle_id = '".$result['movimientobodegadetalle_id']."'";
	 	$base8->Execute($sql);
	 	$count++;
*/
	 		 	
	 }
 
	// print "Total registros:".$cuenta_registros." - Updateados:".$count;

/*

$sql="SELECT proyecto_id FROM movimientobodega GROUP BY proyecto_id";
$obras= $base8->GetArray($sql);

	foreach ($obras as $obra){		
		
	}

*/











?>
