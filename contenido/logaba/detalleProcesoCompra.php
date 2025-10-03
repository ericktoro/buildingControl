<?php
//$base2->debug=true;
	$id_get=$_GET['id_get'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	//print $idCargo;
	 $sql="SELECT DISTINCT (ds.detallesolicitudmaterial_id) AS detallesolicitudmaterial_id,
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
		  and (detalleprocesocompra.`detalleprocesocompra_estado` <> 1)
		WHERE
		  `detalleprocesocompra`.procesocompra_id = '$id_get'";
		$results=$base2->GetArray($sql);
		
		$sql="SELECT COUNT(cotizacion_id) FROM cotizacion WHERE procesocompra_id = '".$id_get."'";
		$cantidadCotizaciones=$base2->GetOne($sql);
				

   //en tipovisacion_id = 1 -> cambiar por 6 (genera el cron)

$contenido.='
			 <table class="table table-bordered table-striped">
    		 <tr>
			  		<th width="10%" style="text-align: center">Codigo</th>
			  		<th width="20%" style="text-align: center">Material</th>
			  		<th width="10%" style="text-align: center">UM</th>
			  		<th width="10%" style="text-align: center">Cantidad</th>
		            <th width="20%" style="text-align: center">Partida</th>
		            <th width="12%" style="text-align: center"></th>
					<th width="20%" style="text-align: center"></th>
			 </tr>';
    
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
     foreach($results AS $result) 
     {	
     if($result['recursoreferido_id'] == 0){
     		if($result['detallesolicitudmaterial_raiz'] == 1){  		 		
		 		$sql=" SELECT pr.*, r.recurso_nombre, u.umedida_corto 
			 	   FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
			 	   JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			 	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' AND 
  					     rm.recursoumedida_tipo = 'P'";
				$recurso=$base8->GetRow($sql);
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, u.umedida_corto 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' 
     				   AND rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, u.umedida_corto 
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
     	
			$sql=" SELECT r.recurso_nombre, u.umedida_corto 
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
			
		     
			
$contenido.='<tr>
			           <td style="text-align: center">'.$result['solicitudmaterial_id'].'</td>
			           <td style="text-align: left">'.$recurso['recurso_nombre'].'</td>
					   <td style="text-align: center">'.$recurso['umedida_corto'].'</td>
					   <td style="text-align: right">'.$cantidadProcCom.'</td>
					   <td style="text-align: left">'.$partida.'</td>
					   <td style="text-align: center">'; if($comentarios > 0) { $contenido.='<button class="btn btn-primary" type="button" name="ver" onclick="ventana(22,'.$result['solicitudmaterial_id'].');"><i class="icon-search icon-white"></i> Ver</button>'; } 
					   $contenido.='</td>';
					   
					   if($cantidadCotizaciones<1)
					   {
						   $contenido.='
						   <td style="text-align: center">
						   <button class="btn btn-primary" type="button" name="ver" onclick="ventana(101,'.$id_get.','.$result['detallesolicitudmaterial_id'].');"><i class="icon-thumbs-down icon-white"></i> Deshabilitar</button>
						   </td>';
					   }
					   
					   
					   $contenido.='
			 </tr>';		   			  
	$x++;
	}
$contenido.='<tr><td colspan="7" style="text-align: center">Numero de registros encontrados:  '.$x.'</td></tr></table>	
			';

?>
