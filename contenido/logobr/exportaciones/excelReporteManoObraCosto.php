<?
include('../../../lib/config.php');
include('../../../lib/funciones_BD.php');

header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=reporte_manoobra_costo.xls");
header("Pragma: no-cache");
header("Expires: 0");

//$base8->debug=true;


	 if (isset($_GET['start_date']))
     {
          $start_date = $_GET['start_date'];
     }
	 if (isset($_GET['end_date']))
     {
          $end_date = $_GET['end_date'];
     }
	 if (isset($_GET['idRecurso']))
     {
          $idRecurso = $_GET['idRecurso'];
     }
	 if (isset($_GET['idCargo']))
     {
          $idCargo = $_GET['idCargo'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 	  
	 
     //paginar
	  
		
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
     
		 $sql=" SELECT 
				  ".$prefijo."remuneracion.altabaja.personal_nif
				FROM
				  ".$prefijo."LOGOBR.manoobra
				  INNER JOIN ".$prefijo."remuneracion.altabaja ON (".$prefijo."LOGOBR.manoobra.personal_nif = ".$prefijo."remuneracion.altabaja.personal_nif)
				  INNER JOIN ".$prefijo."remuneracion.personal ON (".$prefijo."remuneracion.altabaja.personal_codigo = ".$prefijo."remuneracion.personal.personal_codigo)
				  INNER JOIN ".$prefijo."remuneracion.cargos ON (".$prefijo."remuneracion.altabaja.cargos_codigo = ".$prefijo."remuneracion.cargos.cargos_codigo)
				WHERE
				  manoobra.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
				  ".$prefijo."remuneracion.altabaja.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";
		 if($idRecurso != ""){ $sql.=" AND ".$prefijo."remuneracion.altabaja.personal_nif = $idRecurso "; }	
		 if($idCargo != ""){ $sql.=" AND ".$prefijo."remuneracion.cargos.cargos_codigo = $idCargo "; }
		 $sql.=" GROUP BY
				  personal_nif
				 ORDER BY 
				  ".$prefijo."remuneracion.personal.personal_apaterno, 
				  ".$prefijo."remuneracion.personal.personal_amaterno, 
				  personal_nombre";
			//print $sql;
		 $resultado= $base8->Execute($sql);
		 $cuenta_registros=$resultado->RecordCount();
		// $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		 $resultas= $base8->GetArray($sql);
		 $resultsTot= $base8->GetArray($sql);		 
		 
		 		foreach($resultas as $result){						
							
							 $results[$x] = array();
							// $results[$x]['nom'] = $result['nom'].' '.$pertenece;
							 $results[$x]['personal_nif'] = $result['personal_nif'];
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
							 
				}		 
		 
		 }

	  $sql="SELECT 
			  `".$prefijo."remuneracion`.`periodo`.periodo_codigo
			FROM
			  `".$prefijo."remuneracion`.`periodo`
			WHERE
			  CONCAT(SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 1, 2))
			  = '$start_date'";
	 $periodoInicio= $base8->GetOne($sql);
	 
	 /////////////////////////////////////TRAER PERIODOS ENTRE RANGOS START - END /////////////////////////////////////////
	 
	 $sql="SELECT 
			  `".$prefijo."remuneracion`.`periodo`.periodo_codigo, 
			  CONCAT(SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 1, 2), '', SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 4, 4)) as periodo
			FROM
			  `".$prefijo."remuneracion`.`periodo`
			WHERE
			  CONCAT(SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 1, 2))
			  >= '$start_date' AND
			  CONCAT(SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 1, 2))
			  <= '$end_date'";
	 $resultadox= $base8->Execute($sql);
	 $cuenta_periodos=$resultadox->RecordCount();
	 $periodos= $base8->GetArray($sql);
	 

?>
<fieldset> 
<legend>Detalle Ingresado</legend>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<th width="5%" rowspan="2" align="center">C.E = COSTO EMPRESA</th>
	  		<th width="7%" rowspan="2" align="center">P.F. = PROVISION FINIQUITO</th>
	</tr>
	<tr height="25">
	  		<th width="5%" rowspan="2" align="center"></th>
	  		<th width="7%" rowspan="2" align="center"></th>
	</tr>
</table>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<th width="5%" rowspan="2" align="center">N</th>
	  		<th width="7%" rowspan="2" align="center">NIF</th>
			<th width="20%" rowspan="2" align="center">NOMBRE COMPLETO</th>
			<th width="10%" rowspan="2" align="center">CARGO</th>
	<?
	    $array = array();
	    foreach($periodos as $periodo){
	?>	
		        <th width="15%" colspan="4" align="center"><?=$periodo['periodo_codigo']?></th>
	<?	
		}
	?>
	</tr>
	 <tr height="25">
	   <?
	    foreach($periodos as $periodo){
	?>	
		        <th width="7%" align="center">C.E.</th>
				<th width="7%" align="center">P.F.</th>
	            <th width="7%" align="center">ACUMULADO C.E.</th>
				<th width="7%" align="center">ACUMULADO P.F.</th>
       <?	
		}
	?>
	</tr>
<?     
     $x=1;
 	 ////////////////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////////////////		 
     foreach($results as $result) 
     {	
     
?>
  <tr height="25">
       <td class="total" align="center"><?=$x; ?></td>
	   <td class="total" align="left"><?=$result['personal_nif']; ?> </td>
	   <td class="total" align="left"><?=nombrePersonal($result['personal_nif'],$result['obra']); ?> </td>
	   <td class="total" align="left"><?=nombreCargo($result['personal_nif'],$result['obra']); ?></td>
    <?
	    foreach($periodos as $periodo){
		
		$sql=" SELECT 
				  SUM(`manoobra`.manoobra_valor) haberes,
				  SUM(`manoobra`.manoobra_prov1) leyessoc,
				  SUM(`manoobra`.manoobra_prov2) provfiniq, 
				  SUM(`manoobra`.manoobra_valor) + SUM(`manoobra`.manoobra_prov1) costoempresa
				FROM
				  `manoobra`
				WHERE
				  `manoobra`.proyecto_codigo = ".$result['obra']." AND
				  `manoobra`.personal_nif = '".$result['personal_nif']."' AND
				   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) >= '".periodo_desde($periodo['periodo_codigo'])."' AND
                   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) <= '".periodo_hasta($periodo['periodo_codigo'])."' 				  
				GROUP BY
				  `manoobra`.proyecto_codigo,
				  `manoobra`.personal_nif";	
		$resultadosN= $base8->GetRow($sql);
		//print $sql;
		$sql="SELECT 
				  SUM(manoobra.manoobra_valor) AS haberes,
				  SUM(manoobra.manoobra_prov1) AS leyessoc,
				  SUM(manoobra.manoobra_prov2) AS provfiniq,
				  SUM(manoobra.manoobra_valor) + SUM(manoobra.manoobra_prov1) AS costoempresa,
				  SUM(manoobra.manoobra_prov2) AS acumuladoprvfin
				FROM
				  manoobra
				WHERE
				  manoobra.proyecto_codigo = ".$result['obra']." AND 
				  manoobra.personal_nif = '".$result['personal_nif']."' AND

				  CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) >= '".periodo_desde($periodoInicio)."' AND
                   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) <= '".periodo_hasta($periodo['periodo_codigo'])."'
				  
				GROUP BY
				   `manoobra`.proyecto_codigo,
				   `manoobra`.personal_nif";
		$acumulado= $base8->GetRow($sql);
		         
	?>	
		        <td align="center"><?=formatoNumero($resultadosN['costoempresa'])?></td>
	            <td align="center"><?=formatoNumero($resultadosN['provfiniq'])?></td>
				<td align="center"><?=formatoNumero($acumulado['costoempresa'])?></td>
				<td align="center"><?=formatoNumero($acumulado['acumuladoprvfin'])?></td>
       <?		    	   

		$sumaCostoEmpresa = $sumaCostoEmpresa + $acumulado['costoempresa'];
		$sumaProvFin = $sumaProvFin + $acumulado['acumuladoprvfin'];
	   
		}
	?>
  
  </tr>
 
<?	
    //cambio de colores de las filas
	$x++;
 
     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
?>

</table>	


<?

?>
