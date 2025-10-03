<?php
include("../../lib/config.php");

$solicitudRecursoID = $_POST['solicitudRecursoID'];
/*
$sql = "select * from solicitudrecursopresupuesto where solicitudRecursoPresupuesto_id = $solicitudRecursoID";
$result = $base8->GetRow($sql);
*/
$sql = "SELECT
persever_LOGOBR.solicitudRecurso.recurso_id AS recursoID, 
persever_LOGABA.recurso.recurso_nombre AS recursoNombre, 
persever_LOGOBR.solicitudRecurso.solicitudRecurso_cantidad AS recursoCantidad, 
persever_LOGOBR.solicitudRecurso.obra_id AS obraID, 
persever_LOGOBR.solicitudRecurso.partida_id AS partidaID, 
persever_LOGPRE.partida.partida_nombre AS partidaNombre, 
persever_LOGOBR.solicitudRecurso.usuario_nombre AS usuarioNombre, 
persever_LOGOBR.solicitudRecurso.solicitudRecurso_fecha AS fechaSolicitud, 
persever_LOGOBR.solicitudRecurso.solicitudRecurso_observacion AS observacionSolicitud, 
persever_GESPRO.proyecto.proyecto_nombre as obraNombre
FROM
persever_LOGOBR.solicitudRecurso
INNER JOIN persever_LOGABA.recurso ON persever_LOGABA.recurso.recurso_id
= persever_LOGOBR.solicitudRecurso.recurso_id
INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudRecurso.partida_id
INNER JOIN persever_LOGPRE.partida ON
persever_LOGPRE.partida.partida_codigo = persever_LOGPRE.presupuestopartida.partida_id
INNER JOIN persever_GESPRO.proyecto ON
persever_GESPRO.proyecto.proyecto_codigo = persever_LOGOBR.solicitudRecurso.obra_id
WHERE
     solicitudRecurso_id = $solicitudRecursoID
";
$recursos = $base8->GetRow($sql);


	$usuario = $recursos['usuarioNombre'];
	$obra = $recursos['obraNombre'];
	$partida = $recursos['partidaNombre'];
	$recurso = $recursos['recursoNombre'];
	$cantidad = $recursos['recursoCantidad'];
	$fecha = $recursos['fechaSolicitud'];
	$observaciones = $recursos['observacionSolicitud'];


$cuerpo.='	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
			<html xmlns="http://www.w3.org/1999/xhtml">
			<head>
			<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
			<title>'.$textoTitulo.'</title>
			</head>
			<body><center>
			 <div STYLE="width:500">
			 <p>El usuario '.$usuario.' ha realizado la siguiente solicitud de recurso para la obra '.$obra.':</p>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
				<tr height="25">
					<td width="50%" align="center">Solicitud numero:</td>
					<td width="50%" align="center">'.$solicitudRecursoID.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Partida:</td>
					<td width="50%" align="center">'.$partida.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Recurso:</td>
					<td width="50%" align="center">'.$recurso.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Cantidad:</td>
					<td width="50%" align="center">'.$cantidad.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Fecha de solicitud:</td>
					<td width="50%" align="center">'.$fecha.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Observaciones:</td>
					<td width="50%" align="center">'.$observaciones.'</td>
				</tr>
			</table>';
$cuerpo.= '	<p>Ingrese en el sistema de control de obra a la seccion Visar Solicitud Recurso para aprobar esta solicitud</p>
			</body>
			</html>';
 
// echo $cuerpo;
$headers= "MIME-Version: 1.0\r\n"; 
$headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 			 
$headers.= "From: Sistema de Control de Obra  <robot@perseverancia.cl>\r\n";

$asunto = "Solicitud de recurso: ".$solicitudRecursoID." - ".$recurso;

$user = $result['usuario_nombre'];

$sql = "select * from usuario where usuario_nombre = '$user'";
$result2 = $base->GetRow($sql);

$emailDigitador = $result2['usuario_correo'];

$obra = $result['obra_id'];
$sql = "select * from proyecto where proyecto_codigo = $obra";
$result3 = $base6->GetRow($sql);

$usuarioGerente = $result3['proyecto_gerente'];

$sql = "select * from usuario where usuario_nombre = '$usuarioGerente'";
$result4 = $base->GetRow($sql);

$emailGerente = $result4['usuario_correo'];

$email = "cvalenzuela@perseverancia.cl,".$emailDigitador.",".$emailGerente;

$email2 = "ysoares@perseverancia.cl";

if(mail($email,$asunto,$cuerpo,$headers)){
	$error = 0;
	$mensaje = "Se ha enviado un correo notificando la solicitud.";
}else{
	$error = 1;
	$mensaje =  "Error al enviar correo de notificación de la solicitud";
}
	
	$respuesta= array($error,$mensaje);	

    echo $json->encode($respuesta);

?>