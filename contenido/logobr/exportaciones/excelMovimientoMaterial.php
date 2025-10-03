<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");


	 if (isset($_GET['idRecurso']))
     {
          $idRecurso = $_GET['idRecurso'];
	 }
	
     $idProyecto=$_COOKIE['Obra'];
    
     //paginar
	 	$TAMANO_PAGINA = 10;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
		
	 $fechaActual=date('Y-m-d');	
     
	 $sql ="SELECT 
			  movimientobodegadetalle.movimientobodegadetalle_id,
			  date_format(movimientobodega.movimientobodega_fecha, '%d-%m-%Y') AS movimientobodega_fecha,
			  movimientobodega.movimientobodega_foliodoc,
			  movimientobodega.ordencompra_id,
			  movimientobodega.movimientobodega_id,
			  tipomovimiento.tipomovimiento_es,
			  movimientobodegadetalle.movimientobodegadetalle_punitario,
			  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
			  tipomovimiento.tipomovimiento_nombre,
			  date_format(movimientobodega.movimientobodega_digitacion, '%d-%m-%Y') AS digitacion,
			  movimientobodegadetalle.movimientobodegadetalle_cantidad,
			  movimientobodegadetalle.recurso_id,
			  movimientobodegadetalle.umedida_idbase,
			  movimientobodegadetalle.umedida_id,
			  movimientobodegadetalle.partida_id,
			  movimientobodega.proveedor_id,
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
			FROM
			  movimientobodegadetalle
			  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
			  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
			  LEFT JOIN `".$prefijo."GESPRO`.`proyecto` ON (movimientobodega.proyecto_destinoid = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
			WHERE
			  movimientobodega.proyecto_id = $idProyecto
			GROUP BY movimientobodegadetalle.movimientobodegadetalle_id
			ORDER BY
			  movimientobodegadetalle.recurso_id,
			  DATE (movimientobodega.movimientobodega_fecha),
			  DATE (movimientobodega.movimientobodega_digitacion),
			  tipomovimiento.tipomovimiento_es";
	//print $sql;
	$resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	//$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql);
	$results2= $base8->GetArray($sql);
	
?>

<table width="100%" cellpadding="0" cellspacing="0">
			<tr height="25">
				<th width="15%" colspan="2"></th>
				<th width="15%" colspan="3">Fisico</th>
				<th width="15%" colspan="3">Valorizado ($)</th>
				<th width="65%" colspan="8"></th>			
			</tr>
			<tr height="25">
				<th width="5%">Folio</th>
				<th width="10%">Fecha Emision</th>
				<th width="5%">Entrada</th>
				<th width="5%">Salida</th>
				<th width="5%">Saldo</th>
				<th width="5%">Entrada</th>
				<th width="5%">Salida</th>
				<th width="5%">Saldo</th>
				<th width="10%">Precio Unitario</th>
				<th width="5%">UM</th>
				<th width="5%">OC</th>
				<th width="15%">Tipo Movimiento</th>
				<th width="15%">recurso</th>
				<th width="30%">Partida</th>	
				<th width="30%">Nombre Proveedor</th>		
				<th width="30%">Rut Proveedor</th>	
				<th width="30%">Prestamo a Obra</th>	
				<th width="30%">Prestamo desde Obra</th>
			</tr>
			
<?php 
$array = array();
$array2 = array();
foreach ($results2 as $result2){	
$proyectoNombre = "";
        $sql=" SELECT 
				  `LOGABA`.`recurso`.recurso_nombre,
				  `LOGABA`.`recursoumedida`.recursoumedida_factor,
				  `LOGABA`.`umedida`.umedida_nombre,
				  `LOGABA`.`umedida`.umedida_corto
				FROM
				  `LOGABA`.`recursoumedida`
				  INNER JOIN `LOGABA`.`recurso` ON (`LOGABA`.`recursoumedida`.recurso_id = `LOGABA`.`recurso`.recurso_id)
				  INNER JOIN `LOGABA`.`umedida` ON (`LOGABA`.`recursoumedida`.umedida_id = `LOGABA`.`umedida`.umedida_id)
				WHERE
				  `LOGABA`.`recurso`.recurso_id = ".$result['recurso_id']." AND 
				  `LOGABA`.`umedida`.umedida_id = ".$result['umedida_id']." ";
		$recurso= $base8->GetRow($sql);	
		
		$pu = $result2['movimientobodegadetalle_punitario'] * $recurso['recursoumedida_factor'];
		
		if($result2['tipomovimiento_es']== 'E'){ 
				$entradax=$result2['movimientobodegadetalle_cantidadbase']; $salidax=0; 
				$saldox = $saldox + $entradax;
				$entradaValorx = $result2['movimientobodegadetalle_cantidadbase'] / $pu;
				
				$salidaValorx = 0;
				$saldoValorx = $saldoValorx + $entradaValorx;				
				
		}
		else{ 
				$entradax=0; $salidax=$result2['movimientobodegadetalle_cantidadbase']; 
				$saldox = $saldox - $salidax;
				$salidaValorx = $result2['movimientobodegadetalle_cantidadbase'] / $pu;
				$entradaValorx = 0;
				$saldoValorx = $saldoValorx - $salidaValorx;
		}

		$array[$result2['movimientobodegadetalle_id']]=$saldox;
		$array2[$result2['movimientobodegadetalle_id']]=$saldoValorx;
}


	foreach ($results as $result){	
		
		$sql=" SELECT 
				  `LOGABA`.`recurso`.recurso_nombre,
				  `LOGABA`.`recursoumedida`.recursoumedida_factor,
				  `LOGABA`.`umedida`.umedida_nombre,
				  `LOGABA`.`umedida`.umedida_corto
				FROM
				  `LOGABA`.`recursoumedida`
				  INNER JOIN `LOGABA`.`recurso` ON (`LOGABA`.`recursoumedida`.recurso_id = `LOGABA`.`recurso`.recurso_id)
				  INNER JOIN `LOGABA`.`umedida` ON (`LOGABA`.`recursoumedida`.umedida_id = `LOGABA`.`umedida`.umedida_id)
				WHERE
				  `LOGABA`.`recurso`.recurso_id = ".$result['recurso_id']." AND 
				  `LOGABA`.`umedida`.umedida_id = ".$result['umedida_id']." ";
		$recurso= $base8->GetRow($sql);	
		
		$pu = $result['movimientobodegadetalle_punitario'] * $recurso['recursoumedida_factor'];
		$proyectoNombre = "";
		//print_r($array);
		if($result['tipomovimiento_es']== 'E'){ 
				$salida=0; 
                $salidaValor = 0;
				$entrada=$result['movimientobodegadetalle_cantidadbase']; 
				$valor = $pu;
				$entradaValor = $entrada * $valor;
				
				$cantidadTemp = $result['movimientobodegadetalle_cantidadbase'] / $result['movimientobodegadetalle_cantidad'];
                //$valor = $result['movimientobodegadetalle_punitario'] / $cantidadTemp;
			$partida="";	
			
			if($result['tipomovimiento_nombre'] == "PRESTAMO"){
				$sql="SELECT 
						  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
						FROM
						  `tipomovimiento`
						  INNER JOIN `movimientobodega` ON (`tipomovimiento`.tipomovimiento_id = `movimientobodega`.tipomovimiento_id)
						  INNER JOIN `".$prefijo."GESPRO`.`proyecto` ON (`movimientobodega`.proyecto_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
						WHERE
						  `tipomovimiento`.tipomovimiento_es = 'S' AND 
						  `movimientobodega`.movimientobodega_foliodoc = ".$result['movimientobodega_foliodoc']."";
				$proyectoNombre= $base8->GetOne($sql);			  
			 }	

		}
		else{ 
				$entrada=0; 
				$entradaValor = 0;
				$salida=$result['movimientobodegadetalle_cantidadbase']; 
				$valor = $pu;
				$salidaValor = $salida * $valor;             
			 
			 $sql="  SELECT 
					  `".$prefijo."LOGPRE`.`partida`.partida_nombre
					FROM
					  `".$prefijo."LOGPRE`.`partida`
					  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGPRE`.`partida`.partida_codigo = `".$prefijo."LOGPRE`.`presupuestopartida`.partida_id)
					WHERE
					  `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = ".$result['partida_id'];
			$partida= $base8->GetOne($sql);	

		}
		
		 
        $sql="  SELECT 
				  `".$prefijo."logistica`.`proveedor`.proveedor_rut,
				  `".$prefijo."logistica`.`proveedor`.proveedor_dv,
				  `".$prefijo."logistica`.`proveedor`.proveedor_nombre
				FROM
				  `".$prefijo."logistica`.`proveedor`
				WHERE
				  `".$prefijo."logistica`.`proveedor`.proveedor_id = ".$result['proveedor_id']."";
		$proveedor= $base8->GetRow($sql);
		
		?>
			<tr height="25">
				<td class="total" align="right"><?=$result['movimientobodega_foliodoc'];?></td>	
				<td class="total" align="center"><?=$result['movimientobodega_fecha'];?></td>
				<td class="total" align="right"><?=formatoNumero2($entrada,2);?></td>
				<td class="total" align="right"><?=formatoNumero2($salida,2);?></td>
				<td class="total" align="right"><?=formatoNumero2($array[$result['movimientobodegadetalle_id']],2);?></td>
				<td class="total" align="right"><?=formatoNumero2($entradaValor,0);?></td>
				<td class="total" align="right"><?=formatoNumero2($salidaValor,0);?></td>
				<td class="total" align="right"><?=formatoNumero2($array2[$result['movimientobodegadetalle_id']],0);?></td>
				<td class="total" align="right"><?=formatoNumero2($valor,0);?></td>
				<td class="total" align="center"><?=$recurso['umedida_nombre'];?></td>
				<td class="total" align="center"><?=$result['ordencompra_id'];?></td>
				<td class="total" align="left"><?=$result['tipomovimiento_nombre'];?></td>
				<td class="total" align="left"><?=$recurso['recurso_nombre'];?></td>	
				<td class="total" align="left"><?=$partida;?></td>	
				<td class="total" align="left"><?=$proveedor['proveedor_nombre'];?></td>
				<td class="total" align="left"><?=formatoNumero($proveedor['proveedor_rut']);?> - <?=$proveedor['proveedor_dv'];?></td>	
				<td class="total" align="left"><?=$result['proyecto_nombre'];?></td>
				<td class="total" align="left"><?=$proyectoNombre;?></td>
			</tr>
			
<?php		}
			
?>
			</tbody></table>
			<table width="100%"><tr><td align="center" colspan="17"><?=$cuenta_registros;?> Registros Encontrados</td></tr></tbody></table>
<? 

?>
