<?
include("../../lib/config.php");
//$base8->debug=true;

$sql="  SELECT 
		  `proyecto`.proyecto_jefebodeguero,
		  `".$prefijo."remuneracion`.`personal`.personal_email,
		  `".$prefijo."remuneracion`.`personal`.personal_nombre,
		  `".$prefijo."remuneracion`.`personal`.personal_apaterno,
		  `".$prefijo."remuneracion`.`personal`.personal_amaterno,
		  `".$prefijo."proyecto`.proyecto_codigo,
 		   proyecto.proyecto_nombre
		FROM
		  `".$prefijo."remuneracion`.`personal`
		  INNER JOIN `proyecto` ON (`".$prefijo."remuneracion`.`personal`.personal_usuariosistema = `proyecto`.proyecto_jefebodeguero)
		WHERE
		  `proyecto`.proyecto_jefebodeguero IS NOT NULL";
  $results=$base6->GetArray($sql);
  
$fechaActual = date('2010-07-13');  

foreach($results as $result){

       ///////////////////////////////////////////////////MATERIALES//////////////////////////////////////////////////
		
		$sql="  SELECT 
				  movimientobodega.movimientobodega_id,
				  movimientobodega.movimientobodega_foliodoc,
				  movimientobodega.ordencompra_id,
				  tipomovimiento.tipomovimiento_nombre,
				  movimientobodega.usuario_id, 
				  DATE_FORMAT(movimientobodega.movimientobodega_digitacion, '%d-%m-%Y %H:%i:%s' ) AS movimientobodega_digitacion,
				    (SELECT SUM(movimientobodegadetalle_punitario * movimientobodegadetalle_cantidad)
				     FROM movimientobodegadetalle
				     WHERE movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id) AS total
				FROM
				  tipomovimiento
				  INNER JOIN movimientobodega ON (tipomovimiento.tipomovimiento_id = movimientobodega.tipomovimiento_id)
				WHERE
				  movimientobodega.proyecto_id = ".$result['proyecto_codigo']." AND 
				  tipomovimiento.tipomovimiento_es = 'E' AND 
				  DATE_FORMAT(movimientobodega.movimientobodega_digitacion, '%Y-%m-%d') > '$fechaActual' AND
				  movimientobodega_visabod = 0 AND
				  movimientobodega_visaprof = 0";
        $resultado= $base8->Execute($sql);	
	    $cuenta_registros=$resultado->RecordCount();
	    $movimientosBodega= $base8->GetArray($sql);
		
		//////////////////////////////////////////////////ARRIENDOS/////////////////////////////////////////////////////
		
		$sql="SELECT 
			  arriendo.arriendo_id,
			  arriendo.arriendo_gdespacho,
			  arriendo.ordencompra_id,
			  arriendo.usuario_id, 
			  DATE_FORMAT(arriendo.arriendo_fdigitacion, '%d-%m-%Y %H:%i:%s' ) AS arriendo_fdigitacion
			FROM
			  arriendo
			WHERE
			  arriendo.proyecto_id = ".$result['proyecto_codigo']." AND 
			  DATE_FORMAT(arriendo.arriendo_fdigitacion, '%Y-%m-%d') > '$fechaActual' AND 
			  arriendo.arriendo_visabod = 0 AND 
			  arriendo.arriendo_visaprof = 0 ";
		$resultado= $base8->Execute($sql);	
	    $cuenta_registros2=$resultado->RecordCount();
	    $arriendos= $base8->GetArray($sql);
		
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		
		if($cuenta_registros > 0){
		 
		      $cuerpo='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
					   <html xmlns="http://www.w3.org/1999/xhtml">
					   <head>
						<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
						<title></title>
						</head>
						<body><center>
						<div STYLE="width:800px">';
			  $cuerpo.='<table width="100%" border="1" cellspacing="0" cellpadding="0">
	       	     	   	   <tr height="25">
							  <th width="100%" colspan="6" align="left">Sr. '.$result['personal_nombre'].' '.$result['personal_apaterno'].' Favor Aprobar o Rechazar los Siguientes Ingresos a Bodega Pertenecientes a la Obra: "'.$result['proyecto_nombre'].'"</th>
						   </tr>
						    <tr height="25">
							  <th width="10%">Folio </th>
							  <th width="30%">Tipo Movimiento </th>
							  <th width="20%">Total </th>
							  <th width="20%">Digitado Por </th>
							  <th width="10%"></th>
							  <th width="10%">Visar</th>
						   </tr>';	
						   
		      $x=0;		      
			  
			  foreach($movimientosBodega as $movimientoBodega){		
		        
					    $cuerpo.='<tr bgcolor="#C1D3EE" height="25">
									  <td class="total" align="right">'.formatoNumero($movimientoBodega['movimientobodega_foliodoc']).' </td>
									  <td class="total" align="left">'.$movimientoBodega['tipomovimiento_nombre'].'  </td>
									  <td class="total" align="right">$ '.formatoNumero($movimientoBodega['total']).'  </td>
									  <td class="total" align="left">'.$movimientoBodega['usuario_id'].' ('.$movimientoBodega['movimientobodega_digitacion'].') </td>
									  <td class="total" align="center"><a href="http://www.maestra.cl/logistica/valeBodega.php?id_get='.$movimientoBodega['movimientobodega_id'].'">PDF</a> </td>
								      <td class="total" align="center"><a href="http://www.maestra.cl/logistica/contenido/logobr/visarIngresoObraBod.php?id_get='.$movimientoBodega['movimientobodega_id'].'&opcion=0">VISAR</a> </td>
								  </tr>';			
		      $x++;
		      }
			  
			  foreach($arriendos as $arriendo){		
		        
					    $cuerpo.='<tr bgcolor="#C1D3EE" height="25">
									  <td class="total" align="right">'.formatoNumero($arriendo['arriendo_gdespacho']).' </td>
									  <td class="total" align="left">INGRESO ARRIENDO</td>
									  <td class="total" align="right"></td>
									  <td class="total" align="left">'.$arriendo['usuario_id'].' ('.$arriendo['arriendo_fdigitacion'].') </td>
									  <td class="total" align="center"><a href="http://www.maestra.cl/logistica/pdfArriendo.php?id_get='.$arriendo['arriendo_id'].'">PDF</a> </td>
								      <td class="total" align="center"><a href="http://www.maestra.cl/logistica/contenido/logobr/visarIngresoObraBod.php?id_get='.$arriendo['arriendo_id'].'&opcion=1">VISAR</a> </td>
								  </tr>';			
		      $x++;
		      }
			  
			  
			 
			  $cuerpo.=' <tr height="25">
							<th width="100%" colspan="6" align="center">Registros Encontrados '.$x.'</th>
						  </tr></table>
					    </body>
						</html>';	
	
			  //para el envío en formato HTML 
			  $headers= "MIME-Version: 1.0\r\n"; 
			  $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
			 
			  //dirección del remitente 
			  $headers.= "From: Revision de Ingresos de Bodega  <robot@".DOMINIO.">\r\n"; 
			  $asunto="Revision de Ingresos a Bodega";
			 //---------------------------------- mail($result['personal_email'],$asunto,$cuerpo,$headers);
	       	 // mail('cvalenzuela@maestra.cl',$asunto,$cuerpo,$headers);

        }

}

?>