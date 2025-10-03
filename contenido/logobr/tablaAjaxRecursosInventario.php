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
	 
		 if (isset($_REQUEST['idInventario']))
     {
         $idInventario = $_REQUEST['idInventario'];
	 }
    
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
		
	 $fechaHasta=date('Y-m-d');	
     
	$sql ="SELECT 
			  `".$prefijo."LOGABA`.`recurso`.recurso_id,
			  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto,
			  SALDO_FISICO($idProyecto,`".$prefijo."LOGABA`.`recurso`.recurso_id,'$fechaHasta') AS fisico,
			  SALDO_MONETARIO($idProyecto,`".$prefijo."LOGABA`.`recurso`.recurso_id,'$fechaHasta') AS valorizado, 
			  
			  (SELECT 
			  DATE_FORMAT(`movimientobodega`.movimientobodega_fecha,'%d-%m-%Y')
			FROM
			  `movimientobodega`
			  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
			  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
			WHERE
			  `movimientobodega`.proyecto_id = $idProyecto AND 
			  `movimientobodegadetalle`.recurso_id =  `LOGABA`.`recurso`.recurso_id
			ORDER BY
			  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1) AS FECHAULTIMOMOV,
			   
			  (SELECT
			  `tipomovimiento`.tipomovimiento_id
			FROM
			  `movimientobodega`
			  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
			  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
			WHERE
			  `movimientobodega`.proyecto_id = $idProyecto AND 
			  `movimientobodegadetalle`.recurso_id =  `LOGABA`.`recurso`.recurso_id
			ORDER BY
			  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1) AS TIPO
			FROM
			  ".$prefijo."LOGABA.recurso
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (".$prefijo."LOGABA.recurso.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.recursoumedida.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN `inventariodetalle` ON (".$prefijo."LOGABA.recurso.recurso_id = `inventariodetalle`.recurso_id)
			  INNER JOIN `inventario` ON (`inventariodetalle`.inventario_id = `inventario`.inventario_id)
			WHERE `LOGOBR`.`inventariodetalle`.inventario_id = $idInventario AND
			  `LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P' AND
			  SALDO_FISICO($idProyecto,`LOGABA`.`recurso`.recurso_id,'$fechaHasta')>0";
			  
			   $sql="SELECT 
			 `".$prefijo."LOGABA`.`recurso`.recurso_id,
			  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS fisico, 
			
			 inventariodetalle_valor AS valor,
			  inventariodetalle_cuenta, 
			 inventariodetalle_saldo,
			 inventariodetalle.tipomovimiento_id,
			  inventariodetalle_obs,
			    inventariodetalle_cantidad as cantidad 
			FROM
			  ".$prefijo."LOGOBR.movimientobodega
			  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
			  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			    INNER JOIN `inventariodetalle` ON (".$prefijo."LOGABA.recurso.recurso_id = `inventariodetalle`.recurso_id)
			  INNER JOIN `inventario` ON (`inventariodetalle`.inventario_id = `inventario`.inventario_id)
			WHERE 
			`".$prefijo."LOGOBR`.`inventariodetalle`.inventario_id = '".$idInventario."' AND
			  (movimientobodega.proyecto_id = '".$idProyecto."') AND 
			  (movimientobodega.movimientobodega_fecha <= '".$fechaHasta."') 
			GROUP BY
			  LOGOBR.movimientobodegadetalle.recurso_id";
  

  
	//print $sql;
	$resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	$results2= $base8->GetArray($sql); 
	
?>
<div align="right"><a href="contenido/logobr/exportaciones/excelControlInventario.php?fecha=<?=$fechaHasta?>&idProyecto=<?=$idProyecto?>&idInventario=<?=$idInventario?>"><img src="imagenes/xls.png" width="25px" height="25px" border="0" /></a>&nbsp;<a href="pdfControlInventario.php?fecha=<?=$fechaHasta?>&idProyecto=<?=$idProyecto?>&idInventario=<?=$idInventario?>"><img src="imagenes/pdf.png" width="25px" height="25px" border="0" /></a></div>
	
<table width="100%" cellpadding="0" cellspacing="0">
			<tr height="25">
				<th width="5%">C&oacute;digo</th>
				<th width="20%">Detalle del Insumo</th>
				<th width="10%">VALOR $</th>
				<th width="3%">UM</th>
				<th width="20%">Total Stock en Bodega</th>
				<th width="20%">Valorizaci&oacute;n de Stock</th>
				
			</tr>
			
<?php 

	foreach ($results as $result){	
		
		$sumaValorizado=$sumaValorizado+($result['valor']*$result['cantidad']);
		
		$sqlUM="SELECT u.umedida_corto
				FROM
				  ".$prefijo."LOGABA.recursoumedida r
				  INNER JOIN ".$prefijo."LOGABA.umedida u ON (r.umedida_id = u.umedida_id)
				WHERE
				  (r.recurso_id =".$result['recurso_id'].") AND 
				  (r.recursoumedida_tipo = 'P')";
    
	//print $sql;
	$umNombre= $base2->GetOne($sqlUM); 
	
		?>
			<tr height="25">
				<td class="total" align="center"><?=$result['recurso_id'];?></td>	
				<td class="total" align="left"><?=$result['recurso_nombre'];?></td>
				<td class="total" align="right"><?=number_format($result['valor'],0,",",".");?></td>
				<td class="total" align="left"><?=$umNombre;?></td>
				<td class="total" align="right"><?=number_format($result['fisico'],0,",",".")." ".$result['umedida_corto'];?></td>
				<td class="total" align="right"><?=number_format($result['valor']*$result['cantidad'],0,",",".");?></td>
				
			</tr>
			
<?php		}
			
?>
			<tr height="25">
				<td colspan="5" class="total" align="right">TOTAL</td>
				<td  class="total" align="right"> <?=number_format($sumaValorizado,0,",",".");?></td>	
			</tr>
			
			</tbody></table>
			<table width="100%"><tr><td align="center" colspan="14"><?=$cuenta_registros;?> Registros Encontrados</td></tr></tbody></table>
<? 
include_once('paginacionTablaAjaxRecursosInventario.php'); 
}
?>
