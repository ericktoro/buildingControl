<?php
//$base->debug= true;
include("../../lib/config.php");

/*
$sql="SELECT 
		  `manoobra`.manoobra_fecha,
		  `manoobra`.proyecto_codigo,
		  `manoobra`.personal_nif,
		  `manoobra`.presupuestopartida_id,
		  `manoobra`.turno_id,
		  `manoobra`.manoobra_valor,
		  `manoobra`.manoobra_prov1,
		  `manoobra`.manoobra_prov2,
		  `manoobra`.manoobra_prov3,
		  `manoobra`.manoobra_estado,
		  `manoobra`.manoobra_digitacion,
		  `manoobra`.personal_codigo
		FROM
		  `manoobra`
		WHERE
		  `manoobra`.manoobra_digitacion LIKE '2012-10-01%'";
$resultados= $base8->GetArray($sql);




	foreach($resultados as $result){
		
		
	$sql="INSERT INTO
		  `manoobra_2012_10_02`(
		  manoobra_fecha,
		  proyecto_codigo,
		  personal_nif,
		  presupuestopartida_id,
		  turno_id,
		  manoobra_valor,
		  manoobra_prov1,
		  manoobra_prov2,
		  manoobra_prov3,
		  manoobra_estado,
		  manoobra_digitacion)
		VALUES(
		  '".$result[0]."',
		  '".$result[1]."',
		  '".$result[2]."',
		  '".$result[3]."',
		  '".$result[4]."',
		  '".$result[5]."',
		  '".$result[6]."',
		  '".$result[7]."',
		  '".$result[8]."',
		  '".$result[9]."',
		  '".$result[10]."')";	
	 $base8->Execute($sql);
		
		print '<br>'.$sql;	
		
		
		
	}

*/


$sql="SELECT 
	  variableperiodo.periodo_codigo,
	  variableperiodo.variable_codigo,
	  variableperiodo.personal_codigo,
	  variableperiodo.variableperiodo_valor,
	  variableperiodo.proyecto_codigo
	FROM
	  variableperiodo
	WHERE
	  variableperiodo.periodo_codigo = '01-2013' 
	  LIMIT 2000001,400000
	";
$resultados= $base3->GetArray($sql);


	foreach($resultados as $result){
		
		
	$sql=" INSERT INTO
			  variableperiodo(
			  periodo_codigo,
			  variable_codigo,
			  personal_codigo,
			  variableperiodo_valor,
			  proyecto_codigo)
			VALUES(
			  '".$result['periodo_codigo']."',
			  '".$result['variable_codigo']."',
			  '".$result['personal_codigo']."',
			  '".$result['variableperiodo_valor']."',
			  '".$result['proyecto_codigo']."')";	
	 $base14->Execute($sql);
		
		print '<br>'.$sql;	
			
		
	}


    print '<br> ok';	


?>

