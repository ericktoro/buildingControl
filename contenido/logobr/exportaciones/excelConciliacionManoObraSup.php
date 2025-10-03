<?
include('../../../lib/config.php');
include('../../../lib/funciones_BD.php');

header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=conciliacion_manoobraPersonalSuperior.xls");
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
	 if (isset($_GET['tipo']))
     {
          $tipo = $_GET['tipo'];
     }
	 if (isset($_GET['idCargo']))
     {
          $idCargo = $_GET['idCargo'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 	  
	 
     //paginar
	  
		
     
		  $sql="  SELECT
				  a.personal_nif,a.proyecto_codigo,
				  CONCAT(p.personal_apaterno, ' ', p.personal_amaterno, ' ', p.personal_nombre) AS nombre,
				  
				  
				  c.cargos_codigo				  
				FROM
				  remuneracion.altabajaproyecto ab1
				  INNER JOIN remuneracion.altabaja a ON (ab1.altabaja_folio = a.altabaja_folio)
				  INNER JOIN remuneracion.cargos c ON (a.cargos_codigo = c.cargos_codigo)
				  INNER JOIN remuneracion.personal p ON (a.personal_codigo = p.personal_codigo)
			
				  
				WHERE
				  ab1.proyecto_codigo = ".$idProyecto." 
				GROUP BY personal_nif 
				ORDER BY
				  nombre";
			//print $sql;
		 $resultado= $base8->Execute($sql);
		 $cuenta_registros=$resultado->RecordCount();
		// $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		 $results= $base8->GetArray($sql);
		 	 
		 
 
		 
		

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

$sumaCostoEmpresaRem=array();
$sumaCostoEmpresaCopre=array();	 
$sumaProvFinRem=array();
$sumaProvFinCopre=array();

if ($tipo==2){
$cabeceraRem='Prov.Finiq. RR.HH.';
$cabeceraCop='Prov.Finiq. Copre';
$cols=2;

}else{
$cabeceraRem='Costo Empresa RR.HH.';
$cabeceraCop='Costo Empresa COPRE';
$cols=2;
}
if ($tipo==3){
$cols=4;
$cabeceraT='<th width="7%" align="center">Prov.Finiq. RR.HH.</th>
			<th width="7%" align="center">Prov.Finiq. Copre</th>';

}
?>
<fieldset> 
<legend>Detalle Conciliado Personal Superior</legend>



<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr height="25" bgcolor="#B9DCFF">
	  		<th width="5%" rowspan="2" align="center">N</th>
	  		<th width="7%" rowspan="2" align="center">NIF</th>
			<th width="20%" rowspan="2" align="center">NOMBRE COMPLETO</th>
			<th width="10%" rowspan="2" align="center">CARGO</th>
	<?
	    $array = array();
	    foreach($periodos as $periodo){
	?>	
		        <th width="15%" colspan="<?=$cols;?>" align="center"><?=$periodo['periodo_codigo']?></th>
	<?	
		}
	?>
	</tr>
	 <tr height="25" bgcolor="#B9DCFF">
	   <?
	    foreach($periodos as $periodo){
	?>	
		        <th width="7%" align="center"><?=$cabeceraRem;?></th>
				<th width="7%" align="center"><?=$cabeceraCop;?></th>
       <?
	   	print $cabeceraT;	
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
	   <td class="total1" align="left"><?=$result['personal_nif']; ?> </td>
	   <td class="total" align="left"><?=nombrePersonalSup($result['personal_nif'],$idProyecto); ?> </td>
	   <td class="total" align="left"><?=nombreCargoSup($result['personal_nif'],$idProyecto); ?></td>
    <?
	    $xx=1;
		foreach($periodos as $periodo){
		
		
		
		$sql=" SELECT 
				  `remuneracion`.trae_costoempresa_haberes_final('".$result['proyecto_codigo']."', '".$periodo['periodo_codigo']."','".$result['personal_nif']."')+
				  `remuneracion`.trae_costoempresa_leyessociales_final('".$result['proyecto_codigo']."', '".$periodo['periodo_codigo']."', '".$result['personal_nif']."') AS costoempresaRem,
				  (`remuneracion`.trae_costoempresa_provfiniquito_final('".$result['proyecto_codigo']."', '".$periodo['periodo_codigo']."', '".$result['personal_nif']."')) AS provfiniRem,
						  
				  SUM(`manoobrasuperior`.manoobrasuperior_prov2) provfiniq, 
				  SUM(`manoobrasuperior`.manoobrasuperior_valor) + SUM(`manoobrasuperior`.manoobrasuperior_prov1) costoempresa
				FROM
				  LOGOBR.`manoobrasuperior`
				WHERE
				  `manoobrasuperior`.proyecto_codigo = ".$idProyecto." AND
				  `manoobrasuperior`.personal_nif = '".$result['personal_nif']."' AND
				   CONCAT(SUBSTRING(manoobrasuperior.manoobrasuperior_fecha, 1, 4),
                   '', SUBSTRING(manoobrasuperior.manoobrasuperior_fecha, 6, 2),
                   '', SUBSTRING(manoobrasuperior.manoobrasuperior_fecha, 9, 2)) >= '".periodo_desde($periodo['periodo_codigo'])."' AND
                   CONCAT(SUBSTRING(manoobrasuperior.manoobrasuperior_fecha, 1, 4),
                   '', SUBSTRING(manoobrasuperior.manoobrasuperior_fecha, 6, 2),
                   '', SUBSTRING(manoobrasuperior.manoobrasuperior_fecha, 9, 2)) <= '".periodo_hasta($periodo['periodo_codigo'])."' 				  
				GROUP BY
				  `manoobrasuperior`.proyecto_codigo,
				  `manoobrasuperior`.personal_nif";	
		$resultadosN= $base8->GetRow($sql);
		//print $sql;

		         
	
		        if ($tipo==3 || $tipo==1){?>
				<td align="center"><?=formatoNumero($resultadosN['costoempresaRem'])?></td>
				<td align="center"><?=formatoNumero($resultadosN['costoempresa'])?></td>
				<?php } 
				if ($tipo==3 || $tipo==2){?>
				<td align="center"><?=formatoNumero($resultadosN['provfiniRem'])?></td>
	            <td align="center"><?=formatoNumero($resultadosN['provfiniq'])?></td>
				<?php }
       		    	   

		$sumaCostoEmpresaRem[$xx] = $sumaCostoEmpresaRem[$xx] + $resultadosN['costoempresaRem'];
		$sumaCostoEmpresaCopre[$xx] = $sumaCostoEmpresaCopre[$xx] + $resultadosN['costoempresa'];
		$sumaProvFinRem[$xx] = $sumaProvFinRem[$xx] + $resultadosN['provfiniRem'];
		$sumaProvFinCopre[$xx] = $sumaProvFinCopre[$xx] + $resultadosN['provfiniq'];
	   
		$xx++;
		
		}
		
		
	?>
  
  </tr>
   
 
<?	
    //cambio de colores de las filas
	$x++;
 
     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 

?>
  <tr height="25">
       			<td class="total" colspan="4" align="center">Totales</td>
				<?php 
				 $yy=1;
				foreach($periodos as $periodo){
				
				if ($tipo==3 || $tipo==1){?>
				<td align="center"><?=formatoNumero($sumaCostoEmpresaRem[$yy])?></td>
				<td align="center"><?=formatoNumero($sumaCostoEmpresaCopre[$yy])?></td>
				<?php }
				if ($tipo==3 || $tipo==2){?>
				<td align="center"><?=formatoNumero($sumaProvFinRem[$yy])?></td>
	            <td align="center"><?=formatoNumero($sumaProvFinCopre[$yy])?></td>
				<?php }
				
				$yy++;
				}
				 ?>
  </tr> 	  
</table>	


<p>
  <?

?>
</p>
<p>&nbsp;</p>
