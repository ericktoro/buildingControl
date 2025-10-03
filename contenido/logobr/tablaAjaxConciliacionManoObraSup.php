<?
include("../../lib/config.php");
include("../../lib/funciones_BD.php");

//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
	 if (isset($_REQUEST['tipo']))
     {
          $tipo = $_REQUEST['tipo'];
     }
	 
     $idProyecto=$_COOKIE['Obra'];
	 	  
	 
     //paginar
	 	$TAMANO_PAGINA = 100;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
		
		$sql="  SELECT 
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
     
		  $sql=" SELECT 
				  remuneracion.altabaja.personal_nif
				FROM
				  remuneracion.altabaja 
				  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
				  INNER JOIN remuneracion.cargos ON (remuneracion.altabaja.cargos_codigo = remuneracion.cargos.cargos_codigo)
				WHERE
				  remuneracion.altabaja.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";

		 $sql.=" GROUP BY
				  personal_nif
				 ORDER BY 
				  remuneracion.personal.personal_apaterno, 
				  remuneracion.personal.personal_amaterno, 
				  personal_nombre";
			//print $sql;
		 $resultado= $base8->Execute($sql);
		 $cuenta_registros=$resultado->RecordCount();
		 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		 $resultas= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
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
			  `remuneracion`.`periodo`.periodo_codigo
			FROM
			  `remuneracion`.`periodo`
			WHERE
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  = '$start_date'";
	 $periodoInicio= $base8->GetOne($sql);
	 
	 /////////////////////////////////////TRAER PERIODOS ENTRE RANGOS START - END /////////////////////////////////////////
	 
	 $sql="SELECT 
			  `remuneracion`.`periodo`.periodo_codigo, 
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4)) as periodo
			FROM
			  `remuneracion`.`periodo`
			WHERE
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  >= '$start_date' AND
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  <= '$end_date'";
	 $resultadox= $base8->Execute($sql);
	 $cuenta_periodos=$resultadox->RecordCount();
	 $periodos= $base8->GetArray($sql);
	 

?>
<fieldset> 
<legend>Detalle Conciliado </legend>


<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="20">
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
	 <tr height="20">
	   <?
	    foreach($periodos as $periodo){
	?>	
	  			<th width="7%" align="center">Costo Empresa RR.HH.</th>
				<th width="7%" align="center">Costo Empresa COPRE</th>
	            <th width="7%" align="center">Prov.Finiq. RR.HH.</th>
				<th width="7%" align="center">Prov.Finiq. Copre</th>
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
  <tr height="20">
       <td class="total" align="center"><?=$x; ?></td>
	   <td class="total" align="left"><?=$result['personal_nif']; ?> </td>
	   <td class="total" align="left"><?=nombrePersonal($result['personal_nif'],$result['obra']); ?> </td>
	   <td class="total" align="left"><?=nombreCargo($result['personal_nif'],$result['obra']); ?></td>
    <?
	    foreach($periodos as $periodo){
		
		$sql=" SELECT 
				  remuneracion.trae_costoempresa('".$result['obra']."', '".$periodo['periodo_codigo']."','".$result['personal_nif']."') AS costoempresaRem, 
				  remuneracion.trae_valor_variable('".$result['obra']."', '".$periodo['periodo_codigo']."', 'F888','".$result['personal_nif']."')  AS provfiniqRem,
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
		
		         
	?>	
		        <td align="right" class="total"><?=formatoNumero($resultadosN['costoempresaRem'])?></td>
				<td align="right" class="total" OnClick="ventana(62,<?=$result['personal_nif']?>,<?=$start_date?>,'<?=$periodo['periodo']?>',<?=$result['obra']?>)"><?=formatoNumero($resultadosN['costoempresa'])?></td>
				<td align="right" class="total"><?=formatoNumero($resultadosN['provfiniqRem'])?></td>
	            <td align="right" class="total"><?=formatoNumero($resultadosN['provfiniq'])?></td>
				
				
       <?		    	   
		}
	?>
  
  </tr>
<?	
    //cambio de colores de las filas
	$x++;
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
?>
</table>	
<? include_once('paginacionTablaAjaxConciliacionManoObra.php'); ?>
</fieldset>

<?
}
?>
