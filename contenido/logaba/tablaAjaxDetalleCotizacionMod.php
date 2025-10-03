<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idProceso'])) 
     {
          $idProceso = $_REQUEST['idProceso'];
	 }	
	 if (isset($_REQUEST['idCotizacion'])) 
     {
          $idCotizacion = $_REQUEST['idCotizacion'];
	 }	
	 if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
	 }   
	 session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	//print $idCargo;
	
	if($opcion == 1){ $disabled = 'disabled = "disabled"'; }
	if($opcion == 2){ $disabled = ''; $value="Modificar"; }
	if($opcion == 3){ $disabled = 'disabled = "disabled"'; $value="Eliminar"; }
	
	/*
	$sql="SELECT DISTINCT(ds.detallesolicitudmaterial_id), ds.presupuestorecursos_id, ds.recursoreferido_id, ds.detallesolicitudmaterial_raiz, s.partida_id, smv.solicitudmaterial_id    
		  FROM ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds 
		  JOIN ".$prefijo."LOGOBR.solicitudmaterial AS s ON ds.solicitudmaterial_id = s.solicitudmaterial_id 
		  JOIN ".$prefijo."LOGOBR.solicitudmaterialvisacion AS smv ON s.solicitudmaterial_id = smv.solicitudmaterial_id 
		  WHERE ds.detallesolicitudmaterial_id 
		  IN (SELECT dpc.detallesolicitudmaterial_id 
		  FROM ".$prefijo."LOGABA.detalleprocesocompra AS dpc 
		  JOIN ".$prefijo."LOGABA.procesocompra AS pc ON dpc.procesocompra_id = pc.procesocompra_id 
		  WHERE pc.procesocompra_id = '$idProceso' AND dpc.detalleprocesocompra_estado = 0)";
	*/
	
	$sql=" SELECT DISTINCT 
			  (ds.detallesolicitudmaterial_id) AS detallesolicitudmaterial_id,
			  ds.presupuestorecursos_id,
			  ds.recursoreferido_id,
			  ds.detallesolicitudmaterial_raiz,
			  s.partida_id,
			  smv.solicitudmaterial_id
			FROM
			  ".$prefijo."LOGOBR.detallesolicitudmaterial ds
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterialvisacion smv ON (s.solicitudmaterial_id = smv.solicitudmaterial_id)
			  INNER JOIN `detalleprocesocompra` ON (ds.detallesolicitudmaterial_id = `detalleprocesocompra`.detallesolicitudmaterial_id)
			WHERE
			  `detalleprocesocompra`.procesocompra_id = '$idProceso' AND
			  `detalleprocesocompra`.detalleprocesocompra_estado = 0";
	
	$results=$base2->GetArray($sql);
	//print $sql;
   //en tipovisacion_id = 1 -> cambiar por 6 (genera el cron)
   
if($opcion < 4){	

?>
			 <table class="table table-bordered table-striped">
    		 <tr height="25">
			  		<th width="23%" colspan="2" style="text-align: center"></th>
			  		<th width="17%" colspan="2" style="text-align: center">Solicitado</th> 
			  		<th width="32%" colspan="5" style="text-align: center">Cotizado</th>
			  		<th width="5%" colspan="2" style="text-align: center"></th>
			 </tr>
    		 <tr height="25">
			  		<th width="5%" style="text-align: center">Codigo</th>
			  		<th width="18%" style="text-align: center">Material</th>
			  		<th width="7%" style="text-align: center">UM</th> 
			  		<th width="10%" style="text-align: center">Cantidad</th>
			  		<th width="5%" style="text-align: center">UM</th>
			  		<th width="10%" style="text-align: center">Cantidad</th>
			  		<th width="5%" style="text-align: center">Valor Uni.</th>
                    <th width="5%" style="text-align: center">P. Flete</th>
			  		<th width="6%" style="text-align: center">Valor Dec.</th>
			  		<th width="7%" style="text-align: center">Valor Tot.</th>
			  		<th width="5%"></th>
			 </tr>
<?php 
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
     foreach($results AS $result) 
     {	
     if($result['recursoreferido_id'] == 0){
     		if($result['detallesolicitudmaterial_raiz'] == 1){  		 		
		 		$sql=" SELECT pr.*, r.recurso_nombre, r.recurso_id, u.umedida_corto 
			 	   FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
			 	   JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			 	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' AND 
  				   rm.recursoumedida_tipo = 'P'";
				$recurso=$base8->GetRow($sql);
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, r.recurso_id, u.umedida_corto 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' AND 
  				       rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, r.recurso_id, u.umedida_corto 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr3 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr3.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."' AND 
  				       rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		
     	}	
     	else{
     	
			$sql=" SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto 
				   FROM ".$prefijo."LOGABA.recurso AS r 
				   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id 
				   WHERE r.recurso_id = '".$result['recursoreferido_id']."' AND 
  				   rm.recursoumedida_tipo = 'P'";
		 	$recurso=$base8->GetRow($sql);
     	}	 
     	
     		$sql="SELECT p.partida_nombre FROM partida AS p 
     		  	  JOIN presupuestopartida AS pp ON p.partida_codigo = pp.partida_id
     			  WHERE pp.presupuestopartida_id = '".$result['partida_id']."'";
     		$partida=$base4->GetOne($sql);

     		$sql="SELECT COUNT(solicitudmaterialvisacion_id) FROM solicitudmaterialvisacion  
     		WHERE solicitudmaterial_id = '".$result['solicitudmaterial_id']."' AND solicitudmaterialvisacion_comentario != ''";
			$comentarios= $base8->GetOne($sql);
			
			$sql="SELECT detalleprocesocompra_cantidad  
				  FROM detalleprocesocompra 
				  WHERE detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";
			$cantidadProcCom= $base2->GetOne($sql);

			$sql="SELECT detalleprocesocompra_id FROM detalleprocesocompra 
				  WHERE detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";
			$idDetalleCompra= $base2->GetOne($sql);
			
			$sql="SELECT detallecotizaciontemp_cantidad, umedida_id FROM detallecotizacioningtemp WHERE detalleprocesocompra_id = '$idDetalleCompra'";
			$temporales= $base2->GetRow($sql);

			$cantFinal = $cantidadProcCom * $temporales['detallecotizaciontemp_cantidad'];
			if($cantFinal == 0) { $cantFinal=$cantidadProcCom; }

			$sql="SELECT * 
				  FROM cotizacion 
				  JOIN detallecotizacion ON cotizacion.cotizacion_id = detallecotizacion.cotizacion_id 
				  WHERE detallecotizacion.cotizacion_id = '$idCotizacion' AND 
				  detallecotizacion.detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";
			$cotizado= $base2->GetRow($sql);
			//print $sql;
			//foreach ($cotizados as $cotizado){
			$sql="SELECT CONCAT(u.umedida_nombre,' - ',rm.recursoumedida_factor) AS nombre, u.umedida_corto 
			FROM umedida AS u 
			JOIN recursoumedida AS rm ON u.umedida_id = rm.umedida_id 
			WHERE u.umedida_id = '".$cotizado['umedida_id']."' AND rm.recurso_id = '".$recurso['recurso_id']."'";
			$nombreMedida= $base2->GetRow($sql);
			//print $sql;
			//if($recurso['umedida_corto'] == $nombreMedida['umedida_corto']){ $precioFinal = 1; }
			//else
			//{ 
				$descuentoTotal = $cotizado['detallecotizacion_descuento'] * $cotizado['detallecotizacion_cantidad'];
				$totalPrecio = ($cotizado['detallecotizacion_precio'] * $cotizado['detallecotizacion_cantidad']);
				$precioFinal = ($totalPrecio - $descuentoTotal)+$cotizado['precio_flete'];
			//}
			//}
			
			$sql=" SELECT 
					  detalleordencompra.detalleordencompra_id,
					  detalleordencompra.ordencompra_id,
					  detalleordencompra.detalleprocesocompra_id,
					  detalleordencompra.detallecotizacion_id,
					  detallecotizacion.material_id,
					  detallecotizacion.umedida_id,
					  ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_id
					FROM
					  detallecotizacion
					  INNER JOIN detalleordencompra ON (detallecotizacion.detallecotizacion_id = detalleordencompra.detallecotizacion_id)
					  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (detallecotizacion.material_id = ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id)
					  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodega.movimientobodega_id)
					  AND (detalleordencompra.ordencompra_id = ".$prefijo."LOGOBR.movimientobodega.ordencompra_id)
					WHERE
					  detalleordencompra.detallecotizacion_id = ".$cotizado['detallecotizacion_id'];
			$resultadoX= $base2->Execute($sql);	
			$cuenta_registrosX=$resultadoX->RecordCount();
			//print $sql;
			$x++;
?>		
			
 			<tr height="25">
			           <td style="text-align: left"><?=$result['detallesolicitudmaterial_id']?></td>
			           <td style="text-align: left"><?=$recurso['recurso_nombre']?></td>
			           <td style="text-align: center"><?=$recurso['umedida_corto']?></td>
			           <td style="text-align: right"><?=$cantidadProcCom ?></td>
					   <td style="text-align: left"><?=$nombreMedida['nombre'] ?></td>
					   <td style="text-align: right"><?=formatoNumero2($cotizado['detallecotizacion_cantidad'],2)?></td>
					   <td style="text-align: right"><?=formatoNumero2($cotizado['detallecotizacion_precio'],2)?></td>
                       <td style="text-align: right"><?=formatoNumero2($cotizado['precio_flete'],2)?></td>
					   <td style="text-align: right"><?=formatoNumero2($cotizado['detallecotizacion_descuento'],2)?></td>
					   <td style="text-align: right"><?=formatoNumero2($precioFinal,2)?></td>
					   <td style="text-align: center"><?php if($opcion == 2 && $cuenta_registrosX == 0) { ?><button class="btn btn-primary" type="button" onclick="ventana(36,<?=$recurso['recurso_id']?>,<?=$idProceso?>,<?=$result['detallesolicitudmaterial_id']?>,'<?=$nombreUsuario?>',<?=$idCotizacion?>,<?=$x?>)"><i class="icon-edit icon-white"></i></button><?php } ?></td>
		    </tr>
<?php 			 				   			  
	
	$totalFn = $totalFn + ($cotizado['detallecotizacioningtemp_cotizado'] * ($cotizado['detallecotizacioningtemp_valorunitario'] - $cotizado['detallecotizacioningtemp_descuento']));
	$total = $total + $cotizado['detallecotizacioningtemp_valorunitario'];
	
	$totalFn = $totalFn + $precioFinal;
	}
?>
			<tr><td colspan="11" style="text-align: center">Numero de registros encontrados:  <?=$x ?></td></tr>
			<tr height="25">
			           <td style="text-align: center" colspan="6"></td>
					   <td >Sub Total: </td>
					   <td ></td>
					   <td ></td>
					   <td style="text-align: right"><?=formatoNumero2($totalFn,2)?><input type="hidden" id="total" value="<?=formatoNumero2($totalFn,2)?>"></td>
		    		   <td ></td>
		    </tr>
		    <tr height="25">
			           <td colspan="6"></td>
					   <td >Desc. 1:</td>
					   <td ></td>
					   
					   <td ><input type="text" size="2" class="input-mini" id="desc1" value="<?=$cotizado['cotizacion_descuento1']; ?>" onBlur="aplicarPorcentaje(1,this.value,<?=$totalFn?>)" <?= $disabled; ?>>%</td>
					   <td ><input type="text" size="6" class="input-small" id="desc1Num" onKeyDown="return false" value="0" <?= $disabled; ?>></td>
					   <td ></td>
		    </tr>
		    <tr height="25">
			           <td colspan="6"></td>
					   <td >Desc. 2:</td>
					   <td ></td>
					   <td ><input type="text" size="2" class="input-mini" id="desc2" value="<?=$cotizado['cotizacion_descuento2']; ?>" onBlur="aplicarPorcentaje(2,this.value,<?=$totalFn?>)" <?= $disabled; ?>>%</td>
					   <td ><input type="text" size="6" class="input-small" id="desc2Num" onKeyDown="return false" value="0" <?= $disabled; ?>></td>
					   <td ></td>
		    </tr>
		    <tr height="25">
			           <td colspan="6"></td>
					   <td >Desc. 3:</td>
					   <td ></td>
					   <td ><input type="text" size="2" class="input-mini" id="desc3" value="<?=$cotizado['cotizacion_descuento3']; ?>" onBlur="aplicarPorcentaje(3,this.value,<?=$totalFn?>)" <?= $disabled; ?>>%</td>
					   <td ><input type="text" size="6" class="input-small" id="desc3Num" onKeyDown="return false" value="0" <?= $disabled; ?>></td>
					   <td ></td>
		    </tr>
		    <tr height="25">
			           <td colspan="6"></td>
					   <td >Neto: </td>
					   <td ></td>
					   <td ></td>
					   <td ><input type="text" size="6" class="input-small" id="neto" value="<?= $totalFn; ?>" <?= $disabled; ?>></td>
					   <td ></td>
		    </tr>
		    <?php if($cotizado['cotizacion_iva'] > 0) { $check='checked="checked"'; } ?>
		    <tr height="25">
			           <td colspan="6"></td>
					   <td >IVA(19%): </td>
					   <td ></td>
					   <td ><input type="checkbox" id="ivaCheck" onClick="aplicarIva()" <?= $check; ?> <?= $disabled; ?>></td>
					   <td ><input type="text" class="input-small" size="6" id="iva" value="<?=$cotizado['cotizacion_iva']; ?>" onKeyDown="return false" <?= $disabled; ?>>%</td>
					   <td ></td>
		    </tr>
		    <?php $totals = $totalFn + $cotizado['cotizacion_iva']; ?>
		     <tr height="25">
			           <td colspan="6"></td>
					   <td >Total: </td>
					   <td ></td>
					   <td ></td>
					   <td ><input type="text" size="6" class="input-small" id="totalFinal" value="<?= $totals;?>" <?= $disabled; ?>></td>
					   <td ></td>
		    </tr>
		    <?php if($opcion == 2 || $opcion == 3) {?>
		    <tr height="25">
					   <td colspan="11" style="text-align: center"><button class="btn btn-primary" type="button" id="guardar" onclick="operarCotizacion(<?=$idProceso?>,'<?=$nombreUsuario?>',<?= $opcion?>,<?=$idCotizacion?>)"><i class="icon-ok icon-white"></i> <?= $value;?></button>
					   </td>
		    </tr>
		    <?php } ?>
		    </table>	
<?php 
}
else{
?>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    		 <tr height="200">
			  		<th width="100%" style="text-align: center">Operacion Exitosa</th>
			 </tr>

<?php
} 
}
?>
