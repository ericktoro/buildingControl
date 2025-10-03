<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idProceso'])) 
     {
          $idProceso = $_GET['idProceso'];
	 }	
	     
	 session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	//print $idCargo;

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
   //en tipovisacion_id = 1 -> cambiar por 6 (genera el cron)

?>
			 <table class="table table-bordered table-striped">
    		 <tr>
			  		<th width="5%" style="text-align: center">Codigo</th>
                    <th width="5%" style="text-align: center">Cambiar Recurso</th>
			  		<th width="18%" style="text-align: center">Material</th>
			  		<th width="7%" style="text-align: center">UM Sol.</th> 
			  		<th width="10%" style="text-align: center"> Cant. Sol.</th>
			  		<th width="7%" style="text-align: center">UM Cot.</th>
			  		<th width="10%" style="text-align: center">Cant. Cot.</th>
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
		 		$sql=" SELECT pr.*, r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_id 
			 	   FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
			 	   JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			 	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' AND 
  				   rm.recursoumedida_tipo = 'P'";
				$recurso=$base8->GetRow($sql);
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_id 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' 
     				   AND rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_id 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr3 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr3.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."' 
     				   AND rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		
     	}	
     	else{
     	
			$sql=" SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_id 
				   FROM ".$prefijo."LOGABA.recurso AS r 
				   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id 
				   WHERE r.recurso_id = '".$result['recursoreferido_id']."' 
				   AND rm.recursoumedida_tipo = 'P'";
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
			
			$sql="SELECT * FROM detallecotizacioningtemp WHERE solicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";			
			$cotizado= $base2->GetRow($sql);
			
			$sql="SELECT CONCAT(u.umedida_nombre,' - ',rm.recursoumedida_factor) AS nombre 
			FROM umedida AS u JOIN recursoumedida AS rm ON u.umedida_id = rm.umedida_id 
			WHERE u.umedida_id = '".$cotizado['umedida_id']."' AND rm.recurso_id='".$cotizado['recurso_id']."'";
			$nombreMedida= $base2->GetOne($sql);
			
			$sql ="SELECT CONCAT(u.umedida_nombre,' - ',rm.recursoumedida_factor), u.umedida_id FROM recursoumedida AS rm 
				   JOIN umedida AS u ON rm.umedida_id = u.umedida_id 
				   WHERE rm.recurso_id = '".$recurso['recurso_id']."' AND rm.recursoumedida_tipo = 'S' ";
			$umedidas= $base2->Execute($sql);
			$x++;
			
?>		
			
 			<tr height="25">
			           <td style="text-align: left"><?=$result['detallesolicitudmaterial_id']?></td>
                      
                       <td style="text-align: left"><? if($result['presupuestorecursos_id']==0){ ?>
                        
                         <a href="#" onclick="ventana(99,<?=$result['detallesolicitudmaterial_id']?>,<?=$idProceso?>);"><img src="<?=IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a>
					   <? }  ?></td>
			           
                       
                       
                       <td style="text-align: left"><?=$recurso['recurso_nombre']?></td>
			           <td style="text-align: center"><?=$recurso['umedida_corto']?></td>
			           <td style="text-align: right"><?=$cantidadProcCom ?></td>
					   <td style="text-align: left"><?=$nombreMedida ?></td>
					   <td style="text-align: right"><?=formatoNumero2($cotizado['detallecotizacioningtemp_cotizado'],2)?></td>
					   <td style="text-align: right"><?=formatoNumero2($cotizado['detallecotizacioningtemp_valorunitario'],2)?></td>
                       <td style="text-align: right"><?=formatoNumero2($cotizado['precio_flete'],2)?></td>
					   <td style="text-align: right"><?=formatoNumero2($cotizado['detallecotizacioningtemp_descuento'],2)?></td>
					   <td style="text-align: right"><?=formatoNumero2($cotizado['detallecotizacioningtemp_total'],2)?></td>
					   <td style="text-align: center"><?php if($nombreMedida == "") { ?><button class="btn btn-primary" type="button" onclick="ventana(29,<?=$recurso['recurso_id']?>,<?=$idProceso?>,<?=$result['detallesolicitudmaterial_id']?>,'<?=$nombreUsuario?>',<?=$cantidadProcCom ?>,<?=$recurso['umedida_id']?>,<?=$x?>)"><i class="icon-edit icon-white"></i></button><?php } ?></td>
		    </tr>
<?php 			 				   			  
	
	$totalFn = $totalFn + ($cotizado['detallecotizacioningtemp_cotizado'] * ($cotizado['detallecotizacioningtemp_valorunitario'] - $cotizado['detallecotizacioningtemp_descuento'])+$cotizado['precio_flete']);
	$total = $total + $cotizado['detallecotizacioningtemp_valorunitario'];
	$iva=$totalFn * 0.19;
	}
?>
			<tr><td colspan="12" style="text-align: center">Numero de registros encontrados:  <?=$x ?></td></tr>
			<tr height="25">
			           <td class="sized1" colspan="8"></td>
					   <td class="sized1">Sub Total: </td>
					   <td class="sized1"></td>
					   <td class="sized1"><?=formatoNumero2($totalFn,2)?><input type="hidden" id="total" value="<?=formatoNumero2($totalFn,2)?>"></td>
		    		   <td class="sized1"></td>
		    </tr>
		    <tr height="25">
			           <td class="sized1" colspan="8"></td>
					   <td class="sized1">Desc. 1:</td>
					   <td class="sized1"><input type="text" class="input-mini" id="desc1" value="0" onBlur="aplicarPorcentaje(1,this.value,<?=$totalFn?>)">%</td>
					   <td class="sized1"><input type="text" class="input-small" id="desc1Num" onKeyDown="return false" value="0"></td>
					   <td class="sized1"></td>
		    </tr>
		    <tr height="25">
			           <td class="sized1" colspan="8"></td>
					   <td class="sized1">Desc. 2:</td>
					   <td class="sized1"><input type="text" class="input-mini" id="desc2" value="0" onBlur="aplicarPorcentaje(2,this.value,<?=$totalFn?>)">%</td>
					   <td class="sized1"><input type="text" class="input-small" id="desc2Num" onKeyDown="return false" value="0"></td>
					   <td class="sized1"></td>
		    </tr>
		    <tr height="25">
			           <td class="sized1" colspan="8"></td>
					   <td class="sized1">Desc. 3:</td>
					   <td class="sized1"><input type="text" class="input-mini" id="desc3" value="0" onBlur="aplicarPorcentaje(3,this.value,<?=$totalFn?>)">%</td>
					   <td class="sized1"><input type="text" class="input-small" id="desc3Num" onKeyDown="return false" value="0"></td>
					   <td class="sized1"></td>
		    </tr>
		    <tr height="25">
			           <td class="sized1" colspan="8"></td>
					   <td class="sized1">Neto: </td>
					   <td class="sized1"></td>
					   <td class="sized1"><input type="text" class="input-small" id="neto" value="<?=$totalFn;?>"></td>
					   <td class="sized1"></td>
		    </tr>
		    <tr height="25">
			           <td class="sized1" colspan="8"></td>
					   <td class="sized1">IVA(19%): </td>
					   <td class="sized1"><input type="checkbox" id="ivaCheck" onClick="aplicarIva()" checked="checked"></td>
					   <td class="sized1"><input type="text" class="input-small" id="iva" value="<?=$iva?>" onKeyDown="return false">%</td>
					   <td class="sized1"></td>
		    </tr>
		    <tr height="25">
			           <td class="sized1" colspan="8"></td>
					   <td class="sized1">Total: </td>
					   <td class="sized1"></td>
					   <td class="sized1"><input type="text" class="input-small" id="totalFinal" value="<?=formatoNumero2($totalFn,2)?>"></td>
					   <td class="sized1"></td>
		    </tr>
		    <tr height="25">
					   <td colspan="12" style="text-align: center"><button class="btn btn-primary" type="button" id="guardar" onclick="ingresarCotizacion(<?=$idProceso?>,'<?=$nombreUsuario?>')"><i class="icon-ok icon-white"></i> Aceptar</button>
					   </td>

		    </tr>
		    </table>	
<?php 
}
?>
