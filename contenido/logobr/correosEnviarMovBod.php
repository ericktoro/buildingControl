<?php
//$base->debug= true;

$sql= " SELECT movimientobodega.*, tipomovimiento.tipomovimiento_nombre
		FROM  movimientobodega
		INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
		WHERE movimientobodega_id = '$movimientobodega_id'";
$movimientobodega= $base8->GetRow($sql);

if($movimientobodega['proyecto_destinoid'] > 0){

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
	//$email.=$result['personal_email'].'; ';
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
					<td width="100%" align="center">'.$movimientobodega['tipomovimiento_nombre'].' DE: '.$obraDesde['proyecto_nombre'].', A LA OBRA: '.$obraDestino['proyecto_nombre'].', NUMERO REGISTRO SISTEMA: '.$movimientobodega_id.'</td>
             	</tr>
             </table>';

$cuerpo .=' </body>
            </html>';  
	   
//para el envío en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //dirección del remitente 
      $headers.= "From: Sistema Building Control  <robot@".DOMINIO.">\r\n"; 
   
   	 //------------------------------------------------------- mail($email,$asunto,$cuerpo,$headers) ;
	 //mail('cvalenzuela@maestra.cl',$asunto,$cuerpo,$headers) ;

   	  
}  	  
?>

