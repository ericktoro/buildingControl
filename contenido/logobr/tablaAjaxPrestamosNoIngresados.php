<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
     $idProyecto=$_COOKIE['Obra'];
	
    
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
		

     
	
  $sql="SELECT 
		  movimientobodega.movimientobodega_id,
		  movimientobodega.tipomovimiento_id,
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		  DATE_FORMAT(movimientobodega.movimientobodega_fecha, '%d-%m-%Y') AS movimientobodega_fecha,
		  movimientobodega.movimientobodega_foliodoc,
		  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase) AS cantidad,
		  SUM(movimientobodegadetalle.movimientobodegadetalle_punitario) AS punitario,
		  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario) AS precio
		FROM
		  movimientobodega
		  INNER JOIN ".$prefijo."GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
		  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
		WHERE
		  movimientobodega.proyecto_id = $idProyecto AND 
		  movimientobodega.tipomovimiento_id = 'SPTM'
		GROUP BY
		  movimientobodega.movimientobodega_id
		ORDER BY
		  movimientobodega.movimientobodega_id ";

  
	//print $sql;
	$resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	$results2= $base8->GetArray($sql); 
	

	?>

	<div align="right"><a href="contenido/logobr/exportaciones/excelPrestamos.php" ><img border="0" src="imagenes/xls.png" alt="Exportar a Excel" width="45px" height="45px" /></a></div>
     <table class="table table-bordered table-striped">
			<tr>
				<th width="10%" style="text-align: center">N Registro Sistema</th>
				<th width="5%" style="text-align: center">Folio</th>
				<th width="10%" style="text-align: center">Fecha</th>
                <th width="10%" style="text-align: center">Total</th>
				<th width="30%" style="text-align: center">Proyecto Destino</th>
                <th width="10%" style="text-align: center">Estado</th>
                <th width="5%" style="text-align: center"></th>
				
				
			</tr>
			
<?php 

	foreach ($results as $result){	
		
		
		$sql="  SELECT 
				  COUNT(movimientobodega.movimientobodega_id)
				FROM
				  movimientobodega
				  INNER JOIN ".$prefijo."GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
				  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
				WHERE
				  movimientobodega.proyecto_id = $idProyecto AND 
				  movimientobodega.tipomovimiento_id = 'EPTM' AND 
				  movimientobodega.movimientobodega_foliodoc = ".$result['movimientobodega_foliodoc']."
				GROUP BY
				  movimientobodega.movimientobodega_id
				ORDER BY
				  movimientobodega.movimientobodega_id";
		$resultadoX=$base8->Execute($sql);
		$estadox=$resultadoX->RecordCount();
		
		if($estadox == 0){ $estado = 'No Ingresado'; }
		if($estadox > 0){ $estado = 'Ingresado'; }
		
		?>
			<tr >
				<td style="text-align: center"><?=$result['movimientobodega_id'];?></td>	
				<td style="text-align: center"><?=$result['movimientobodega_foliodoc'];?></td>
				<td style="text-align: center"><?=$result['movimientobodega_fecha'];?></td>
				<td style="text-align: right"><?=formatoNumero($result['precio']);?></td>
				<td style="text-align: left"><?=$result['proyecto_nombre'];?></td>
                <td style="text-align: left"><?=$estado;?></td>
                <td style="text-align: center"><a href="valeBodega.php?id_get=<?=$result['movimientobodega_id']?>"><img src="<?=IMAGENES_DIR?>pdf.png" width="25px" height="25px" border="0" /></a></td>
					
			</tr>
			
<?php		}
			
?>
			
			
			<tr><td style="text-align: center" colspan="7">Cantidad de Registros Encontrados: <?=$cuenta_registros;?></td></tr></tbody></table>
<? 
include_once('paginacionTablaAjaxPrestamosNoIngresados.php'); 
}
?>
