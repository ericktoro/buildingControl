<?

$arriendoControlId = $_POST['arriendoControlId'];
$arriendoId = $_POST['arriendoId'];
$perfilId = $_POST['perfilId'];
$nombreUsuario = $_POST['nombreUsuario'];

if($arriendoControlId && $arriendoId && $perfilId){
		if($perfilId == 40){
			$estado = 1;
		}else{
			$estado = 2;
		}

	$sql="UPDATE arriendocontrol SET arriendocontrol_estado = $estado WHERE arriendocontrol_id = $arriendoControlId AND arriendo_id = $arriendoId";
	if($base8->Execute($sql)!== FALSE){
		$sql="INSERT INTO arriendocontrolvisacion 
				(arriendocontrol_id, arriendocontrolvisacion_fecha, arriendocontrolvisacion_usuario, arriendocontrolvisacion_estado)
				values
				('$arriendoControlId', NOW(), '$nombreUsuario', '$estado')";
		if($base8->Execute($sql)){
			$mensaje = "La aprobación fue realizada exitosamente.";
			$error= 0;	
		}else{
			$mensaje = "Ha ocurrido un error interno en el servidor. Error: ".$base8->ErrorMsg();
			$error= 1;	
		}		
	}else{
		$mensaje = "Ha ocurrido un error interno en el servidor. Error: ".$base8->ErrorMsg();
		$error= 1;
	}
}else{
	$mensaje = "Ha ocurrido un error interno en el servidor. Error: No se recibieron los datos de manera satisfactoria para proceder con la visación. ";
	$error= 1;
}

print $error."*".$mensaje."*";

?>