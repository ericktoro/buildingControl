<?PHP
include ("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
         // print $opcion;
	 }
	 if (isset($_REQUEST['query'])) 
     {
          $query = $_REQUEST['query'];
         // print $query;
	 }
	 if (isset($_REQUEST['id'])) 
     {
          $id = $_REQUEST['id'];
         // print $query;
	 }
	 $fecha=date('Y-m-d');
	    $TAMANO_PAGINA = 6;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	
	
	if($query == 1 || $query == 2 || $query == 3 || $query == 4 || $query == 5){
		
	include_once('queryDetalleSolMat.php');	
	
	}
	
	
	if($query == 6 || $query == 7){
		
		include_once('queryDetalleSolMat2.php');	
		
	}
	

	if($query == 1 || $query == 2 || $query == 3 || $query == 4 || $query == 5){
?>
            <fieldset>
			<legend>Detalle Proceso de Compra</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<th width="10%" align="center">Item</th>
				<th width="10%" align="center">N.S.</th>
				<th width="40%" align="center">Material</th>
				<th width="10%" align="center">Cantidad</th>
				<th width="20%" align="center">U.M</th>
				<th width="10%" align="center">Fecha(s)</th>
			</tr>
<?php 
	$x=1;
	foreach ($results as $result){
?>		
		   <tr height="25">
				<td class="total" align="center"><?=$x;?></td>
				<td class="total" align="right"><?=$result['solicitudmaterial_id'];?></td>
				<td class="total" align="left"><?=$result['recurso_nombre'];?></td>
				<td class="total" align="right"><?=formatoNumero2($result['detallesolicitudmaterial_cantidad'],2);?></td>
				<td class="total" align="center"><?=$result['umedida_nombre'];?></td>
				<td class="total" align="center"><a href="javascript:ventana(43,<?=$result['detallesolicitudmaterial_id'];?>);"><img src="<?= IMAGENES_DIR ?>calendary.png" width="23px" height="23px" border="0" /></td>
		   </tr>
		
<?php 	
	$x++;	
	}
?>
			<tr height="25">
				<th width="100%" align="center" colspan="6">Cantidad de Registros: <?=$cuenta_registros;?></th>
			</tr>
			</table>
<? include_once('paginacionTablaAjaxExaminProcCompraDer2.php'); ?>			
			</fieldset>			
<?php 
	}
	
	///////////////////////////////O.C
	
if($query == 6 || $query == 7){
?>
            <fieldset>
			<legend>Detalle Orden de Compra</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<th width="10%" align="center">Item</th>
				<th width="40%" align="center">Material</th>
				<th width="10%" align="center">Cantidad</th>
				<th width="20%" align="center">U.M</th>
			</tr>
<?php 
	$x=1;
	foreach ($results as $result){
?>		
		   <tr height="25">
				<td class="total" align="center"><?=$x;?></td>
				<td class="total" align="left"><?=$result['recurso_nombre'];?></td>
				<td class="total" align="right"><?=formatoNumero2($result['detallecotizacion_cantidad'],2);?></td>
				<td class="total" align="center"><?=$result['umedida_nombre'];?></td>
		   </tr>
		
<?php 	
	$x++;	
	}
?>
			<tr height="25">
				<th width="100%" align="center" colspan="4">Cantidad de Registros: <?=$cuenta_registros;?></th>
			</tr>
			</table>
<? include_once('paginacionTablaAjaxExaminProcCompraDer2.php'); ?>			
			</fieldset>			
<?php 
	}
	
	
	
}
?>