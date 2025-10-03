<?php 
include('../../lib/config.php');


$idProyecto=$_COOKIE['Obra'];

$sql="SELECT 
	  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
	  ".$prefijo."GESPRO.proyecto.proyecto_nombrecorto,
	  ".$prefijo."GESPRO.proyecto.proyecto_sigla,
	  ".$prefijo."GESPRO.proyecto.proyecto_codigo, 
	  ".$prefijo."remuneracion.empresa.empresa_nombre,
	  ".$prefijo."remuneracion.empresa.empresa_codigo
FROM
	  ".$prefijo."GESPRO.proyecto
	  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
WHERE
  ".$prefijo."GESPRO.proyecto.proyecto_codigocopre=$idProyecto";
	$results=$base8->GetArray($sql);
	foreach ($results as $result){
	$proyecto_nombre=$result[proyecto_nombre];
	$empresa_nombre=$result[empresa_nombre];
	$empresa_codigo=$result[empresa_codigo];
	}
	//print 'dddd'.$_GET["start_date"];
	 if ($_GET["start_date"])
     {
	$condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') >= '".$_GET["start_date"]."' AND";
     }
	 
	 if ($_GET["end_date"])
     {
	$condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') <= '".$_GET["end_date"]."' AND";
     }


	 if ($_GET["recurso"]){
	 $condicion.="  concat(`".$prefijo."remuneracion`.`personal`.personal_apaterno,' ',`".$prefijo."remuneracion`.`personal`.personal_amaterno,' ',`".$prefijo."remuneracion`.`personal`.personal_nombre) LIKE '%".$_GET['recurso']."%' AND";
	 }
	

	 if ($_GET["partida"]){
	$condicion.=" partida.partida_nombre LIKE '%".$_GET['partida']."%' AND";
	}
	
	if ($_GET["cargo"]){
	$condicion.=" `".$prefijo."remuneracion`.`cargos`.cargos_nombre LIKE '%".$_GET['cargo']."%' AND";
	}
	
				$sql="  SELECT 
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
	

					  $sql="SELECT
					  concat(`".$prefijo."remuneracion`.`personal`.personal_apaterno,' ',`".$prefijo."remuneracion`.`personal`.personal_amaterno,' ',`".$prefijo."remuneracion`.`personal`.personal_nombre) AS nombre,
					  `remuneracion`.`cargos`.cargos_nombre AS cargo,
					  `turno`.turno_nombre AS turno,
					  `".$prefijo."LOGPRE`.`partida`.partida_nombre AS partida,
					  `manoobra`.manoobra_valor AS haberes,
					  `manoobra`.manoobra_prov1 AS leyes,
					  `manoobra`.manoobra_prov2 AS finiquito,
					   DATE_FORMAT( `manoobra`.manoobra_fecha,'%d-%m-%Y') AS fecha, 
					   manoobra.manoobra_id
					FROM
					  `".$prefijo."LOGOBR`.`manoobra`
					  INNER JOIN `turno` ON (`manoobra`.turno_id = `turno`.turno_id)
					  INNER JOIN `".$prefijo."remuneracion`.`altabaja` ON (`manoobra`.personal_nif = `".$prefijo."remuneracion`.`altabaja`.personal_nif)
					  INNER JOIN `".$prefijo."remuneracion`.`personal` ON (`".$prefijo."remuneracion`.`altabaja`.personal_codigo = `".$prefijo."remuneracion`.`personal`.personal_codigo)
					  INNER JOIN `".$prefijo."remuneracion`.`cargos` ON (`".$prefijo."remuneracion`.`altabaja`.cargos_codigo = `".$prefijo."remuneracion`.`cargos`.cargos_codigo)
					  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`manoobra`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
					  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
					WHERE $condicion 
					  `manoobra`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
					   `".$prefijo."remuneracion`.`altabaja`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."
					
					ORDER BY nombre,`manoobra`.manoobra_fecha "; 
		//$resultado=$base8->Execute($sql);
		//print $sql;
		//break;
		$resultas=$base8->GetArray($sql);
  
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
							 $results[$x]['nombre'] = $result['nombre'].' '.$pertenece;
							 $results[$x]['cargo'] = $result['cargo'];							 
							 $results[$x]['turno'] = $result['turno'];
							 $results[$x]['partida'] = $result['partida'];
							 $results[$x]['haberes'] = $result['haberes'];							 
							 $results[$x]['leyes'] = $result['leyes'];
							 $results[$x]['finiquito'] = $result['finiquito'];
							 $results[$x]['fecha'] = $result['fecha'];
							 $results[$x]['manoobra_id'] = $result['manoobra_id'];							 
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
						 
						} 
		



        }
   
?>
<table width="800%" border="1">

 <tr>
    <td colspan="3" align="left">NOMBRE EMPRESA</td>
    <td colspan="3" align="left"><?=$empresa_nombre?></td>
    
  </tr>

  <tr>
    <td colspan="3" align="left">OBRA</td>
    <td colspan="3" align="left"><?=$proyecto_nombre?></td>
    
  </tr>
  <?php if ($_GET["nombre"]){
 ?>
  <tr>
    <td colspan="3" align="left">FILTRADO POR NOMBRE</td>
    <td colspan="3" align="left"><?=$_GET["recurso"]?></td>
    
  </tr>
    <? }
  if ($_GET["cargo"]){
  ?>
  <tr>
    <td colspan="3" align="left">FILTRADO POR CARGO</td>
    <td colspan="3" align="left"><?=$_GET["cargo"]?></td>
    
  </tr>
  <? 
  }?>
  
  <?php if ($_GET["partida_nombre"]){?>
  
  <tr>
    <td colspan="3" align="left">FILTRADO POR PARTIDA</td>
    <td colspan="3" align="left"><?=$_GET["partida"]?></td>
    
  </tr>
  <?php 
  } 
  
  if ($_GET["start_date"]){
  ?>
  
  <tr>
    <td colspan="3" align="left">FILTRADO DESDE</td>
    <td colspan="3" align="left"><?=$_GET["start_date"]?></td>
    
  </tr>
  
  <? }
 
 if ($_GET["end_date"]){
?>
  <tr>
    <td colspan="3" align="left">FILTRADO HASTA</td>
    <td colspan="3" align="left"><?=$_GET["end_date"]?></td>
    
  </tr>
<?php				
  }  	
	//	$resultado=$base8->Execute($sql);
	//	$results=$base8->GetArray($sql);	
		
		foreach ($results as $result){
				$cantidadRegs++;
				
		$totalx = $result['haberes'] + $result['leyes'] ;
		$sumaCosto=number_format($totalx,2,",","")+$sumaCosto;
?>

  <tr>
    <td align="left"><?=$result['nombre']?></td>
    <td align="left"><?=$result['cargo']?></td>
    <td align="left"><?=$result['turno']?></td>
    <td align="left"><?=$result['partida']?></td>
    <td align="right"><?=number_format($totalx,0,",",".");?></td>
    <td align="center"><?=$result['fecha']?></td>
  </tr>

<?php

}

?>
 <tr bgcolor="#CCCCCC">
    <td colspan="4">TOTAL</td>

    <td><?=number_format($sumaCosto,0,",",".");?></td>
    <td>&nbsp;</td>
  </tr>
  
  </table>
<?php

//$pdf -> Output('detalleManoObra_'.date("d-m-Y").'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.	 			  

?>