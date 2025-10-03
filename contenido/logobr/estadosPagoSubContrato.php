<?php

$idSubContrato=$_GET['idSubContrato']; 
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');
$idProyecto=$_COOKIE['Obra'];

////////perfil//////////
	$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	$perfilCodigo=$base->GetOne($sql);


//////////////////////////////////////////////////////////////


$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe 
        INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) 
        WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ list($mes,$ano,) = explode("-",date('m-Y')); }
else{ list($mes,$ano,) = explode("-",$periodo); } 


     
	 $sql="SELECT 
			  estadopagoF.estadopagoF_id,
			  DATE_FORMAT(estadopagoF.estadopago_fecha, '%d-%m-%Y') AS estadopago_fecha,
			  SUM(estadopagoF.estadopago_valor) AS valor,
			  ROUND(SUM(estadopagoF.estadopago_porcentaje) / (SELECT COUNT(es.estadopagoF_id) FROM estadopagoF AS es 
			  WHERE es.estadopago_transaccion = estadopagoF.estadopago_transaccion)) AS porcentaje,
			  estadopagoF.estadopago_transaccion,
			  estadopagoF.estadopago_estado,
			  estadopagoF.estadopago_factura  
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id) 
			WHERE
			  subcontratodetalle.subcontrato_id = $idSubContrato  
			GROUP BY `estadopagoF`.estadopago_transaccion 
			ORDER BY `estadopagoF`.estadopago_transaccion";
		

		
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);

$contenido='<table class="table table-bordered table-striped">
			<tr>
					<th width="5%" style="text-align: center">Folio</th>
					<th width="20%" style="text-align: center">Fecha</th>
					<th width="7%" style="text-align: center"></th>
					<th width="7%" style="text-align: center">Comentarios</th>
					<th width="7%" style="text-align: center">Modificar</th>
					<th width="7%" style="text-align: center">Anular</th>
					<th width="7%" style="text-align: center">Factura</th>
			</tr>';
$x=1;			
 foreach($results as $result) 
{	
	 
	 $sql="SELECT 
  	  COUNT(estadopagoF.estadopagoF_id) AS FIELD_1
      FROM
      estadopagoF
      WHERE
      estadopagoF.estadopago_transaccion = ".$result['estadopago_transaccion']." AND 
      estadopagoF.estadopago_factura > 0";
	  //$contenido.=$sql;
	  $estado= $base8->GetOne($sql);
		 
$contenido.=' <tr>
				   <td style="text-align: center">'.$result['estadopago_transaccion'].'</td>
				   <td style="text-align: center">'.$result['estadopago_fecha'].'</td>
				   <td style="text-align: center"><a href="estadoPagoPdf.php?estadopago_id='.$result['estadopago_transaccion'].'&idSubContrato='.$idSubContrato.'"><img src="'.IMAGENES_DIR.'pdf.png" width="25px" height="25px" border="0" /></a>
				   </td>';
			      
$contenido.='	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(80,'. $result['estadopago_transaccion'].')"><i class="icon-comment icon-white"></i></button></td>
			  	   <td style="text-align: center">';


		   
if($result['estadopago_estado'] == 1  ) { 
$contenido.='	   <button class="btn btn-primary" type="button" onclick="ventana(81,'. $result['estadopago_transaccion'].')"><i class="icon-edit icon-white"></i></button>';
 }
$contenido.='      </td>
				   <td style="text-align: center">
				   		<input name="" type="hidden" value="'.$nombreUsuario.'" id="usuario" />';										
					
					
			if($cuenta_registros == $x){		
					
			if($result['estadopago_estado'] == 1  &&  ($nombreUsuario=='sistemas'  /*||$perfilCodigo==120||$perfilCodigo==140||$perfilCodigo==60||$perfilCodigo==170||$perfilCodigo==50||$perfilCodigo==80||$perfilCodigo==100||$perfilCodigo==150||$perfilCodigo==190*/ ))
			{					
					if($estado==0)
					{
							
						$contenido.='<button class="btn btn-primary" type="button" onclick="ventanaDialegsEstadoPago('.$result['estadopago_transaccion'].')"><i class="icon-minus icon-white"></i></button>';
								
					}
					
			}
			
			
			
			if($result['estadopago_estado'] == 2  &&  ($nombreUsuario=='cvalenzuela'/*||$perfilCodigo==140||$perfilCodigo==60||$perfilCodigo==170 || $perfilCodigo==50||$perfilCodigo==80||$perfilCodigo==100||$perfilCodigo==150||$perfilCodigo==190*/))
			{					
					
					if($estado==0)
					{
					$contenido.='<button class="btn btn-primary" type="button" onclick="ventanaDialegsEstadoPago('.$result['estadopago_transaccion'].')"><i class="icon-minus icon-white"></i></button>';
					
					}
					
			}			
						
			if(($result['estadopago_estado'] == 3 || $result['estadopago_estado'] == 4) &&  ( $nombreUsuario=='cvalenzuela'/*||$perfilCodigo==50|| $perfilCodigo==80||$perfilCodigo==100||$perfilCodigo==150||$perfilCodigo==190 */))
			{			
					if($estado==0)
					{		
					$contenido.='<button class="btn btn-primary" type="button" onclick="ventanaDialegsEstadoPago('.$result['estadopago_transaccion'].')"><i class="icon-minus icon-white"></i></button>';
					
					 		
					}
					
			}
			
			if(($result['estadopago_estado'] == 5 || $result['estadopago_estado'] == 6) &&  ( $nombreUsuario=='cvalenzuela' /*||$perfilCodigo==80|| $perfilCodigo==150||$perfilCodigo==190*/))
			{		
					if($estado==0)
					{			
					$contenido.='<button class="btn btn-primary" type="button" onclick="ventanaDialegsEstadoPago('.$result['estadopago_transaccion'].')"><i class="icon-minus icon-white"></i></button>';

					 			
					}
					
			}
			}
	
	     $contenido.='</td>';

	    if($perfilCodigo == 220 ||  $nombreUsuario=='cvalenzuela')
		{
				
				$contenido.='  
						<td style="text-align: center">
						'.$result['estadopago_factura'].'
						
						
						
						</td>';
		/*
		 	<input type="text" id="numero_fac'.$x.'" size="10" value="'.$result['estadopago_factura'].'" >
						<a href="javascript:ventanaDialegs12('.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\','.$x.')">
					    <img src="'.IMAGENES_DIR .'refresh.png" width="17px" height="17px" border="0" /></a>
		 */

		
		
		}
		
		else {
			
			$contenido.='  	 
			<td style="text-align: center">'.$result['estadopago_factura'].' </td>';
			
			
		}

 		$contenido.='
					 </tr>';	
		
		
	$x++;	
		 
}	

$contenido.='<tr height="20">
					<th width="100%" style="text-align: center" colspan="7">Cantidad de Registros Encontrados: '.$cuenta_registros.'</th>
			</tr>
			</table>';
?>
