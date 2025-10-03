<?
include ("../lib/config.php");
//$base9->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
	 }
	 if (isset($_REQUEST['buscar'])) 
     {
          $buscar = $_REQUEST['buscar'];
	 }
	 if (isset($_REQUEST['varExtra'])) 
     {
          $varExtra = $_REQUEST['varExtra'];
	 }	   
	 $fecha=date('Y-m-d');
	 $fechaActual=date('Y-m-d');
	 $idProyecto=$_COOKIE['Obra'];
	 
	 if($buscar != "" && $buscar != "#"){
	         $buscar = strtoupper($buscar);
			 if($opcion==1){
				$sql="SELECT m.marca_nombre AS nom, m.marca_id as id, $idProyecto as obra FROM ".$prefijo."LOGABA.marca AS m WHERE m.marca_nombre LIKE '$buscar%' ORDER BY m.marca_nombre";	 	
			 }
	 		 if($opcion==2){
				$sql="SELECT CONCAT(umedida_nombre,' - ',recursoumedida_factor) AS nom, umedida.umedida_id as id, $idProyecto as obra FROM recursoumedida JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recurso_id = '$varExtra' AND umedida_nombre LIKE '$buscar%'" ;
			 }
	 		 if($opcion==3){
				$sql="SELECT recurso_nombre AS nom, recurso_id as id, $idProyecto as obra FROM recurso WHERE recurso_nombre LIKE '$buscar%'" ;
			 }
	 		 if($opcion==4){
				$sql="SELECT CONCAT(umedida_nombre,' - ',recursoumedida_factor) AS nom, umedida.umedida_id as id, $idProyecto as obra FROM recursoumedida JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recurso_id = '$varExtra' AND umedida_nombre LIKE '$buscar%'" ;
			 }
	 		 if($opcion==5){
			 
			    $sql=" SELECT 
						  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id
						FROM
						  ".$prefijo."LOGPRE.obraspresupuesto
						WHERE
						  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
				$idPresupuesto=$base3->GetOne($sql);
			 
			    $sql="  SELECT 
						  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo
						FROM
						  ".$prefijo."LOGPRE.obraspresupuesto
						WHERE
						  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
				$proyectosCodigos=$base3->GetArray($sql);
				
				  $x=0;
				  $results = array();
				  
				  foreach($proyectosCodigos as $proyectoCodigo){
			            //altabaja.personal_egreso >= '$fecha' AND
						/*$sql="SELECT CONCAT(personal.personal_apaterno,' ',personal.personal_nombre) AS nom, altabaja.personal_nif as id 
							  FROM personal JOIN altabaja ON personal.personal_codigo = altabaja.personal_codigo 
							  WHERE  altabaja.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
							  personal.personal_apaterno LIKE '$buscar%'" ; */
							  
						$sql="  SELECT 
								  CONCAT(personal.personal_apaterno, ' ', personal.personal_nombre) AS nom,
								  (SELECT
									   MAX(a.personal_nif)
									FROM
									   personal AS p
									INNER JOIN altabaja AS a ON (p.personal_codigo = a.personal_codigo)
									WHERE
									   a.proyecto_codigo = altabaja.proyecto_codigo AND
									   p.personal_codigo =  personal.personal_codigo
								) as id
								FROM
								  personal
								  INNER JOIN altabaja ON (personal.personal_codigo = altabaja.personal_codigo)
								WHERE
								  altabaja.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
								  altabaja.personal_egreso >= '$fecha' AND
								  personal.personal_apaterno LIKE '$buscar%'
								GROUP BY id
								ORDER BY
								  personal.personal_apaterno";	  
					    $resultas=$base3->GetArray($sql);
						
						foreach($resultas as $result){
						
							 if($proyectoCodigo['proyecto_codigo'] != $idProyecto){
							
							  $sql="SELECT 
									  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
									FROM
									  `".$prefijo."GESPRO`.`proyecto`
									WHERE
									  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";
							  $pertenece= $base3->GetOne($sql);
							  $pertenece = " - (".$pertenece.")";
							}
							else{ $pertenece = ""; }
						
							 $results[$x] = array();
							 $results[$x]['nom'] = $result['nom'].' '.$pertenece;
							 $results[$x]['id'] = $result['id'];
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
						 
						} 
						
				  }
			
			
			
			 }
	 	     if($opcion==6){
				$sql="SELECT p.partida_nombre AS nom, pp.presupuestopartida_id as id, $idProyecto as obra,
				
				
					   (SELECT 
				           ".$prefijo."LOGOBR.avance.avance_porcentaje
				       FROM
				           ".$prefijo."LOGOBR.avance
				       WHERE
				           ".$prefijo."LOGOBR.avance.presupuestopartida_id =  pp.presupuestopartida_id
				       ORDER BY
				           ".$prefijo."LOGOBR.avance.avance_id DESC
				       LIMIT 1) as avance,
				
				        DATEDIFF('$fechaActual',(SELECT 
				  	       ".$prefijo."LOGOBR.avance.avance_fecha
					    FROM
				  			".$prefijo."LOGOBR.avance
						WHERE
				  			".$prefijo."LOGOBR.avance.presupuestopartida_id = pp.presupuestopartida_id
						ORDER BY
				  			".$prefijo."LOGOBR.avance.avance_id DESC
						LIMIT 1)) AS fecha
				
				 
						FROM presupuestopartida AS pp 
						JOIN partida AS p ON pp.partida_id = p.partida_codigo
						JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
						WHERE pr.proyecto_codigo = '$idProyecto' AND p.partida_nombre LIKE '$buscar%' 
						AND presupuesto_version = (SELECT
						MAX(presupuesto_version) FROM presupuesto  WHERE
						proyecto_codigo = '$idProyecto')
						
                        HAVING (avance < 100) OR (avance IS NULL) OR (fecha <= 30)
						
						ORDER BY p.partida_nombre";
			
					/*******/	
						
			 }
			 if($opcion==7){
			 	$sql="SELECT 
						  recurso.recurso_nombre AS nom,
						  recurso.recurso_id AS id, $idProyecto as obra
						FROM
						  ".$prefijo."LOGOBR.movimientobodegadetalle
						  INNER JOIN recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
						  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodega` ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id)
						  INNER JOIN `".$prefijo."LOGOBR`.`tipomovimiento` ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = `".$prefijo."LOGOBR`.`tipomovimiento`.tipomovimiento_id)
						WHERE
						  recurso_nombre LIKE '$buscar%' AND 
						  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto 
						GROUP BY
						  recurso.recurso_id";
						  /*AND 
						  `".$prefijo."LOGOBR`.`tipomovimiento`.tipomovimiento_es = 'E'*/
			 }
			 if($opcion==8){
			 	$sql=	"SELECT 
						  proveedor.proveedor_id AS id,
						  proveedor.proveedor_nombre AS nom, $idProyecto as obra
						FROM
						  ".$prefijo."LOGABA.cotizacion
						  INNER JOIN ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.cotizacion.cotizacion_id = ".$prefijo."LOGABA.ordencompra.cotizacion_id)
						  INNER JOIN proveedor ON (".$prefijo."LOGABA.cotizacion.proveedor_id = proveedor.proveedor_id)
						  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGABA.ordencompra.ordencompra_id = ".$prefijo."LOGOBR.movimientobodega.ordencompra_id)
						WHERE
						  proveedor.proveedor_nombre LIKE '$buscar%' AND
						  ".$prefijo."LOGOBR.movimientobodega.proyecto_id = $idProyecto
						GROUP BY
						  proveedor.proveedor_nombre";
			 }
	 		 if($opcion==9){
			  $sql="SELECT p.partida_nombre AS nom, pp.presupuestopartida_id as id , $idProyecto as obra
			  
					FROM presupuestopartida AS pp 
					JOIN partida AS p ON pp.partida_id = p.partida_codigo
					JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
					WHERE pr.proyecto_codigo = '$idProyecto' AND p.partida_nombre LIKE '$buscar%' 
			        AND presupuesto_version = (SELECT
					MAX(presupuesto_version) FROM presupuesto  WHERE
					proyecto_codigo = '$idProyecto')
					

					
			        ORDER BY p.partida_nombre";
			        
			        	/**********/
			 }
	 		 if($opcion==10){
			 	$sql="	SELECT 
						  recurso.recurso_nombre AS nom,
						  recurso.recurso_id AS id, $idProyecto as obra
						FROM
						  ".$prefijo."LOGOBR.movimientobodegadetalle
						  INNER JOIN recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
						  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodega` ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id)
						WHERE
						  recurso_nombre LIKE '$buscar%' AND 
						  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto
						GROUP BY
						  recurso.recurso_id";
			 }
	 		 if($opcion==11){
			 	$sql=	"SELECT 
						  proveedor.proveedor_id AS id,
						  proveedor.proveedor_nombre AS nom, $idProyecto as obra
						FROM
						  ".$prefijo."LOGABA.cotizacion
						  INNER JOIN ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.cotizacion.cotizacion_id = ".$prefijo."LOGABA.ordencompra.cotizacion_id)
						  INNER JOIN proveedor ON (".$prefijo."LOGABA.cotizacion.proveedor_id = proveedor.proveedor_id)
						  INNER JOIN `".$prefijo."LOGOBR`.`subcontrato` ON (".$prefijo."LOGABA.ordencompra.ordencompra_id = `".$prefijo."LOGOBR`.`subcontrato`.ordencompra_id)
						WHERE
						  proveedor.proveedor_nombre LIKE '$buscar%' AND 
						  `".$prefijo."LOGOBR`.`subcontrato`.proyecto_id = $idProyecto
						GROUP BY
						  proveedor.proveedor_nombre";
			 }
			 if($opcion==12){
			 	$sql="SELECT p.partida_nombre AS nom, pp.presupuestopartida_id as id , $idProyecto as obra
			  
					FROM presupuestopartida AS pp 
					JOIN partida AS p ON pp.partida_id = p.partida_codigo
					JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
					WHERE pr.proyecto_codigo = '$idProyecto' AND p.partida_nombre LIKE '$buscar%' 
			        AND presupuesto_version = (SELECT
					MAX(presupuesto_version) FROM presupuesto  WHERE
					proyecto_codigo = '$idProyecto')
					

					
			        ORDER BY p.partida_nombre";
						  
						  	/**********/
			 	
			 }
			 
			 if($opcion==13){
			 	$sql="SELECT 
						  recurso.recurso_nombre AS nom,
						  recurso.recurso_id AS id, $idProyecto as obra
						FROM
						  ".$prefijo."LOGOBR.movimientobodegadetalle
						  INNER JOIN recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
						  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodega.movimientobodega_id)
						  INNER JOIN `".$prefijo."LOGOBR`.`tipomovimiento` ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = `".$prefijo."LOGOBR`.`tipomovimiento`.tipomovimiento_id)
						WHERE
						  recurso_nombre LIKE '$buscar%' AND 
						  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto AND 
  						  `".$prefijo."LOGOBR`.`tipomovimiento`.tipomovimiento_es = 'E'
						GROUP BY
						  recurso.recurso_id";
			 }
			 
			 if($opcion == 14){
			 
			    $sql=" SELECT 
						  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id
						FROM
						  ".$prefijo."LOGPRE.obraspresupuesto
						WHERE
						  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
				$idPresupuesto=$base3->GetOne($sql);
			 
			    $sql="  SELECT 
						  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo
						FROM
						  ".$prefijo."LOGPRE.obraspresupuesto
						WHERE
						  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
				$proyectosCodigos=$base3->GetArray($sql);
				
				  $x=0;
				  $results = array();
				  
				  foreach($proyectosCodigos as $proyectoCodigo){
			 
					$sql= " SELECT 
							  CONCAT(personal.personal_apaterno, ' ', personal.personal_nombre) AS nom,
							  altabaja.personal_nif AS id, $idProyecto as obra
							FROM
							  personal
							  INNER JOIN altabaja ON (personal.personal_codigo = altabaja.personal_codigo)
							  INNER JOIN ".$prefijo."LOGOBR.manoobra ON (altabaja.personal_nif = ".$prefijo."LOGOBR.manoobra.personal_nif)
							  AND (altabaja.proyecto_codigo = ".$prefijo."LOGOBR.manoobra.proyecto_codigo)
							WHERE
							  altabaja.personal_egreso >= '$fecha' AND 
							  altabaja.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
							  personal.personal_apaterno LIKE '$buscar%'
							GROUP BY
							  id
							ORDER BY
							  nom";
					$resultas=$base3->GetArray($sql);
							  
					foreach($resultas as $result){
						
							 if($proyectoCodigo['proyecto_codigo'] != $idProyecto){
							
							  $sql="SELECT 
									  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
									FROM
									  `".$prefijo."GESPRO`.`proyecto`
									WHERE
									  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";
							  $pertenece= $base3->GetOne($sql);
							  $pertenece = " - (".$pertenece.")";
							}
							else{ $pertenece = ""; }
						
							 $results[$x] = array();
							 $results[$x]['nom'] = $result['nom'].' '.$pertenece;
							 $results[$x]['id'] = $result['id'];
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
						 
						} 
						  
				 }
			 
			 }
			 
			 if($opcion == 15){
			 
			    $sql =" SELECT 
				          `cargos`.cargos_nombre AS nom,
						  `cargos`.cargos_codigo AS id, $idProyecto as obra
						FROM
						  `altabaja`
						  INNER JOIN `".$prefijo."LOGOBR`.`manoobra` ON (`altabaja`.personal_nif = `".$prefijo."LOGOBR`.`manoobra`.personal_nif)
						  INNER JOIN `cargos` ON (`altabaja`.cargos_codigo = `cargos`.cargos_codigo)
						WHERE
						  `".$prefijo."LOGOBR`.`manoobra`.proyecto_codigo = $idProyecto AND 
						  `cargos`.cargos_nombre LIKE '$buscar%' 
						GROUP BY
						  `cargos`.cargos_nombre
						ORDER BY
						  `cargos`.cargos_nombre";			 
			 }
			 
			  if($opcion == 16){
			 
			    $sql="SELECT 
						  proveedor.proveedor_id AS id,
						  proveedor.proveedor_nombre AS nom, $idProyecto as obra
						FROM
						  ".$prefijo."LOGABA.cotizacion
						  INNER JOIN ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.cotizacion.cotizacion_id = ".$prefijo."LOGABA.ordencompra.cotizacion_id)
						  INNER JOIN proveedor ON (".$prefijo."LOGABA.cotizacion.proveedor_id = proveedor.proveedor_id)
						  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGABA.ordencompra.ordencompra_id = ".$prefijo."LOGOBR.movimientobodega.ordencompra_id)
						WHERE
						  proveedor.proveedor_nombre LIKE '$buscar%' 
						GROUP BY
						  proveedor.proveedor_nombre";	
			 }
			 
			 if($opcion == 17){
			 
			     $sql="SELECT p.partida_nombre AS nom, pp.partida_id as id , $idProyecto as obra			     
				 
					FROM presupuestopartida AS pp 
					JOIN partida AS p ON pp.partida_id = p.partida_codigo
					JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
					WHERE p.partida_nombre LIKE '$buscar%' 
			        AND presupuesto_version = (SELECT
					MAX(presupuesto_version) FROM presupuesto)
			        ORDER BY p.partida_nombre";
			        

			 }
			 
			 if($opcion == 18){
			 
			     $sql="SELECT 
						  recurso.recurso_nombre AS nom,
						  recurso.recurso_id AS id, $idProyecto as obra
						FROM
						  ".$prefijo."LOGOBR.movimientobodegadetalle
						  INNER JOIN recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
						  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodega` ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id)
						WHERE
						  recurso_nombre LIKE '$buscar%' 
						GROUP BY
						  recurso.recurso_id";
			 }
			 
			 if($opcion == 19){
			 
			     $sql=" SELECT 
						  recurso.recurso_nombre AS nom,
						  recurso.recurso_id AS id, $idProyecto as obra
						FROM
						  `recurso`
						  INNER JOIN `detallecotizacion` ON (`recurso`.recurso_id = `detallecotizacion`.material_id) 
						WHERE
						  recurso_nombre LIKE '$buscar%' 
						GROUP BY
						  recurso.recurso_id";
			 }
			 
			 if($opcion == 20){
			 
			    $sql="SELECT 
						  proveedor.proveedor_id AS id,
						  proveedor.proveedor_nombre AS nom, $idProyecto as obra
						FROM
						  ".$prefijo."LOGABA.cotizacion
						  INNER JOIN ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.cotizacion.cotizacion_id = ".$prefijo."LOGABA.ordencompra.cotizacion_id)
						  INNER JOIN proveedor ON (".$prefijo."LOGABA.cotizacion.proveedor_id = proveedor.proveedor_id)
					  WHERE
						  proveedor.proveedor_nombre LIKE '$buscar%' 
						GROUP BY
						  proveedor.proveedor_nombre";	
			 }
			 
			 if($opcion==1 || $opcion==2 || $opcion==3 || $opcion==4 || $opcion==7 || $opcion==10 || $opcion==13 || $opcion==18 || $opcion==19){
			 $results=$base2->GetArray($sql); }
			 if($opcion==15){
			 $results=$base3->GetArray($sql);
			 }
	 		 if($opcion==6 || $opcion==9 || $opcion==12  || $opcion==17 ){
			 $results=$base4->GetArray($sql);
			 }
	 		 if($opcion==8 || $opcion==11 || $opcion==16 || $opcion==20){
			 $results=$base9->GetArray($sql);
			 }
			 //print $sql;	
		
			 ?>
			 <table border="0" cellpadding="0" cellspacing="0">
			 	<tr>
			 		<td align="right" id="li_form">
			 			<a href="#"><font color="white" onclick="autocompletar(<?=$opcion?>,'#')">Cerrar</font></a>
			 		</td>
			 		
			 	</tr>
			 <?php 
			 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
		     foreach($results AS $result) 
		     {	
		     	//minuscula = strtolower(cadena)
		     	$buscar = strtoupper ($buscar);
		     	$buscar2 = strtoupper ($result['nom']);
		     

				$partes = str_replace($buscar,"",$buscar2);
				
				//print $buscar2;
?>		
						<tr>
					         <td id="li_form" height="20px" align="left"><a href="#" onclick="responses(<?=$result['id']?>,'<?=$result['nom']?>',<?=$opcion?>,<?=$result['obra']?>)"><font color="red"><u><?=$buscar?></u>
					         	
					         </font><font color="white"><?php echo $partes?></font></a></td>
						</tr>
		<?php 		 				   			  
		
			}
			?></table>
			<?php 
	 }

}
?>
