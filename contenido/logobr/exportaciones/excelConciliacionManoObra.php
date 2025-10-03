<?
include('../../../lib/config.php');
include('../../../lib/funciones_BD.php');

header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=conciliacion_manoobra.xls");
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
	  
		

     
		 $sql=" SELECT 
				  remuneracion.altabaja.personal_nif
				FROM
				  remuneracion.altabaja 
				  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
				  INNER JOIN remuneracion.cargos ON (remuneracion.altabaja.cargos_codigo = remuneracion.cargos.cargos_codigo)
				WHERE
				  remuneracion.altabaja.proyecto_codigo = ".$idProyecto."";

		 $sql.=" and (   (  date_format(altabaja.personal_ingreso, '%Y%m%d')<='".$end_date."20') AND 
		 
		 
		 (date_format(altabaja.personal_egreso, '%Y%m%d')>=DATE_SUB('".$start_date."21', INTERVAL '1' MONTH)))
		  GROUP BY
				  personal_nif
				 ORDER BY 
				  remuneracion.personal.personal_apaterno, 
				  remuneracion.personal.personal_amaterno, 
				  personal_nombre";
			

		// $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		 $results= $base8->GetArray($sql);
		 
		 
	

	
	 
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
        // print '<br>'.$sql;
	 	 $resultado= $base8->Execute($sql);
		 $cuentaPeriodo=$resultado->RecordCount();
		 $periodos= $base8->GetArray($sql);

$sumaCostoEmpresaRem=array();
$sumaCostoEmpresaCopre=array();	 
$sumaProvFinRem=array();
$sumaProvFinCopre=array();

if ($tipo==2){
$cabeceraRem='Prov.Finiq. RR.HH.';
$cabeceraCop='Prov.Finiq. Copre';
$cabeceraCopDif='Prov.Finiq. Copre';
$cols=2;
$colsDif=1;
}else{
$cabeceraRem='Costo Empresa RR.HH.';
$cabeceraCop='Costo Empresa COPRE';
$cabeceraCopDif='Costo Empresa COPRE';
$cols=2;
$colsDif=1;
}
if ($tipo==3){
$cabeceraCop='Costo Empresa COPRE';
$cabeceraRem='Costo Empresa RR.HH.';
$cabeceraCopDif='Costo Empresa COPRE';
$cols=4;
$colsDif=2;
$cabeceraT='<th width="7%" align="center">Prov.Finiq. RR.HH.</th>
				<th width="7%" align="center">Prov.Finiq. Copre</th>';

$cabeceraTDif='<th width="7%" align="center">Prov.Finiq. COPRE</th>';

}
?>
<fieldset> 
<legend>Detalle Conciliado</legend>



<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr height="25" bgcolor="#B9DCFF">
	  		<th width="5%" rowspan="2" align="center">N</th>
	  		<th width="7%" rowspan="2" align="center">NIF</th>
			<th width="20%" rowspan="2" align="center">NOMBRE COMPLETO</th>
			<th width="10%" rowspan="2" align="center">CARGO</th>
	<?
	    $array = array();
	    $cont=1;
		foreach($periodos as $periodo){
	?>	
		        <th width="15%" colspan="<?=$cols;?>" align="center"><?=$periodo['periodo_codigo']?></th>
	<?	
		 
			
				
		//print $cabeceraT;
		if ($cont==$cuentaPeriodo){?>
				<th width="15%" colspan="<?=$colsDif;?>"  align="center">Diferencia días COPRE</th>
				<? }
		$cont++;
		}
	?>
	</tr>
	 <tr height="25" bgcolor="#B9DCFF">
	   <?
	   $cont=1;
	    foreach($periodos as $periodo){
	?>	
		        <th width="7%" align="center"><?=$cabeceraRem;?></th>
				<th width="7%" align="center"><?=$cabeceraCop;?></th>
				
				
       <?
	   	 print $cabeceraT;		
		 if ($cont==$cuentaPeriodo){?>
		 
		 <th width="7%" align="center"><?=$cabeceraCopDif;?></th> 
		 <?php 
		 print $cabeceraTDif;
		 
			}
		 
		 $cont++;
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
	   <td class="total" align="left"><?=nombrePersonal($result['personal_nif'],$idProyecto); ?> </td>
	   <td class="total" align="left"><?=nombreCargo($result['personal_nif'],$idProyecto); ?></td>
    <?
	    $xx=1;
		foreach($periodos as $periodo){
		
				  
				  $sql="SELECT 
						  remuneracion.trae_costoempresa('".$idProyecto."', '".$periodo['periodo_codigo']."','".$result['personal_nif']."') AS costoempresaRem, 
						  remuneracion.trae_valor_variable('".$idProyecto."', '".$periodo['periodo_codigo']."', 'F888','".$result['personal_nif']."')  AS provfiniqRem,
						  `LOGOBR`.manoobra_costoempresa('".$idProyecto."','".$result['personal_nif']."','".periodo_desde($periodo['periodo_codigo'])."','".periodo_hasta($periodo['periodo_codigo'])."') AS costoempresa, 
						  
						  
						   `LOGOBR`.manoobra_provfiniquito('".$idProyecto."','".$result['personal_nif']."','".periodo_desde($periodo['periodo_codigo'])."','".periodo_hasta($periodo['periodo_codigo'])."') AS provfiniq
						  
						FROM
						  remuneracion.altabaja 
						  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
						  INNER JOIN remuneracion.cargos ON (remuneracion.altabaja.cargos_codigo = remuneracion.cargos.cargos_codigo)
						WHERE 
						
						 remuneracion.altabaja.personal_nif = '".$result['personal_nif']."'  AND 
						  
						  remuneracion.altabaja.proyecto_codigo = ".$idProyecto." and
						  (   (  date_format(altabaja.personal_ingreso, '%Y%m%d')<='".periodo_hasta($periodo['periodo_codigo'])."') AND (date_format(altabaja.personal_egreso, '%Y%m%d')>='".periodo_desde($periodo['periodo_codigo'])."') )
						  
						  GROUP BY
						  remuneracion.altabaja.personal_nif ";
		$resultadosN= $base8->GetRow($sql);
	//	print $sql;

		         
	
		        if ($tipo==3 || $tipo==1){?>
				<td align="center"><?=formatoNumero($resultadosN['costoempresaRem'])?></td>
				<td align="center"><?=formatoNumero($resultadosN['costoempresa'])?></td>
				<?php } 
				if ($tipo==3 || $tipo==2){?>
				<td align="center"><?=formatoNumero($resultadosN['provfiniqRem'])?></td>
	            <td align="center"><?=formatoNumero($resultadosN['provfiniq'])?></td>
				<?php }
				
				if ($xx==$cuentaPeriodo){
				$sql="SELECT 
						  MAX(LOGOBR.copreqperiodo.copreqperiodo_fecha) AS fecha
						FROM
						  LOGOBR.copreqperiodo
						WHERE
						  DATE_FORMAT(LOGOBR.copreqperiodo.copreqperiodo_fecha, '%Y%m') = '".$end_date."'";
 				$difHasta= $base8->GetOne($sql);
  
				$sql="SELECT 
				  SUM(`manoobra`.manoobra_valor +
				  `manoobra`.manoobra_prov1) AS costoempresaDif,
				  SUM(`manoobra`.manoobra_prov2) AS provfiniqDif
				FROM
				  `manoobra`
				WHERE
				  `manoobra`.proyecto_codigo = '".$idProyecto."' AND 
				  `manoobra`.personal_nif = '".$result['personal_nif']."' AND 
				  date_format(`manoobra`.manoobra_fecha, '%Y%m%d')>= '".$end_date."21' AND
				  `manoobra`.manoobra_fecha <= '".$difHasta."'
                 
				  
				 ";
				// print '<br>'.$sql;
				$resultadosDif= $base8->GetRow($sql);
				
				if ($tipo==3 || $tipo==1){?>
				<td align="center"><?=formatoNumero($resultadosDif['costoempresaDif'])?></td>
				<?php } 
				if ($tipo==3 || $tipo==2){?>
				<td align="center"><?=formatoNumero($resultadosDif['provfiniqDif'])?></td>
				<?php }
				
				}
       		    	   

		$sumaCostoEmpresaRem[$xx] = $sumaCostoEmpresaRem[$xx] + $resultadosN['costoempresaRem'];
		$sumaCostoEmpresaCopre[$xx] = $sumaCostoEmpresaCopre[$xx] + $resultadosN['costoempresa'];
		$sumaProvFinRem[$xx] = $sumaProvFinRem[$xx] + $resultadosN['provfiniqRem'];
		$sumaProvFinCopre[$xx] = $sumaProvFinCopre[$xx] + $resultadosN['provfiniq'];
		$sumaCostoDifCopre[$xx] = $sumaCostoDifCopre[$xx] + $resultadosDif['costoempresaDif'];
		$sumaProvDifCopre[$xx] = $sumaProvDifCopre[$xx] + $resultadosDif['provfiniqDif'];
	   
		$xx++;
		
		}
		
		
	?>
  
  </tr>
   
 
<?	
    //cambio de colores de las filas
	$x++;
 
     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
	 $sql="SELECT 
				  SUM(`manoobra`.manoobra_valor + `manoobra`.manoobra_prov1) AS costoempresaDif,
				  SUM(`manoobra`.manoobra_prov2) AS provfiniqDif
				FROM
				  `manoobra`
				WHERE
				  `manoobra`.proyecto_codigo = '".$idProyecto."' AND 
				  date_format(`manoobra`.manoobra_fecha, '%Y%m%d')>= '".$end_date."21' AND
				  `manoobra`.manoobra_fecha <= '".$difHasta."'
                 
				  
				 ";
				// print '<br>'.$sql;
				$resultadosDifDiasCopre= $base8->GetRow($sql);
 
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
				
				if ($yy==$cuentaPeriodo){
				if ($tipo==3 || $tipo==1){?>
				<td align="center"><?=formatoNumero($resultadosDifDiasCopre['costoempresaDif'])?></td>
				<?php } 
				if ($tipo==3 || $tipo==2){?>
				<td align="center"><?=formatoNumero($resultadosDifDiasCopre['provfiniqDif'])?></td>
				<?php }
				
				}
				
				
				$yy++;
				}
				 ?>
	</tr> 	  
</table>	


<?

?>
