<?php
include("../../lib/config.php");
//$base8->debug=true;

	$sql=" SELECT 
			  manoobra.manoobra_id,
			  manoobra.manoobra_fecha,
			  manoobra.proyecto_codigo,
			  manoobra.personal_codigo,
			  manoobra.personal_nif
			FROM
			  manoobra
			WHERE 
			  manoobra.proyecto_codigo = 10013 
			ORDER BY
			  manoobra.proyecto_codigo,
			  manoobra.personal_nif 
			  ";
	 $results=$base8->GetArray($sql);
//AND manoobra.manoobra_fecha < '2011-08-01'
	// print $sql; 
	 
	 $x=1; 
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
  
     print '<br>'.$x;
	 
	 
	 
	 
	 
	 
	 
	 
	 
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
			  manoobra.proyecto_codigo = 10013 
			ORDER BY
			  manoobra.proyecto_codigo,
			  manoobra.personal_nif 
			  ";
	 $results=$base8->GetArray($sql);
//AND manoobra.manoobra_fecha < '2011-08-01'
	// print $sql; 
	 
	 $x=1; 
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
		 
			print '<br>'.$sql;
			print '<br>'.$personalNif.' - '.$result['personal_nif'].' - '.$result['proyecto_codigo'].' - '.$result['manoobra_fecha'];
			
			 $x++;
	    }	
	
	 
	 
	 }		  
  
     print '<br>'.$x;
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 


?>