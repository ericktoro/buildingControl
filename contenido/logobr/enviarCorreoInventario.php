<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
     $idProyecto=$_COOKIE['Obra'];
	 
		 if (isset($_REQUEST['idInventario']))
     {
         $idInventario = $_REQUEST['idInventario'];
		 $estado = $_REQUEST['estado'];
		 
		 
		 
	switch ($estado) {
	
	case "1":
	$estadoCodigo='F';

	$textoEstado='FINALIZADO';
	$campoFecha='inventario_finalizadofecha';
	$campoDigitador='inventario_finalizadopor';
	$textoTitulo="Se Ha Digitado un Nuevo Inventario en Bodega";
	$sql= " SELECT 
		  inventario.proyecto_id,
		  inventario.inventario_fecha,
		  inventario.inventario_realizadopor,
		  inventario.inventario_finalizadopor,
		  inventario.inventario_finalizadofecha,
		  inventario.inventario_estado
		FROM
		  ".$prefijo."LOGOBR.inventario
		WHERE
		  (inventario.inventario_id = $idInventario) AND 
		  (inventario.inventario_estado = '$estadoCodigo')";
	
	break;
	
		case "2":
	$estadoCodigo='V';
	$textoEstado='REGULARIZADO';
	$campoFecha='inventario_aprobadofecha';
	$campoDigitador='inventario_aprobadopor';
	$textoTitulo="Se Ha Regularizado un Nuevo Inventario en Bodega";
	$sql= " SELECT 
		  inventario.proyecto_id,
		  inventario.inventario_fecha,
		  inventario.inventario_realizadopor,
		  inventario.inventario_finalizadopor,
		  inventario.inventario_finalizadofecha,
		  inventario.inventario_estado, 
		  inventario.inventario_aprobadopor,
		  inventario.inventario_aprobadofecha
		FROM
		  ".$prefijo."LOGOBR.inventario
		WHERE
		  (inventario.inventario_id = $idInventario) AND 
		  (inventario.inventario_estado = '$estadoCodigo')";
	
	break;
	


	}
	
	
	
		 
		  
		$InventarioFinalizado= $base8->GetRow($sql);
	 
		if($InventarioFinalizado['5']==$estadoCodigo){

			$sql= "SELECT proyecto_nombre, proyecto_supervisor, proyecto_profesional FROM proyecto WHERE proyecto_codigo = '".$InventarioFinalizado[0]."'";
			$obraInventario= $base6->GetRow($sql);
			
			if ($InventarioFinalizado[$campoDigitador]){
			$sql = "SELECT concat(personal_nombre,' ',personal_apaterno) FROM personal WHERE personal_usuariosistema = '".$InventarioFinalizado[$campoDigitador]."'";
			$nombreDigitador= $base3->GetOne($sql);
			}
			
			$sql = "SELECT p.personal_email  
					FROM altabaja AS a INNER JOIN personal AS p ON (a.personal_codigo = p.personal_codigo)
					WHERE a.cargos_codigo = 104 AND 
					a.personal_ingreso <= DATE_FORMAT(NOW(),'%Y-%m-%d') AND
					a.personal_egreso >= DATE_FORMAT(NOW(),'%Y-%m-%d') ORDER BY p.personal_apaterno";
			$subGerentes = $base3->GetArray($sql);	
			
			$sql = "SELECT personal_email FROM personal WHERE personal_usuariosistema = '".$obraInventario['proyecto_supervisor']."'";
			$mailSupervisor= $base3->GetOne($sql);
			
			$sql = "SELECT personal_email FROM personal WHERE personal_usuariosistema = '".$obraInventario['proyecto_profesional']."'";
			$mailProfesional= $base3->GetOne($sql);
			
			
			foreach ($subGerentes as $result){
				$email.=$result['personal_email'].'; ';
			}
			$email.=$mailSupervisor.'; ';
			$email.=$mailProfesional.'; ';

			 
			$asunto="Inventario Digitado Folio:".$idInventario;
			
			$fechaActual=date('Y-m-d');
			
			/////////////////////////////////////////////CUERPO///////////////////////////////////////////
			
			$cuerpo.='	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
						<html xmlns="http://www.w3.org/1999/xhtml">
						<head>
						<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
						<title>'.$textoTitulo.'</title>
						</head>
						<body><center>
						 <div STYLE="width:500">
						 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
							<tr height="25">
								<td width="100%" align="center">'.$textoTitulo.'</td>
							</tr>
							<tr height="25">
								<td width="100%" align="left">N�mero de Folio:'.$idInventario.' </td><td width="100%" align="rigth">Fecha:'.$InventarioFinalizado[$campoFecha].' </td>
							</tr>
							<tr height="25">
								<td width="100%" align="left">'.$textoEstado.' POR: '.$nombreDigitador.'</td>
							</tr>
							<tr height="25">
								<td width="100%" align="left"> EN LA OBRA: '.$obraInventario['proyecto_nombre'].'</td>
							</tr>
							<tr height="25">
								<td width="100%" align="left">Enviado a: '.$email.' Ver Detalle ingresando al sistema Men� "Bodega" -->"Control de Inventario"</td>
							</tr>
						 </table>';
			
			$cuerpo .=' </body>
						</html>';  
				   
			//para el envío en formato HTML 
				  $headers= "MIME-Version: 1.0\r\n"; 
				  $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
			 
				  //dirección del remitente 
				  $headers.= "From: Sistema de Logistica  <robot@maestra.cl>\r\n"; 
			   
				  //mail($email,$asunto,$cuerpo,$headers) ;
				if( mail('carlos3599@gmail.com',$asunto,$cuerpo,$headers)){
					echo '<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
					 <tr  bgcolor="'.$color8.'">
						<td  align="center">SE HA '.$textoEstado.' CORRECTAMENTE EL INVENTARIO FOLIO: '.$idInventario.'</td>
					 </tr>
					 <tr  bgcolor="'.$color8.'">
						<td  align="center">NOTIFICACIONES ENVIADAS POR CORREO</td>
					 </tr>
					
					 </table>';
					 }else{
					 echo "Error: No se pudo enviar correo";
					 }
			
				  
			}else{
			echo '<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td  align="center">NO SE HA '.$textoEstado.' CORRECTAMENTE EL INVENTARIO FOLIO: '.$idInventario.'</td>
			 </tr>
			
			 </table>';
			}  	  

	}

}






/* if($movimientobodega['proyecto_destinoid'] > 0){

$sql= "SELECT proyecto_nombre, proyecto_supervisor, proyecto_profesional FROM proyecto WHERE proyecto_codigo = '".$movimientobodega['proyecto_destinoid']."'";
$obraDestino= $base6->GetRow($sql);

$sql= "SELECT proyecto_nombre, proyecto_supervisor, proyecto_profesional FROM proyecto WHERE proyecto_codigo = '".$movimientobodega['proyecto_id']."'";
$obraDesde= $base6->GetRow($sql);

$sql = "SELECT p.personal_email  
		FROM altabaja AS a INNER JOIN personal AS p ON (a.personal_codigo = p.personal_codigo)
		WHERE a.cargos_codigo = 104 AND 
		a.personal_ingreso <= DATE_FORMAT(NOW(),'%Y-%m-%d') AND
	  	a.personal_egreso >= DATE_FORMAT(NOW(),'%Y-%m-%d') ORDER BY p.personal_apaterno";
$subGerentes = $base3->GetArray($sql);	

$sql = "SELECT personal_email FROM personal WHERE personal_usuariosistema = '".$obraDestino['proyecto_supervisor']."'";
$mailSupervisorDest= $base3->GetOne($sql);

$sql = "SELECT personal_email FROM personal WHERE personal_usuariosistema = '".$obraDestino['proyecto_profesional']."'";
$mailProfesionalDest= $base3->GetOne($sql);

$sql = "SELECT personal_email FROM personal WHERE personal_usuariosistema = '".$obraDesde['proyecto_supervisor']."'";
$mailSupervisorDesde= $base3->GetOne($sql);

$sql = "SELECT personal_email FROM personal WHERE personal_usuariosistema = '".$obraDesde['proyecto_profesional']."'";
$mailProfesionalDesde= $base3->GetOne($sql);

foreach ($subGerentes as $result){
	$email.=$result['personal_email'].'; ';
}
$email.=$mailSupervisorDest.'; ';
$email.=$mailProfesionalDest.'; ';
$email.=$mailSupervisorDesde.'; ';
$email.=$mailProfesionalDesde;


//$email='cvalenzuela@maestra.cl; carlos3599@hotmail.com';
 
$asunto="Nuevo ".$movimientobodega['tipomovimiento_nombre']." Con Fecha: ".date('d-m-Y');

$fechaActual=date('Y-m-d');

/////////////////////////////////////////////CUERPO///////////////////////////////////////////

$cuerpo.='	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
			<html xmlns="http://www.w3.org/1999/xhtml">
			<head>
			<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
			<title>Se Ha Generado Nuevo Movimiento en Bodega </title>
			</head>
			<body><center>
             <div STYLE="width:500">
             <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
				<tr height="25">
					<td width="100%" align="center">'.$movimientobodega['tipomovimiento_nombre'].' DE: '.$obraDesde['proyecto_nombre'].', A LA OBRA: '.$obraDestino['$obraDestino'].', NUMERO REGISTRO SISTEMA: '.$movimientobodega_id.'</td>
             	</tr>
             </table>';

$cuerpo .=' </body>
            </html>';  
	   
//para el envío en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //dirección del remitente 
      $headers.= "From: Sistema de Logistica  <robot@maestra.cl>\r\n"; 
   
   	  mail($email,$asunto,$cuerpo,$headers) ;
	 //mail('cvalenzuela@maestra.cl',$asunto,$cuerpo,$headers) ;

   	  
}  	   */
?>

