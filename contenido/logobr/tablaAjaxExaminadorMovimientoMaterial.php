<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];
	 }
	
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
		
	 $fechaActual=date('Y-m-d');	
     
	 $sql ="SELECT 
			  movimientobodegadetalle.movimientobodegadetalle_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  ".$prefijo."LOGABA.umedida.umedida_nombre,
			  date_format(movimientobodega.movimientobodega_fecha,'%d-%m-%Y') AS movimientobodega_fecha,
			  movimientobodega.movimientobodega_foliodoc,
			  movimientobodega.ordencompra_id,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  movimientobodega.movimientobodega_id,
			  `tipomovimiento`.tipomovimiento_es,
			  movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor  as pu,
			  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
			  `tipomovimiento`.tipomovimiento_nombre,
			  date_format(movimientobodega.movimientobodega_digitacion,'%d-%m-%Y') as digitacion,
			  movimientobodegadetalle.movimientobodegadetalle_cantidad 
			FROM
			  ".$prefijo."LOGABA.recurso
			  INNER JOIN movimientobodegadetalle ON (".$prefijo."LOGABA.recurso.recurso_id = movimientobodegadetalle.recurso_id)
			  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
			  LEFT OUTER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (movimientobodegadetalle.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  LEFT OUTER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN `tipomovimiento` ON (movimientobodega.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
  			  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)			  
			WHERE
			  movimientobodega.proyecto_id = $idProyecto "; 
	//if($idRecurso != ''){
	$sql.="	  AND movimientobodegadetalle.recurso_id = $idRecurso ";
	//}
	$sql.="   GROUP BY movimientobodegadetalle.movimientobodegadetalle_id 
	          ORDER BY ";
	//if($idRecurso != ''){
//	$sql.=" movimientobodegadetalle.recurso_id  ";
//	}		 
  $sql.="   DATE(movimientobodega.movimientobodega_fecha),
  			DATE(movimientobodega.movimientobodega_digitacion),
  			`tipomovimiento`.tipomovimiento_es";
	//print $sql;
	$resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	$results2= $base8->GetArray($sql);
	
?>
<div align="right"><a href="examinadorMovMaterialPDF.php?idRecurso=<?=$idRecurso?>"><img src="imagenes/pdf.png" width="45px" height="45px" border="0" /></a></div>
	
<table class="table table-bordered table-striped">
			<tr>
				<th width="15%" colspan="2"></th>
				<th width="15%" colspan="3" style="text-align: center">Fisico</th>
				<th width="15%" colspan="3" style="text-align: center">Valorizado ($)</th>
				<th width="65%" colspan="5"></th>			
			</tr>
			<tr>
				<th width="5%" style="text-align: center">Folio</th>
				<th width="10%" style="text-align: center">Fecha Emision</th>
				<th width="5%" style="text-align: center">Entrada</th>
				<th width="5%" style="text-align: center">Salida</th>
				<th width="5%" style="text-align: center">Saldo</th>
				<th width="5%" style="text-align: center">Entrada</th>
				<th width="5%" style="text-align: center">Salida</th>
				<th width="5%" style="text-align: center">Saldo</th>
				<th width="10%" style="text-align: center">Precio Unitario</th>
				<th width="5%" style="text-align: center">UM</th>
				<th width="5%" style="text-align: center">OC</th>
				<th width="15%" style="text-align: center">Tipo Movimiento</th>
				<th width="30%" style="text-align: center">Partida</th>				
			</tr>
			
<?php 
$array = array();
$array2 = array();
foreach ($results2 as $result2){	
		
		if($result2['tipomovimiento_es']== 'E'){ 
				$entradax=$result2['movimientobodegadetalle_cantidadbase']; $salidax=0; 
				$saldox = $saldox + $entradax;
				$entradaValorx = $result2['movimientobodegadetalle_cantidadbase'] / $result2['pu'];
				
				$salidaValorx = 0;
				$saldoValorx = $saldoValorx + $entradaValorx;				
				
		}
		else{ 
				$entradax=0; $salidax=$result2['movimientobodegadetalle_cantidadbase']; 
				$saldox = $saldox - $salidax;
				$salidaValorx = $result2['movimientobodegadetalle_cantidadbase'] / $result2['pu'];
				$entradaValorx = 0;
				$saldoValorx = $saldoValorx - $salidaValorx;
		}

		$array[$result2['movimientobodegadetalle_id']]=$saldox;
		$array2[$result2['movimientobodegadetalle_id']]=$saldoValorx;
}


	foreach ($results as $result){	
		
		//print_r($array);
		if($result['tipomovimiento_es']== 'E'){ 
				$salida=0; 
                $salidaValor = 0;
				$entrada=$result['movimientobodegadetalle_cantidadbase']; 
				$valor = $result['pu'];
				$entradaValor = $entrada * $valor;
				
				$cantidadTemp = $result['movimientobodegadetalle_cantidadbase'] / $result['movimientobodegadetalle_cantidad'];
                //$valor = $result['movimientobodegadetalle_punitario'] / $cantidadTemp;

		}
		else{ 
				$entrada=0; 
				$entradaValor = 0;
				$salida=$result['movimientobodegadetalle_cantidadbase']; 
				$valor = $result['pu'];
				$salidaValor = $salida * $valor;


		}
		
		
		?>
			<tr height="25">
				<td style="text-align: center"><?=$result['movimientobodega_foliodoc'];?></td>	
				<td style="text-align: center"><?=$result['movimientobodega_fecha'];?></td>
				<td style="text-align: right"><?=formatoNumero2($entrada,2);?></td>
				<td style="text-align: right"><?=formatoNumero2($salida,2);?></td>
				<td style="text-align: right"><?=formatoNumero2($array[$result['movimientobodegadetalle_id']],2);?></td>
				<td style="text-align: right"><?=formatoNumero2($entradaValor,0);?></td>
				<td style="text-align: right"><?=formatoNumero2($salidaValor,0);?></td>
				<td style="text-align: right"><?=formatoNumero2($array2[$result['movimientobodegadetalle_id']],0);?></td>
				<td style="text-align: right"><?=formatoNumero2($valor,0);?></td>
				<td style="text-align: left"><?=$result['umedida_nombre'];?></td>
				<td style="text-align: center"><?=$result['ordencompra_id'];?></td>
				<td style="text-align: left"><?=$result['tipomovimiento_nombre'];?></td>
				<td style="text-align: left"><?=$result['partida_nombre'];?> </td>		
			</tr>
			
<?php		}
			//-<?= $result['movimientobodegadetalle_id']
?>
			</table>
			<table width="100%"><tr><td style="text-align: center" colspan="13">Cantidad de Registros Encontrados: <?=$cuenta_registros;?> </td></tr></tbody></table>
<? 
include_once('paginacionTablaAjaxExaminadorMovMaterial.php'); 
}
?>
