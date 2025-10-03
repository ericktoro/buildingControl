<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idProceso'])) 
     {
          $idProceso = $_REQUEST['idProceso'];
	 }
	 if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
	 }	    
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$idProyecto=$_COOKIE['Obra'];
	//print $idProceso;
	//$sql="SELECT * FROM ";	
	

	$sql= " SELECT 
			  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.presupuestorecursos_id,
			  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_raiz,
			  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.recursoreferido_id,
			  `".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id,
			  `".$prefijo."LOGOBR`.`solicitudmaterial`.partida_id,
			  `detalleprocesocompra`.detallesolicitudmaterial_id
			FROM
			  `".$prefijo."LOGOBR`.`solicitudmaterial`
			  INNER JOIN `".$prefijo."LOGOBR`.`detallesolicitudmaterial` ON (`".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id = `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `detalleprocesocompra` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = `detalleprocesocompra`.detallesolicitudmaterial_id)
			  INNER JOIN `procesocompra` ON (`detalleprocesocompra`.procesocompra_id = `procesocompra`.procesocompra_id)
			WHERE
			  `procesocompra`.procesocompra_id = $idProceso AND 
			  `detalleprocesocompra`.detalleprocesocompra_estado = 0 
			  AND `detalleprocesocompra`.detallecotizacion_id = 0";
	
	//print $sql;  
	$resultado=$base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();	  
	$results=$base2->GetArray($sql);
   //en tipovisacion_id = 1 -> cambiar por 6 (genera el cron)
	//print $cuenta_registros;
	if($cuenta_registros > 0){
		
function mostrarDiv(){		
$contenido.='<div style="position:absolute; top:50px; left:65px; width:220px; z-index:6;">
			 <a href="#" onclick="effectSlideElimina(); return false;"><img src="{$obras}"  width="25px" height="25px" border="0"></a>
				<div id="toggle_appearEliminar" style="background:#a4d487; display:none; z-index:3;">
					<div><input id="observacion" type="text" value=""/></div>
				</div> 
			 </div>';

}
?>
			 <table class="table table-bordered table-striped">
    		
<?php 
 	 $x=0;
 	 $y=0;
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
			
			$sql ="SELECT CONCAT(u.umedida_nombre,' - ',rm.recursoumedida_factor), u.umedida_id FROM recursoumedida AS rm 
				   JOIN umedida AS u ON rm.umedida_id = u.umedida_id 
				   WHERE rm.recurso_id = '".$recurso['recurso_id']."' AND rm.recursoumedida_tipo = 'S' ";
			$umedidas= $base2->Execute($sql);			

			$cantFinal = $cantidadProcCom * $temporales['detallecotizaciontemp_cantidad'];
			if($cantFinal == 0) { $cantFinal=$cantidadProcCom; }
			
			      
				  $sql="SELECT dc.*, r.recursoumedida_factor, u.umedida_corto, c.proveedor_id, 
				  c.cotizacion_descuento1, c.cotizacion_descuento2, c.cotizacion_descuento3, dc.precio_flete,
				  f.formapago_nombre 
				  FROM detallecotizacion AS dc
				  JOIN cotizacion AS c ON c.cotizacion_id = dc.cotizacion_id
				  JOIN formapago AS f ON c.formapago_id = f.formapago_id 
				  JOIN recursoumedida AS r ON dc.umedida_id = r.umedida_id 
				  AND dc.material_id = r.recurso_id
				  JOIN umedida AS u ON r.umedida_id = u.umedida_id
				 
				  WHERE c.procesocompra_id = '".$idProceso."' 
				  AND dc.detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."' 
				  GROUP BY  dc.detallecotizacion_id";
				  
			      $cotizaciones= $base2->GetArray($sql);		
				  
				  
				         $sql=" SELECT
						 mc.marca_nombre
						 FROM detallecotizacion AS dc						 
						 JOIN cotizacion AS c ON c.cotizacion_id = dc.cotizacion_id						
						 JOIN formapago AS f ON c.formapago_id = f.formapago_id						
						 JOIN recursoumedida AS r ON dc.umedida_id = r.umedida_id AND dc.material_id = r.recurso_id						
						 JOIN umedida AS u ON r.umedida_id = u.umedida_id						
						 LEFT JOIN marca AS mc ON (mc.marca_id = dc.marca_id)
					     WHERE c.procesocompra_id = '".$idProceso."' AND
					     dc.detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'
					     GROUP BY dc.detallecotizacion_id";         
					     $marcaRecurso = $base2->GetOne($sql);
				  
				//  print $marcaRecurso;
				  
				  
				  
			
			//print $sql;
			if($x==0){
?>		
			 <tr height="20">
			  		<th width="200" colspan="7" style="text-align: center"></th>
			  <?php 
			  
			  
			  foreach ($cotizaciones as $cotizacion){
			  	
			  	$sql="SELECT proveedor_nombrecorto, proveedor_id FROM proveedor WHERE proveedor_id = '".$cotizacion['proveedor_id']."'";
			  	$proveedor= $base9->GetRow($sql);
			    //print $sql;
			  	 if($cotizacion['detallecotizacion_cantidadarriendo'] == 0) { $num = 3; }  else { $num = 4; }
			  
			  	?>		
			  		<th width="27%" style="text-align: center" colspan="<?=$num?>"><?=$proveedor['proveedor_nombrecorto'];?></th>
			  		
			  <?php   			 
			  	
			  }
			  ?>		

			 </tr>
			 <?php 
			}
			if($x==0){
			 ?>
			 <tr height="20">
			  		<th width="20" style="text-align: center">Codigo</th>
			  		<th width="100" style="text-align: center">Material</th>
			  		<th width="20" style="text-align: center">UM </th> 
			  		<th width="40" style="text-align: center">Cant. Sol.</th>
                    <th width="40" style="text-align: center">P. Flete</th>
			  		<th width="10" style="text-align: center"></th>
			  		<th width="10" style="text-align: center"></th>
			  <?php 
			  foreach ($cotizaciones as $cotizacion){
			  ?>		
			  		<th width="20" style="text-align: center">Cant.</th>
					<? if($cotizacion['detallecotizacion_cantidadarriendo'] > 0) { ?>
					    <th width="20" style="text-align: center">Tiempo</th>
					<? } ?>
			  		<th width="30" style="text-align: center">$ Unit.</th>
			  		<th width="30" style="text-align: center">$ Total</th>
			  		
			  <?php 
			  
			  	
			  }
			  ?>		

			 </tr>
			 <?php 
			 $x++;
			}
			print $marcaRecurso;
			 ?>
 			<tr height="20">
			           <td class="total"><?=$result['detallesolicitudmaterial_id']?></td>
			           <td class="total"><?=$recurso['recurso_nombre']?><br><?=$marcaRecurso?></td>
			           <td class="total" align="center"><?=$recurso['umedida_corto']?></td>
			           <td class="total" align="right"><?=$cantidadProcCom ?></td>
                       <td class="total" align="right"><?= $cotizacion['precio_flete'] ?></td>
			           <td class="total" align="center">
			           <div style="display:block; z-index:6;">
			 				<button class="btn btn-primary" type="button" onclick="effectSlideElimina(<?=$x;?>); return false;"><i class="icon-minus icon-white"></i></button>
								<div id="toggle_appearEliminar<?=$x;?>" style=" display:none; z-index:30;">
								<div><input id="observacion<?=$x;?>" type="text" value="" placeholder="Observacion"/><button class="btn btn-primary" type="button" onclick="operacionRecursoAnalisis(2,<?=$recurso['recurso_id']?>,<?=$idProceso?>,<?=$result['detallesolicitudmaterial_id']?>,'<?=$nombreUsuario?>',<?=$x;?>)"><i class="icon-plus icon-white"></i></button>
								</div>
								</div> 
			 				</div></td>
			           <td class="total" align="center"><button class="btn btn-primary" type="button" onclick="operacionRecursoAnalisis(1,<?=$recurso['recurso_id']?>,<?=$idProceso?>,<?=$result['detallesolicitudmaterial_id']?>,'<?=$nombreUsuario?>',<?=$x;?>)"><i class="icon-arrow-left icon-white"></i></button>
			           	                                
			           </td>
						<?php 
						foreach ($cotizaciones as $cotizacion){
								 $cantidad = $cotizacion['detallecotizacion_cantidad'] * $cotizacion['recursoumedida_factor'];
								 $precio = ($cotizacion['detallecotizacion_precio'] - $cotizacion['detallecotizacion_descuento']);
								 $precioTotal = $precio * $cotizacion['detallecotizacion_cantidad'] + $cotizacion['precio_flete'];
						//print $cotizacion['detallecotizacion_id'];
						$sql="SELECT COUNT(detallecotizacion_id) FROM analisispreciotemp 
							  WHERE detallecotizacion_id = '".$cotizacion['detallecotizacion_id']."' 
							  AND usuario_id = '$nombreUsuario' AND recurso_id = '".$recurso['recurso_id']."' 
							  AND procesocompra_id = '$idProceso'";
							  //print $sql;
						$existe=$base2->GetOne($sql);	  
						if($existe == 1){ $classe='class="letra_roja"'; }
						else{ $classe='class="total"'; }
						
						$sql="SELECT ((d.detallecotizacion_precio - d.detallecotizacion_descuento) * d.detallecotizacion_cantidad) AS total, c.proveedor_id 
						FROM detallecotizacion d
						JOIN cotizacion c ON d.cotizacion_id = c.cotizacion_id 
						JOIN analisispreciotemp a ON d.detallecotizacion_id = a.detallecotizacion_id 
						WHERE d.detallecotizacion_id = '".$cotizacion['detallecotizacion_id']."'";
						$resultado=$base2->Execute($sql);
						$cuenta_registross=$resultado->RecordCount();
						$sumas=$base2->GetRow($sql);
						//print $sql;
				/*
						if($cotizacion['proveedor_id'] > 0) 
						{ 
							$mix = $mix + $sumas['total']; 
						}
*/
						//print $cotizacion['proveedor_id'];
						?>						
							<td <?=$classe ?> align="right" onClick="asignarTemporalAnalisis(<?=$cotizacion['detallecotizacion_id'];?>,'<?=$nombreUsuario;?>',<?=$idProceso;?>,<?=$recurso['recurso_id']?>,<?=$result['detallesolicitudmaterial_id']?>,<?=$cotizacion['cotizacion_id'];?>)"><? if($cotizacion['detallecotizacion_cantidadarriendo'] == 0) { ?><?=formatoNumero2($cantidad,2)?> - <?=$cotizacion['umedida_corto']?> <? } else { ?><?=formatoNumero2($cantidad,2)?> - UN<? } ?></td>
							
							
							
							<? if($cotizacion['detallecotizacion_cantidadarriendo'] > 0) { ?>
								<td <?=$classe ?> align="right" onClick="asignarTemporalAnalisis(<?=$cotizacion['detallecotizacion_id'];?>,'<?=$nombreUsuario;?>',<?=$idProceso;?>,<?=$recurso['recurso_id']?>,<?=$result['detallesolicitudmaterial_id']?>,<?=$cotizacion['cotizacion_id'];?>)"><?=formatoNumero2($cotizacion['detallecotizacion_cantidadarriendo'],2)?> - <?=$cotizacion['umedida_corto']?></td>
							<? } ?>
							
							
							<? if($cotizacion['detallecotizacion_cantidadarriendo'] > 0) { $precio = $precio / $cotizacion['detallecotizacion_cantidadarriendo']; } ?>
							
							<td <?=$classe ?> align="right" onClick="asignarTemporalAnalisis(<?=$cotizacion['detallecotizacion_id'];?>,'<?=$nombreUsuario;?>',<?=$idProceso;?>,<?=$recurso['recurso_id']?>,<?=$result['detallesolicitudmaterial_id']?>,<?=$cotizacion['cotizacion_id'];?>)"><?=formatoNumero2($precio,2)?></td>
							<td <?=$classe ?> align="right" onClick="asignarTemporalAnalisis(<?=$cotizacion['detallecotizacion_id'];?>,'<?=$nombreUsuario;?>',<?=$idProceso;?>,<?=$recurso['recurso_id']?>,<?=$result['detallesolicitudmaterial_id']?>,<?=$cotizacion['cotizacion_id'];?>)"><?=formatoNumero2($precioTotal,2)?></td>
						<?php 
						
						}
						?>
			</tr>
<?php 			 				   			  
	$x++;
	$y++;
	}
/////////////////////descuento	
?>
			<tr height="20">
			  		<td class="total" width="30%" colspan="6" align="right">Descuentos</td>
			  <?php 
			  foreach ($cotizaciones as $cotizacion){
			  		  $descuento = $cotizacion['cotizacion_descuento1'] + $cotizacion['cotizacion_descuento2'] + $cotizacion['cotizacion_descuento3'];
			  		  //print $descuento;
					   if($cotizacion['detallecotizacion_cantidadarriendo'] == 0) { $num = 3; }  else { $num = 4; }
			  ?>		
			  		<td class="total" width="27%" colspan="<?=$num?>" align="right"><?=$descuento;?></td>
			  		
			  <?php 
			  }
////////////////////neto			  
			  ?>		

			 </tr>
			 
			 	<tr height="20">
			  		<td class="total" width="30%" colspan="6" align="right">Neto</td>
			  <?php 

			  foreach ($cotizaciones as $cotizacion){
			  		$descuento = $cotizacion['cotizacion_descuento1'] + $cotizacion['cotizacion_descuento2'] + $cotizacion['cotizacion_descuento3'];
			  		$sql="SELECT SUM(((d.detallecotizacion_precio - d.detallecotizacion_descuento) * d.detallecotizacion_cantidad))+ d.precio_flete AS total, c.proveedor_id 
						  FROM detallecotizacion d 
						  JOIN cotizacion c ON d.cotizacion_id = c.cotizacion_id 
						  WHERE c.procesocompra_id = '$idProceso' AND c.proveedor_id = '".$cotizacion['proveedor_id']."' GROUP BY proveedor_id";
			  		$netos=$base2->GetRow($sql);
			  		$totalNeto = ($netos['total'] - $descuento);
					
					if($cotizacion['detallecotizacion_cantidadarriendo'] == 0) { $num = 3; }  else { $num = 4; }
			  ?>		
			  		<td class="total" width="27%" colspan="<?=$num?>" align="right"><?=formatoNumero2($totalNeto,2);?></td>
			  		
			  <?php 
			  }
///////////////////c pago	
//print $z;		  
			  ?>		

			 </tr>
			 
			 	<tr height="20">
			  		<td class="total" width="30%" colspan="6" align="right">C. Pago</td>
			  <?php 
			  foreach ($cotizaciones as $cotizacion){
			  if($cotizacion['detallecotizacion_cantidadarriendo'] == 0) { $num = 3; }  else { $num = 4; }
			  ?>		
			  		<td class="total" width="27%" colspan="<?=$num?>" align="center"><?=$cotizacion['formapago_nombre'];?></td>
			  		
			  <?php 
			  }
			  
			  
			 $sql="SELECT COUNT(detallecotizacion_id) 
			       FROM analisispreciotemp 
				   WHERE usuario_id = '$nombreUsuario' AND procesocompra_id = '$idProceso'";
			 $cantidadCotizaciones=$base2->GetOne($sql);
			  
			  //print $cantidadCotizacionesM;
/////////////////// mix			  
			  ?>		

			 </tr>
			 
			 <tr height="20">
			  		<td class="total" width="30%" colspan="6" align="right">Mix</td>
			  <?php 
			  foreach ($cotizaciones as $cotizacion){
			  $descuento = $cotizacion['cotizacion_descuento1'] + $cotizacion['cotizacion_descuento2'] + $cotizacion['cotizacion_descuento3'];
			  $sql="SELECT SUM(((d.detallecotizacion_precio - d.detallecotizacion_descuento) * d.detallecotizacion_cantidad)) AS total  
					FROM detallecotizacion d
					JOIN cotizacion c ON d.cotizacion_id = c.cotizacion_id 
					JOIN analisispreciotemp a ON d.detallecotizacion_id = a.detallecotizacion_id 
					WHERE c.procesocompra_id = '$idProceso' AND c.proveedor_id = '".$cotizacion['proveedor_id']."' GROUP BY c.proveedor_id";
			  //$resultadoM=$base2->Execute($sql);
			  //$cuenta_registrosM=$resultadoM->RecordCount();
			  $mixDetalle=$base2->GetOne($sql);
			  
			  $sql="SELECT COUNT(detallecotizacion_id) 
			       FROM analisispreciotemp 
				   WHERE usuario_id = '$nombreUsuario' AND procesocompra_id = '$idProceso' AND cotizacion_id = '".$cotizacion['cotizacion_id']."' GROUP BY cotizacion_id";
			 $cantidadCotizacionesM=$base2->GetOne($sql);			  
			  
			  //print $cantidadCotizacionesM;
			  if($cantidadCotizacionesM == $cuenta_registros){ $mixDetalle = $mixDetalle - $descuento; }
			  
			  if($cotizacion['detallecotizacion_cantidadarriendo'] == 0) { $num = 3; }  else { $num = 4; }
			  ?>		
			  		<td class="total" width="27%" colspan="<?=$num?>" align="right"><?=formatoNumero2($mixDetalle,2);?></td>
			  		
			  <?php 
			  $mix = $mix + $mixDetalle;
			  }
///////////////////////total mix			  
			  ?>		

			 </tr>
			  <tr height="20">
			  		<td class="total" width="30%" colspan="6" align="right">Total Mix</td>
			  <?php 
			  //foreach ($cotizaciones as $cotizacion){
			  ?>		
			  		<td class="total" width="27%" colspan="<?=$num?>" align="right"><?=formatoNumero2($mix,2);?></td>
			  		
			  <?php 
			  //}
			  ?>		

			 </tr>
			 </table>	
			 <?php 
			 //$cuenta_registros
			 
			 //print $cantidadCotizaciones;
			 if($cantidadCotizaciones == $cuenta_registros){
			 ?>
			 <table width="100%">
			 <?php 
			 /*
			 
				 <tr>
				  	<td align="center"><input type="button" class="boton" id="boton" value="Visacion G. Construccion" onClick="visacionProcesoCompra(1,<?=$idProceso;?>,'<?=$nombreUsuario?>')"/></td>
				 </tr>
			 */?>
				 <tr>
				  	<td align="center"><button class="btn btn-primary" type="button" id="boton" onclick="visacionProcesoCompra(2,<?=$idProceso;?>,'<?=$nombreUsuario?>')"><i class="icon-thumbs-up icon-white"></i> Enviar a Visacion J. Abastecimiento</button>
				  	</td>
				 </tr>
			 </table>
<?php 
			 }
	}
	else
	{
		
?>  
	<center><br><br><br><br><br><br><br>
		<div class="alert alert-info">
		    Proceso de Compra en estado de Visacion 
		</div>
		
		
<?php 
	if($opcion > 0){ 
		if($opcion == 1)
		{ 
	
			  $sql="SELECT 
					  ".$prefijo."innet.usuario.usuario_correo,
					FROM
					  ".$prefijo."GESPRO.proyecto
					  INNER JOIN ".$prefijo."innet.usuario ON (".$prefijo."GESPRO.proyecto.proyecto_gerente = ".$prefijo."innet.usuario.usuario_nombre)
					WHERE
					  ".$prefijo."GESPRO.proyecto.proyecto_codigo = '$idProyecto'";
			  $email=$base2->GetOne($sql);
			
			
		}  //gerente construccion 
		if($opcion == 2)
		{
			 	$sql="SELECT 
					  ".$prefijo."innet.usuario.usuario_correo
					FROM
					  ".$prefijo."innet.usuario
					  INNER JOIN ".$prefijo."GESPRO.proyecto ON (".$prefijo."innet.usuario.usuario_nombre = ".$prefijo."GESPRO.proyecto.proyecto_jefeabastecimiento)
					WHERE
					  ".$prefijo."GESPRO.proyecto.proyecto_codigo = $idProyecto";
			   $email=$base2->GetOne($sql);
		} //encargado abastecimiento 
		
		$hora=date('H:m:s');
	    $fecha=date('d/m/Y');	
		
		$cuerpo='<html><body>';	 
	 	 
		$cuerpo.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
		    		 <tr height="25">
					  		<td width="100%" align="center"><u>Favor visar Proceso de Compra N: '.$idProceso.'</u></td>
					 </tr>
				  </table>';
		$cuerpo.='</body></html>';
	 
	  //para el envío en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //dirección del remitente 
      $headers.= "From: robot@".DOMINIO;
      
      $asunto="Visacion Proceso de Compra N:".$idProceso;
   	  mail($email,$asunto,$cuerpo,$headers);
	
	}
		
	}	
}
?>
