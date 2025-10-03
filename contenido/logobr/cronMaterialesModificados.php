<?php 
include("../../lib/config.php");

$fecha = date('Y-m-d');
$fecha2 = date('d-m-Y');

$asunto="Similudes de Material(es) Ingresado(s) el dia: ".$fecha2; 

$cuerpo='	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
			<html xmlns="http://www.w3.org/1999/xhtml">
			<head>
			<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
			<title>Similitudes de Materiales</title>
			</head>
			<body>';

   $sql="SELECT 
		  `recurso`.recurso_id,
		  `recurso`.recurso_nombre,
		  `recursoumedida`.recursoumedida_factor,
		  `umedida`.umedida_nombre,
		   recursoumedida.recursoumedida_tipo,
		  `recurso`.recurso_fechadigitacion
		FROM
		  `recurso`
		  INNER JOIN `recursoumedida` ON (`recurso`.recurso_id = `recursoumedida`.recurso_id)
		  INNER JOIN `umedida` ON (`recursoumedida`.umedida_id = `umedida`.umedida_id)
		WHERE
  		  `recurso`.recurso_fechadigitacion = '$fecha'
		ORDER BY
		  `recurso`.recurso_nombre";
	$results = $base2->GetArray($sql);
	
	foreach($results as $result){
	    
		$longitud = strlen($result['recurso_nombre']);
		
		if ($longitud > 0 && $longitud <= 5) {
		    $cortar = $longitud - 1;
			$buscar = substr($result['recurso_nombre'],0,$cortar);
		} elseif ($longitud > 5 && $longitud <= 10) {
			$cortar = $longitud - 2;
			$buscar = substr($result['recurso_nombre'],0,$cortar);
		} elseif ($longitud > 10 && $longitud <= 20) {
			$cortar = $longitud - 7;
			$buscar = substr($result['recurso_nombre'],0,$cortar);
		} elseif ($longitud > 20 && $longitud <= 40) {
			$cortar = $longitud - 13;
			$buscar = substr($result['recurso_nombre'],0,$cortar);
		} elseif ($longitud > 40) {
			$cortar = $longitud - 20;
			$buscar = substr($result['recurso_nombre'],0,$cortar);
		}

	
	    $sql =" SELECT 
				  recurso.recurso_id,
				  recurso.recurso_nombre,
				  recursoumedida.recursoumedida_factor,
				  umedida.umedida_nombre,
				  recursoumedida.recursoumedida_tipo,
				  date_format(recurso.recurso_fechadigitacion,'%d-%m-%Y') AS recurso_fechadigitacion
				FROM
				  recurso
				  INNER JOIN recursoumedida ON (recurso.recurso_id = recursoumedida.recurso_id)
				  INNER JOIN umedida ON (recursoumedida.umedida_id = umedida.umedida_id)
				WHERE
				   recurso.recurso_nombre LIKE '%$buscar%' AND
				   recurso.recurso_id != ".$result['recurso_id']."
				ORDER BY
				  recurso.recurso_nombre";
		$resultado= $base2->Execute($sql);
	    $cuenta_registros=$resultado->RecordCount();
	    $resultados = $base2->GetArray($sql);
		
		if($cuenta_registros > 0){
		
$cuerpo.='	<h3>Material Ingresado: '.$result['recurso_nombre'].' ('.$result['recurso_id'].')</h3>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
				 <tr height="25" bgcolor="'.$color4.'">
				   <th width="10%" align="center">CODIGO</th>
				   <th width="45%" align="center">MATERIAL</th>
				   <th width="5%" align="center">FACTOR</th>
				   <th width="15%" align="center">U.M.</th>
				   <th width="10%" align="center">TIPO</th>
				   <th width="15%" align="center">FECHA INGRESO</th>
				 </tr>';		
		
		$x=0;
		foreach($resultados as $resultx){
		

$cuerpo.='	    <tr height="25">
				   <td width="10%" align="center">'.$resultx['recurso_id'].'</td>
				   <td width="45%" align="left">'.$resultx['recurso_nombre'].'</td>
				   <td width="5%" align="center">'.$resultx['recursoumedida_factor'].'</td>
				   <td width="15%" align="center">'.$resultx['umedida_nombre'].'</td>
				   <td width="10%" align="center">'.$resultx['recursoumedida_tipo'].'</td>
				   <td width="15%" align="center">'.$resultx['recurso_fechadigitacion'].'</td>
				 </tr>';
		   
		   	$x++;	
		}
		
$cuerpo.='	    <tr height="25" bgcolor="'.$color7.'">
				   <td width="100%" align="center" colspan="6">Similitudes Encontradas: '.$x.'</td>
				 </tr>
		       </table>';
		
		}
		
   }

///////////////////////////////////////////////////////////////////////////////////////////////////////


$cuerpo.='</body>
          </html>';
	 
	  //para el envío en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //dirección del remitente 
      $headers.= "From: Sistema Building Control  <robot@".DOMINIO.">\r\n"; 
      $email='cvalenzuela@'.DOMINIO;
   	  //mail($email,$asunto,$cuerpo,$headers) ;



?>