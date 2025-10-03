<?
include('../../lib/config.php');

/*


	$sql="SELECT DISTINCT 
			  recurso.recurso_id,
			  recurso.recurso_nombre,
			  familia.familia_nombre,
			  CONCAT(SUBSTRING(familia.familia_nombre, 1, 3), '', SUBSTRING(recurso.recurso_nombre, 1, 2)) AS nombre
			FROM
			  recurso
			  INNER JOIN familia ON (recurso.familia_id = familia.familia_id)";
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);
	
	// print $sql;
   
     foreach($results AS $result)
     {	 	 
	 
	 		$sql="UPDATE recurso SET recurso_codigo = '".$result['nombre']."' WHERE recurso_id = '".$result['recurso_id']."' ";
            $base2->Execute($sql);	

     }


*/

	$sql="  SELECT 
			  recurso.recurso_codigo,
 			  COUNT(recurso.recurso_codigo) AS cantidad
			FROM
			  recurso
			GROUP BY
			  recurso.recurso_codigo
			ORDER BY
			  recurso.recurso_codigo";
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);
	
	
	foreach($results as $result){
		
		
		$sql="  SELECT 
				  recurso.recurso_id
				FROM
				  recurso
				WHERE
				  recurso.recurso_codigo = '".$result['recurso_codigo']."'
				ORDER BY
				  recurso.recurso_id";
		$results2= $base2->GetArray($sql);
		
		$x=1;
		
		 foreach($results2 as $result2){            
			
				if($x < 10){ $numero = $result['recurso_codigo'].'00'.$x; }
				if($x >= 10 && $x < 100){ $numero = $result['recurso_codigo'].'0'.$x; }
				if($x >= 100){ $numero = $result['recurso_codigo'].$x; }
				
				$sql="UPDATE recurso SET recurso_codigo = '".$numero."' WHERE recurso_id = '".$result2['recurso_id']."' ";
				$base2->Execute($sql);	
				
				$x++;
		}

	}
	
?>
