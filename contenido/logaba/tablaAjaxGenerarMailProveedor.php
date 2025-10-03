<?
include ("../../lib/config.php");
//$base4->debug=true;

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['idProceso']))
     {
          $idProceso = $_REQUEST['idProceso'];	  
     }    

     
     $hora=date('H:m:s');
     $fecha=date('d/m/Y');
     
    session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	
	 $sql="SELECT d.*, p.* 
     	   FROM ".$prefijo."LOGABA.detallecotizaciontempproveedor AS d 
     	   JOIN ".$prefijo."logistica.proveedor AS p ON d.proveedor_id = p.proveedor_id  
		   WHERE d.procesocompra_id = '$idProceso' AND d.usuario_id = '$nombreUsuario' AND d.generar_correo = '1'";
	 $results2=$base2->GetArray($sql);
	 
	foreach ($results2 as $result2){
	
  	 
  	 $sql="SELECT DISTINCT(ds.detallesolicitudmaterial_id), ds.presupuestorecursos_id, ds.recursoreferido_id, ds.detallesolicitudmaterial_raiz, s.partida_id, smv.solicitudmaterial_id    
		  FROM ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds 
		  JOIN ".$prefijo."LOGOBR.solicitudmaterial AS s ON ds.solicitudmaterial_id = s.solicitudmaterial_id 
		  JOIN ".$prefijo."LOGOBR.solicitudmaterialvisacion AS smv ON s.solicitudmaterial_id = smv.solicitudmaterial_id 
		  WHERE ds.detallesolicitudmaterial_id IN (SELECT dpc.detallesolicitudmaterial_id FROM ".$prefijo."LOGABA.detalleprocesocompra AS dpc JOIN ".$prefijo."LOGABA.procesocompra AS pc ON dpc.procesocompra_id = pc.procesocompra_id WHERE pc.procesocompra_id = '$idProceso')";
	 $results=$base2->GetArray($sql);
	 
	 //////////////////////
	 
	 $sql="SELECT DISTINCT(p.proyecto_nombre) AS obra FROM ".$prefijo."LOGABA.detalleprocesocompra AS dpc 
	 	   JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS dsm ON dpc.detallesolicitudmaterial_id = dsm.detallesolicitudmaterial_id 
	 	   JOIN ".$prefijo."LOGOBR.solicitudmaterial AS s ON dsm.solicitudmaterial_id = s.solicitudmaterial_id
		   JOIN ".$prefijo."GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigo 
	 	   WHERE dpc.procesocompra_id = '$idProceso'";
	 $obra= $base2->GetOne($sql);
	 
	 //////////////////////
	 
	 $sql="SELECT * FROM empresa WHERE empresa_codigo = 10";
	 $empresa=$base3->GetRow($sql);
	 
	 $sql="SELECT CONCAT(personal_nombre,' ', personal_apaterno) AS nombre FROM personal WHERE personal_usuariosistema = '$nombreUsuario'";
	 $nombre=$base3->GetOne($sql);
	 
$cuerpo.='<html><body>';	 
	 	 
$cuerpo='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    		 <tr height="25">
			  		<td width="100%" colspan="4" align="center"><u>FORMULARIO DE COTIZACION DE MATERIALES</u></td>
			 </tr>
			  <tr height="25">
			  		<td width="20%">EMP:</td>
			  		<td width="30%">'.strtoupper($empresa['empresa_nombre']).'</td>
			  		<td width="20%">Fecha / Hora:</td>
			  		<td width="30%">'.$fecha.' '.$hora.'</td>
			 </tr>
			 <tr height="25">
			  		<td width="20%">Fono:</td>
			  		<td width="30%">'.$empresa['empresa_fononumero'].'</td>
			  		<td width="20%">Fax:</td>
			  		<td width="30%"></td>
			 </tr>
			 <tr height="25">
			  		<td width="20%">Obra:</td>
			  		<td width="30%">'.$obra.'</td>
			  		<td width="20%"></td>
			  		<td width="30%"></td>
			 </tr>
			 <tr height="25">
			  		<td width="20%">Senores:</td>
			  		<td width="30%">'.$result2['proveedor_nombre'].'</td>
			  		<td width="20%">RUT:</td>
			  		<td width="30%">'.formatoNumero($result2['proveedor_rut']).'-'.$result2['proveedor_dv'].'</td>
			 </tr>
			 <tr height="25">
			  		<td width="20%">Direccion:</td>
			  		<td width="30%">'.$result2['proveedor_direccion'].'</td>
			  		<td width="20%">Telefono:</td>
			  		<td width="30%">'.$result2['proveedor_fononumero'].'</td>
			 </tr>
			 <tr height="25">
			  		<td width="20%">AT. Senor:</td>
			  		<td width="30%">'.$result2['proveedor_contacto'].'</td>
			  		<td width="20%">Fax:</td>
			  		<td width="30%">'.$result2['proveedor_faxnumero'].'</td>
			 </tr>
			 <tr height="25">
			  		<td width="20%">Proceso Compra:</td>
			  		<td width="30%">'.$idProceso.'</td>
			  		<td width="20%">Cotizador:</td>
			  		<td width="30%">'.$nombre.'</td>
			 </tr>
			 <tr height="25">
			  		<td width="20%" colspan="4">Por Medio de la presente solicitamos a ustedes, cotizar para nuestra empresa el siguiente material:</td>
			 </tr>
		 </table>
		 <table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    		 <tr height="25">
			  		<td width="10%" >N</td>
			  		<td width="30%" >DESCRIPCION</td>
			  		<td width="20%" >UM</td>
			  		<td width="10%" >CANTIDAD</td>
			  		<td width="30%" >DE</td>
			 </tr>';



///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $x=1; 	 
     foreach($results AS $result)
     {	
     if($result['recursoreferido_id'] == 0){
     		if($result['detallesolicitudmaterial_raiz'] == 1){  		 		
		 		$sql=" SELECT pr.*, r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_nombre  
			 	   FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
			 	   JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			 	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' ";
				$recurso=$base8->GetRow($sql);
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_nombre  
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' ";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, r.recurso_id, u.umedida_corto , u.umedida_nombre 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr3 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr3.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."' ";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		
     	}	
     	else{
     	
			$sql=" SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_nombre  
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
			
			$sql="SELECT u.umedida_nombre AS nombre FROM umedida AS u 
			JOIN recursoumedida AS rm ON u.umedida_id = rm.umedida_id 
			JOIN detallecotizaciontemp AS d ON rm.umedida_id = d.umedida_id 
			WHERE u.umedida_id = '".$temporales['umedida_id']."' AND rm.recurso_id='".$recurso['recurso_id']."'";
			$nombreMedida= $base2->GetOne($sql);

			$cantFinal = $temporales['detallecotizaciontemp_cantidad'] * 1;
			if($cantFinal == 0) { $cantFinal=$cantidadProcCom; $nombreMedida=$recurso['umedida_nombre']; $nombreMedida2=''; $cantidadProcCom=''; }
			else{ $nombreMedida2=$recurso['umedida_nombre'];  }
			
$cuerpo.='<tr height="25">
			  		<td >'.$x.'</td>
			  		<td >'.$recurso['recurso_nombre'].'</td>
			  		<td >'.$nombreMedida.'</td>
			  		<td >'.formatoNumero2($cantFinal,5).'</td>
			  		<td >'.$cantidadProcCom.' '.$nombreMedida2.'</td>
			 </tr>';			
						   			  
	$x++;

	}
	
$cuerpo.='</table>
		  <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
		  	 <tr height="25">
			  		<td width="40%">OTRAS OBSERVACIONES:</td>
			  		<td width="60%">'.$comentario.'</td>
			 </tr>
		  </table>
		  <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
		  	 <tr height="25">
			  		<td width="100%">Condiciones de la cotizacion</td>
			 </tr>
			 <tr height="25">
			  		<td width="100%">Descuento sobre el valor</td>
			 </tr>
			 <tr height="25">
			  		<td width="100%">Validez de la oferta</td>
			 </tr>
			 <tr height="25">
			  		<td width="100%">Disponibilidad de entrega</td>
			 </tr>	 
		  </table>	 ';	

	///////////////////////////////////////////////////////////////////////////////////////////////////////


$cuerpo.='</body>
          </html>';
	 
//para el envío en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //dirección del remitente 
      $headers.= "From: ".$nombreUsuario."@maestra.cl"; 
      
      $asunto="Cotizacion de Proceso de Compra N:".$idProceso;
   	  $email=$result2['proveedor_email'];	
//----------------------   	  mail($email,$asunto,$cuerpo,$headers) ;

	
	}
	
$contenido="Correos Generados";	

	
	
}
?>
