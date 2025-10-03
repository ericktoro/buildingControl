<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idProceso'])) 
     {
          $idProceso = $_REQUEST['idProceso'];
	 }	    
	 session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	//print $idCargo;
	/*
	$sql="SELECT DISTINCT(ds.detallesolicitudmaterial_id), ds.presupuestorecursos_id, ds.recursoreferido_id, ds.detallesolicitudmaterial_raiz, s.partida_id, smv.solicitudmaterial_id    
		  FROM ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds 
		  JOIN ".$prefijo."LOGOBR.solicitudmaterial AS s ON ds.solicitudmaterial_id = s.solicitudmaterial_id 
		  JOIN ".$prefijo."LOGOBR.solicitudmaterialvisacion AS smv ON s.solicitudmaterial_id = smv.solicitudmaterial_id 
		  WHERE ds.detallesolicitudmaterial_id IN (SELECT dpc.detallesolicitudmaterial_id FROM ".$prefijo."LOGABA.detalleprocesocompra AS dpc JOIN ".$prefijo."LOGABA.procesocompra AS pc ON dpc.procesocompra_id = pc.procesocompra_id WHERE pc.procesocompra_id = '$idProceso')";
	*/
	$sql="SELECT DISTINCT 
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
			  INNER JOIN detalleprocesocompra ON (ds.detallesolicitudmaterial_id = detalleprocesocompra.detallesolicitudmaterial_id)
			WHERE
			  detalleprocesocompra.procesocompra_id = '$idProceso' AND 
			  detalleprocesocompra.detalleprocesocompra_estado = 0";
	$results=$base2->GetArray($sql);
   //en tipovisacion_id = 1 -> cambiar por 6 (genera el cron)

?>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    		 <tr height="25">
			  		<th width="5%">Codigo</th>
			  		<th width="18%">Material</th>
			  		<th width="7%">UM Ori.</th> 
			  		<th width="10%">Cant. Orig.</th>
			  		<th width="7%">UM Esc.</th>
			  		<th width="10%">Cant. Esc.</th>
			  		<th width="10%">Cant. Final</th>
			  		<th width="5%"></th>
		            <th width="18%">Partida</th>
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
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' ";
				$recurso=$base8->GetRow($sql);
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, r.recurso_id, u.umedida_corto 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' ";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, r.recurso_id, u.umedida_corto 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr3 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr3.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."' ";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		
     	}	
     	else{
     	
			$sql=" SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto 
				   FROM ".$prefijo."LOGABA.recurso AS r 
				   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id 
				   WHERE r.recurso_id = '".$result['recursoreferido_id']."' ";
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

			$sql="SELECT detallecotizaciontemp_cantidad, umedida_id FROM detallecotizaciontemp WHERE detalleprocesocompra_id = '$idDetalleCompra'";
			$temporales= $base2->GetRow($sql);
			
			$sql="SELECT CONCAT(u.umedida_nombre,' - ',rm.recursoumedida_factor) AS nombre FROM umedida AS u 
			JOIN recursoumedida AS rm ON u.umedida_id = rm.umedida_id 
			JOIN detallecotizaciontemp AS d ON rm.umedida_id = d.umedida_id 
			WHERE u.umedida_id = '".$temporales['umedida_id']."' AND rm.recurso_id='".$recurso['recurso_id']."'";
			$nombreMedida= $base2->GetOne($sql);

			$cantFinal = $cantidadProcCom * $temporales['detallecotizaciontemp_cantidad'];
			if($cantFinal == 0) { $cantFinal=$cantidadProcCom; }
			
?>		
			
 			<tr height="25">
			           <td class="sized1"><?=$result['detallesolicitudmaterial_id']?></td>
			           <td class="sized1"><?=$recurso['recurso_nombre']?></td>
			           <td class="sized1"><?=$recurso['umedida_corto']?></td>
			           <td class="sized1"><?=$cantidadProcCom ?></td>
					   <td class="sized1"><?=$umedidas->GetMenu('medida_id',$nombreMedida,true,'','','id="medida_id" onChange="uMedidaCotizacion(this.options[this.selectedIndex].value,'.$idDetalleCompra.',\''.$nombreUsuario.'\','.$idProceso.','.$recurso['recurso_id'].')"')?></td>
					   <td class="sized1"><input type="text" size="5" id="cantidadTemp" value="<?=$temporales['detallecotizaciontemp_cantidad'] ?>" onBlur="cambiarCantidadCotizacionTemp(this.value,<?=$idDetalleCompra?>,'<?=$nombreUsuario?>',<?=$idProceso?>,<?=$recurso['recurso_id']?>)"></td>
					   <td class="sized1"><?=formatoNumero2($cantFinal,5) ?></td>
					   <td class="sized1"><a href="javascript:ventana(24,<?=$recurso['recurso_id']?>,<?=$idProceso?>,<?=$result['detallesolicitudmaterial_id']?>,'<?=$nombreUsuario?>')"><img src="<?=IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a></td>
					   <td class="sized1"><?=$partida ?></td>
					   <td class="sized1"><? if($comentarios > 0) { ?><input type="button" name="ver" value="Ver" class="boton" onClick="ventana(22,<?=$result['solicitudmaterial_id']?>);"><? } ?></td>
			 </tr>
<?php 			 				   			  
	$x++;

	}
?>
			<tr><td colspan="9" align="center" height="25">Numero de registros encontrados:  <?=$x ?></td></tr></table>	
<?php 
}
?>
