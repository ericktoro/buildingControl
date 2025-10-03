<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

$idProyecto=$_COOKIE['Obra'];

	 if (isset($_REQUEST['periodo']))
     {
          $periodo = $_REQUEST['periodo'];
     }
	 
//print 'fff'.$idProyecto;
	 
if($idProyecto > 0){	


$sql=" 	DELETE
		FROM
		  manoobra
		WHERE
		  manoobra.proyecto_codigo = $idProyecto AND manoobra.presupuestopartida_id = 0";
$base8->Execute($sql);
 

$sql=" SELECT 
			  manoobra.manoobra_id,
			  manoobra.manoobra_fecha,
			  manoobra.proyecto_codigo,
			  manoobra.personal_codigo,
			  manoobra.personal_nif
			FROM
			  manoobra
			WHERE 
			  manoobra.proyecto_codigo = $idProyecto 
			ORDER BY
			  manoobra.proyecto_codigo,
			  manoobra.personal_nif 
			  ";
	 $results=$base8->GetArray($sql);
//AND manoobra.manoobra_fecha < '2011-08-01'
	// print $sql; 
	 
	// $x=1; 
	 foreach($results as $result){
	 
	  // print '<br>'.$result['manoobra_id'].' - '.$result['manoobra_fecha'].' - '.$result['proyecto_codigo'].' - '.$result['personal_nif'];
	    
	    $sql="  SELECT 
				  remuneracion.altabaja.personal_codigo
				FROM
				  remuneracion.personal
				  INNER JOIN remuneracion.altabaja ON (remuneracion.personal.personal_codigo = remuneracion.altabaja.personal_codigo)
				WHERE
				  remuneracion.altabaja.proyecto_codigo = ".$result['proyecto_codigo']." AND 
				  remuneracion.altabaja.personal_nif = ".$result['personal_nif']."
				";
		$personalCodigo=$base3->GetOne($sql);		
				
		$sql="UPDATE manoobra SET personal_codigo = '$personalCodigo' WHERE manoobra_id = ".$result['manoobra_id']."";
		$base8->Execute($sql);		
			
		$x++;
		
			
		
		
	
	 
	 
	 }		  
  
  //   print '<br>'.$x;
//	 
	 
	 
	 
	 
	 
	 
	 
	 
	 ////////////////////////////////////////////////////////////////////////////
	 
	 
	 
	 
	 
	 
	 $sql=" SELECT 
			  manoobra.manoobra_id,
			  manoobra.manoobra_fecha,
			  manoobra.proyecto_codigo,
			  manoobra.personal_codigo,
			  manoobra.personal_nif
			FROM
			  manoobra
			WHERE 
			  manoobra.proyecto_codigo = $idProyecto 
			ORDER BY
			  manoobra.proyecto_codigo,
			  manoobra.personal_nif 
			  ";
	 $results=$base8->GetArray($sql);
//AND manoobra.manoobra_fecha < '2011-08-01'
	// print $sql; 
	 
	// $x=1; 
	 foreach($results as $result){
	 
	  // print '<br>'.$result['manoobra_id'].' - '.$result['manoobra_fecha'].' - '.$result['proyecto_codigo'].' - '.$result['personal_nif'];

			
		
		$sql="SELECT 
			  remuneracion.altabaja.personal_nif
			 FROM
			  remuneracion.personal
			  INNER JOIN remuneracion.altabaja ON (remuneracion.personal.personal_codigo = remuneracion.altabaja.personal_codigo)
			 WHERE
			  remuneracion.altabaja.proyecto_codigo = ".$result['proyecto_codigo']." AND 
			  remuneracion.altabaja.personal_codigo = ".$result['personal_codigo']."  
			  AND ((date_format(altabaja.personal_ingreso, '%Y-%m-%d')<='".$result['manoobra_fecha']."')
			 AND (date_format(altabaja.personal_egreso, '%Y-%m-%d')>='".$result['manoobra_fecha']."'))
			";		 
			
		//print '<br>'.$sql;					
		$personalNif=$base3->GetOne($sql);
	  
	  	if($result['personal_nif'] != $personalNif){
		
			if($personalNif != ""){		
				$sql="UPDATE manoobra SET personal_nif = '$personalNif' WHERE manoobra_id = ".$result['manoobra_id']."";
				$base8->Execute($sql);
			}
			if($personalNif == ""){		
				$sql="DELETE FROM manoobra WHERE manoobra_id = ".$result['manoobra_id']."";
				$base8->Execute($sql);
				
				$sql="INSERT INTO manoobra_elim (manoobra_id, manoobra_fecha, proyecto_codigo, personal_codigo, personal_nif) 
					  VALUES (".$result['manoobra_id'].", '".$result['manoobra_fecha']."', ".$result['proyecto_codigo'].", ".$result['personal_codigo'].", ".$result['personal_nif'].")";
				$base8->Execute($sql);
			}
		 
		//	print '<br>'.$sql;
		//	print '<br>'.$personalNif.' - '.$result['personal_nif'].' - '.$result['proyecto_codigo'].' - '.$result['manoobra_fecha'];			
		//	 $x++;
	    }	
	
	 
	 
	 }		  
  
    // print '<br>'.$x;






$sql="SELECT periodo.periodo_codigo FROM periodo WHERE periodo.periodo_orden=
      ( SELECT periodo.periodo_orden FROM periodo WHERE periodo.periodo_codigo = '".$periodo."' )";
$periodo_remuneracion=$base3->GetOne($sql);

// se obtiene la fechas del periodo
$sql="SELECT  `remuneracion`.`tramo`.tramo_mesini,
              `remuneracion`.`tramo`.tramo_diaini,
              `remuneracion`.`tramo`.tramo_mester,
              `remuneracion`.`tramo`.tramo_diater
      FROM    `GESPRO`.`proyecto`
      INNER JOIN `remuneracion`.`tramo` ON (`GESPRO`.`proyecto`.tramo_id = `remuneracion`.`tramo`.tramo_id)
      WHERE `GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
$vTRA= $base8->GetRow($sql);

$ano=substr($periodo_remuneracion,3,4);$mes=intval(substr($periodo_remuneracion,0,2))+$vTRA['tramo_mesini'];
if($mes==0){$mes=12;$ano=$ano-1;};$mes=str_pad($mes,2,'0',STR_PAD_LEFT );
$fec_desde=$ano.'-'.$mes.'-'.str_pad(intval($vTRA['tramo_diaini']),2,'0',STR_PAD_LEFT );

$ano=substr($periodo_remuneracion,3,4);$mes=intval(substr($periodo_remuneracion,0,2))+$vTRA['tramo_mester'];
if($mes>12){$mes=1;$ano=$ano+1;};$mes=str_pad($mes,2,'0',STR_PAD_LEFT );
$fec_hasta=$ano.'-'.$mes.'-'.str_pad(intval($vTRA['tramo_diater']),2,'0',STR_PAD_LEFT );

//print 'desde: '.$fec_desde.' hasta: '.$fec_hasta;

$cadenatermino="20,".substr($periodo_remuneracion,0,2).",".substr($periodo_remuneracion,3,4);

/////////////////////////////////////////////REPROCESAR MANO DE OBRA //////////////////////////////////////////

		$sql=" SELECT 
				  LOGPRE.obraspresupuesto.presupuesto_id
				FROM
				  LOGPRE.obraspresupuesto
				WHERE
				  LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
		$idPresupuesto=$base3->GetOne($sql);
			 
		$sql="  SELECT 
				  LOGPRE.obraspresupuesto.proyecto_codigo
				FROM
				  LOGPRE.obraspresupuesto
				WHERE
				  LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
		$proyectosCodigos=$base3->GetArray($sql);
		
		$x=0;
		$results = array();
				  
		foreach($proyectosCodigos as $proyectoCodigo){

		$sql= " SELECT 
				  manoobra.personal_nif,
				  SUM(turno.turno_factor) AS dias,
				  `remuneracion`.`personal`.personal_tipocontrato AS tipocontrato
				FROM
				  manoobra
				  INNER JOIN turno ON (manoobra.turno_id = turno.turno_id)
				  INNER JOIN `remuneracion`.`altabaja` ON (manoobra.proyecto_codigo = `remuneracion`.`altabaja`.proyecto_codigo)
				  AND (manoobra.personal_nif = `remuneracion`.`altabaja`.personal_nif)
				  INNER JOIN `remuneracion`.`personal` ON (`remuneracion`.`altabaja`.personal_codigo = `remuneracion`.`personal`.personal_codigo)
				WHERE
				  manoobra.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
				  manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta'
				GROUP BY
				  manoobra.personal_nif,
				  `remuneracion`.`personal`.personal_tipocontrato";
		$vNIF = $base8->GetArray($sql);
        //print '<br>'.$sql;
		//$x=0;
		
		foreach($vNIF as $result){
		
				$results[$x] = array();
				$results[$x]['personal_nif'] = $result['personal_nif'];
				$results[$x]['dias'] = $result['dias'];
				$results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
				$results[$x]['tipocontrato'] = $result['tipocontrato'];
				$x++;
				
		}
		
		}
		
			foreach($results AS $dNIF)
			{	
			   $sql="SELECT trae_costoempresa_haberes(".$dNIF['obra'].",'$periodo_remuneracion',".$dNIF['personal_nif'].") as haberes, 
							trae_costoempresa_leyessociales(".$dNIF['obra'].",'$periodo_remuneracion',".$dNIF['personal_nif'].") as leyes";
			   $costo = $base3->GetRow($sql); 
			//   print $sql;
			   $costodiario_haberes = $costo['haberes'] / $dNIF['dias'];
			   $costodiario_leyes = $costo['leyes'] / $dNIF['dias'];
			
			   
			   $sql= " SELECT variableperiodo.variableperiodo_valor as provfiniquito
					   FROM variableperiodo
					   WHERE
					   variableperiodo.proyecto_codigo = ".$dNIF['obra']." AND 
					   variableperiodo.variable_codigo = 'F888' AND
					   variableperiodo.personal_codigo = ".$dNIF['personal_nif']." AND 
					   variableperiodo.periodo_codigo = '$periodo_remuneracion'";
			   $prvfin=$base3->GetOne($sql);
			   
			   
			   //$costodiario_finiquitos  = $prvfin['provfiniquito']/$dNIF['dias']; 
			   $costodiario_finiquitos  = $prvfin/$dNIF['dias'];
					//print 'h'.$periodo_remuneracion;
				 // busca cada digitacion y actualiza costo dia
				// if($costodiario_haberes > 0){
				 $sql="UPDATE manoobra 
						  SET manoobra.manoobra_valor=$costodiario_haberes*( IF(manoobra.turno_id=3,1,0.5)),
							  manoobra.manoobra_prov1=$costodiario_leyes*( IF(manoobra.turno_id=3,1,0.5)),
							  manoobra.manoobra_prov2=$costodiario_finiquitos*( IF(manoobra.turno_id=3,1,0.5)),
							  manoobra.manoobra_estado=0          
						WHERE manoobra.proyecto_codigo = ".$dNIF['obra']." AND 
							  manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta' AND 
							  manoobra.personal_nif = ".$dNIF['personal_nif']; 
				 $base8->Execute($sql);	
				// }	
				// print '<br>'.$dNIF['obra'].' / '.$dNIF['personal_nif'].' / '.$fec_desde.' / '.$costodiario_haberes;
				 $x++;	
			} 
		
	//	}
		
		print '<center>Reproceso de Mano de Obra ha concluido Exitosamente. <br>Cantidad de Trabajadores Reprocesados: '.$x.'</center>';

}
else{

print '<center>Favor Seleccionar Proyecto !!</center>';

}


}



?>