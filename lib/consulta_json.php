<?php 
include ('config.php');

// funciones JSON
function json_encode_string($in_str)
{
//$charset = "UTF-8";
$charset = "ISO-8859-1";
mb_internal_encoding($charset);
$convmap = array(0x80, 0xFFFF, 0, 0xFFFF);
$str = "";
for($i=mb_strlen($in_str)-1; $i>=0; $i--){
$mb_char = mb_substr($in_str, $i, 1);
if(mb_ereg("&#(\\d+);", mb_encode_numericentity($mb_char, $convmap, $charset), $match))
$str = sprintf("\\u%04x", $match[1]) . $str;
else
$str = $mb_char . $str;
}
return $str; 
}

function php_json_encode($arr){
$json_str = "";
if(is_array($arr)){
$pure_array = true;
$array_length = count($arr);
for($i=0;$i<$array_length;$i++){
if(! isset($arr[$i])){
$pure_array = false;
break;
}
}
if($pure_array){
$json_str ="[";
$temp = array();
for($i=0;$i<$array_length;$i++)
$temp[] = sprintf("%s", php_json_encode($arr[$i]));
$json_str .= implode(",",$temp);
$json_str .="]";
}else{
$json_str ="{";
$temp = array();
foreach($arr as $key => $value)
$temp[] = sprintf("\"%s\":%s", $key, php_json_encode($value));
$json_str .= implode(",",$temp);
$json_str .="}";
}
}else{
if(is_string($arr)){
$json_str = "\"". json_encode_string($arr) . "\"";
}elseif(is_numeric($arr)){
$json_str = $arr;
}else{
$json_str = "\"". json_encode_string($arr) . "\"";
}
}
return $json_str;
}

//recupera variables


$datos= array();
$id_funcion=$_POST["id_funcion"];
$datos=unserialize(urldecode(stripslashes($_GET["datos"])));
$idOperacion=$_POST["idOperacion"];
$idMenu=$_POST["idMenu"];
$idCodigoPerfil=$_POST["idCodigoPerfil"];
$partidaNombre=$_POST["partidaNombre"];
$capituloCodigo=$_POST["capituloCodigo"];
$unidadMedida=$_POST["unidadMedida"];
$partidaDescripcion=$_POST["partidaDescripcion"];
$idRecurso=$_POST["idRecurso"];
$idPartida=$_POST["idPartida"];
$rendimiento=$_POST["rendimiento"];
$partidaCodigo=$_POST["partidaCodigo"];
$presupuestoNombre=$_POST["presupuestoNombre"];
$presupuestoDescripcion=$_POST["presupuestoDescripcion"];
$idPresupuesto=$_POST["idPresupuesto"];
$presupuestoEstado=$_POST["presupuestoEstado"];
$recursoNombre=$_POST["recursoNombre"];
$recursoReferido=$_POST["recursoReferido"];
$idFamilia=$_POST["idFamilia"];
$recursos_dias_solic=$_POST["recursos_dias_solic"];
$recursos_dias_negag=$_POST["recursos_dias_negag"];
$unidad_medida=$_POST["unidad_medida"];
$idRecursoPadre=$_POST["idRecursoPadre"];
$recursoReferidos=$_POST["recursoReferidos"];
$idReferencia=$_POST["idReferencia"];
$unidadMedidaSecundaria=$_POST["unidadMedidaSecundaria"];
$factorSec=$_POST["factorSec"];
$recursoumedidId=$_POST["recursoumedidId"];
$valor=$_POST["valor"];
$valor2=$_POST["valor2"];
$mensaje=$_POST["mensaje"];
$fecha=$_POST["fecha"];
$hora=$_POST["hora"];
$idUsuario=$_POST["idUsuario"];
$consulta=$_POST['consulta'];
$destino=$_POST['destino'];
$proyectoCodigo=$_POST['proyectoCodigo'];
$presupuestobaseId=$_POST['presupuestobaseId'];
$presupuestoVersion=$_POST['presupuestoVersion'];
$presupuestoUf=$_POST['presupuestoUf'];
$presupuestoFecha=$_POST['presupuestoFecha'];
$valorFactor=$_POST['valorFactor'];
$valorPrecio=$_POST['valorPrecio'];
$cantidad=$_POST['cantidad'];
$idCapitulo=$_POST['idCapitulo'];
$presupuestoId=$_POST['presupuestoId'];
$opcion=$_POST['opcion'];
$idPresupuestoRecursos=$_POST['idPresupuestoRecursos'];
$idRecursoPadre=$_POST['idRecursoPadre'];
$idRecursoPadreUnica=$_POST['idRecursoPadreUnica'];
$raiz=$_POST['raiz'];
$nombrePresupuesto=$_POST['nombrePresupuesto'];
$pagina=$_POST['pagina'];
$tipo=$_POST['tipo'];
$idPresupuestoUn=$_POST['idPresupuestoUn'];
$idPartidaPresu=$_POST['idPartidaPresu'];
$nivel=$_POST['nivel'];
$idRecursoR=$_POST['idRecursoR'];
$idPartidaRaiz=$_POST['idPartidaRaiz'];
$idProyecto=$_POST['idProyecto'];
$opcion=$_POST['opcion'];
$idRecursoPresu=$_POST['idRecursoPresu'];
$idRegistro=$_POST['idRegistro'];
$idFechaTemp=$_POST['idFechaTemp'];
$observacion=$_POST['observacion'];
$idSolicitud=$_POST['idSolicitud'];
$estado=$_POST['estado'];
$cambioEstado=$_POST['cambioEstado'];
$idOpcion=$_POST['idOpcion'];
$numero=$_POST['numero'];
$usuarioAsignar=$_POST['usuarioAsignar'];
$idProceso=$_POST['idProceso'];
$idMedida=$_POST['idMedida'];
$idSolicitudMaterial=$_POST['idSolicitudMaterial'];
$idDetalleCompra=$_POST['idDetalleCompra'];
$marca=$_POST['marca'];
$descuentoMonto=$_POST['descuentoMonto'];
$precioUnitario=$_POST['precioUnitario'];
$cotizados=$_POST['cotizados'];
$total=$_POST['total'];
$idProveedor=$_POST['idProveedor'];
$idCotizacion=$_POST['idCotizacion'];
$idFormaPago=$_POST['idFormaPago'];
$observaciones=$_POST['observaciones'];
$validezDias=$_POST['validezDias'];
$idMoneda=$_POST['idMoneda'];
$desc1Num=$_POST['desc1Num'];
$desc2Num=$_POST['desc2Num'];
$desc3Num=$_POST['desc3Num'];
$neto=$_POST['neto'];
$iva=$_POST['iva'];
$ultimaCotizacion=$_POST['ultimaCotizacion'];
$detallecotizacion_id=$_POST['detallecotizacion_id'];
$idDetalleSolicitud=$_POST['idDetalleSolicitud'];
$idRetiro=$_POST['idRetiro'];
$idDetalleCotizacion=$_POST['idDetalleCotizacion'];
$fila=$_POST['fila'];
$idTipoMovimiento=$_POST['idTipoMovimiento'];
$idFolio=$_POST['idFolio'];
$idDocumento=$_POST['idDocumento'];
$ordenCompra=$_POST['ordenCompra'];
$obra=$_POST['obra'];
$idUMedida=$_POST['idUMedida'];
$idObraDestino=$_POST['idObraDestino'];
$avance=$_POST['avance'];
$horario=$_POST['horario'];
$personal_nif=$_POST['personal_nif'];
$idManoObra=$_POST['idManoObra'];
$documento=$_POST['documento'];
$orden_compra=$_POST['orden_compra'];

$nombreArriendo=$_POST['nombreArriendo'];
$gdespacho=$_POST['gdespacho'];
$ocompra=$_POST['ocompra'];
$start_date=$_POST['start_date'];
$end_date=$_POST['end_date'];
$arriendoperiodo_id=$_POST['arriendoperiodo_id'];
$detalleordencompra_id=$_POST['detalleordencompra_id'];
$diaValor=$_POST['diaValor'];
$arriendo=$_POST['arriendo'];
$nombreArriendo=$_POST['nombreArriendo'];
$facturacion=$_POST['facturacion'];
$manoobra=$_POST['manoobra'];
$material=$_POST['material'];
$idSubContrato=$_POST['idSubContrato'];
$idSubContratoPartida=$_POST['idSubContratoPartida'];
$idMovimientoBodega=$_POST['idMovimientoBodega'];
$cantidadDefecto=$_POST['cantidadDefecto'];
$cantidadInicial=$_POST['cantidadInicial'];
$idDetalleOrdenCompra=$_POST['idDetalleOrdenCompra'];
$comentario=$_POST['comentario'];
$idArriendo=$_POST['idArriendo'];
$idUsuario=$_POST['idUsuario'];
$numeroGuia=$_POST['numeroGuia'];
$idArriendoSolicitud=$_POST['idArriendoSolicitud'];
$subcontrato_nombre=$_POST['subcontrato_nombre'];
$punitario=$_POST['punitario'];
$idSubContratoDetalle=$_POST['idSubContratoDetalle'];
$nombreSubContrato=$_POST['nombreSubContrato'];
$visacion=$_POST['visacion'];
$pagina=$_POST['pagina'];
$porcentaje=$_POST['porcentaje'];
$idSubContratoDetalle=$_POST['idSubContratoDetalle'];
$idEstadoPago=$_POST['idEstadoPago'];
$estadoPagoF_id=$_POST['estadoPagoF_id'];
$tiposDocumentos=$_POST['tiposDocumentos'];
$documentosAnexos=$_POST['documentosAnexos'];
$retencion=$_POST['retencion'];
$idAnexoDetalle=$_POST['idAnexoDetalle'];
$subcontrato_id=$_POST['subcontrato_id'];
$procesocompra_id=$_POST['procesocompra_id'];
$proveedor_id=$_POST['proveedor_id'];
$nfactura=$_POST['nfactura'];
$codigoPartida=$_POST['codigoPartida'];

$arrayPartida=$_POST['arrayPartida'];
$arrayTurno=$_POST['arrayTurno'];
$arrayPersonal=$_POST['arrayPersonal'];
$arraySueldo=$_POST['arraySueldo'];
$arr=$_POST['arr'];
$numeroReg=$_POST['numeroReg'];

$uf=$_POST['uf'];
$dolar=$_POST['dolar'];
$dias=$_POST['dias'];

$rut=$_POST['rut'];
$digito=$_POST['digito'];
$recurso_codigo=$_POST['recurso_codigo'];
$nombreUsuario=$_POST['nombreUsuario'];
$idTemp=$_POST['idTemp'];
$folio=$_POST['folio'];

$fechaHasta=$_POST['fecha_hasta'];
$nuevaFecha=$_POST['fecha_desde'];

///////////////para eliminar estado de pago
$estadopago_transaccion = $_POST['estado_transaccion'];
$usuario_codigo = $_POST['usuario_codigo'];
$idSubContratoAnexo = $_POST['idSubcontrato'];


$idSubcontrato = $_POST['idSubcontrato'];
$estadoSiguiente = $_POST['estadoSiguiente'];
$tipoVisacion = $_POST['tipoVisacion'];
$usuario = $_POST['idUsuario'];

$idMoviminetoBodega = $_POST['idMoviminetoBodega'];
$idObra = $_POST['idObra'];
$texto = $_POST['comentario'];
$precioFlete = $_POST['precioFlete'];

$detalleSolicitudId=$_POST['detalleSolicitudId'];
$recursoId=$_POST['recursoId'];

$solicitudmaterial_id = $_POST['solicitudmaterial_id'];
$detallesolicitudmaterial_id = $_POST['detallesolicitudmaterial_id'];
$recurso_nombre = $_POST['recurso_nombre'];
$detallesolicitudmaterial_cantidad = $_POST['detallesolicitudmaterial_cantidad'];
$comentario = $_POST['comentario'];
$usuario = $_POST['usuario'];
$cantidad = $_POST['cantidad'];

$monto = $_POST['monto'];
$subcontrato_id = $_POST['subcontrato_id'];
$factura = $_POST['factura'];

$idRecurso = $_POST['idRecurso'];
//$idArriendo = $_POST['arriendo_id'];
$gdespacho = $_POST['gdespacho'];
$arriendo_nombre = $_POST['arriendo_nombre'];
$subcontrato_descripcion = $_POST['subcontrato_descripcion'];
$nif = $_POST['nif'];
$idPresupuesto = $_POST['idPresupuesto'];
$perfilCodigo = $_POST['perfilCodigo'];
$codigoCargo = $_POST['codigoCargo'];
$pagina = $_POST['pagina'];
$opcion = $_POST['opcion'];
$cargoNombre = $_POST['cargoNombre'];
$cargoSueldo = $_POST['cargoSueldo'];
$codigoPersonal = $_POST['codigoPersonal'];

$rut = $_POST['rut'];
$rutdv = $_POST['rutdv'];
$nombres = $_POST['nombres'];
$apaterno = $_POST['apaterno'];
$amaterno = $_POST['amaterno'];
$fnacimiento = $_POST['fnacimiento'];
$direccion = $_POST['direccion'];
$comuna= $_POST['comuna'];
$nacionalidad = $_POST['nacionalidad'];

$idProyecto = $_POST['idProyecto'];
$ingresoCodigo = $_POST['ingresoCodigo'];
$numcontrato = $_POST['numcontrato'];
$fingreso = $_POST['fingreso'];
$fsalida = $_POST['fsalida'];
$cargo = $_POST['cargo'];
$codigo = $_POST['codigo'];

$recursoCodBarra=$_POST['recursoCodBarra'];
$recursoCodBarra2=$_POST['recursoCodBarra2'];
$recurso_codbarras=$_POST['recurso_codbarras'];
$recurso_codbarras2=$_POST['recurso_codbarras2'];


$rut=$_POST['rut'];
$dato=$_POST['dato'];
$opcion=$_POST['opcion'];
$turno=$_POST['turno'];

$observacion=$_POST['observacion'];


//////////////////////////////////////////////////
//consulta sql
//print_r($_POST);

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////FUNCIONES SISTEMA /////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiaPerfil($json,$base2,$idCodigoPerfil,$idMenu,$idOperacion){
	$respuesta= array();
	
	//$base->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	if ($idOperacion == 0){	
    $sql = "SELECT menu1_codigo FROM menu2 WHERE menu2_codigo = '$idMenu'";
	$menu1=$base2->GetOne($sql);
	$sql = "INSERT INTO acceso (menu1_codigo, menu2_codigo, permiso_codigo, perfil_codigo) VALUES ('$menu1', '$idMenu', '1', '$idCodigoPerfil')";
	$base2->Execute($sql);
	}
	if ($idOperacion != 0 ){	
	$sql = "DELETE FROM acceso WHERE menu2_codigo = '$idMenu' AND perfil_codigo = '$idCodigoPerfil' ";
	$base2->Execute($sql);
	}
	//$respuesta["perfil"]=$perfiles;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiaPerfil"){
   	cambiaPerfil($json,$base2,$idCodigoPerfil,$idMenu,$idOperacion);
}

function cargar_menus2($json,$base2,$idMenu){
	$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT menu2_codigo, menu2_descripcion FROM menu2 WHERE menu1_codigo='$idMenu' ORDER BY menu2_descripcion ASC";
	$menus2=$base2->GetArray($sql);
	$respuesta["menu"]=$menus2;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cargar_menus2"){
   	cargar_menus2($json,$base2,$idMenu);
}

function crearTempChat($json,$base5,$idUsuario,$fecha,$hora){
	$respuesta= array();
	//$base5->debug=true;
    $base5->SetFetchMode(ADODB_FETCH_NUM);
	$sql="SELECT COUNT(temp_usuario_id) FROM temp WHERE temp_usuario_id = '$idUsuario'";
	$existe=$base5->GetOne($sql);
	if ($existe == 0) {
	$sql="INSERT INTO temp (temp_usuario_id, temp_fecha, temp_hora) VALUES ('$idUsuario', '$fecha', '$hora')";
	$base5->Execute($sql);
	}
	else {	
	$sql="UPDATE temp SET temp_fecha = '$fecha', temp_hora = '$hora' WHERE temp_usuario_id = '$idUsuario' ";
	$base5->Execute($sql);
	}
	$respuesta["menu"]=$menus2;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="crearTempChat"){
   	crearTempChat($json,$base5,$idUsuario,$fecha,$hora);
}

function enviarMsg($json,$base5,$mensaje,$fecha,$hora,$idUsuario,$destino){
	$respuesta= array();
	//$base5->debug=true;
    $base5->SetFetchMode(ADODB_FETCH_NUM);
	$sql="INSERT INTO msg (usuario_id, chat_msg, chat_fecha, chat_hora, chat_destino, chat_estado) VALUES ('$idUsuario', '$mensaje', '$fecha', '$hora', '$destino', 1)";
	$base5->Execute($sql);
	$respuesta["menu"]=$menus2;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="enviarMsg"){
   	enviarMsg($json,$base5,$mensaje,$fecha,$hora,$idUsuario,$destino);
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////FUNCIONES ".PREFIJO."LOGABA //////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function IngresoRecurso($json,$base2,$recursoNombre,$recursoReferido,$idFamilia,$recursos_dias_solic,$recursos_dias_negag,$unidad_medida,$recursoReferidos,$recursoCodBarra,$recursoCodBarra2){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT MAX(recurso_id) AS recurso FROM recurso";
	$IDRecurso=$base2->GetOne($sql)+1;	
	$fecha=date('Y-m-d');
	if ($recursoReferido == 0 && $idFamilia != "" && $recursoReferidos == ""){
	$sql="INSERT INTO recurso (recurso_id, recurso_idpadre, recurso_nombre, familia_id, recurso_dias_sol, recurso_dias_neg, recurso_fechadigitacion) VALUES ('$IDRecurso', '$IDRecurso', '$recursoNombre', '$idFamilia', '$recursos_dias_solic', '$recursos_dias_negag', '$fecha')";
	$base2->Execute($sql);	
	$sql="SELECT MAX(recurso_id) AS recursos FROM recurso ";
	$idRecurso=$base2->GetOne($sql);
	$sql="UPDATE recurso SET recurso_idpadre = '$idRecurso' WHERE recurso_id = '$idRecurso' ";
	$base2->Execute($sql);	
	$sql="INSERT INTO recursoumedida (recursoumedida_tipo, recurso_id, umedida_id, recursoumedida_factor, recursoumedida_fechadigitacion) VALUES ('P', '$IDRecurso', '$unidad_medida', '1', '$fecha')";
	$base2->Execute($sql);	
	$respuesta= array($IDRecurso,$recursoReferido);	
	}	
	//if ($recursoReferido == 1 || $recursoReferidos != ""){
		if ($recursoReferidos != "" && $recursoReferido == 0 && $idFamilia == ""){
		$sql="SELECT recurso_id, familia_id, recurso_dias_sol, recurso_dias_neg FROM recurso WHERE recurso_idpadre = '$recursoReferidos'";
		$recursosTodo=$base2->GetRow($sql);
		$sql="SELECT recursoumedida_tipo, umedida_id, recursoumedida_factor FROM recursoumedida WHERE recurso_id = ".$recursosTodo[0];
		$recursosUnidadesMedidasTodo=$base2->GetRow($sql);		
		$sql="INSERT INTO recurso (recurso_id, recurso_idpadre, recurso_nombre, familia_id, recurso_dias_sol, recurso_dias_neg, recurso_fechadigitacion) VALUES ('$IDRecurso', '$recursoReferidos', '$recursoNombre', '".$recursosTodo[1]."', '".$recursosTodo[2]."', '".$recursosTodo[3]."', '$fecha')";
		$base2->Execute($sql);	
		$sql="SELECT MAX(recurso_id) AS recursos FROM recurso ";
		$idRecurso=$base2->GetOne($sql);
		$sql="INSERT INTO recursoumedida (recursoumedida_tipo, recurso_id, umedida_id, recursoumedida_factor, recursoumedida_fechadigitacion)	VALUES ('".$recursosUnidadesMedidasTodo[0]."', '".$IDRecurso."', '".$recursosUnidadesMedidasTodo[1]."', '".$recursosUnidadesMedidasTodo[2]."', '$fecha')";
		$base2->Execute($sql);	
		$respuesta= array($IDRecurso,$recursoReferido);	
			}
			if ($recursoReferidos == "" && $recursoReferido == 1 ){
			$sql="INSERT INTO recursoreferido (recursoreferido_nombre) VALUES ('$recursoNombre')";
			$base2->Execute($sql);	
			$sql="SELECT MAX(recursoreferido_id) AS recursos FROM recursoreferido ";
			$idRecurso=$base2->GetOne($sql);
			$respuesta= array($idRecurso,$recursoReferido);
			}
				if ($recursoReferido == 0 && $idFamilia != "" && $recursoReferidos != ""){
				$sql="INSERT INTO recurso (recurso_id, recurso_idpadre, recurso_nombre, familia_id, recurso_dias_sol, recurso_dias_neg, recurso_fechadigitacion, recurso_codigobarra, recurso_codigobarra2) VALUES ('$IDRecurso', '$recursoReferidos', '$recursoNombre', '$idFamilia', '$recursos_dias_solic', '$recursos_dias_negag', '$fecha', '$recursoCodBarra', '$recursoCodBarra2')";
				$base2->Execute($sql);	
				$sql="SELECT MAX(recurso_id) AS recursos FROM recurso ";
				$idRecurso=$base2->GetOne($sql);
				$sql="INSERT INTO recursoumedida (recursoumedida_tipo, recurso_id, umedida_id, recursoumedida_factor, recursoumedida_fechadigitacion) VALUES ('P', '$IDRecurso', '$unidad_medida', '1', '$fecha' )";
				$base2->Execute($sql);	
				$respuesta= array($IDRecurso,$recursoReferido);	
				}	
//	}	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="IngresoRecurso"){
   	IngresoRecurso($json,$base2,$recursoNombre,$recursoReferido,$idFamilia,$recursos_dias_solic,$recursos_dias_negag,$unidad_medida,$recursoReferidos,$recursoCodBarra,$recursoCodBarra2);
}

function agregarRecursoReferido($json,$base2,$idRecurso,$idRecursoPadre){	
	//$base4->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE recurso SET recurso_idpadre = '$idRecursoPadre' WHERE recurso_id = '$idRecurso'";
	$base2->Execute($sql);
	$respuesta= array($idRecursoPadre);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarRecursoReferido"){
   	agregarRecursoReferido($json,$base2,$idRecurso,$idRecursoPadre);
}

function borrarRecursoReferido($json,$base2,$idRecurso,$idRecursoPadre){	
	//$base4->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE recurso SET recurso_idpadre = '$idRecurso' WHERE recurso_id = '$idRecurso'";
	$base2->Execute($sql);
	$respuesta= array($idRecursoPadre);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarRecursoReferido"){
   	borrarRecursoReferido($json,$base2,$idRecurso,$idRecursoPadre);
}

function cambiarEstadoReferidos($json,$base2,$idReferencia){	
    $respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT COUNT(recurso_id) FROM recurso WHERE recurso_idpadre = '$idReferencia'";
	$recursos=$base2->GetOne($sql);
	$respuesta["recurso"]= $recursos;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarEstadoReferidos"){
   	cambiarEstadoReferidos($json,$base2,$idReferencia);
}

function IngresoUnidadMedidaSec($json,$base2,$idRecurso,$unidadMedidaSecundaria,$factorSec){
	
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fecha=date('Y-m-d');
	$sql = "INSERT INTO recursoumedida (recursoumedida_tipo, recurso_id, umedida_id, recursoumedida_factor, recursoumedida_fechadigitacion) VALUES ('S', '$idRecurso', '$unidadMedidaSecundaria', '$factorSec', '$fecha')";
	$base2->Execute($sql);
	$respuesta= array($idRecurso,$unidadMedidaSecundaria);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="IngresoUnidadMedidaSec"){
   	IngresoUnidadMedidaSec($json,$base2,$idRecurso,$unidadMedidaSecundaria,$factorSec);
}

function borrarUnidadMedidaSec($json,$base2,$idRecurso){
	$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT COUNT(recurso_id) AS idRecurso FROM recurso WHERE recurso_id = '$idRecurso'";
	$cantidad=$base2->GetOne($sql);
	if ($cantidad == 0) {
	$sql = "DELETE FROM recursoumedida WHERE recurso_id = '$idRecurso'";
	$base2->Execute($sql); }	
	//$respuesta= array($idRecurso,$unidadMedidaSecundaria);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarUnidadMedidaSec"){
   	borrarUnidadMedidaSec($json,$base2,$idRecurso);
}

function borrarUnidadMedidaSecundaria($json,$base2,$recursoumedidId,$idRecurso){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM recursoumedida WHERE recursoumedida_id = '$recursoumedidId'";
	$base2->Execute($sql);	
	$respuesta= array($idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarUnidadMedidaSecundaria"){
   	borrarUnidadMedidaSecundaria($json,$base2,$recursoumedidId,$idRecurso);
}

function enviarNumeroFactor($json,$base2,$recursoumedidId,$idRecurso,$valor){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fecha=date('Y-m-d');
	$sql = "UPDATE recursoumedida SET recursoumedida_factor = '$valor', recursoumedida_fechadigitacion = '$fecha' WHERE recursoumedida_id = '$recursoumedidId'";
	$base2->Execute($sql);	
	$respuesta= array($idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="enviarNumeroFactor"){
   	enviarNumeroFactor($json,$base2,$recursoumedidId,$idRecurso,$valor);
}

function modificarRecurso($json,$base2,$recursoNombre,$idFamilia,$recursos_dias_solic,$recursos_dias_negag,$unidad_medida,$idRecurso,$recurso_codbarras,$recurso_codbarras2){
//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fecha=date('Y-m-d');
	$sql = "UPDATE recurso SET recurso_nombre = '$recursoNombre', familia_id = '$idFamilia', recurso_dias_sol = '$recursos_dias_solic', recurso_dias_neg = '$recursos_dias_negag', recurso_fechadigitacion = '$fecha', recurso_codigobarra = '$recurso_codbarras', recurso_codigobarra2 = '$recurso_codbarras2' WHERE recurso_id = '$idRecurso'";
	$base2->Execute($sql);	
	$sql = "UPDATE recursoumedida SET umedida_id = '$unidad_medida', recursoumedida_fechadigitacion = '$fecha' WHERE recurso_id = '$idRecurso' AND recursoumedida_tipo = 'P'";
	$base2->Execute($sql);
	$respuesta= array($idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificarRecurso"){
   	modificarRecurso($json,$base2,$recursoNombre,$idFamilia,$recursos_dias_solic,$recursos_dias_negag,$unidad_medida,$idRecurso,$recurso_codbarras,$recurso_codbarras2);
}

function eliminarRecurso($json,$base2,$idRecurso){
//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM recurso WHERE recurso_id = '$idRecurso'";
	$base2->Execute($sql);	
	$sql = "DELETE FROM recursoumedida WHERE recurso_id = '$idRecurso'";
	$base2->Execute($sql);
	$respuesta= array($idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarRecurso"){
   	eliminarRecurso($json,$base2,$idRecurso);
}

function modificarRecursoRequerido($json,$base2,$idRecurso,$recursoNombre){
//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE recursoreferido SET recursoreferido_nombre = '$recursoNombre' WHERE recursoreferido_id = '$idRecurso'";
	$base2->Execute($sql);	
	$respuesta= array($idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificarRecursoRequerido"){
   	modificarRecursoRequerido($json,$base2,$idRecurso,$recursoNombre);
}

function eliminarRecursoRequerido($json,$base2,$idRecurso){
//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM recursoreferido WHERE recursoreferido_id = '$idRecurso'";
	$base2->Execute($sql);	
	$sql = "UPDATE recurso SET recurso_idpadre = recurso_id WHERE recurso_idpadre = '$idRecurso'";
	$base2->Execute($sql);
	$respuesta= array($idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarRecursoRequerido"){
   	eliminarRecursoRequerido($json,$base2,$idRecurso);
}

function asignarSolicitud($json,$base2,$idSolicitud,$idOpcion,$cantidad,$idUsuario,$numero){
//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    
    if($idOpcion==0){
    	$sql="INSERT INTO detalleprocesocompratemp (detalleprocesocompra_cantidad, detallesolicitudmaterial_id, usuario_id) VALUES ('$cantidad', '$idSolicitud', '$idUsuario')";
    }
    else{
    	$sql="DELETE FROM detalleprocesocompratemp WHERE detallesolicitudmaterial_id = '$idSolicitud'";
    }
    $base2->Execute($sql);
	$respuesta= array($idOpcion,$numero);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="asignarSolicitud"){
   	asignarSolicitud($json,$base2,$idSolicitud,$idOpcion,$cantidad,$idUsuario,$numero);
}

function vaciarTemporalProcesoCompra($json,$base2,$idUsuario){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

    $sql="DELETE FROM detalleprocesocompratemp WHERE usuario_id = '$idUsuario'";
    //$sql="TRUNCATE detalleprocesocompratemp";
    $base2->Execute($sql);
	//print $sql;
    $respuesta= array($idUsuario);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="vaciarTemporalProcesoCompra"){
   	vaciarTemporalProcesoCompra($json,$base2,$idUsuario);
}

function generarProcesoCompra($json,$base2,$idUsuario,$usuarioAsignar){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fechaIngreso=date('Y-m-d H:i:s');
	$idProyecto=$_COOKIE['Obra'];
    $sql="INSERT INTO procesocompra(procesocompra_fecha, usuario_id, proyecto_codigo) VALUES ('$fechaIngreso', '$usuarioAsignar', '$idProyecto')";
    $base2->Execute($sql);    
    
    $sql = "SELECT MAX(procesocompra_id) FROM procesocompra";
	$idProcesoCompra=$base2->GetOne($sql);
	
	$sql="SELECT detalleprocesocompra_cantidad, detallesolicitudmaterial_id FROM detalleprocesocompratemp WHERE usuario_id = '$idUsuario'";	
	$resultado=$base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);
	
			if($cuenta_registros > 0){
    				for($x=0;$x<$cuenta_registros;$x++){
						$sql="INSERT INTO detalleprocesocompra(detalleprocesocompra_cantidad, detallesolicitudmaterial_id, procesocompra_id) 
							  VALUES('".$results[$x][0]."', '".$results[$x][1]."', '$idProcesoCompra')";
						$base2->Execute($sql);
    				}
			}		
			$sql="DELETE FROM detalleprocesocompratemp WHERE usuario_id = '$idUsuario'";
	    	$base2->Execute($sql);
	    	
	    	$sql="INSERT INTO procesocompravisacion(procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) VALUES
	    	  									   ('$idProcesoCompra', '7', '$idUsuario', '$fechaIngreso', '')";
			$base2->Execute($sql);
			
			$sql="INSERT INTO procesocomprabotones(procesocompra_id, usuario_id, boton1, boton2, boton3, boton4, boton5, boton6) 
				  VALUES ('$idProcesoCompra', '$usuarioAsignar', 0, 0, 1, 1, 1, 0)";
			$base2->Execute($sql);
	//print $sql;
    $respuesta= array($idUsuario);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarProcesoCompra"){
   	generarProcesoCompra($json,$base2,$idUsuario,$usuarioAsignar);
}

function agregarUnidadMedida($json,$base2,$idRecurso,$idProceso,$idMedida,$factorSec,$idSolicitudMaterial,$idUsuario,$opcion){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

    $sql="INSERT INTO recursoumedida (recursoumedida_tipo, recurso_id, umedida_id, recursoumedida_factor) 
    	  VALUES ('S', '$idRecurso', '$idMedida', '$factorSec')";
    $base2->Execute($sql);
    
	//print $sql;
    $respuesta= array($idRecurso,$idProceso,$opcion);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarUnidadMedida"){
   	agregarUnidadMedida($json,$base2,$idRecurso,$idProceso,$idMedida,$factorSec,$idSolicitudMaterial,$idUsuario,$opcion);
}

function uMedidaCotizacion($json,$base2,$idMedida,$idDetalleCompra,$idUsuario,$idProceso,$idRecurso){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
       
    $sql="SELECT recursoumedida_factor FROM recursoumedida WHERE recurso_id = '$idRecurso' AND umedida_id = '$idMedida'";
	$factor=$base2->GetOne($sql);
    $sql="SELECT detalleprocesocompra_cantidad FROM detalleprocesocompra WHERE detalleprocesocompra_id = '$idDetalleCompra'";
    $cantidad=$base2->GetOne($sql);
    
    $cantidadFin = $cantidad / $factor;
    
    $sql="SELECT COUNT(detallecotizaciontemp_id) FROM detallecotizaciontemp WHERE detalleprocesocompra_id = '$idDetalleCompra'";
   	$tipoConsulta=$base2->GetOne($sql);
   	
    if($tipoConsulta == 0) {
    $sql="INSERT INTO detallecotizaciontemp (detalleprocesocompra_id, detallecotizaciontemp_cantidad, umedida_id, usuario_id) 
		   VALUES ('$idDetalleCompra', '$cantidadFin', '$idMedida', '$idUsuario')";		   
    $base2->Execute($sql);
    }
    if($tipoConsulta > 0){
    	$sql="UPDATE detallecotizaciontemp SET detallecotizaciontemp_cantidad = '$cantidadFin', 
    	umedida_id = '$idMedida' WHERE detalleprocesocompra_id = '$idDetalleCompra'";		   
    $base2->Execute($sql);
    	
    }
    //print $sql;
    $respuesta= array($idRecurso,$idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="uMedidaCotizacion"){
   	uMedidaCotizacion($json,$base2,$idMedida,$idDetalleCompra,$idUsuario,$idProceso,$idRecurso);
}

function vaciarTempCotizacion($json,$base2,$idUsuario){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

    $sql="DELETE FROM detallecotizaciontemp WHERE usuario_id = '$idUsuario'";
    $base2->Execute($sql);
    $sql="DELETE FROM detallecotizaciontempproveedor WHERE usuario_id = '$idUsuario'";
    $base2->Execute($sql);
	//print $sql;
    $respuesta= array($idUsuario);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="vaciarTempCotizacion"){
   	vaciarTempCotizacion($json,$base2,$idUsuario);
}

function cambiarCantidadCotizacionTemp($json,$base2,$cantidad,$idDetalleCompra,$idUsuario,$idProceso,$idRecurso){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
       
    $sql="SELECT COUNT(detallecotizaciontemp_id) FROM detallecotizaciontemp WHERE detalleprocesocompra_id = '$idDetalleCompra'";
   	$tipoConsulta=$base2->GetOne($sql);
   	
    if($tipoConsulta > 0){
    	$sql="UPDATE detallecotizaciontemp SET detallecotizaciontemp_cantidad = '$cantidad' WHERE detalleprocesocompra_id = '$idDetalleCompra'";		   
    	$base2->Execute($sql);
    	
    }
    //print $sql;
    $respuesta= array($idRecurso,$idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarCantidadCotizacionTemp"){
   	cambiarCantidadCotizacionTemp($json,$base2,$cantidad,$idDetalleCompra,$idUsuario,$idProceso,$idRecurso);
}

function generarCorreoProveedor($json,$base2,$idDetalleCompra,$estado,$idProceso){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    
    if($estado == 0){ $estado=1; }
    else { $estado=0; }
    
    
	$sql = "UPDATE detallecotizaciontempproveedor SET generar_correo = '$estado' WHERE detallecotizaciontempproveedor_id = '$idDetalleCompra'";
	//$base2->Execute($sql);
	$respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarCorreoProveedor"){
   	generarCorreoProveedor($json,$base2,$idDetalleCompra,$estado,$idProceso);
}


function ingresarMarca($json,$base2,$marca){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$marca = strtolower($marca); //minuscula
	$marca= ucwords($marca); //primera mayuscula
	
	$sql="SELECT COUNT(marca_nombre) FROM marca WHERE marca_nombre = '$marca'";
    $cantidad=$base2->GetOne($sql);	
	if($cantidad == 0){
    $sql="INSERT INTO marca(marca_nombre) VALUES('$marca')";
    $base2->Execute($sql);
	}
    $respuesta= array($marca);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarMarca"){
   	ingresarMarca($json,$base2,$marca);
}

function generarDetalleCotizacion($json,$base2,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$descuentoMonto,$precioUnitario,$cotizados,$marca,$idMedida,$total,$cantidad,$precioFlete){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$marca = strtolower($marca); //minuscula
	$marca= ucwords($marca); //primera mayuscula
	
	$sql="SELECT COUNT(detallecotizacioningtemp_id) FROM detallecotizacioningtemp WHERE solicitudmaterial_id = '$idSolicitudMaterial' AND usuario_id = '$idUsuario'";
    $cantidad=$base2->GetOne($sql);	
	if($cantidad == 0){
    $sql="INSERT INTO detallecotizacioningtemp(marca_id, detallecotizacioningtemp_cotizado, umedida_id, detallecotizacioningtemp_valorunitario, detallecotizacioningtemp_descuento, detallecotizacioningtemp_total, recurso_id, procesocompra_id, solicitudmaterial_id, usuario_id, detallecotizacioningtemp_cantidadarriendo,precio_flete) 
    									VALUES('$marca', '$cotizados', '$idMedida', '$precioUnitario', '$descuentoMonto', '$total', '$idRecurso', $idProceso, '$idSolicitudMaterial', '$idUsuario', $cantidad,$precioFlete)";
    $base2->Execute($sql);
	}
    $respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarDetalleCotizacion"){
   	generarDetalleCotizacion($json,$base2,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$descuentoMonto,$precioUnitario,$cotizados,$marca,$idMedida,$total,$cantidad,$precioFlete);
}

function cargarProveedor($json,$base9,$idProveedor){
	$respuesta= array();
	//$base9->debug=true;
    $base9->SetFetchMode(ADODB_FETCH_NUM);
   
	$sql = "SELECT proveedor_contacto,
			proveedor_contactofononumero,
			proveedor_email, formapago_id,
			proveedor_rut,
			proveedor_dv,
			rubro_nombre
			FROM proveedor
			INNER JOIN rubro  ON (proveedor.rubro_codigo=rubro.rubro_codigo)
			WHERE proveedor_id = '$idProveedor'";
					
	$respuesta=$base9->GetRow($sql);
	//$respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cargarProveedor"){
   	cargarProveedor($json,$base9,$idProveedor);
}

function vaciarTempIngCotizacion($json,$base2,$idUsuario){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

    $sql="DELETE FROM detallecotizacioningtemp WHERE usuario_id = '$idUsuario'";
    $base2->Execute($sql);
    //$sql="DELETE FROM detallecotizaciontempproveedor WHERE usuario_id = '$idUsuario'";
    //$base2->Execute($sql);
	//print $sql;
    $respuesta= array($idUsuario);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="vaciarTempIngCotizacion"){
   	vaciarTempIngCotizacion($json,$base2,$idUsuario);
}



function ingresarCotizacion($json,$base2,$idProceso,$idUsuario,$idProveedor,$idCotizacion,$idFormaPago,$observaciones,$validezDias,$idMoneda,$desc1Num,$desc2Num,$desc3Num,$neto,$iva){
	
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fecha = date('Y-m-d');
	$sql = "INSERT INTO cotizacion (cotizacion_folio, procesocompra_id, proveedor_id, cotizacion_fecha, formapago_id, moneda_id, cotizacion_descuento1, cotizacion_descuento2, cotizacion_descuento3, cotizacion_neto, cotizacion_iva, cotizacion_observacion, cotizacion_validezdias) VALUES ('$idCotizacion', '$idProceso', '$idProveedor', '$fecha', '$idFormaPago', '$idMoneda', '$desc1Num', '$desc2Num',	'$desc3Num', '$neto', '$iva', '$observaciones', '$validezDias')";
	$base2->Execute($sql);
	$sql="SELECT MAX(cotizacion_id) FROM cotizacion";
	$idCotizacion=$base2->GetOne($sql);
	$sql="SELECT marca_id, detallecotizacioningtemp_cotizado, umedida_id, detallecotizacioningtemp_valorunitario, detallecotizacioningtemp_descuento, detallecotizacioningtemp_total, recurso_id, solicitudmaterial_id, detallecotizacioningtemp_cantidadarriendo,precio_flete FROM detallecotizacioningtemp WHERE procesocompra_id = '$idProceso' AND usuario_id = '$idUsuario'";
	$resultados= $base2->Execute($sql);	
	$cuenta_registros=$resultados->RecordCount();
	$results=$base2->GetArray($sql);
			
			for($x=0;$x<$cuenta_registros;$x++)
		 		{
		 		  $sql = "INSERT INTO detallecotizacion (cotizacion_id, detallesolicitudmaterial_id, material_id, detallecotizacion_cantidad, umedida_id,				 marca_id, 				detallecotizacion_precio, detallecotizacion_descuento, detallecotizacion_cantidadarriendo,precio_flete) 
		 		  								VALUES ('$idCotizacion', '".$results[$x][7]."', '".$results[$x][6]."', '".$results[$x][1]."', '".$results[$x][2]."', '".$results[$x][0]."', '".$results[$x][3]."', '".$results[$x][4]."', '".$results[$x][8]."','".$results[$x][9]."')";	
				  $base2->Execute($sql);
			    }  
	$sql = "DELETE FROM detallecotizacioningtemp WHERE procesocompra_id = '$idProceso' AND usuario_id = '$idUsuario'";		
	$base2->Execute($sql);
	
	$sql = "UPDATE procesocomprabotones SET boton1 = 1, boton2 = 1 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$idUsuario'";
	$base2->Execute($sql);
	
	$sql = "INSERT INTO procesocompravisacion (procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) VALUES ('$idProceso', '8', '$idUsuario', '$fecha', 'Se Ingresa Cotizacion')";
	$base2->Execute($sql);
	
	$respuesta= array($idProceso,$idUsuario);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarCotizacion"){
   	ingresarCotizacion($json,$base2,$idProceso,$idUsuario,$idProveedor,$idCotizacion,$idFormaPago,$observaciones,$validezDias,$idMoneda,$desc1Num,$desc2Num,$desc3Num,$neto,$iva);
}

function operarCotizacion($json,$base2,$idProceso,$idUsuario,$idProveedor,$idCotizacion,$idFormaPago,$observaciones,$validezDias,$idMoneda,$desc1Num,$desc2Num,$desc3Num,$neto,$iva,$opcion){
	
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fecha = date('Y-m-d');
	
	if($opcion == 3){
		$sql = "DELETE FROM cotizacion WHERE cotizacion_id = '$idCotizacion'";
		$base2->Execute($sql);
		$sql = "DELETE FROM detallecotizacion WHERE cotizacion_id = '$idCotizacion'";
		$base2->Execute($sql);
	}
	if($opcion == 2){
		$sql = "UPDATE cotizacion SET  proveedor_id = '$idProveedor', 
				formapago_id = '$idFormaPago', moneda_id = '$idMoneda', 
				cotizacion_validezdias = '$validezDias', cotizacion_observacion = '$observaciones',
				cotizacion_descuento1 = '$desc1Num', cotizacion_descuento2 = '$desc2Num', 
				cotizacion_descuento3 = '$desc3Num', cotizacion_neto = '$neto', 
				cotizacion_iva = '$iva' WHERE cotizacion_id = '$idCotizacion'";
		$base2->Execute($sql);
	}
		
	$respuesta= array($idProceso,$idUsuario);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="operarCotizacion"){
   	operarCotizacion($json,$base2,$idProceso,$idUsuario,$idProveedor,$idCotizacion,$idFormaPago,$observaciones,$validezDias,$idMoneda,$desc1Num,$desc2Num,$desc3Num,$neto,$iva,$opcion);
}

function asignarTemporalAnalisis($json,$base2,$detallecotizacion_id,$idUsuario,$idProceso,$idRecurso,$idDetalleSolicitud,$idCotizacion){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

    	$sql="DELETE FROM analisispreciotemp WHERE usuario_id = '$idUsuario' AND recurso_id = '$idRecurso' AND procesocompra_id = '$idProceso' AND cotizacion_id != '$idCotizacion' ";
    	$base2->Execute($sql);
    	$sql="DELETE FROM analisispreciotemp WHERE usuario_id = '$idUsuario' AND recurso_id = '$idRecurso' AND procesocompra_id = '$idProceso' AND detallecotizacion_id = $detallecotizacion_id ";
    	$base2->Execute($sql);
    	$sql="INSERT INTO analisispreciotemp(detallecotizacion_id, usuario_id, recurso_id, procesocompra_id, detallesolicitudmaterial_id, cotizacion_id)
    		  VALUES ('$detallecotizacion_id', '$idUsuario', '$idRecurso', '$idProceso', '$idDetalleSolicitud', '$idCotizacion')";
    	$base2->Execute($sql);
    
    $respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="asignarTemporalAnalisis"){
   	asignarTemporalAnalisis($json,$base2,$detallecotizacion_id,$idUsuario,$idProceso,$idRecurso,$idDetalleSolicitud,$idCotizacion);
}

function vaciarTemporalAnalisis($json,$base2,$idProceso){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

    	$sql="DELETE FROM analisispreciotemp WHERE procesocompra_id = '$idProceso'";
    	$base2->Execute($sql);

    $respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="vaciarTemporalAnalisis"){
   	vaciarTemporalAnalisis($json,$base2,$idProceso);
}

function visacionProcesoCompra($json,$base2,$base3,$base6,$opcion,$idProceso,$idUsuario){
	//$respuesta= array();
	//$base2->debug=true;
	//$base3->debug=true;
	
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    $base3->SetFetchMode(ADODB_FETCH_NUM);
    $fecha=date('Y-m-d H:i:s');
    if($opcion==2){
    	$sql="SELECT detallecotizacion_id, detallesolicitudmaterial_id FROM analisispreciotemp WHERE procesocompra_id = '$idProceso'";
		$resultado=$base2->Execute($sql);
		$cuenta_registros=$resultado->RecordCount();
		$results= $base2->GetArray($sql);

			if($cuenta_registros > 0){
    			for($x=0;$x<$cuenta_registros;$x++){
					$sql="UPDATE detalleprocesocompra SET detallecotizacion_id = '".$results[$x][0]."' 
						  WHERE procesocompra_id = '$idProceso' AND detallesolicitudmaterial_id = '".$results[$x][1]."'";
	  				$base2->Execute($sql);
    			}
		 	}		  
		$sql="INSERT INTO procesocompravisacion (procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) 
		 	  VALUES ('$idProceso', '9', '$idUsuario', '$fecha', 'Se Genera Analisis de Precio')";
		$base2->Execute($sql); 	
		
    	$sql="DELETE FROM analisispreciotemp WHERE procesocompra_id = '$idProceso'";
    	$base2->Execute($sql);
    	
		$sql= " SELECT `".PREFIJO."LOGOBR`.`solicitudmaterial`.obra_id
				FROM
				  `detalleprocesocompra`
				  INNER JOIN `procesocompra` ON (`detalleprocesocompra`.procesocompra_id = `procesocompra`.procesocompra_id)
				  INNER JOIN `".PREFIJO."LOGOBR`.`detallesolicitudmaterial` ON (`detalleprocesocompra`.detallesolicitudmaterial_id = `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id)
				  INNER JOIN `".PREFIJO."LOGOBR`.`solicitudmaterial` ON (`".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id =   		 	 	 	 				 	 			                  `".PREFIJO."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
				WHERE
				  `procesocompra`.procesocompra_id = $idProceso
				GROUP BY `".PREFIJO."LOGOBR`.`solicitudmaterial`.obra_id";
		$idProyecto=$base2->GetOne($sql);
    	
	    $sql="SELECT 
					  ".PREFIJO."innet.usuario.usuario_nombre
					FROM
					  ".PREFIJO."innet.usuario
					  INNER JOIN ".PREFIJO."GESPRO.proyecto ON (".PREFIJO."innet.usuario.usuario_nombre = ".PREFIJO."GESPRO.proyecto.proyecto_jefeabastecimiento)
					WHERE
					  ".PREFIJO."GESPRO.proyecto.proyecto_codigo = $idProyecto";
		$personal=$base2->GetOne($sql);	
		
		
		$sql="SELECT COUNT(procesocompra_id) FROM procesocomprabotones WHERE procesocompra_id = '$idProceso' AND usuario_id = '$personal' AND pantalla = 1";
		$cant=$base2->GetOne($sql);
		if($cant == 0){		
			$sql = "INSERT INTO procesocomprabotones (procesocompra_id, usuario_id, boton1, boton2, boton3, boton4, boton5, boton6, pantalla) 
				    VALUES ('$idProceso','$personal', 1,1,1,0,0,0,1)";
	    	$base2->Execute($sql);
		}
		else{
			$sql="UPDATE procesocomprabotones SET boton1 = 1, boton2 = 1, boton3 = 1, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$personal' AND pantalla = 1";
    		$base2->Execute($sql);
		}
		$sql="UPDATE procesocomprabotones SET boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$idUsuario' AND pantalla = 0";
    	$base2->Execute($sql);
    }
	
    if($opcion==1){
		
		
		
		
    	$sql="INSERT INTO procesocompravisacion (procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) 
		 	  VALUES ('$idProceso', '10', '$idUsuario', '$fecha', 'Se Aprueba Analisis de Precio, se Delega a Gerente Construccion')";
		$base2->Execute($sql);
		
		
	
	$sql= " SELECT `".PREFIJO."LOGOBR`.`solicitudmaterial`.obra_id
				FROM
				  `detalleprocesocompra`
				  INNER JOIN `procesocompra` ON (`detalleprocesocompra`.procesocompra_id = `procesocompra`.procesocompra_id)
				  INNER JOIN `".PREFIJO."LOGOBR`.`detallesolicitudmaterial` ON (`detalleprocesocompra`.detallesolicitudmaterial_id = 		   	 	 	 	 	 				   				  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id)
				  INNER JOIN `".PREFIJO."LOGOBR`.`solicitudmaterial` ON (`".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id =   		 	 	 	 				 	 			                  `".PREFIJO."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
				WHERE
				  `procesocompra`.procesocompra_id = $idProceso
				GROUP BY `".PREFIJO."LOGOBR`.`solicitudmaterial`.obra_id";
		$idProyecto=$base2->GetOne($sql);
	
	
	
	   $sql="SELECT 
				  `".PREFIJO."GESPRO`.`proyecto`.proyecto_gerente
				FROM
				  `".PREFIJO."GESPRO`.`proyecto`
				WHERE
				  `".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = '$idProyecto'";
		$personal = $base6->GetOne($sql);		
		
    
		$sql="SELECT COUNT(procesocompra_id) FROM procesocomprabotones WHERE procesocompra_id = '$idProceso' AND usuario_id = '$personal' AND pantalla = 1";
		$cant=$base2->GetOne($sql);
		if($cant == 0){		
			$sql = "INSERT INTO procesocomprabotones (procesocompra_id, usuario_id, boton1, boton2, boton3, boton4, boton5, boton6, pantalla) 
				    VALUES ('$idProceso','$personal', 1,1,1,0,0,0,1)";
	    	$base2->Execute($sql);
	    	
	    	$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$idUsuario' AND pantalla = 1";
    	    $base2->Execute($sql);
		}
    	else{
			$sql="UPDATE procesocomprabotones SET boton1 = 1, boton2 = 1, boton3 = 1, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$personal' AND pantalla = 1";
    		$base2->Execute($sql);
		}
		
		
    }
	if($opcion==3){
    	$sql="INSERT INTO procesocompravisacion (procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) 
		 	  VALUES ('$idProceso', '11', '$idUsuario', '$fecha', 'Se Aprueba Analisis de Precio, por Jefe Abastecimiento')";
		$base2->Execute($sql);
		$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso'";
    	$base2->Execute($sql);
    	$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0, boton6 = 1 WHERE procesocompra_id = '$idProceso' AND pantalla = 0";
    	$base2->Execute($sql);
    }
	if($opcion==4){
    	$sql="INSERT INTO procesocompravisacion (procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) 
		 	  VALUES ('$idProceso', '12', '$idUsuario', '$fecha', 'Se Rechaza Analisis de Precio, por Jefe Abastecimiento')";
		$base2->Execute($sql);
		$sql="UPDATE detalleprocesocompra SET detallecotizacion_id = 0 WHERE procesocompra_id = $idProceso";
    	$base2->Execute($sql);
    	
    	$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$idUsuario' AND pantalla = 1";
    	$base2->Execute($sql);
    	
		$sql=" SELECT 
				  procesocompra.usuario_id
				FROM
				  procesocompra
				WHERE
				  procesocompra.procesocompra_id = $idProceso";	  
		$personalAba=$base2->GetOne($sql);	  
			 	
		$sql="UPDATE procesocomprabotones SET boton1 = 1, boton2 = 1, boton3 = 1, boton4 = 1, boton5 = 1 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$personalAba' AND pantalla = 0";
    	$base2->Execute($sql); 				 	

		
	}
	if($opcion==5){
    	$sql="INSERT INTO procesocompravisacion (procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) 
		 	  VALUES ('$idProceso', '13', '$idUsuario', '$fecha', 'Se Aprueba Analisis de Precio, por Gerente Construccion')";
		$base2->Execute($sql);
		$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso'";
    	$base2->Execute($sql);
    	$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0, boton6 = 1 WHERE procesocompra_id = '$idProceso' AND pantalla = 0";
    	$base2->Execute($sql);
    }
if($opcion==6){
    	$sql="INSERT INTO procesocompravisacion (procesocompra_id, tipovisacion_id, usuario_id, procesocompravisacion_fecha, procesocompravisacion_comentario) 
		 	  VALUES ('$idProceso', '14', '$idUsuario', '$fecha', 'Rechaza Analisis de Precio, por Gerente Construccion')";
		$base2->Execute($sql);
		$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso' AND usuario_id='$idUsuario' AND pantalla = 1";
    	$base2->Execute($sql);
    	
			
		$sql="SELECT 
					  ".PREFIJO."innet.usuario.usuario_nombre
					FROM
					  ".PREFIJO."innet.usuario
					  INNER JOIN ".PREFIJO."GESPRO.proyecto ON (".PREFIJO."innet.usuario.usuario_nombre = ".PREFIJO."GESPRO.proyecto.proyecto_jefeabastecimiento)
					WHERE
					  ".PREFIJO."GESPRO.proyecto.proyecto_codigo = $idProyecto";
		$personal=$base2->GetOne($sql);	
			
			$sql="UPDATE procesocomprabotones SET boton1 = 0, boton2 = 0, boton3 = 0, boton4 = 0, boton5 = 0 WHERE procesocompra_id = '$idProceso' AND usuario_id = '$personal' AND pantalla = 1";
    		$base2->Execute($sql);
    		$sql="UPDATE procesocomprabotones SET boton1 = 1, boton2 = 1, boton3 = 1, boton4 = 1, boton5 = 1 WHERE procesocompra_id = '$idProceso' AND pantalla = 0";
    		$base2->Execute($sql);
    		
    		$sql="UPDATE detalleprocesocompra SET detallecotizacion_id = 0 WHERE procesocompra_id = $idProceso";
    		$base2->Execute($sql);
    }
    $respuesta= array($idProceso,$opcion);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="visacionProcesoCompra"){
   	visacionProcesoCompra($json,$base2,$base3,$base6,$opcion,$idProceso,$idUsuario);
}

function operacionRecursoAnalisis($json,$base2,$opcion,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$observacion)
{
	//$respuesta= array();
	//$base2->debug=true;
    	$base2->SetFetchMode(ADODB_FETCH_NUM);
		
    	$sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = '$opcion', 
		      detalleprocesocompra_comentario = '$observacion'  
			  WHERE  
			  procesocompra_id = '$idProceso' AND 
			  detallesolicitudmaterial_id = '$idSolicitudMaterial'";
    	$base2->Execute($sql);

        $respuesta= array($idProceso);	    
        echo $json->encode($respuesta);
}

if ($id_funcion=="operacionRecursoAnalisis")
{
   	operacionRecursoAnalisis($json,$base2,$opcion,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$observacion);
}


function deshabilitarRecurso($json,$base2,$opcion,$idProceso,$idSolicitudMaterial,$idUsuario,$observacion)
{
	  $base2->SetFetchMode(ADODB_FETCH_NUM);
	  
      $sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = '$opcion', 
		      detalleprocesocompra_comentario = '$observacion'  
			  WHERE  
			  procesocompra_id = '$idProceso' AND 
			  detallesolicitudmaterial_id = '$idSolicitudMaterial'";
      
	  $base2->Execute($sql);

      $respuesta= array($idProceso);	    
      echo $json->encode($respuesta);  
}

if ($id_funcion=="deshabilitarRecurso")
{
   	deshabilitarRecurso($json,$base2,$opcion,$idProceso,$idSolicitudMaterial,$idUsuario,$observacion);
}

function generarOrdenCompra($json,$base2,$idProceso,$opcion,$idProyecto,$idRetiro,$observaciones){
	
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    $fecha=date('Y-m-d');
    
	$sql="SELECT DISTINCT(dc.cotizacion_id)  
		  FROM detalleprocesocompra d
		  JOIN detallecotizacion dc ON d.detallecotizacion_id = dc.detallecotizacion_id
		  WHERE d.procesocompra_id = '$idProceso'";
    
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	
	$results=$base2->GetArray($sql);
	
    for($y=0;$y<$cuenta_registros;$y++)
			 {	
			 	//genera ordenes de compra
			 	$sql="INSERT INTO ordencompra (procesocompra_id, cotizacion_id, ordencompra_estado, ordencompra_facturar, ordencompra_retiro, ordencompra_fecha, ordencompra_comentario) 
    	  			  VALUES ('$idProceso', '".$results[$y][0]."', '0', '$idProyecto', '$idRetiro', '$fecha', '$observaciones')";
			 	$base2->Execute($sql);
			 	//trae el id de la orden de compra
			 	$sql="SELECT MAX(ordencompra_id) FROM ordencompra";
				$ordenCompra=$base2->GetOne($sql);
				//selecciona detalle proceso compra y cotizacion
				$sql="SELECT d.detalleprocesocompra_id, d.detallecotizacion_id, dc.cotizacion_id 
					  FROM detalleprocesocompra d
					  JOIN detallecotizacion dc ON d.detallecotizacion_id = dc.detallecotizacion_id
					  WHERE d.procesocompra_id = '$idProceso' AND dc.cotizacion_id = '".$results[$y][0]."'";
				$resultad= $base2->Execute($sql);	
				$cuenta_registros2=$resultad->RecordCount();
				$results2=$base2->GetArray($sql);
				for($x=0;$x<$cuenta_registros2;$x++)
			 		{
					$sql="INSERT INTO detalleordencompra (ordencompra_id, detalleprocesocompra_id, detallecotizacion_id) 
			 		  	  VALUES ('$ordenCompra', '".$results2[$x][0]."', '".$results2[$x][1]."')";
			 		$base2->Execute($sql);
			 		}
			 	
			 }
    		
    $sql="UPDATE procesocomprabotones SET boton6 = 0 WHERE procesocompra_id = '$idProceso' AND pantalla = 0";
    $base2->Execute($sql);
	
	$respuesta= array($idProceso,1);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarOrdenCompra"){
   	generarOrdenCompra($json,$base2,$idProceso,$opcion,$idProyecto,$idRetiro,$observaciones);
}

function modgenerarDetalleCotizacion($json,$base2,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$descuentoMonto,$precioUnitario,$cotizados,$marca,$idMedida,$total,$idDetalleCotizacion,$idCotizacion,$cantidad,$precioFlete){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$marca = strtolower($marca); //minuscula
	$marca= ucwords($marca); //primera mayuscula

	$sql="UPDATE detallecotizacion SET detallecotizacion_cantidad = '$cotizados', umedida_id= '$idMedida', marca_id = '$marca', detallecotizacion_precio = '$precioUnitario', detallecotizacion_descuento = '$descuentoMonto', detallecotizacion_cantidadarriendo =  $cantidad, precio_flete = $precioFlete  WHERE detallecotizacion_id = '$idDetalleCotizacion'";
    $base2->Execute($sql);
	
    $respuesta= array($idProceso,$idCotizacion,2);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modgenerarDetalleCotizacion"){
   	modgenerarDetalleCotizacion($json,$base2,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$descuentoMonto,$precioUnitario,$cotizados,$marca,$idMedida,$total,$idDetalleCotizacion,$idCotizacion,$cantidad,$precioFlete);
}

function activarCambioProveedorOC($json,$base2,$idProveedor,$idUsuario,$opcion){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

    $sql="UPDATE ordencompramodtemp SET marcado = 1 WHERE tipo = 1";
    $base2->Execute($sql);
	$sql="UPDATE ordencompramodtemp SET tipo = 0, marcado = 0  WHERE usuario_id = '$idUsuario'";
    $base2->Execute($sql);
	$sql="UPDATE ordencompramodtemp SET tipo = 1 WHERE usuario_id = '$idUsuario' AND proveedor_id = '$idProveedor'";
    $base2->Execute($sql);
    
    $respuesta= array($opcion);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="activarCambioProveedorOC"){
   	activarCambioProveedorOC($json,$base2,$idProveedor,$idUsuario,$opcion);
}

function activarCambioColorProveedorOC($json,$base2,$idProveedor,$idUsuario,$opcion){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	
    $sql="UPDATE ordencompramodtemp SET marcado = 0 WHERE tipo = 0";
    $base2->Execute($sql);
	$sql="UPDATE ordencompramodtemp SET marcado = 1 WHERE usuario_id = '$idUsuario' AND proveedor_id = '$idProveedor'";
    $base2->Execute($sql);
    
    $respuesta= array($opcion);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="activarCambioColorProveedorOC"){
   	activarCambioColorProveedorOC($json,$base2,$idProveedor,$idUsuario,$opcion);
}

/*
function cambiarProveedorOC($json,$base2,$idUsuario,$opcion){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    
    ///buscar proveedor original    
    $sql="SELECT ".PREFIJO."logistica.proveedor.proveedor_id
		  FROM
  		  cotizacion
  		  INNER JOIN ".PREFIJO."logistica.proveedor ON (cotizacion.proveedor_id = ".PREFIJO."logistica.proveedor.proveedor_id)
  		  INNER JOIN ordencompra ON (cotizacion.cotizacion_id = ordencompra.cotizacion_id)
		  WHERE ordencompra.ordencompra_id = $opcion";
    $provOrig=$base2->GetOne($sql);
    
	///buscar proveedor escogido

	$sql="SELECT proveedor_id FROM ordencompramodtemp WHERE usuario_id = '$idUsuario' AND tipo = 1 ";
    $provEscoj=$base2->GetOne($sql);
    
    //traer proceso compra
    $sql="SELECT procesocompra_id FROM ordencompra WHERE ordencompra_id = '$opcion'";
    $idProcesoCompra=$base2->GetOne($sql);
    
    if($provOrig == $provEscoj){ $msj="No se Modifico Orden de Compra, NO cambio el Proveedor !!"; }
    ///////MODIFICAR OC
    else {
    	
	    $sql="SELECT 
			  detallecotizacion.detallecotizacion_id,
			  detallecotizacion.material_id,
			  detalleordencompra.detalleprocesocompra_id,
			  detallecotizacion.cotizacion_id,
			  detallecotizacion.detallesolicitudmaterial_id, 
			  detalleordencompra.detalleordencompra_id, 
			  detalleprocesocompra.detalleprocesocompra_id
			  FROM
			  detalleordencompra
			  INNER JOIN `detalleprocesocompra` ON (detalleordencompra.detalleprocesocompra_id = `detalleprocesocompra`.detalleprocesocompra_id)
			  INNER JOIN detallecotizacion ON (`detalleprocesocompra`.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
			  WHERE
			  detalleordencompra.ordencompra_id = '$opcion'";
		$resultado=$base2->Execute($sql);
	    $cuenta_registros=$resultado->RecordCount();	
	    $results=$base2->GetArray($sql);
	    
	    if($cuenta_registros > 0){		
		
				for($x=0;$x<$cuenta_registros;$x++)
		 		{
		 			$sql="SELECT 
						  detallecotizacion.detallesolicitudmaterial_id,
						  detallecotizacion.detallecotizacion_id,
						  cotizacion.cotizacion_id
						  FROM
						  cotizacion
						  INNER JOIN detallecotizacion ON (cotizacion.cotizacion_id = detallecotizacion.cotizacion_id)
						  WHERE
						  cotizacion.proveedor_id = '$provEscoj' AND 
						  cotizacion.procesocompra_id = '$idProcesoCompra' AND 
  						  detallecotizacion.detallesolicitudmaterial_id = '".$results[$x][4]."'";
  					$resulX=$base2->GetRow($sql);	  
					//print $sql;
  					$sql="UPDATE detalleordencompra SET detallecotizacion_id = '".$resulX[1]."' WHERE detalleordencompra_id = '".$results[$x][5]."' ";
  					$base2->Execute($sql);
  					
  					$sql="UPDATE detalleprocesocompra SET detallecotizacion_id = '".$resulX[1]."' WHERE detalleprocesocompra_id = '".$results[$x][2]."' ";
  					$base2->Execute($sql);
  					
  					$sql="UPDATE ordencompra SET cotizacion_id = '".$resulX[2]."' WHERE ordencompra_id = '$opcion' ";
  					$base2->Execute($sql);
  					
		 		}
		 		
	    } 		
	    	
	    $msj="Orden de Compra Modificada !!";	
    }
    
    
    $respuesta= array($opcion,$msj);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarProveedorOC"){
   	cambiarProveedorOC($json,$base2,$idUsuario,$opcion);
}
*/
function cancelarOCompra($json,$base2,$opcion,$idUsuario,$idOpcion){
	//$respuesta= array();
	///$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);  
    
    $sql="UPDATE ordencompra SET ordencompra_estado = 1, usuario_id = '$idUsuario' WHERE ordencompra_id = $opcion";
    $base2->Execute($sql);
    
     $sql="SELECT detalleordencompra.detalleprocesocompra_id
			  FROM
			  detalleordencompra
			  INNER JOIN `detalleprocesocompra` ON (detalleordencompra.detalleprocesocompra_id = `detalleprocesocompra`.detalleprocesocompra_id)
			  INNER JOIN detallecotizacion ON (`detalleprocesocompra`.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
			  WHERE
			  detalleordencompra.ordencompra_id = '$opcion'";
		$resultado=$base2->Execute($sql);
	    $cuenta_registros=$resultado->RecordCount();	
	    $results=$base2->GetArray($sql);
	    
	    if($cuenta_registros > 0){		
		
				for($x=0;$x<$cuenta_registros;$x++)
		 		{
		 			$sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = '$idOpcion' WHERE detalleprocesocompra_id = '".$results[$x][0]."' ";
  					$base2->Execute($sql);
  					//print $sql;
  					
		 		}	
		 		
	    } 		
    
    $respuesta= array($opcion);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cancelarOCompra"){
   	cancelarOCompra($json,$base2,$opcion,$idUsuario,$idOpcion);
}

function liberarSolicitudMaterial($json,$base8,$idSolicitud,$idUsuario){
	
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$fechaActual=date('Y-m-d h:m:i'); 
	$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
										    VALUES ('$idSolicitud', 6, '$idUsuario', '$fechaActual', 'Se Genera Proceso de Compra')";

	$base8->Execute($sql);
	$respuesta= array($idSolicitud);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="liberarSolicitudMaterial"){
   	liberarSolicitudMaterial($json,$base8,$idSolicitud,$idUsuario);
}

function cambiarValoresModificarOrderCompra($json,$base2,$cantidad,$cantidadDefecto,$fila,$idUsuario,$idDetalleCotizacion,$idDetalleOrdenCompra,$ocompra){	
    //$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fechaActual=date('Y-m-d');
	
	$sql="SELECT detallecotizacion_cantidad FROM detallecotizacion WHERE detallecotizacion_id = $idDetalleCotizacion";
	$cant=$base2->GetOne($sql);
	
	$nuevaCantidad = $cant - $cantidad;
	
	$sql = "UPDATE detallecotizacion SET detallecotizacion_cantidad = $nuevaCantidad WHERE detallecotizacion_id = $idDetalleCotizacion";
	$base2->Execute($sql);
	
	$sql= "INSERT INTO detallecotizacionmod(detallecotizacion_id, detalleordencompra_id, cantidad, cantidad_modificada, usuario_id, fecha) 
	                           VALUES($idDetalleCotizacion, $idDetalleOrdenCompra, $cant, $nuevaCantidad, '$idUsuario', '$fechaActual')";
	$base2->Execute($sql);
	
	$respuesta= array($ocompra,$fila);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValoresModificarOrderCompra"){
   	cambiarValoresModificarOrderCompra($json,$base2,$cantidad,$cantidadDefecto,$fila,$idUsuario,$idDetalleCotizacion,$idDetalleOrdenCompra,$ocompra);
}

function modificarEstadoOrdenCompra($json,$base2,$base8,$fila,$idUsuario,$idDetalleCotizacion,$idDetalleOrdenCompra,$ocompra,$opcion,$cantidad,$cantidadDefecto){	
    //$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$fechaActual=date('Y-m-d');
	/////NO COMPRAR = ESTADO = 2////
	if($opcion == 1){
	
	$sql=" SELECT 
			  `detalleprocesocompra`.detalleprocesocompra_id,
			  `detalleprocesocompra`.detallesolicitudmaterial_id,
			  `detalleprocesocompra`.procesocompra_id,
			  `detalleprocesocompra`.detallecotizacion_id
			FROM
			  `detalleprocesocompra`
			WHERE
			  detallecotizacion_id = $idDetalleCotizacion";
	 $detalleProceso=$base2->GetRow($sql);
	
	$sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = 2, detalleprocesocompra_comentario = 'POR JEFE ABASTECIMIENTO' 
		  WHERE procesocompra_id = '".$detalleProceso[2]."' AND detallesolicitudmaterial_id = '".$detalleProceso[1]."'";
    $base2->Execute($sql);
	
	$sql="DELETE FROM detalleordencompra WHERE detallecotizacion_id = $idDetalleCotizacion AND ordencompra_id = $ocompra"; 
	$base2->Execute($sql);   
	}
	/////VOLVER A SOLIC. MATERIAL = ESTADO = 1////
	if($opcion == 2){
	$sql=" SELECT `detalleprocesocompra`.detallesolicitudmaterial_id, 
				  `detalleprocesocompra`.detallecotizacion_id,
				  `detalleprocesocompra`.procesocompra_id 
		   FROM `detalleprocesocompra` 
		   WHERE detallecotizacion_id = $idDetalleCotizacion";
	 $detalleProceso=$base2->GetRow($sql);	 
	
	$sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = 1, detalleprocesocompra_comentario = 'POR JEFE ABASTECIMIENTO' 
		  WHERE procesocompra_id = '".$detalleProceso[2]."' AND detallesolicitudmaterial_id = '".$detalleProceso[0]."'";
    $base2->Execute($sql);
	
	$sql="DELETE FROM detalleordencompra WHERE detallecotizacion_id = $idDetalleCotizacion AND ordencompra_id = $ocompra"; 
	$base2->Execute($sql);   
	
	}
	
	/////EL SALDO, CREAR UNA NUEVA SOLICITUD DE MATERIAL////
	if($opcion == 3){
	$sql=" SELECT 
			  `detalleprocesocompra`.detalleprocesocompra_id,
			  `detalleprocesocompra`.detallesolicitudmaterial_id,
			  `detalleprocesocompra`.procesocompra_id,
			  `detalleprocesocompra`.detallecotizacion_id
			FROM
			  `detalleprocesocompra`
			WHERE
			  detallecotizacion_id = $idDetalleCotizacion";
	 $detalleProceso=$base2->GetRow($sql);
	 
	 
	 //////////
	 
	$sql="SELECT detallecotizacion_cantidad FROM detallecotizacion WHERE detallecotizacion_id = $idDetalleCotizacion";
	$cant=$base2->GetOne($sql);
	
	$nuevaCantidad = $cant - $cantidad;
	
	$sql = "UPDATE detallecotizacion SET detallecotizacion_cantidad = $nuevaCantidad WHERE detallecotizacion_id = $idDetalleCotizacion";
	$base2->Execute($sql);
	
	$sql= "INSERT INTO detallecotizacionmod(detallecotizacion_id, detalleordencompra_id, cantidad, cantidad_modificada, usuario_id, fecha) 
	                           VALUES($idDetalleCotizacion, $idDetalleOrdenCompra, $cant, $nuevaCantidad, '$idUsuario', '$fechaActual')";
	$base2->Execute($sql);
	 
	 //////////	 
	/*
	$sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = 2, detalleprocesocompra_comentario = 'POR JEFE ABASTECIMIENTO, SE COMPRARA SALDO EN NUEVA SOLICITUD MATERIAL - $cantidad' 
		  WHERE procesocompra_id = '".$detalleProceso[2]."' AND detallesolicitudmaterial_id = '".$detalleProceso[1]."'";
    */
	//$base2->Execute($sql);
	
	//$sql="DELETE FROM detalleordencompra WHERE detallecotizacion_id = $idDetalleCotizacion AND ordencompra_id = $ocompra"; 
	//$base2->Execute($sql); 
	
	
	$sql= " SELECT 
			  `".PREFIJO."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id,
			  `".PREFIJO."LOGOBR`.`solicitudmaterial`.obra_id,
			  `".PREFIJO."LOGOBR`.`solicitudmaterial`.usuario_id,
			  `".PREFIJO."LOGOBR`.`solicitudmaterial`.partida_id,
			  `".PREFIJO."LOGOBR`.`solicitudmaterial`.solicitudmaterial_fechaingreso,
			  `".PREFIJO."LOGOBR`.`solicitudmaterial`.solicitudmaterial_tipo,
			  `".PREFIJO."LOGOBR`.`solicitudmaterial`.solicitudmaterial_observacion,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.presupuestorecursos_id,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_cantidad,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_raiz,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.recursoreferido_id,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_estado,
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_comentario
			FROM
			  `".PREFIJO."LOGOBR`.`detallesolicitudmaterial`
			  INNER JOIN `".PREFIJO."LOGOBR`.`solicitudmaterial` ON (`".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id = `".PREFIJO."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `".PREFIJO."LOGABA`.`detallecotizacion` ON (`".PREFIJO."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = `".PREFIJO."LOGABA`.`detallecotizacion`.detallesolicitudmaterial_id)
			WHERE
			  `".PREFIJO."LOGABA`.`detallecotizacion`.detallecotizacion_id = $idDetalleCotizacion";
	$detalleSolicitud=$base8->GetRow($sql);
	
	/////////////////////////////////////////////////////////////////////////////
	
			$sql = "INSERT INTO solicitudmaterial (obra_id, usuario_id, partida_id, solicitudmaterial_fechaingreso, solicitudmaterial_tipo, solicitudmaterial_observacion) 
					VALUES ('".$detalleSolicitud[1]."', '".$detalleSolicitud[2]."', '".$detalleSolicitud[3]."', '".$detalleSolicitud[4]."', '1', '.')";
			$base8->Execute($sql);
			
			$sql = "SELECT MAX(solicitudmaterial_id) FROM solicitudmaterial WHERE obra_id = '".$detalleSolicitud[1]."' AND usuario_id = '".$detalleSolicitud[2]."'";
			$idSolicitudMaterial= $base8->GetOne($sql);
			
			$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
					VALUES ('$idSolicitudMaterial', '1', 'SISTEMA', '".$detalleSolicitud[4]."', '".$detalleSolicitud[6]."')";
			$base8->Execute($sql);
			
			$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
					VALUES ('$idSolicitudMaterial', '2', 'SISTEMA', '".$detalleSolicitud[4]."', '".$detalleSolicitud[6]."')";
			$base8->Execute($sql);
			
			$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
					VALUES ('$idSolicitudMaterial', '4', 'SISTEMA', '".$detalleSolicitud[4]."', '".$detalleSolicitud[6]."')";
			$base8->Execute($sql);
			
			$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
					VALUES ('$idSolicitudMaterial', '6', 'SISTEMA', '".$detalleSolicitud[4]."', '".$detalleSolicitud[6]."')";
			$base8->Execute($sql);
			
			$sql = "INSERT INTO detallesolicitudmaterial (presupuestorecursos_id, detallesolicitudmaterial_cantidad, detallesolicitudmaterial_raiz, solicitudmaterial_id, recursoreferido_id) 
					VALUES ('".$detalleSolicitud[8]."', '$cantidad', '".$detalleSolicitud[10]."', '$idSolicitudMaterial', '".$detalleSolicitud[12]."')";
			$base8->Execute($sql);
			
			$sql = "SELECT MAX(detallesolicitudmaterial_id) FROM detallesolicitudmaterial WHERE solicitudmaterial_id = '$idSolicitudMaterial'";
			$idDetalleSolicitudMaterial= $base8->GetOne($sql);			
			
			$sql = "INSERT INTO fechasolicitudmaterial (fechasolicitudmaterial_fecha, fechasolicitudmaterial_cantidad, detallesolicitudmaterial_id) 
					VALUES ('".$detalleSolicitud[4]."','$cantidad', '$idDetalleSolicitudMaterial')";
			$base8->Execute($sql);		  
	
	}
	
	$respuesta= array($ocompra,$fila);	    
    echo $json->encode($respuesta);
	
}

if ($id_funcion=="modificarEstadoOrdenCompra"){
   	modificarEstadoOrdenCompra($json,$base2,$base8,$fila,$idUsuario,$idDetalleCotizacion,$idDetalleOrdenCompra,$ocompra,$opcion,$cantidad,$cantidadDefecto);
}

function modificarProcesoCompra($json,$base2,$ocompra){	
	//$base4->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);

	$sql = "SELECT detalleprocesocompra_id FROM `detalleprocesocompra` WHERE procesocompra_id = $ocompra ";
	$resultado=$base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();	
	$results=$base2->GetArray($sql);
	    
	    if($cuenta_registros > 0){		
		
				for($x=0;$x<$cuenta_registros;$x++)
		 		{
				
				$sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = 2, detalleprocesocompra_comentario = 'Anulacion P.C, Encargado Abastecimiento' WHERE detalleprocesocompra_id = ".$results[$x][0]." ";
				$base2->Execute($sql);
				}
				
		}		
	
	$respuesta= array($ocompra);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificarProcesoCompra"){
   	modificarProcesoCompra($json,$base2,$ocompra);
}

function reasignarProcesoCompra($json,$base2,$ocompra,$idUsuario){	
	//$base4->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql="UPDATE procesocompra SET usuario_id = '$idUsuario' WHERE procesocompra_id = $ocompra ";
	$base2->Execute($sql);
	
	$sql="UPDATE procesocomprabotones SET usuario_id = '$idUsuario' WHERE procesocompra_id = $ocompra AND pantalla = 0 ";
	$base2->Execute($sql);
	//print $sql;
	$respuesta= array($ocompra);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="reasignarProcesoCompra"){
   	reasignarProcesoCompra($json,$base2,$ocompra,$idUsuario);
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////FUNCIONES ".PREFIJO."LOGPRE //////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function agregarRecursoPartida($json,$base4,$idRecurso,$idPartida,$consulta){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	if($consulta == 0){
	$sql = "INSERT INTO partidarecurso (partida_codigo, recurso_codigo, partidarecurso_rendimiento, cargo_codigo) VALUES ('$idPartida', '$idRecurso', '0', '0')";
	}
	if($consulta == 1){
	$sql = "INSERT INTO partidarecurso (partida_codigo, recurso_codigo, partidarecurso_rendimiento, cargo_codigo) VALUES ('$idPartida', '0', '0', '$idRecurso')";
	}
	$base4->Execute($sql);
	$respuesta= array($idRecurso,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarRecursoPartida"){
   	agregarRecursoPartida($json,$base4,$idRecurso,$idPartida,$consulta);
}

function borrarRecursoPartida($json,$base4,$idRecurso,$idPartida){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM partidarecurso WHERE partida_codigo = '$idPartida' AND recurso_codigo = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idRecurso,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarRecursoPartida"){
   	borrarRecursoPartida($json,$base4,$idRecurso,$idPartida);
}

function borrarRecursoCargo($json,$base4,$idRecurso,$idPartida){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM partidarecurso WHERE partida_codigo = '$idPartida' AND cargo_codigo = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idRecurso,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarRecursoCargo"){
   	borrarRecursoCargo($json,$base4,$idRecurso,$idPartida);
}

function enviarRendimiento($json,$base4,$idRecurso,$idPartida,$rendimiento){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE partidarecurso SET partidarecurso_rendimiento = '$rendimiento' WHERE partida_codigo = '$idPartida' AND recurso_codigo = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idRecurso,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="enviarRendimiento"){
   	enviarRendimiento($json,$base4,$idRecurso,$idPartida,$rendimiento);
}

function enviarRendimientoPerd($json,$base4,$idRecurso,$idPartida,$rendimiento){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE partidarecurso SET partidarecurso_rendimiento_perdida = '$rendimiento' WHERE partida_codigo = '$idPartida' AND recurso_codigo = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idRecurso,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="enviarRendimientoPerd"){
   	enviarRendimientoPerd($json,$base4,$idRecurso,$idPartida,$rendimiento);
}

function enviarRendimiento2($json,$base4,$idRecurso,$idPartida,$rendimiento){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE partidarecurso SET partidarecurso_rendimiento = '$rendimiento' WHERE partida_codigo = '$idPartida' AND cargo_codigo = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idRecurso,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="enviarRendimiento2"){
   	enviarRendimiento2($json,$base4,$idRecurso,$idPartida,$rendimiento);
}

function modificaPartida($json,$base4,$partidaNombre,$capituloCodigo,$unidadMedida,$partidaDescripcion,$partidaCodigo){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE partida SET capitulo_codigo = '$capituloCodigo', partida_nombre= '$partidaNombre', umedida_codigo = '$unidadMedida', partida_descripcion = '$partidaDescripcion' WHERE partida_codigo = '$partidaCodigo'";
	$base4->Execute($sql);
	$respuesta= array($partidaCodigo);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificaPartida"){
   	modificaPartida($json,$base4,$partidaNombre,$capituloCodigo,$unidadMedida,$partidaDescripcion,$partidaCodigo);
}

function eliminarPartida($json,$base4,$idPartida){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM partida WHERE partida_codigo = '$idPartida'";
	$base4->Execute($sql);
	$sql = "DELETE FROM partidarecurso WHERE partida_codigo = '$idPartida' ";
	$base4->Execute($sql);
	$respuesta= array($idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarPartida"){
   	eliminarPartida($json,$base4,$idPartida);
}

function IngresoPresupuesto($json,$base4,$presupuestoNombre,$presupuestoDescripcion){
	$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "INSERT INTO presupuestobase (presupuestobase_nombre, presupuestobase_descripcion, presupuestobase_activo) VALUES ('$presupuestoNombre', '$presupuestoDescripcion', 'A')";
	$base4->Execute($sql);
	$sql = "SELECT MAX(presupuestobase_id) FROM presupuestobase";
	$presupuestos=$base4->GetOne($sql);
	$respuesta["presupuesto"]=$presupuestos;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="IngresoPresupuesto"){
   	IngresoPresupuesto($json,$base4,$presupuestoNombre,$presupuestoDescripcion);
}

function agregarPartidaPresupuesto($json,$base4,$idPartida,$idPresupuesto){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "INSERT INTO presupuestobasepartida (presupuestobase_id, partida_codigo) VALUES ('$idPresupuesto', '$idPartida')";
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarPartidaPresupuesto"){
   	agregarPartidaPresupuesto($json,$base4,$idPartida,$idPresupuesto);
}

function borrarPartidaPresupuesto($json,$base4,$idPartida,$idPresupuesto){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM presupuestobasepartida WHERE presupuestobase_id = '$idPresupuesto' AND partida_codigo = '$idPartida'";
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto,$idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarPartidaPresupuesto"){
   	borrarPartidaPresupuesto($json,$base4,$idPartida,$idPresupuesto);
}

function modificaPresupuesto($json,$base4,$idPresupuesto,$presupuestoNombre,$presupuestoDescripcion,$presupuestoEstado){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE presupuestobase SET presupuestobase_nombre = '$presupuestoNombre', presupuestobase_descripcion= '$presupuestoDescripcion', presupuestobase_activo = '$presupuestoEstado' WHERE presupuestobase_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificaPresupuesto"){
   	modificaPresupuesto($json,$base4,$idPresupuesto,$presupuestoNombre,$presupuestoDescripcion,$presupuestoEstado);
}

function eliminarPresupuesto($json,$base4,$idPresupuesto){
	
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM presupuestobase WHERE presupuestobase_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestobasepartida WHERE presupuestobase_id = '$idPresupuesto' ";
	$base4->Execute($sql);
	$respuesta= array($idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarPresupuesto"){
   	eliminarPresupuesto($json,$base4,$idPresupuesto);
}

function IngresoPresupuestoCompleto($json,$base4,$proyectoCodigo,$presupuestobaseId,$presupuestoUf,$presupuestoFecha,$nombrePresupuesto){
	$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT MAX(presupuesto_version), presupuestoestado_id FROM presupuesto WHERE proyecto_codigo = '$proyectoCodigo' GROUP BY presupuesto_version";
	$presupuestoVersion=$base4->GetOne($sql);	
	$presupuestoVersion=$presupuestoVersion+1;
	
	////////////ingreso////////
		
	if($presupuestobaseId > 0 || $presupuestobaseId != ""){
				
		$sql = "INSERT INTO presupuesto (presupuesto_nombre, proyecto_codigo, presupuestobase_id, presupuesto_version, presupuesto_uf, presupuesto_fecha, presupuestoestado_id) 
			    VALUES ('$nombrePresupuesto', '$proyectoCodigo', '$presupuestobaseId', '$presupuestoVersion', '$presupuestoUf', '$presupuestoFecha', '1')";
		$base4->Execute($sql); 
	
		$sql = "SELECT MAX(presupuesto_id) FROM presupuesto";
		$presupuestos=$base4->GetOne($sql);
		
		$sql = "INSERT INTO obraspresupuesto (proyecto_codigo, presupuesto_id) 
			    VALUES ('$proyectoCodigo', $presupuestos)";
		$base4->Execute($sql);
		
		$sql="SELECT capitulo_id, presupuestocapitulo_id FROM presupuestocapitulo WHERE presupuesto_id = '$presupuestobaseId'";
		$resultado= $base4->Execute($sql);
	 	$cuenta_registros=$resultado->RecordCount();
	 	$results= $base4->GetArray($sql);
	 	
		if($cuenta_registros > 0){
    		for($x=0;$x<$cuenta_registros;$x++){
    			
    			$sql="INSERT INTO presupuestocapitulo(presupuesto_id, capitulo_id) VALUES ('$presupuestos', '".$results[$x][0]."')";
    			$base4->Execute($sql);
    			$sql="SELECT MAX(presupuestocapitulo_id) FROM presupuestocapitulo";
				$capituloId=$base4->GetOne($sql);
    			$sql="SELECT partida_id, presupuestopartida_partidacantidad, presupuestopartida_id FROM presupuestopartida WHERE presupuestocapitulo_id = '".$results[$x][1]."' AND presupuesto_id = '$presupuestobaseId'";
				$resultado2=$base4->Execute($sql);
			 	$cuenta_registros2=$resultado2->RecordCount();
			 	$results2= $base4->GetArray($sql);

			 	if($cuenta_registros2 > 0){
    				for($y=0;$y<$cuenta_registros2;$y++){
    					
						  $sql="INSERT INTO presupuestopartida(presupuesto_id, partida_id, 
						  presupuestopartida_partidacantidad, presupuestocapitulo_id) 
						  VALUES('$presupuestos', '".$results2[$y][0]."', '".$results2[$y][1]."', '$capituloId')";
						  $base4->Execute($sql);
						  $sql="SELECT MAX(presupuestopartida_id) FROM presupuestopartida";
						  $partidaId=$base4->GetOne($sql);
						  
						  $sql="SELECT presupuestorecursos_id, presupuestorecursos_partidacantidad, 
						  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
						  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida 
						  FROM presupuestorecursos WHERE partida_codigo = '".$results2[$y][2]."'";
						  $resultado3=$base4->Execute($sql);
						  $cuenta_registros3=$resultado3->RecordCount();
						  $results3= $base4->GetArray($sql);
						    		if($cuenta_registros3 > 0)	{
						    			for($z=0;$z<$cuenta_registros3;$z++){
						    				$sql="INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, 
						    				partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
						    				recurso_precio, presupuestorecursos_recursocantidad, 
						    				presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida) 
						    				VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results3[$z][1]."', 
						    				'".$results3[$z][2]."', '".$results3[$z][3]."', '".$results3[$z][4]."', 
						    				'".$results3[$z][5]."', '".$results3[$z][6]."', '".$results3[$z][7]."')";
						    				$base4->Execute($sql);
						    				$sql="SELECT MAX(presupuestorecursos_id) FROM presupuestorecursos";
						 					$recursoId=$base4->GetOne($sql);
						 					
						 					$sql="SELECT presupuestorecursos_id2, presupuestorecursos_partidacantidad, 
						 					recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
						 					 presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
						 					 FROM presupuestorecursos2 WHERE recurso_idpadre = '".$results3[$z][0]."'";
						  					$resultado4=$base4->Execute($sql);
						  					$cuenta_registros4=$resultado4->RecordCount();
						  					$results4= $base4->GetArray($sql);
						  							 if($cuenta_registros4 > 0)	{
						    							for($r=0;$r<$cuenta_registros4;$r++){
						    								$sql="INSERT INTO presupuestorecursos2 (presupuesto_id, capitulo_codigo, 
										    				partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
										    				recurso_precio, presupuestorecursos_recursocantidad, 
										    				presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
										    				VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results4[$r][1]."', 
										    				'".$results4[$r][2]."', '".$results4[$r][3]."', '".$results4[$r][4]."', 
										    				'".$results4[$r][5]."', '".$results4[$r][6]."', '".$results4[$r][7]."', '$recursoId')";
										    				$base4->Execute($sql);
										    				$sql="SELECT MAX(presupuestorecursos_id2) FROM presupuestorecursos2";
						 									$recursoId2=$base4->GetOne($sql);
						 									
						 									$sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
						 									recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
						 									presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
						 					 				FROM presupuestorecursos3 WHERE recurso_idpadre = '".$results4[$r][0]."'";
						 									$resultado5=$base4->Execute($sql);
										  					$cuenta_registros5=$resultado5->RecordCount();
										  					$results5= $base4->GetArray($sql);
												  					if($cuenta_registros5 > 0)	{
								    									 for($s=0;$s<$cuenta_registros5;$s++){
								    									 	$sql="INSERT INTO presupuestorecursos3 (presupuesto_id, capitulo_codigo, 
														    				partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
														    				recurso_precio, presupuestorecursos_recursocantidad, 
														    				presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
														    				VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results5[$s][1]."', 
														    				'".$results5[$s][2]."', '".$results5[$s][3]."', '".$results5[$s][4]."', 
														    				'".$results5[$s][5]."', '".$results5[$s][6]."', '".$results5[$s][7]."', '$recursoId2')";
														    				$base4->Execute($sql);
								    									 	
								    									 }
												  					}						    								
						    							}						    							
						  							 }						 					
						    			}						    					
						    	   }    					
    				}
			 	}	    			
			 	
    		}	
    	}
	}
	else{
		$sql = "INSERT INTO presupuesto (presupuesto_nombre, proyecto_codigo, presupuestobase_id, presupuesto_version, presupuesto_uf, presupuesto_fecha, presupuestoestado_id) 
			    VALUES ('$nombrePresupuesto', '$proyectoCodigo', '$presupuestobaseId', '$presupuestoVersion', '$presupuestoUf', '$presupuestoFecha', '1')";
		$base4->Execute($sql); 
		$sql = "SELECT MAX(presupuesto_id) FROM presupuesto";
		$presupuestos=$base4->GetOne($sql);   
	}
	///////////////////////////
	$respuesta["presupuesto"]=$presupuestos;	
	echo $json->encode($respuesta);
}

if ($id_funcion=="IngresoPresupuestoCompleto"){
   	IngresoPresupuestoCompleto($json,$base4,$proyectoCodigo,$presupuestobaseId,$presupuestoUf,$presupuestoFecha,$nombrePresupuesto);
}

function ModificaPresupuestoCompleto($json,$base4,$proyectoCodigo,$idPresupuesto,$presupuestoVersion,$presupuestoUf){
	$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE presupuesto SET proyecto_codigo = '$proyectoCodigo', presupuesto_version = '$presupuestoVersion', presupuesto_uf = '$presupuestoUf' WHERE presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	//$respuesta["presupuesto"]=$presupuestos;	  
	
	$sql = "UPDATE obraspresupuesto SET proyecto_codigo = $proyectoCodigo 
			WHERE  presupuesto_id = $idPresupuesto";
		$base4->Execute($sql);
	  
    echo $json->encode($respuesta);
}

if ($id_funcion=="ModificaPresupuestoCompleto"){
   	ModificaPresupuestoCompleto($json,$base4,$proyectoCodigo,$idPresupuesto,$presupuestoVersion,$presupuestoUf);
}

function EliminaPresupuestoCompleto($json,$base4,$idPresupuesto){
	$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestorecursos WHERE presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$sql = "DELETE FROM obraspresupuesto WHERE presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	//$respuesta["presupuesto"]=$presupuestos;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="EliminaPresupuestoCompleto"){
   	EliminaPresupuestoCompleto($json,$base4,$idPresupuesto);
}


function cambiarFactorRecMedida($json,$base4,$valorFactor,$idRecurso,$idPartida,$valor){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE partidarecurso SET partidarecurso_rendimiento = '$valorFactor' WHERE recurso_codigo = '$idRecurso' AND partida_codigo = '$idPartida'";
	$base4->Execute($sql);
	$respuesta= array($idPartida,$valor);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarFactorRecMedida"){
   	cambiarFactorRecMedida($json,$base4,$valorFactor,$idRecurso,$idPartida,$valor);
}

function cambiarPrecioRecurso($json,$base2,$valorPrecio,$idRecurso,$idPartida,$valor){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE recurso SET recurso_precio = '$valorPrecio' WHERE recurso_id = '$idRecurso'";
	$base2->Execute($sql);
	$respuesta= array($idPartida,$valor);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarPrecioRecurso"){
   	cambiarPrecioRecurso($json,$base2,$valorPrecio,$idRecurso,$idPartida,$valor);
}

function guardarPresupuestoRecurso($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto,$opcion,$pagina){
	//$respuesta= array();
	//$base4->debug=true;
	///////////////////////////////////////////////RECURSOS////////////////////////////////////////////////////////
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql="UPDATE presupuestopartida SET presupuestopartida_partidacantidad = '$cantidad' WHERE presupuestopartida_id = '$idPartida'";
    $base4->Execute($sql);	

	$respuesta= array($idCapitulo,$idPresupuesto,$opcion,$idPartida,$cantidad,$pagina);	   
    echo $json->encode($respuesta);
}

if ($id_funcion=="guardarPresupuestoRecurso"){
   	guardarPresupuestoRecurso($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto,$opcion,$pagina);
}

function cambiarFactorPresupuesto($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor,$pagina,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    if($raiz==1){ $sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento_perdida FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'"; }
	if($raiz==2){ $sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento_perdida FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'"; }
    if($raiz==3){ $sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento_perdida FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = '$idRecurso'"; }
	$cantidadPartida=$base4->GetRow($sql);
	
	$recursoCantidad = $cantidadPartida[0] * ($cantidad + $cantidadPartida[1]);
	
	if($raiz==1){ $sql = "UPDATE presupuestorecursos "; }
	if($raiz==2){ $sql = "UPDATE presupuestorecursos2 "; }
	if($raiz==3){ $sql = "UPDATE presupuestorecursos3 "; }
	$sql.= "SET presupuestorecursos_recursocantidad = '$recursoCantidad', presupuestorecursos_rendimiento= '$cantidad' WHERE ";
	if($raiz==1){ $sql.= "presupuestorecursos_id = '$idRecurso'"; }
	if($raiz==2){ $sql.= "presupuestorecursos_id2 = '$idRecurso'"; }
	if($raiz==3){ $sql.= "presupuestorecursos_id3 = '$idRecurso'"; }
	$base4->Execute($sql);
	
	if($raiz==2){ $sql="SELECT recurso_idpadre FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'"; 
			      $idRecurso=$base4->GetOne($sql);			
	}
	if($raiz==3){ $sql="SELECT recurso_idpadre FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = '$idRecurso'"; 
				  $idRecurso=$base4->GetOne($sql);			
	}
	
	$respuesta= array($idPartida,$valor,$pagina,$raiz,$idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarFactorPresupuesto"){
   	cambiarFactorPresupuesto($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor,$pagina,$raiz);
}

function cambiarFactorPresupuestoPerd($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor,$pagina,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);

	if($raiz==1){ $sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'"; }
	if($raiz==2){ $sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'"; }
    if($raiz==3){ $sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = '$idRecurso'"; }
	$cantidadPartida=$base4->GetRow($sql);	
	
	$recursoCantidad = $cantidadPartida[0] * ($cantidad + $cantidadPartida[1]);
	
	if($raiz==1){ $sql = "UPDATE presupuestorecursos "; }
	if($raiz==2){ $sql = "UPDATE presupuestorecursos2 "; }
	if($raiz==3){ $sql = "UPDATE presupuestorecursos3 "; }
	$sql.= "SET presupuestorecursos_recursocantidad = '$recursoCantidad', presupuestorecursos_rendimiento_perdida= '$cantidad' WHERE ";
	if($raiz==1){ $sql.= "presupuestorecursos_id = '$idRecurso'"; }
	if($raiz==2){ $sql.= "presupuestorecursos_id2 = '$idRecurso'"; }
	if($raiz==3){ $sql.= "presupuestorecursos_id3 = '$idRecurso'"; }
	$base4->Execute($sql);
	
    if($raiz==2){ $sql="SELECT recurso_idpadre FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'"; 
			      $idRecurso=$base4->GetOne($sql);			
	}
	if($raiz==3){ $sql="SELECT recurso_idpadre FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = '$idRecurso'"; 
				  $idRecurso=$base4->GetOne($sql);			
	}

	$respuesta= array($idPartida,$valor,$pagina,$raiz,$idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarFactorPresupuestoPerd"){
   	cambiarFactorPresupuestoPerd($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor,$pagina,$raiz);
}


function cambiarValorPresupuesto($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor,$pagina,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
    //$base4->SetFetchMode(ADODB_FETCH_NUM);
    if($raiz==1){
    $sql="SELECT recurso_id, cargo_id FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso' AND presupuesto_id = '$presupuestoId'";
    }
	if($raiz==2){
    $sql="SELECT recurso_id, cargo_id FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso' AND presupuesto_id = '$presupuestoId'";
    }
	if($raiz==3){
    $sql="SELECT recurso_id, cargo_id FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = '$idRecurso' AND presupuesto_id = '$presupuestoId'";
    }
    $recursoId=$base4->GetRow($sql);
    
	if($recursoId['recurso_id'] >= 100000){ $opcion=1; $idRec=$recursoId['recurso_id']; }
    if($recursoId['cargo_id'] > 0){ $opcion=2; $idRec=$recursoId['cargo_id']; }
		if($opcion==1){
	    	$sql = "UPDATE presupuestorecursos SET recurso_precio = '$cantidad' WHERE recurso_id = '$idRec' AND presupuesto_id = '$presupuestoId'"; 
			$base4->Execute($sql);
			$sql = "UPDATE presupuestorecursos2 SET recurso_precio = '$cantidad' WHERE recurso_id = '$idRec' AND presupuesto_id = '$presupuestoId'"; 
			$base4->Execute($sql);
			$sql = "UPDATE presupuestorecursos3 SET recurso_precio = '$cantidad' WHERE recurso_id = '$idRec' AND presupuesto_id = '$presupuestoId'"; 
			$base4->Execute($sql);
		}
		if($opcion==2){
	    	$sql = "UPDATE presupuestorecursos SET recurso_precio = '$cantidad' WHERE cargo_id = '$idRec' AND presupuesto_id = '$presupuestoId'"; 
			$base4->Execute($sql);
			$sql = "UPDATE presupuestorecursos2 SET recurso_precio = '$cantidad' WHERE cargo_id = '$idRec' AND presupuesto_id = '$presupuestoId'"; 
			$base4->Execute($sql);
			$sql = "UPDATE presupuestorecursos3 SET recurso_precio = '$cantidad' WHERE cargo_id = '$idRec' AND presupuesto_id = '$presupuestoId'"; 
			$base4->Execute($sql);
		}
		
if($raiz==2){ $sql="SELECT recurso_idpadre FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'"; 
			  $idRecurso=$base4->GetOne($sql);			
	}
if($raiz==3){ $sql="SELECT recurso_idpadre FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = '$idRecurso'"; 
				  $idRecurso=$base4->GetOne($sql);			
	}	
	
	$respuesta= array($idPartida,$valor,$pagina,$raiz,$idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValorPresupuesto"){
   	cambiarValorPresupuesto($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor,$pagina,$raiz);
}

function cambiarFactorObraManoMedida($json,$base4,$valorFactor,$idRecurso,$idPartida,$valor){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE partidarecurso SET partidarecurso_rendimiento = '$valorFactor' WHERE cargo_codigo = '$idRecurso' AND partida_codigo = '$idPartida'";
	$base4->Execute($sql);
	$respuesta= array($idPartida,$valor);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarFactorObraManoMedida"){
   	cambiarFactorObraManoMedida($json,$base4,$valorFactor,$idRecurso,$idPartida,$valor);
}

function cambiarFactorPresupuesto2($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT presupuestorecursos_partidacantidad FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'";
	$cantidadPartida=$base4->GetOne($sql);
	$recursoCantidad = $cantidadPartida * $cantidad;
	$sql = "UPDATE presupuestorecursos SET presupuestorecursos_recursocantidad = '$recursoCantidad', presupuestorecursos_rendimiento = '$cantidad' WHERE presupuestorecursos_id = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idPartida,$valor);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarFactorPresupuesto2"){
   	cambiarFactorPresupuesto2($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor);
}

function cambiarPrecioManoObra($json,$base3,$valorPrecio,$idRecurso,$idPartida,$valor){
	//$respuesta= array();
	//$base3->debug=true;
    $base3->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE cargos SET cargos_sueldobase = '$valorPrecio' WHERE cargos_codigo = '$idRecurso'";
	$base3->Execute($sql);
	$respuesta= array($idPartida,$valor);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarPrecioManoObra"){
   	cambiarPrecioManoObra($json,$base3,$valorPrecio,$idRecurso,$idPartida,$valor);
}

function cambiarValorPresupuesto2($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE presupuestorecursos SET recurso_precio = '$cantidad' WHERE presupuestorecursos_id = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idPartida,$valor);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValorPresupuesto2"){
   	cambiarValorPresupuesto2($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$valor);
}


function ingresarPartidaPresu($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto){
	//$respuesta= array();
	//$base4->debug=true;
	///////////////////////////////////////////////RECURSOS////////////////////////////////////////////////////////
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	
    $sql="INSERT INTO presupuestopartida (presupuesto_id, partida_id, presupuestopartida_partidacantidad, presupuestocapitulo_id) 
    VALUES ('$idPresupuesto', '$idPartida', '$cantidad', '$idCapitulo')";
    $base4->Execute($sql);	
	
	$respuesta= array($idCapitulo,$idPresupuesto,$idPartida,$cantidad);	   
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarPartidaPresu"){
   	ingresarPartidaPresu($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto);
}
  
function borrarPartidaPresu($json,$base4,$idPartida,$idPresupuesto,$pagina){
	//$respuesta= array();
	//$base4->debug=true;
	
	$sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id) AS FIELD_1
		  FROM ".PREFIJO."LOGOBR.detallesolicitudmaterial
		  JOIN presupuestorecursos ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = presupuestorecursos.presupuestorecursos_id)
		  WHERE ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 1 AND 
		  presupuestorecursos.partida_codigo = $idPartida
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
	$cantidad=$base4->GetOne($sql);
	
	$sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id) AS FIELD_1
		  FROM ".PREFIJO."LOGOBR.detallesolicitudmaterial
		  JOIN presupuestorecursos2 ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = presupuestorecursos2.presupuestorecursos_id2)
		  WHERE ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 2 AND 
		  presupuestorecursos2.partida_codigo = $idPartida
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
	$cantidad2=$base4->GetOne($sql);
	
	$sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id) AS FIELD_1
		  FROM ".PREFIJO."LOGOBR.detallesolicitudmaterial
		  JOIN presupuestorecursos3 ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = presupuestorecursos3.presupuestorecursos_id3)
		  WHERE ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 3 AND 
		  presupuestorecursos3.partida_codigo = $idPartida
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
	$cantidad3=$base4->GetOne($sql);
	
	$sql=" SELECT 
			  COUNT(`".PREFIJO."LOGOBR`.`manoobra`.manoobra_id)
			FROM
			  `".PREFIJO."LOGOBR`.`manoobra`
			WHERE
			  `".PREFIJO."LOGOBR`.`manoobra`.presupuestopartida_id = $idPartida";
	$cantidad4=$base4->GetOne($sql);
	
	$sql="SELECT 
			  COUNT(`".PREFIJO."LOGOBR`.`subcontratopartida`.subcontratopartida_id)
			FROM
			  `".PREFIJO."LOGOBR`.`subcontratopartida`
			WHERE
			  `".PREFIJO."LOGOBR`.`subcontratopartida`.presupuestopartida_id = $idPartida";
	$cantidad5=$base4->GetOne($sql);
	
	$sql="SELECT 
			  COUNT(`".PREFIJO."LOGOBR`.`estadopagoF`.estadopagoF_id)
			FROM
			  `".PREFIJO."LOGOBR`.`estadopagoF`
			WHERE
			  `".PREFIJO."LOGOBR`.`estadopagoF`.presupuestopartida_id = $idPartida";
	$cantidad6=$base4->GetOne($sql);
	
	$cantidadFinal = $cantidad + $cantidad2 + $cantidad3 + $cantidad4 + $cantidad5 + $cantidad6;
	
	if($cantidadFinal == 0){
	$op=0;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM presupuestopartida WHERE presupuestopartida_id = '$idPartida'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestorecursos WHERE partida_codigo = '$idPartida'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestorecursos2 WHERE partida_codigo = '$idPartida'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestorecursos3 WHERE partida_codigo = '$idPartida'";
	$base4->Execute($sql);
	}
	else{
	$op=1;	
	}
	
	$respuesta= array($idPresupuesto,$idPartida,$pagina,$op);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarPartidaPresu"){
   	borrarPartidaPresu($json,$base4,$idPartida,$idPresupuesto,$pagina);
}  

function ingresarRecursoPresu($json,$base4,$base2,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida,$tipo){
	//$respuesta= array();
	//$base4->debug=true;
	//$base2->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	//$sql = "SELECT presupuestopartida_partidacantidad FROM presupuestopartida WHERE presupuestopartida_id = '$idPartida'";
	$cantidadPartida=1;
	if($tipo==1){		
		$sql="SELECT COUNT(recurso_id) FROM presupuestorecursos WHERE recurso_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";	
		$recursoExiste=$base4->GetOne($sql);
		if($recursoExiste==0){	
			$sql = "SELECT recurso_precio FROM recurso WHERE recurso_id = '$idRecurso'";
			$recursoPrecio=$base2->GetOne($sql);
		}
		else{
			$sql="SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";	
			$recursoPrecio=$base4->GetOne($sql);
		}	
	}
	else{
	$recursoPrecio=0;	
	}
	$recursoCantidad = $cantidadPartida * $cantidad;
	$sql = "INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, presupuestorecursos_rendimiento) 
		    VALUES('$idPresupuesto', '$idCapitulo', '$idPartida', '$cantidadPartida', '$idRecurso', '0', '$recursoPrecio', '$recursoCantidad', '$cantidad')";
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto,$idPartida,$idCapitulo);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarRecursoPresu"){
   	ingresarRecursoPresu($json,$base4,$base2,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida,$tipo);
}
  
function borrarRecursoPresu($json,$base4,$idRecurso,$idPartida,$pagina,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    
    $sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  FROM ".PREFIJO."LOGOBR.detallesolicitudmaterial
		  LEFT OUTER JOIN presupuestorecursos ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = presupuestorecursos.presupuestorecursos_id)
		  WHERE
		  ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 1 AND 
		  ".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = $idRecurso 
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
    $cantidad=$base4->GetOne($sql);
    
    $sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  FROM presupuestorecursos2
		  INNER JOIN ".PREFIJO."LOGOBR.detallesolicitudmaterial ON (presupuestorecursos2.presupuestorecursos_id2 = ".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id)
		  WHERE
		  ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 2 AND 
		  presupuestorecursos2.presupuestorecursos_id2 = $idRecurso 
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
    $cantidad2=$base4->GetOne($sql);
    
    $sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  FROM presupuestorecursos3
		  INNER JOIN ".PREFIJO."LOGOBR.detallesolicitudmaterial ON (presupuestorecursos3.presupuestorecursos_id3 = ".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id)
		  WHERE
		  ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 3 AND 
		  presupuestorecursos3.presupuestorecursos_id3 = $idRecurso 
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
    $cantidad3=$base4->GetOne($sql);
    
    $cantidadFin = $cantidad +$cantidad2 + $cantidad3; 
    
    if($cantidadFin == 0){
    $op=0;
    if($raiz==1){    	   	

	    	$sql="SELECT presupuestorecursos_id2 FROM presupuestorecursos2 WHERE recurso_idpadre = '$idRecurso'";
	    	$resultado= $base4->Execute($sql);
			$cuenta_registros=$resultado->RecordCount();
	    	$results=$base4->GetArray($sql);
	    	 
	    	if($cuenta_registros > 0){
	    		for($x=0;$x<$cuenta_registros;$x++){
	    			
	    			$sql="DELETE FROM presupuestorecursos3 WHERE recurso_idpadre = ".$results[$x][0];
	    			$base4->Execute($sql);    			
	    			$sql="DELETE FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = ".$results[$x][0];
	    			$base4->Execute($sql);
	    		}	
	    	}		
		
	    	$sql="SELECT recurso_idpadre FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = ".$idRecurso;
		    $idRecurso2=$base4->GetOne($sql);
	    	$sql="DELETE FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'";
	    	$base4->Execute($sql);
	    	$idRecurso=$idRecurso;

    	
    	$respuesta= array($idPartida,0,$pagina,$raiz,$idRecurso,$op);	    
	    echo $json->encode($respuesta);
    }
    
	if($raiz==2){
	    	    	$sql="DELETE FROM presupuestorecursos3 WHERE recurso_idpadre = ".$idRecurso;
	    			$base4->Execute($sql);	    					
	    			$sql="SELECT recurso_idpadre FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = ".$idRecurso;
	    			$idRecurso2=$base4->GetOne($sql);
	    			$sql="DELETE FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = ".$idRecurso;
	    			$base4->Execute($sql);
	    			$idRecurso=$idRecurso2;
	
		$respuesta= array($idPartida,0,$pagina,$raiz,$idRecurso,$op);	    
	    echo $json->encode($respuesta);		
	} 

	if($raiz==3){			 
	    			 
		$sql="SELECT recurso_idpadre FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = ".$idRecurso;
	    $idRecurso2=$base4->GetOne($sql);
		$sql="DELETE FROM presupuestorecursos3 WHERE presupuestorecursos_id3 = ".$idRecurso;
	    $base4->Execute($sql);
	    $idRecurso=$idRecurso2;
	    
		$respuesta= array($idPartida,0,$pagina,$raiz,$idRecurso,$op);	    
	    echo $json->encode($respuesta);
		
	} 
	
    }
    else{   	
    	$op=1;
    	$respuesta= array($idPartida,0,$pagina,$raiz,$idRecurso,$op);	    
	    echo $json->encode($respuesta);
    }
}



if ($id_funcion=="borrarRecursoPresu"){
   	borrarRecursoPresu($json,$base4,$idRecurso,$idPartida,$pagina,$raiz);
}    

function ingresarManoObraPresu($json,$base4,$base3,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida){
	//$respuesta= array();
	//$base4->debug=true;
	//$base2->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	//$sql = "SELECT presupuestorecursos_partidacantidad FROM presupuestorecursos WHERE presupuesto_id = '$idPresupuesto' AND capitulo_codigo = '$idCapitulo' AND partida_codigo = '$idPartida'";
	$cantidadPartida=1;
	$sql = "SELECT cargos_sueldobase FROM cargos WHERE cargos_codigo = '$idRecurso'";
	$recursoPrecio=$base3->GetOne($sql);
	$recursoCantidad = $cantidadPartida * $cantidad;
	$sql = "INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, partida_codigo, presupuestorecursos_partidacantidad,
	recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, presupuestorecursos_rendimiento) 
	VALUES('$idPresupuesto', '$idCapitulo', '$idPartida', '$cantidadPartida', '0', '$idRecurso', '$recursoPrecio'
	, '$recursoCantidad', '$cantidad')";
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto,$idPartida,$idCapitulo);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarManoObraPresu"){
   	ingresarManoObraPresu($json,$base4,$base3,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida);
}

function borrarManoObraPresu($json,$base4,$idPresupuestoRecursos,$idPartida){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM presupuestorecursos WHERE presupuestorecursos_id = '$idPresupuestoRecursos' ";
	$base4->Execute($sql);
	$respuesta= array($idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarManoObraPresu"){
   	borrarManoObraPresu($json,$base4,$idPresupuestoRecursos,$idPartida);
}    

function ingresarRecursoSubPresu($json,$base4,$base2,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida,$idRecursoPadreUnica,$raiz,$tipo){
	//$respuesta= array();
	//$base4->debug=true;
	//$base2->debug=true;
	$base4->SetFetchMode(ADODB_FETCH_NUM);
	
	$raiz=$raiz+1;     
    $cantidadRecurs=1;
	if($tipo==1){		
		$sql="SELECT COUNT(recurso_id) FROM presupuestorecursos WHERE recurso_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";	
		$recursoExiste=$base4->GetOne($sql);
		if($recursoExiste==0){	
			$sql = "SELECT recurso_precio FROM recurso WHERE recurso_id = '$idRecurso'";
			$recursoPrecio=$base2->GetOne($sql);
		}
		else{
			$sql="SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";	
			$recursoPrecio=$base4->GetOne($sql);
		}	
	}
    else{
    $recursoPrecio=0;
    }
	$recursoCantidad = $cantidadRecurs * $cantidad;	
	
	$sql="INSERT INTO presupuestorecursos".$raiz." (presupuesto_id, capitulo_codigo, partida_codigo,
	presupuestorecursos_partidacantidad, recurso_id, cargo_id, recurso_precio, 
	presupuestorecursos_recursocantidad, presupuestorecursos_rendimiento, recurso_idpadre) VALUES ('$idPresupuesto', '$idCapitulo', '$idPartida', 
	'$cantidadRecurs', '$idRecurso', '0', '$recursoPrecio', '$recursoCantidad', '$cantidad', '$idRecursoPadreUnica')";	
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto,$idPartida,$idCapitulo,$idRecursoPadreUnica,$idRecursoPadreUnica,$raiz);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarRecursoSubPresu"){
   	ingresarRecursoSubPresu($json,$base4,$base2,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida,$idRecursoPadreUnica,$raiz,$tipo);
}

function ingresarManoObraSubPresu($json,$base4,$base2,$base3,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida,$idRecursoPadreUnica,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
	//$base2->debug=true;
	$base4->SetFetchMode(ADODB_FETCH_NUM);
    
	$raiz=$raiz+1; 
    $cantidadRecurs=1;
       
    $sql="SELECT cargos_sueldobase FROM cargos WHERE cargos_codigo = '$idRecurso'";
    $recursoPrecio=$base3->GetOne($sql);
    
	$recursoCantidad = $cantidadRecurs * $cantidad;
	
	$sql="INSERT INTO presupuestorecursos".$raiz." (presupuesto_id, capitulo_codigo, partida_codigo,
	presupuestorecursos_partidacantidad, recurso_id, cargo_id, recurso_precio, 
	presupuestorecursos_recursocantidad, presupuestorecursos_rendimiento, recurso_idpadre) VALUES ('$idPresupuesto', '$idCapitulo', '$idPartida', 
	'$cantidadRecurs', 0, '$idRecurso', '$recursoPrecio', '$cantidad', '$cantidad', '$idRecursoPadreUnica')";	
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto,$idPartida,$idCapitulo,$idRecursoPadreUnica,$idRecursoPadreUnica,$raiz);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarManoObraSubPresu"){
   	ingresarManoObraSubPresu($json,$base4,$base2,$base3,$idRecurso,$cantidad,$idCapitulo,$idPresupuesto,$idPartida,$idRecursoPadreUnica,$raiz);
}

function cambiarFactorPresupuesto3($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$idRecursoPadre,$idRecursoUnico,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento_perdida FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'";
	$cantidadPartida=$base4->GetRow($sql);
	$recursoCantidad = $cantidadPartida[0] * ($cantidad + $cantidadPartida[1]);
	$sql = "UPDATE presupuestorecursos SET presupuestorecursos_recursocantidad = '$recursoCantidad', presupuestorecursos_rendimiento= '$cantidad' WHERE presupuestorecursos_id = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idPartida,$idRecursoPadre,$raiz,$idRecursoUnico);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarFactorPresupuesto3"){
   	cambiarFactorPresupuesto3($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$idRecursoPadre,$idRecursoUnico,$raiz);
}

function cambiarFactorPresupuesto3Perd($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$idRecursoPadre,$idRecursoUnico,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT presupuestorecursos_partidacantidad, presupuestorecursos_rendimiento FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'";
	$cantidadPartida=$base4->GetRow($sql);
	$recursoCantidad = $cantidadPartida[0] * ($cantidad + $cantidadPartida[1]);
	$sql = "UPDATE presupuestorecursos SET presupuestorecursos_recursocantidad = '$recursoCantidad', presupuestorecursos_rendimiento_perdida= '$cantidad' WHERE presupuestorecursos_id = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idPartida,$idRecursoPadre,$raiz,$idRecursoUnico);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarFactorPresupuesto3Perd"){
   	cambiarFactorPresupuesto3Perd($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$idRecursoPadre,$idRecursoUnico,$raiz);
}

function cambiarValorPresupuesto3($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$idRecursoPadre,$idRecursoUnico,$raiz){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE presupuestorecursos SET recurso_precio = '$cantidad' WHERE presupuestorecursos_id = '$idRecurso'";
	$base4->Execute($sql);
	$respuesta= array($idPartida,$idRecursoPadre,$raiz,$idRecursoUnico);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValorPresupuesto3"){
   	cambiarValorPresupuesto3($json,$base4,$idPartida,$cantidad,$idRecurso,$presupuestoId,$idRecursoPadre,$idRecursoUnico,$raiz);
}

function ingresarCapituloPresu($json,$base4,$idCapitulo,$idPresupuesto){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT max(presupuestocapitulo_orden)+1 FROM presupuestocapitulo WHERE presupuesto_id = '$idPresupuesto'";
	$ultimo_orden = $base4->GetOne($sql);
	
	
	$sql = "INSERT INTO presupuestocapitulo (presupuesto_id, capitulo_id,presupuestocapitulo_orden) VALUES('$idPresupuesto', '$idCapitulo','$ultimo_orden')";
	$base4->Execute($sql);
	$respuesta= array($idPresupuesto);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarCapituloPresu"){
   	ingresarCapituloPresu($json,$base4,$idCapitulo,$idPresupuesto);
}

function borrarCapituloPresupuesto($json,$base4,$idCapitulo,$idPresupuesto,$pagina){
	//$respuesta= array();
	//$base4->debug=true;
    
	$sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id) AS FIELD_1
		  FROM ".PREFIJO."LOGOBR.detallesolicitudmaterial
		  JOIN presupuestorecursos ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = presupuestorecursos.presupuestorecursos_id)
		  WHERE ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 1 AND 
		  presupuestorecursos.capitulo_codigo = $idCapitulo
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
	$cantidad=$base4->GetOne($sql);
	
	$sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id) AS FIELD_1
		  FROM ".PREFIJO."LOGOBR.detallesolicitudmaterial
		  JOIN presupuestorecursos2 ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = presupuestorecursos2.presupuestorecursos_id2)
		  WHERE ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 2 AND 
		  presupuestorecursos2.capitulo_codigo = $idCapitulo
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
	$cantidad2=$base4->GetOne($sql);
	
	$sql="SELECT COUNT(".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id) AS FIELD_1
		  FROM ".PREFIJO."LOGOBR.detallesolicitudmaterial
		  JOIN presupuestorecursos3 ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = presupuestorecursos3.presupuestorecursos_id3)
		  WHERE ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_raiz = 3 AND 
		  presupuestorecursos3.capitulo_codigo = $idCapitulo
		  GROUP BY ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id";
	$cantidad3=$base4->GetOne($sql);
	
	$sql="SELECT 
			  COUNT(".PREFIJO."LOGOBR.manoobra.manoobra_id) AS FIELD_1
			FROM
			  `presupuestopartida`
			  INNER JOIN ".PREFIJO."LOGOBR.manoobra ON (`presupuestopartida`.presupuestopartida_id = ".PREFIJO."LOGOBR.manoobra.presupuestopartida_id)
			  INNER JOIN `presupuestocapitulo` ON (`presupuestopartida`.presupuestocapitulo_id = `presupuestocapitulo`.presupuestocapitulo_id)
			WHERE
			  `presupuestocapitulo`.presupuestocapitulo_id = $idCapitulo";
	$cantidad4=$base4->GetOne($sql);
	
	$sql="SELECT 
			  COUNT(".PREFIJO."LOGOBR.subcontratopartida.subcontratopartida_id) AS FIELD_1
			FROM
			  `presupuestopartida`
			  INNER JOIN ".PREFIJO."LOGOBR.subcontratopartida ON (`presupuestopartida`.presupuestopartida_id = ".PREFIJO."LOGOBR.subcontratopartida.presupuestopartida_id)
			  INNER JOIN `presupuestocapitulo` ON (`presupuestopartida`.presupuestocapitulo_id = `presupuestocapitulo`.presupuestocapitulo_id)
			WHERE
			  `presupuestocapitulo`.presupuestocapitulo_id = $idCapitulo";
	$cantidad5=$base4->GetOne($sql);
	
	$sql="SELECT 
			  COUNT(".PREFIJO."LOGOBR.estadopagoF.estadopagoF_id) AS FIELD_1
			FROM
			  `presupuestocapitulo`
			  INNER JOIN `presupuestopartida` ON (`presupuestocapitulo`.presupuestocapitulo_id = `presupuestopartida`.presupuestocapitulo_id)
			  INNER JOIN ".PREFIJO."LOGOBR.estadopagoF ON (`presupuestopartida`.presupuestopartida_id = ".PREFIJO."LOGOBR.estadopagoF.presupuestopartida_id)
			WHERE
			  `presupuestocapitulo`.presupuestocapitulo_id =  $idCapitulo";
	$cantidad6=$base4->GetOne($sql);
	
	
	$cantidadFinal = $cantidad + $cantidad2 + $cantidad3 + $cantidad4 + $cantidad5 + $cantidad6;
	
	if($cantidadFinal == 0){
	$op=0;
	$base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM presupuestocapitulo WHERE presupuestocapitulo_id = '$idCapitulo'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestopartida WHERE presupuestocapitulo_id = '$idCapitulo'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestorecursos WHERE capitulo_codigo = '$idCapitulo'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestorecursos2 WHERE capitulo_codigo = '$idCapitulo'";
	$base4->Execute($sql);
	$sql = "DELETE FROM presupuestorecursos3 WHERE capitulo_codigo = '$idCapitulo'";
	$base4->Execute($sql);
	}
	else {
		$op=1;
	}
	$respuesta= array($idPresupuesto,$pagina,$op);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarCapituloPresupuesto"){
   	borrarCapituloPresupuesto($json,$base4,$idCapitulo,$idPresupuesto,$pagina);
}

function ingresarCapituloPresuExis($json,$base4,$idCapitulo,$idPresupuesto,$idPresupuestoUn){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    
    $presupuestos=$idPresupuesto;
    
    $sql="INSERT INTO presupuestocapitulo (presupuesto_id, capitulo_id) VALUES ('$presupuestos', '$idCapitulo')";
    $base4->Execute($sql);
    //print $sql;
    $sql="SELECT MAX(presupuestocapitulo_id) FROM presupuestocapitulo";
	$capituloId=$base4->GetOne($sql);
    
    $sql="SELECT partida_id, presupuestopartida_partidacantidad, presupuestopartida_id FROM presupuestopartida WHERE presupuestocapitulo_id = '$idPresupuestoUn'";
	$resultado2=$base4->Execute($sql);
	$cuenta_registros2=$resultado2->RecordCount();
	$results2= $base4->GetArray($sql);

			 	if($cuenta_registros2 > 0){
    				for($y=0;$y<$cuenta_registros2;$y++){
    					
						  $sql="INSERT INTO presupuestopartida(presupuesto_id, partida_id, 
						  presupuestopartida_partidacantidad, presupuestocapitulo_id) 
						  VALUES('$presupuestos', '".$results2[$y][0]."', '".$results2[$y][1]."', '$capituloId')";
						  $base4->Execute($sql);
						  $sql="SELECT MAX(presupuestopartida_id) FROM presupuestopartida";
						  $partidaId=$base4->GetOne($sql);
						  
						  $sql="SELECT presupuestorecursos_id, presupuestorecursos_partidacantidad, 
						  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
						  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida 
						  FROM presupuestorecursos WHERE partida_codigo = '".$results2[$y][2]."'";
						  $resultado3=$base4->Execute($sql);
						  $cuenta_registros3=$resultado3->RecordCount();
						  $results3= $base4->GetArray($sql);
						    		if($cuenta_registros3 > 0)	{
						    			for($z=0;$z<$cuenta_registros3;$z++){
						    				$sql="SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results3[$z][2]." AND presupuesto_id = '$presupuestos' 
												  UNION
												  SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results3[$z][2]." AND presupuesto_id = '$presupuestos' 
												  UNION
												  SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results3[$z][2]." AND presupuesto_id = '$presupuestos'";
						    				$resul=$base4->Execute($sql);
						  					$cuentaPrecioRec=$resul->RecordCount();
											$precioRecurso= $base4->GetOne($sql);
						    				if($cuentaPrecioRec == 0){ $precioRecurso=$results3[$z][2]; }
						    				
						    				$sql="INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, 
						    				partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
						    				recurso_precio, presupuestorecursos_recursocantidad, 
						    				presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida) 
						    				VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results3[$z][1]."', 
						    				'".$results3[$z][2]."', '".$results3[$z][3]."', '$precioRecurso', 
						    				'".$results3[$z][5]."', '".$results3[$z][6]."', '".$results3[$z][7]."')";
						    				$base4->Execute($sql);
						    				$sql="SELECT MAX(presupuestorecursos_id) FROM presupuestorecursos";
						 					$recursoId=$base4->GetOne($sql);
						 					
						 					$sql="SELECT presupuestorecursos_id2, presupuestorecursos_partidacantidad, 
						 					recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
						 					 presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
						 					 FROM presupuestorecursos2 WHERE recurso_idpadre = '".$results3[$z][0]."'";
						  					$resultado4=$base4->Execute($sql);
						  					$cuenta_registros4=$resultado4->RecordCount();
						  					$results4= $base4->GetArray($sql);
						  							 if($cuenta_registros4 > 0)	{
						    							for($r=0;$r<$cuenta_registros4;$r++){
						    								$sql="SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results4[$r][2]." AND presupuesto_id = '$presupuestos'
																  UNION
																  SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results4[$r][2]." AND presupuesto_id = '$presupuestos'
																  UNION
																  SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results4[$r][2]." AND presupuesto_id = '$presupuestos'";
						    								$resul2=$base4->Execute($sql);
										  					$cuentaPrecioRec2=$resul2->RecordCount();
															$precioRecurso2= $base4->GetOne($sql);
										    				if($cuentaPrecioRec2 == 0){ $precioRecurso2=$results4[$r][2]; }
										    								
						    								$sql="INSERT INTO presupuestorecursos2 (presupuesto_id, capitulo_codigo, 
										    				partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
										    				recurso_precio, presupuestorecursos_recursocantidad, 
										    				presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
										    				VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results4[$r][1]."', 
										    				'".$results4[$r][2]."', '".$results4[$r][3]."', '$precioRecurso2', 
										    				'".$results4[$r][5]."', '".$results4[$r][6]."', '".$results4[$r][7]."', '$recursoId')";
										    				$base4->Execute($sql);
										    				$sql="SELECT MAX(presupuestorecursos_id2) FROM presupuestorecursos2";
						 									$recursoId2=$base4->GetOne($sql);
						 									
						 									$sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
						 									recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
						 									presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
						 					 				FROM presupuestorecursos3 WHERE recurso_idpadre = '".$results4[$r][0]."'";
						 									$resultado5=$base4->Execute($sql);
										  					$cuenta_registros5=$resultado5->RecordCount();
										  					$results5= $base4->GetArray($sql);
												  					if($cuenta_registros5 > 0)	{
								    									 for($s=0;$s<$cuenta_registros5;$s++){
								    									 $sql="SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results5[$s][2]." AND presupuesto_id = '$presupuestos'
																 			   UNION
																  			   SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results5[$s][2]." AND presupuesto_id = '$presupuestos'
																  			   UNION
																  			   SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results5[$s][2]." AND presupuesto_id = '$presupuestos'";
									    								 $resul3=$base4->Execute($sql);
													  					 $cuentaPrecioRec3=$resul3->RecordCount();
																		 $precioRecurso3= $base4->GetOne($sql);
										    							 if($cuentaPrecioRec3 == 0){ $precioRecurso3=$results5[$s][2]; }
										    							 
								    									 	$sql="INSERT INTO presupuestorecursos3 (presupuesto_id, capitulo_codigo, 
														    				partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
														    				recurso_precio, presupuestorecursos_recursocantidad, 
														    				presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
														    				VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results5[$s][1]."', 
														    				'".$results5[$s][2]."', '".$results5[$s][3]."', '$precioRecurso3', 
														    				'".$results5[$s][5]."', '".$results5[$s][6]."', '".$results5[$s][7]."', '$recursoId2')";
														    				$base4->Execute($sql);
								    									 	
								    									 }
												  					}						    								
						    							}						    							
						  							 }						 					
						    			}						    					
						    	   }    					
    				}
			 	}	    	
	$respuesta= array($idPresupuesto);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarCapituloPresuExis"){
   	ingresarCapituloPresuExis($json,$base4,$idCapitulo,$idPresupuesto,$idPresupuestoUn);
}

function subirOrdenCapituloPresupuesto($json,$base4,$idCapitulo,$idPresupuesto){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    $sql="SELECT presupuestocapitulo_orden FROM presupuestocapitulo WHERE presupuestocapitulo_id = '$idCapitulo'";
    $orden=$base4->GetOne($sql);
    $sql="SELECT presupuestocapitulo_id FROM presupuestocapitulo WHERE presupuesto_id = '$idPresupuesto'";
    $resultado=$base4->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$results= $base4->GetArray($sql);
    if($orden == 0){
    	$y=1;
    	for($x=0;$x<$cuenta_registros;$x++){
    		$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$y' WHERE presupuestocapitulo_id = '".$results[$x][0]."'";
    		$base4->Execute($sql);
    		$y++;
    	}
    	$sql="SELECT presupuestocapitulo_orden FROM presupuestocapitulo WHERE presupuestocapitulo_id = '$idCapitulo'";
    	$orden=$base4->GetOne($sql);
    	$orden=$orden-1;
    	$sql="SELECT presupuestocapitulo_id FROM presupuestocapitulo WHERE presupuesto_id = '$idPresupuesto' AND presupuestocapitulo_orden = '$orden'";
    	$idCap=$base4->GetOne($sql);
    	$orden=$orden+1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCap'";
    	$base4->Execute($sql);
    	$orden=$orden-1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCapitulo'";
    	$base4->Execute($sql);   
 	
    }
    else{
    	$orden=$orden-1;
		
    	$sql="SELECT presupuestocapitulo_id FROM presupuestocapitulo WHERE presupuesto_id = '$idPresupuesto' AND presupuestocapitulo_orden = '$orden'";
    	$idCap=$base4->GetOne($sql);
    	$orden=$orden+1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCap'";
    	$base4->Execute($sql);
    	$orden=$orden-1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCapitulo'";
    	$base4->Execute($sql);
    	
    }
	$respuesta= array($idPresupuesto);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="subirOrdenCapituloPresupuesto"){
   	subirOrdenCapituloPresupuesto($json,$base4,$idCapitulo,$idPresupuesto);
}

function bajarOrdenCapituloPresupuesto($json,$base4,$idCapitulo,$idPresupuesto){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    $sql="SELECT presupuestocapitulo_orden FROM presupuestocapitulo WHERE presupuestocapitulo_id = '$idCapitulo'";
    $orden=$base4->GetOne($sql);
    $sql="SELECT presupuestocapitulo_id FROM presupuestocapitulo WHERE presupuesto_id = '$idPresupuesto'";
    $resultado=$base4->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$results= $base4->GetArray($sql);
    if($orden == 0){
    	$y=1;
    	for($x=0;$x<$cuenta_registros;$x++){
    		$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$y' WHERE presupuestocapitulo_id = '".$results[$x][0]."'";
    		$base4->Execute($sql);
    		$y++;
    	}
    	$sql="SELECT presupuestocapitulo_orden FROM presupuestocapitulo WHERE presupuestocapitulo_id = '$idCapitulo'";
    	$orden=$base4->GetOne($sql);
    	$orden=$orden+1;
    	$sql="SELECT presupuestocapitulo_id FROM presupuestocapitulo WHERE presupuesto_id = '$idPresupuesto' AND presupuestocapitulo_orden = '$orden'";
    	$idCap=$base4->GetOne($sql);
    	$orden=$orden-1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCap'";
    	$base4->Execute($sql);
    	$orden=$orden+1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCapitulo'";
    	$base4->Execute($sql);   
 	
    }
    else{
    	$orden=$orden+1;		
    	$sql="SELECT presupuestocapitulo_id FROM presupuestocapitulo WHERE presupuesto_id = '$idPresupuesto' AND presupuestocapitulo_orden = '$orden'";
    	$idCap=$base4->GetOne($sql);
    	$orden=$orden-1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCap'";
    	$base4->Execute($sql);
    	$orden=$orden+1;
    	$sql="UPDATE presupuestocapitulo SET presupuestocapitulo_orden = '$orden' WHERE presupuestocapitulo_id = '$idCapitulo'";
    	$base4->Execute($sql);
    	
    }
	$respuesta= array($idPresupuesto);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="bajarOrdenCapituloPresupuesto"){
   	bajarOrdenCapituloPresupuesto($json,$base4,$idCapitulo,$idPresupuesto);
}

function ingresarPartidaPresuExis($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto,$idPartidaPresu,$nivel){
	//$respuesta= array();
	//$base4->debug=true;
	///////////////////////////////////////////////RECURSOS////////////////////////////////////////////////////////
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$presupuestos=$idPresupuesto;
	$capituloId=$idCapitulo;
	if($nivel==0){
    $sql="INSERT INTO presupuestopartida(presupuesto_id, partida_id, 
		  presupuestopartida_partidacantidad, presupuestocapitulo_id) 
		  VALUES('$presupuestos', '".$idPartida."', '".$cantidad."', '$idCapitulo')";
		  $base4->Execute($sql);
	$sql="SELECT MAX(presupuestopartida_id) FROM presupuestopartida";
	$partidaId=$base4->GetOne($sql);
						  
	$sql="SELECT presupuestorecursos_id, presupuestorecursos_partidacantidad, 
		  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
		  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida 
		  FROM presupuestorecursos WHERE partida_codigo = '".$idPartidaPresu."'";
		  //print $sql;
	      $resultado3=$base4->Execute($sql);
		  $cuenta_registros3=$resultado3->RecordCount();
		  $results3= $base4->GetArray($sql);
		   		if($cuenta_registros3 > 0)	{
		   			for($z=0;$z<$cuenta_registros3;$z++){
		   				
		   				$sql="SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results3[$z][2]." AND presupuesto_id = '$presupuestos'
							  UNION
							  SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results3[$z][2]." AND presupuesto_id = '$presupuestos'
							  UNION
							  SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results3[$z][2]." AND presupuesto_id = '$presupuestos'";
						$resul=$base4->Execute($sql);
						$cuentaPrecioRec=$resul->RecordCount();
						$precioRecurso= $base4->GetOne($sql);
						if($cuentaPrecioRec == 0){ $precioRecurso=$results3[$z][2]; }

						$sql="INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, 
					  		  partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
						      recurso_precio, presupuestorecursos_recursocantidad, 
						      presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida) 
						      VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results3[$z][1]."', 
						      '".$results3[$z][2]."', '".$results3[$z][3]."', '$precioRecurso', 
						      '".$results3[$z][5]."', '".$results3[$z][6]."', '".$results3[$z][7]."')";
						      $base4->Execute($sql);
						      $sql="SELECT MAX(presupuestorecursos_id) FROM presupuestorecursos";
						 	  $recursoId=$base4->GetOne($sql);
						 					
						 	  $sql="SELECT presupuestorecursos_id2, presupuestorecursos_partidacantidad, 
						 			recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
						 			presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
						 			FROM presupuestorecursos2 WHERE recurso_idpadre = '".$results3[$z][0]."'";
						  			$resultado4=$base4->Execute($sql);
						  			$cuenta_registros4=$resultado4->RecordCount();
						  			$results4= $base4->GetArray($sql);
						  				 if($cuenta_registros4 > 0)	{
						    				 for($r=0;$r<$cuenta_registros4;$r++){
						    				 	
						    				 	  $sql="SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results4[$r][2]." AND presupuesto_id = '$presupuestos'
													    UNION
													    SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results4[$r][2]." AND presupuesto_id = '$presupuestos'
													    UNION
													    SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results4[$r][2]." AND presupuesto_id = '$presupuestos'";
												  $resul2=$base4->Execute($sql);
												  $cuentaPrecioRec2=$resul2->RecordCount();
												  $precioRecurso2= $base4->GetOne($sql);
												  if($cuentaPrecioRec2 == 0){ $precioRecurso2=$results4[$r][2]; }
						    				 	
						    					 $sql="INSERT INTO presupuestorecursos2 (presupuesto_id, capitulo_codigo, 
										    		   partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
										    		   recurso_precio, presupuestorecursos_recursocantidad, 
										    		   presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
										    		   VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results4[$r][1]."', 
										    		   '".$results4[$r][2]."', '".$results4[$r][3]."', '$precioRecurso2', 
										    		   '".$results4[$r][5]."', '".$results4[$r][6]."', '".$results4[$r][7]."', '$recursoId')";
										    		   $base4->Execute($sql);
										    		   $sql="SELECT MAX(presupuestorecursos_id2) FROM presupuestorecursos2";
						 							   $recursoId2=$base4->GetOne($sql);
						 									
						 							   $sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
						 									recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
						 									presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
						 					 				FROM presupuestorecursos3 WHERE recurso_idpadre = '".$results4[$r][0]."'";
						 									$resultado5=$base4->Execute($sql);
										  					$cuenta_registros5=$resultado5->RecordCount();
										  					$results5= $base4->GetArray($sql);
												  				 if($cuenta_registros5 > 0)	{
								    								 for($s=0;$s<$cuenta_registros5;$s++){
								    								 $sql=" SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results5[$s][2]." AND presupuesto_id = '$presupuestos'
																		    UNION
																		    SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results5[$s][2]." AND presupuesto_id = '$presupuestos'
																		    UNION
																		    SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results5[$s][2]." AND presupuesto_id = '$presupuestos'";
																	  		$resul3=$base4->Execute($sql);
																	  		$cuentaPrecioRec3=$resul3->RecordCount();
																	 		$precioRecurso3= $base4->GetOne($sql);
																	 		if($cuentaPrecioRec3 == 0){ $precioRecurso3=$results5[$s][2]; }
												  
								    									 $sql="INSERT INTO presupuestorecursos3 (presupuesto_id, capitulo_codigo, 
														    				  partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
														    				  recurso_precio, presupuestorecursos_recursocantidad, 
														    				  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
														    				  VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results5[$s][1]."', 
														    				  '".$results5[$s][2]."', '".$results5[$s][3]."', '".$precioRecurso3."', 
														    				  '".$results5[$s][5]."', '".$results5[$s][6]."', '".$results5[$s][7]."', '$recursoId2')";
														    				  $base4->Execute($sql);
								    								 }
												  				 }						    								
						    				   }						    							
						  				  }						 					
					 }						    					
			  } 	
	}
	if($nivel==1){
		$sql="INSERT INTO presupuestopartida(presupuesto_id, partida_id, 
		  	  presupuestopartida_partidacantidad, presupuestocapitulo_id) 
		  	  VALUES('$presupuestos', '".$idPartida."', '".$cantidad."', '$idCapitulo')";
		$base4->Execute($sql);
		$sql="SELECT MAX(presupuestopartida_id) FROM presupuestopartida";
		$partidaId=$base4->GetOne($sql);	

		$sql="SELECT presupuestorecursos_id2, presupuestorecursos_partidacantidad, 
		      recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
		      presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida 
		      FROM presupuestorecursos2 WHERE recurso_idpadre = '".$idPartidaPresu."'";
			  $resultado=$base4->Execute($sql);
		 	  $cuenta_registros=$resultado->RecordCount();
		  	  $results= $base4->GetArray($sql);
		   		 if($cuenta_registros > 0)	{
		   			for($x=0;$x<$cuenta_registros;$x++){
		   				$sql=" SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results[$x][2]." AND presupuesto_id = '$presupuestos'
							   UNION
							   SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results[$x][2]." AND presupuesto_id = '$presupuestos'
							   UNION
							   SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results[$x][2]." AND presupuesto_id = '$presupuestos'";
						$resul=$base4->Execute($sql);
						$cuentaPrecioRec=$resul->RecordCount();
						$precioRecurso= $base4->GetOne($sql);
						if($cuentaPrecioRec == 0){ $precioRecurso=$results[$x][2]; }
		   				
		   				$sql="INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, 
							  partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
							  recurso_precio, presupuestorecursos_recursocantidad, 
							  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida) 
							  VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results[$x][1]."', 
							  '".$results[$x][2]."', '".$results[$x][3]."', '$precioRecurso', 
							  '".$results[$x][5]."', '".$results[$x][6]."', '".$results[$x][7]."')";
						$base4->Execute($sql);
						$sql="SELECT MAX(presupuestorecursos_id) FROM presupuestorecursos";
						$recursoId=$base4->GetOne($sql);
						
						$sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
						 	  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
						 	  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
						 	  FROM presupuestorecursos3 WHERE recurso_idpadre = '".$results[$x][0]."'";
						$resultado2=$base4->Execute($sql);
						$cuenta_registros2=$resultado2->RecordCount();
						$results2= $base4->GetArray($sql);
							 if($cuenta_registros2 > 0)	{
								 for($y=0;$y<$cuenta_registros2;$y++){
								 	 $sql=" SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results2[$y][2]." AND presupuesto_id = '$presupuestos'
							  				UNION
							   				SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results2[$y][2]." AND presupuesto_id = '$presupuestos'
							   				UNION
							   				SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results2[$y][2]." AND presupuesto_id = '$presupuestos'";
									 $resul2=$base4->Execute($sql);
									 $cuentaPrecioRec2=$resul2->RecordCount();
									 $precioRecurso2= $base4->GetOne($sql);
									 if($cuentaPrecioRec2 == 0){ $precioRecurso2=$results2[$y][2]; }
								 	 $sql="INSERT INTO presupuestorecursos2 (presupuesto_id, capitulo_codigo, 
							  			   partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
							  			   recurso_precio, presupuestorecursos_recursocantidad, 
							  			   presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
							  			   VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results2[$y][1]."', 
							  			   '".$results2[$y][2]."', '".$results2[$y][3]."', '".$precioRecurso2."', 
							  			   '".$results2[$y][5]."', '".$results2[$y][6]."', '".$results2[$y][7]."', '$recursoId')";
										   $base4->Execute($sql);							 	
								 }
							 }	 
		   				
		   			}
		   		 }	
	}
	
	if($nivel==2){
		$sql="INSERT INTO presupuestopartida(presupuesto_id, partida_id, 
		  	  presupuestopartida_partidacantidad, presupuestocapitulo_id) 
		  	  VALUES('$presupuestos', '".$idPartida."', '".$cantidad."', '$idCapitulo')";
		$base4->Execute($sql);
		$sql="SELECT MAX(presupuestopartida_id) FROM presupuestopartida";
		$partidaId=$base4->GetOne($sql);
		$sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
		      recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
		      presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida 
		      FROM presupuestorecursos3 WHERE recurso_idpadre = '".$idPartidaPresu."'";
			  $resultado=$base4->Execute($sql);
		 	  $cuenta_registros=$resultado->RecordCount();
		  	  $results= $base4->GetArray($sql);
		   		 if($cuenta_registros > 0)	{
		   			for($x=0;$x<$cuenta_registros;$x++){
		   				 $sql=" SELECT recurso_precio FROM presupuestorecursos WHERE recurso_id = ".$results[$x][2]." AND presupuesto_id = '$presupuestos'
							  	UNION
							   	SELECT recurso_precio FROM presupuestorecursos2 WHERE recurso_id = ".$results[$x][2]." AND presupuesto_id = '$presupuestos'
							   	UNION
							   	SELECT recurso_precio FROM presupuestorecursos3 WHERE recurso_id = ".$results[$x][2]." AND presupuesto_id = '$presupuestos'";
						 $resul=$base4->Execute($sql);
						 $cuentaPrecioRec=$resul->RecordCount();
						 $precioRecurso= $base4->GetOne($sql);
						 if($cuentaPrecioRec == 0){ $precioRecurso=$results[$x][2]; }
									 
		   				$sql="INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, 
							  partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
							  recurso_precio, presupuestorecursos_recursocantidad, 
							  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida) 
							  VALUES ('$presupuestos', '$capituloId', '$partidaId', '".$results[$x][1]."', 
							  '".$results[$x][2]."', '".$results[$x][3]."', '$precioRecurso', 
							  '".$results[$x][5]."', '".$results[$x][6]."', '".$results[$x][7]."')";
						$base4->Execute($sql);
		   			}
		   		}		
	}		
	
	$respuesta= array($idCapitulo,$idPresupuesto,$idPartida,$cantidad);	   
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarPartidaPresuExis"){
   	ingresarPartidaPresuExis($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto,$idPartidaPresu,$nivel);
}

function ingresarSubPartidaPresuExis($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto,$idRecursoR,$nivel,$idPartidaRaiz,$raiz,$idRecursoPadre){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    
    $cantidadPartida=1;
   
    if($idRecursoPadre==0){
    
		    if($nivel==1){
		    	$sql="SELECT presupuesto_id, capitulo_codigo, partida_codigo, presupuestorecursos_partidacantidad,
				 recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
				 presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecursoR'";
		    	$results=$base4->GetRow($sql);
		    }
		    
			if($nivel==2){
		    	$sql="SELECT presupuesto_id, capitulo_codigo, partida_codigo, presupuestorecursos_partidacantidad,
				 recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
				 presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecursoR'";
		    	$results=$base4->GetRow($sql);
		    }
		
			if($raiz==1){
				
				$sql="INSERT INTO presupuestorecursos (presupuesto_id, capitulo_codigo, partida_codigo, presupuestorecursos_partidacantidad,
				 recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida) VALUES 
				 ('$idPresupuesto', '$idCapitulo', '$idPartidaRaiz', '$cantidadPartida', '".$results[4]."', '".$results[5]."', '".$results[6]."', '$cantidad', '$cantidad', 0)";
				$base4->Execute($sql);
				$sql="SELECT MAX(presupuestorecursos_id) FROM presupuestorecursos";
				$recursoId=$base4->GetOne($sql);
				
				if($nivel==1){
			    	$sql="SELECT presupuestorecursos_id2, presupuestorecursos_partidacantidad, 
				      	  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
				      	  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida 
				      	  FROM presupuestorecursos2 WHERE recurso_idpadre = '".$idRecursoR."'";		 
			    	$resultado=$base4->Execute($sql);
				 	 $cuenta_registros=$resultado->RecordCount();
				  	 $results= $base4->GetArray($sql);
				   	  	if($cuenta_registros > 0)	{
				   			for($x=0;$x<$cuenta_registros;$x++){
				   				$sql="INSERT INTO presupuestorecursos2 (presupuesto_id, capitulo_codigo, 
									  partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
									  recurso_precio, presupuestorecursos_recursocantidad, 
									  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
									  VALUES ('$idPresupuesto', '$idCapitulo', '$idPartidaRaiz', '".$results[$x][1]."', 
									  '".$results[$x][2]."', '".$results[$x][3]."', '".$results[$x][4]."', 
									  '".$results[$x][5]."', '".$results[$x][6]."', '".$results[$x][7]."', '$recursoId')";
								$base4->Execute($sql);
								
								$sql="SELECT MAX(presupuestorecursos_id2) FROM presupuestorecursos2";
								$recursoId2=$base4->GetOne($sql);
								
								$sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
								 	  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
								 	  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
								 	  FROM presupuestorecursos3 WHERE recurso_idpadre = '".$results[$x][0]."'";
								$resultado2=$base4->Execute($sql);
								$cuenta_registros2=$resultado2->RecordCount();
								$results2= $base4->GetArray($sql);
									 if($cuenta_registros2 > 0)	{
										 for($y=0;$y<$cuenta_registros2;$y++){
										 	 $sql="INSERT INTO presupuestorecursos3 (presupuesto_id, capitulo_codigo, 
									  			   partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
									  			   recurso_precio, presupuestorecursos_recursocantidad, 
									  			   presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
									  			   VALUES ('$idPresupuesto', '$idCapitulo', '$idPartidaRaiz', '".$results2[$y][1]."', 
									  			   '".$results2[$y][2]."', '".$results2[$y][3]."', '".$results2[$y][4]."', 
									  			   '".$results2[$y][5]."', '".$results2[$y][6]."', '".$results2[$y][7]."', '$recursoId2')";
											 $base4->Execute($sql);
										 	
										 }
									 }	 
				   			}
				   	  	}	
			    }
			    
				if($nivel==2){
						$sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
					      	  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
					      	  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida 
					      	  FROM presupuestorecursos3 WHERE recurso_idpadre = '".$idRecursoR."'";			 
				    	$resultado=$base4->Execute($sql);
				    	$cuenta_registros=$resultado->RecordCount();
					  	 $results= $base4->GetArray($sql);
					   	  	if($cuenta_registros > 0)	{
					   			for($x=0;$x<$cuenta_registros;$x++){
					   				$sql="INSERT INTO presupuestorecursos2 (presupuesto_id, capitulo_codigo, 
										  partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
										  recurso_precio, presupuestorecursos_recursocantidad, 
										  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
										  VALUES ('$idPresupuesto', '$idCapitulo', '$idPartidaRaiz', '".$results[$x][1]."', 
										  '".$results[$x][2]."', '".$results[$x][3]."', '".$results[$x][4]."', 
										  '".$results[$x][5]."', '".$results[$x][6]."', '".$results[$x][7]."', '$recursoId')";
									$base4->Execute($sql);
					   			}
					   	  	}		
				}
			
			}
    }
    
    if($idRecursoPadre>0){
    	
    	
    	$sql="SELECT presupuesto_id, capitulo_codigo, partida_codigo, presupuestorecursos_partidacantidad,
				 recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, 
				 presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecursoR'";
		$results=$base4->GetRow($sql);
		
    	$sql="INSERT INTO presupuestorecursos2 (presupuesto_id, capitulo_codigo, partida_codigo, presupuestorecursos_partidacantidad,
				 recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad, presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) VALUES 
				 ('$idPresupuesto', '$idCapitulo', '$idPartidaRaiz', '$cantidadPartida', '".$results[4]."', '".$results[5]."', '".$results[6]."', '$cantidad', '$cantidad', '$idRecursoR')";
		$base4->Execute($sql);
		
		$sql="SELECT MAX(presupuestorecursos_id2) FROM presupuestorecursos2";
 		$recursoId=$base4->GetOne($sql);
 		
 		$sql="SELECT presupuestorecursos_id3, presupuestorecursos_partidacantidad, 
			  recurso_id, cargo_id, recurso_precio, presupuestorecursos_recursocantidad,
			  presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre 
			  FROM presupuestorecursos3 WHERE recurso_idpadre = '".$results[$x][0]."'";
		$resultado2=$base4->Execute($sql);
		$cuenta_registros2=$resultado2->RecordCount();
		$results2= $base4->GetArray($sql);
		if($cuenta_registros2 > 0)	{
			 for($y=0;$y<$cuenta_registros2;$y++){
			 	 $sql="INSERT INTO presupuestorecursos3 (presupuesto_id, capitulo_codigo, 
		  			   partida_codigo, presupuestorecursos_partidacantidad, recurso_id, cargo_id, 
		 			   recurso_precio, presupuestorecursos_recursocantidad, 
		  			   presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_idpadre) 
		  			   VALUES ('$idPresupuesto', '$idCapitulo', '$idPartidaRaiz', '".$results2[$y][1]."', 
		  			   '".$results2[$y][2]."', '".$results2[$y][3]."', '".$results2[$y][4]."', 
		  			   '".$results2[$y][5]."', '".$results2[$y][6]."', '".$results2[$y][7]."', '$recursoId')";
				 $base4->Execute($sql);
			 }
 	    }	 
    	
    }
    		
	$respuesta= array($idCapitulo,$idPresupuesto,$idPartidaRaiz,$raiz,$idRecursoPadre);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarSubPartidaPresuExis"){
   	ingresarSubPartidaPresuExis($json,$base4,$idPartida,$cantidad,$idCapitulo,$idPresupuesto,$idRecursoR,$nivel,$idPartidaRaiz,$raiz,$idRecursoPadre);
}

function cambiarValorPresupuestos($json,$base4,$cantidad,$idRecurso,$idPresupuesto,$opcion){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    if($opcion==1){
	$sql = "UPDATE presupuestorecursos SET recurso_precio = '$cantidad' WHERE recurso_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$sql = "UPDATE presupuestorecursos2 SET recurso_precio = '$cantidad' WHERE recurso_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$sql = "UPDATE presupuestorecursos3 SET recurso_precio = '$cantidad' WHERE recurso_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
    }
	if($opcion==2){
	$sql = "UPDATE presupuestorecursos SET recurso_precio = '$cantidad' WHERE cargo_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$sql = "UPDATE presupuestorecursos2 SET recurso_precio = '$cantidad' WHERE cargo_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
	$sql = "UPDATE presupuestorecursos3 SET recurso_precio = '$cantidad' WHERE cargo_id = '$idRecurso' AND presupuesto_id = '$idPresupuesto'";
	$base4->Execute($sql);
    }
    
	$respuesta= array($idPresupuesto);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValorPresupuestos"){
   	cambiarValorPresupuestos($json,$base4,$cantidad,$idRecurso,$idPresupuesto,$opcion);
}  

function cargar_versiones($json,$base4,$idProyecto){
	$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT presupuesto_version, presupuesto_version FROM presupuesto WHERE proyecto_codigo='$idProyecto'";
	$versiones=$base4->GetArray($sql);
	$respuesta["versions"]=$versiones;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cargar_versiones"){
   	cargar_versiones($json,$base4,$idProyecto);
}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////FUNCIONES ".PREFIJO."LOGOBR //////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function eliminarEstadoPagoF($json,$base8,$estadopago_transaccion,$usuario_codigo)
{
	 $base8->SetFetchMode(ADODB_FETCH_ASSOC);
	// $base8->debug=true;
	 //traer el el pago asociado asociado al estadopago_transaccion
	 $sql="SELECT estadopagoF_id,
				presupuestopartida_id,
				estadopago_fecha,
				estadopago_valor,
				estadopago_folio,
				subcontratodetalle_id,
				estadopago_porcentaje,
				estadopago_transaccion,
				estadopago_estado,
				estadopago_comentario,
				estadopago_retencionvalor, 
				estadopago_factura
				FROM  estadopagoF WHERE estadopago_transaccion = $estadopago_transaccion";	
	            $results = $base8->GetArray($sql);	
						
		 $fecha = date('Y-m-d H:i:s');		
	
		 foreach($results as $fila)
		 {	
					$sql="
					INSERT INTO estadopagoF_anulados (
					estadopagoF_id,
					presupuestopartida_id,
					estadopago_fecha,
					estadopago_valor,
					estadopago_folio,
					subcontratodetalle_id,
					estadopago_porcentaje,
					estadopago_transaccion,
					estadopago_estado,
					estadopago_comentario,
					estadopago_retencionvalor,
					estadopago_factura,
					usuario_codigo,
					estadopago_fechamod
					)
					values
					(
					'".$fila['estadopagoF_id']."',
					'".$fila['presupuestopartida_id']."',
					'".$fila['estadopago_fecha']."',
					'".$fila['estadopago_valor']."',
					'".$fila['estadopago_folio']."',
					'".$fila['subcontratodetalle_id']."',
					'".$fila['estadopago_porcentaje']."',
					'".$fila['estadopago_transaccion']."',
					'".$fila['estadopago_estado']."',
					'".$fila['estadopago_comentario']."',
					'".$fila['estadopago_retencionvalor']."',
					'".$fila['estadopago_factura']."',
					'".$usuario_codigo."',
					'".$fecha."'			
					)";
					$base8->Execute($sql);
					//print $sql;
				 }
				//
				$sql="DELETE FROM estadopagoF where 
				estadopago_transaccion = $estadopago_transaccion";	
				$base8->Execute($sql);
				$respuesta=1;
							
	
	
	echo $json->encode($respuesta);

}

if ($id_funcion=="eliminarEstadoPagoF"){
   	eliminarEstadoPagoF($json,$base8,$estadopago_transaccion,$usuario_codigo);
}






function ingresarCantidadPresupuestoObra($json,$base8,$cantidad,$idRecursoPresu,$idRecursoPadre,$raiz,$idProyecto,$idUsuario){
	
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	
	$sql = "SELECT COUNT(presupuestorecursos_id) FROM detallesolicitudmaterialtemp 
			WHERE presupuestorecursos_id = '$idRecursoPresu' AND usuario_id = '$idUsuario' AND obra_id = '$idProyecto'";
			$contadorReg=$base8->GetOne($sql);
	if($contadorReg == 0){
	$sql = "INSERT INTO detallesolicitudmaterialtemp (presupuestorecursos_id, detallesolicitudmaterialtemp_cantidad, 
			raiz, usuario_id, obra_id) VALUES ('$idRecursoPresu', '$cantidad', '$raiz', '$idUsuario', '$idProyecto')";
	}
	if($contadorReg > 0){
	$sql = "UPDATE detallesolicitudmaterialtemp SET detallesolicitudmaterialtemp_cantidad = '$cantidad' WHERE presupuestorecursos_id = '$idRecursoPresu' AND usuario_id = '$idUsuario' AND obra_id = '$idProyecto'  ";
	}
	$base8->Execute($sql);
	
	$respuesta= array($raiz,$idRecursoPadre);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarCantidadPresupuestoObra"){
   	ingresarCantidadPresupuestoObra($json,$base8,$cantidad,$idRecursoPresu,$idRecursoPadre,$raiz,$idProyecto,$idUsuario);
}

function agregarFechaPresupuestoObra($json,$base8,$idRegistro,$cantidad,$fecha){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "INSERT INTO fechasolicitudmaterialtemp (fechasolicitudmaterialtemp_fecha, fechasolicitudmaterialtemp_cantidad, detallesolicitudmaterialtemp_id) 
			VALUES ('$fecha', '$cantidad', '$idRegistro')";
	$base8->Execute($sql);
	$respuesta= array($idRegistro);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarFechaPresupuestoObra"){
   	agregarFechaPresupuestoObra($json,$base8,$idRegistro,$cantidad,$fecha);
}

function borrarFechaPresuObraTemp($json,$base8,$idFechaTemp,$idRegistro){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM fechasolicitudmaterialtemp WHERE fechasolicitudmaterialtemp_id = '$idFechaTemp'";
	$base8->Execute($sql);
	$respuesta= array($idRegistro);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarFechaPresuObraTemp"){
   	borrarFechaPresuObraTemp($json,$base8,$idFechaTemp,$idRegistro);
}

function agregarSolicitudPresupuestoObra($json,$base8,$idProyecto,$idUsuario,$idPartida,$fecha,$observacion){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$fechaIngreso = date('Y-m-d H:i:s');
	
	$sql = "SELECT d.detallesolicitudmaterialtemp_id   
			FROM detallesolicitudmaterialtemp d
			WHERE d.obra_id = '$idProyecto' 
			AND d.usuario_id = '$idUsuario'";
	$resultado3= $base8->Execute($sql);	
	$cuenta_registros3=$resultado3->RecordCount();
	$solicitudes=$base8->GetArray($sql);
	
	for($x=0;$x<$cuenta_registros3;$x++)
		 {	
	
			$sql = "SELECT COUNT(fechasolicitudmaterialtemp_id)   
					FROM fechasolicitudmaterialtemp
					WHERE detallesolicitudmaterialtemp_id = '".$solicitudes[$x][0]."'";
			$detSolicitudes=$base8->GetOne($sql);	
			if($detSolicitudes == 0){ $error=1; brake; }
			else{ $error=0;}
		 }
	if($error == 0){
	
			$sql = "INSERT INTO solicitudmaterial (obra_id, usuario_id, partida_id, solicitudmaterial_fechaingreso, solicitudmaterial_tipo, solicitudmaterial_observacion) 
					VALUES ('$idProyecto', '$idUsuario', '$idPartida', '$fechaIngreso', '1', '.')";
			$base8->Execute($sql);
			
			$sql = "SELECT MAX(solicitudmaterial_id) FROM solicitudmaterial WHERE obra_id = '$idProyecto' AND usuario_id = '$idUsuario'";
			$idSolicitudMaterial= $base8->GetOne($sql);
			
			$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
					VALUES ('$idSolicitudMaterial', '1', '$idUsuario', '$fechaIngreso', '$observacion')";
			$base8->Execute($sql);
			
			$sql = "SELECT detallesolicitudmaterialtemp_id, presupuestorecursos_id, detallesolicitudmaterialtemp_cantidad, raiz, recursoreferido_id  
					FROM detallesolicitudmaterialtemp WHERE obra_id = '$idProyecto' AND usuario_id = '$idUsuario'";
			$resultado= $base8->Execute($sql);	
			$cuenta_registros=$resultado->RecordCount();
			$results=$base8->GetArray($sql);
			
			for($x=0;$x<$cuenta_registros;$x++)
				 {	
				 	$sql = "INSERT INTO detallesolicitudmaterial (presupuestorecursos_id, detallesolicitudmaterial_cantidad, detallesolicitudmaterial_raiz, solicitudmaterial_id, recursoreferido_id) 
						    VALUES ('".$results[$x][1]."', '".$results[$x][2]."', '".$results[$x][3]."', '$idSolicitudMaterial', '".$results[$x][4]."')";
				 	$base8->Execute($sql);
					
					$sql = "SELECT MAX(detallesolicitudmaterial_id) FROM detallesolicitudmaterial WHERE solicitudmaterial_id = '$idSolicitudMaterial'";
				 	$idDetalleSolicitudMaterial= $base8->GetOne($sql);
					
					$sql = "SELECT fechasolicitudmaterialtemp_fecha, fechasolicitudmaterialtemp_cantidad FROM fechasolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '".$results[$x][0]."'";
				 	$resultados= $base8->Execute($sql);	
					$cuenta_registros2=$resultados->RecordCount();
					$resultss=$base8->GetArray($sql);
					
						for($y=0;$y<$cuenta_registros2;$y++)
				 			{
								$sql = "INSERT INTO fechasolicitudmaterial (fechasolicitudmaterial_fecha, fechasolicitudmaterial_cantidad, detallesolicitudmaterial_id) 
										VALUES ('".$resultss[$y][0]."','".$resultss[$y][1]."', '$idDetalleSolicitudMaterial')";
								$base8->Execute($sql);			
							}		 
				 }	
				 
			/////////////////////////////////////////////// BORRAR TEMPORALES /////////////////////////////////////////
			
			$sql = "SELECT detallesolicitudmaterialtemp_id, presupuestorecursos_id, detallesolicitudmaterialtemp_cantidad, raiz 
					FROM detallesolicitudmaterialtemp WHERE obra_id = '$idProyecto' AND usuario_id = '$idUsuario'";
			$resultado= $base8->Execute($sql);	
			$cuenta_registros=$resultado->RecordCount();
			$results=$base8->GetArray($sql);
			
			for($x=0;$x<$cuenta_registros;$x++)
				 {	
					$sql = "SELECT fechasolicitudmaterialtemp_id FROM fechasolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '".$results[$x][0]."'";
				 	$resultados= $base8->Execute($sql);	
					$cuenta_registros2=$resultados->RecordCount();
					$resultss=$base8->GetArray($sql);
					
						for($y=0;$y<$cuenta_registros2;$y++)
				 			{
								$sql = "DELETE FROM fechasolicitudmaterialtemp WHERE fechasolicitudmaterialtemp_id = '".$resultss[$y][0]."'";		
								$base8->Execute($sql);
							}		 	
				 }	
			$sql = "DELETE FROM detallesolicitudmaterialtemp WHERE obra_id = '$idProyecto' AND usuario_id = '$idUsuario'";		
			$base8->Execute($sql);	 
	}			 		
	$respuesta= array($idRegistro,$error);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarSolicitudPresupuestoObra"){
   	agregarSolicitudPresupuestoObra($json,$base8,$idProyecto,$idUsuario,$idPartida,$fecha,$observacion);
}

/////////////////////////////////////ASIGNAR RECURSO REFERIDO A MATERIAL /////////////////
////////////////////////////////////////SOLICITUD DE MATERIALES //////////////////////////

function asignarReferido($json,$base8,$idRecurso,$idPresupuestoRecurso,$raiz,$obra,$idUsuario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "UPDATE detallesolicitudmaterialtemp SET recursoreferido_id = '$idRecurso' WHERE presupuestorecursos_id = '$idPresupuestoRecurso' AND raiz = '$raiz' AND usuario_id = '$idUsuario' AND obra_id = '$obra' ";
	$base8->Execute($sql);	
	//print $sql;

	$respuesta= array($idRecurso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="asignarReferido"){
   	asignarReferido($json,$base8,$idRecurso,$idPresupuestoRecurso,$raiz,$obra,$idUsuario);
}

///////////////////////////////////INGRESO NUEVO MATERIAL A SOLICITUD///////////////////////

function ingresarRecursoSolic($json,$base8,$idRecurso,$cantidad,$raiz,$idUsuario,$idProyecto,$idPartida){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "INSERT INTO detallesolicitudmaterialtemp (presupuestorecursos_id, detallesolicitudmaterialtemp_cantidad, raiz, usuario_id, obra_id, recursoreferido_id) VALUES 
													 ('0', '$cantidad', '$raiz', '$idUsuario', '$idProyecto', '$idRecurso')";
	$base8->Execute($sql);	
	//print $sql;
	$respuesta= array($idPartida,$raiz);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarRecursoSolic"){
   	ingresarRecursoSolic($json,$base8,$idRecurso,$cantidad,$raiz,$idUsuario,$idProyecto,$idPartida);
}

///////////////////////////////////INGRESO NUEVO MATERIAL A SOLICITUD///////////////////////

function ingresarRecursoPresupuestoSolc($json,$base8,$idRecurso,$cantidad,$idUsuario,$idProyecto,$idPartida,$observacion,$fecha){
	$solicitudID = 0;
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "INSERT INTO solicitudRecurso (obra_id, partida_id, usuario_nombre, solicitudRecurso_fecha, recurso_id, solicitudRecurso_cantidad, solicitudRecurso_observacion) VALUES 
													 ($idProyecto, $idPartida, '$idUsuario', '$fecha', $idRecurso, $cantidad, '$observacion')";
	$result = $base8->Execute($sql);

	$sql2 = "select MAX(solicitudRecurso_id) as solicitudId from solicitudRecurso";
	$solicitudID = $base8->GetOne($sql2);

	//echo $solicitudID = $result2['solicitudId'];

	$sql3 = "INSERT INTO solicitudRecursoVisacion (solicitudRecursoVisacion_fecha, solicitudRecursoVisacion_observacion, solicitudRecurso_id, usuario_nombre, tipovisacion_id) VALUES ('$fecha', '$observacion', $solicitudID, '$idUsuario', 1)";
	$result3 = $base8->GetRow($sql3);
	
	$sql3 = "INSERT INTO solicitudRecursoVisacion (solicitudRecursoVisacion_fecha, solicitudRecursoVisacion_observacion, solicitudRecurso_id, usuario_nombre, tipovisacion_id) VALUES ('$fecha', '$observacion', $solicitudID, '$idUsuario', 2)";
	$result3 = $base8->GetRow($sql3); 

	if($result != FALSE){
		$error = 0;
		$mensaje = "La solicitud de recurso fue enviada exitosamente.";

	}else{
		$error = 1;
		$mensaje = "Error al enviar la solicitud por favor realice la solicitud nuevamente.";
	}
	
	
	$respuesta= array($idPartida,$error,$mensaje,$raiz,$solicitudID);	

    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarRecursoPresupuestoSolc"){	
   	ingresarRecursoPresupuestoSolc($json,$base8,$idRecurso,$cantidad,$idUsuario,$idProyecto,$idPartida,$observacion,$fecha);
}

///////////////////////////////////ELIMINAR MATERIAL DE SOLICITUD///////////////////////

function eliminarMaterialSolic($json,$base8,$idRecurso,$raiz,$idPartida){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "DELETE FROM detallesolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '$idRecurso'";
	$base8->Execute($sql);	
	$sql = "DELETE FROM fechasolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '$idRecurso'";		
	$base8->Execute($sql);
	//print $sql;
	$respuesta= array($idPartida,$raiz);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarMaterialSolic"){
   	eliminarMaterialSolic($json,$base8,$idRecurso,$raiz,$idPartida);
}

///////////////////////////////////VACIAR TEMPORALES/////////////////////////////////

function vaciarTemporales($json,$base8,$idUsuario,$idProyecto,$idPartida){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
    $sql="SELECT detallesolicitudmaterialtemp_id FROM detallesolicitudmaterialtemp WHERE usuario_id = '$idUsuario' AND obra_id = '$idProyecto'";
    $resultados= $base8->Execute($sql);	
	$cuenta_registros=$resultados->RecordCount();
	$results=$base8->GetArray($sql);
			
			for($y=0;$y<$cuenta_registros;$y++)
		 		{
				  $sql = "DELETE FROM fechasolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '".$results[$y][0]."'";		
				  $base8->Execute($sql);
			    }    
    
	$sql = "DELETE FROM detallesolicitudmaterialtemp WHERE usuario_id = '$idUsuario' AND obra_id = '$idProyecto'";
	$base8->Execute($sql);	
	//print $sql;
	$respuesta= array($idPartida);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="vaciarTemporales"){
   	vaciarTemporales($json,$base8,$idUsuario,$idProyecto,$idPartida);
}

///////////////////////////////////VISAR SOLICITUD DE MATERIALES/////////////////////////////

function visarSolicitudPresupuestoObra($json,$base8,$idSolicitud,$estado,$idUsuario,$cambioEstado,$observacion){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $fechaIngreso = date('Y-m-d H:i:s');
    if($estado == 1 && $cambioEstado == 1){ $tipo=2; $cron=0; }
	if($estado == 1 && $cambioEstado == 2){ $tipo=3; $cron=0; }
	if($estado == 2 && $cambioEstado == 1){ $tipo=4; $cron=1; }
	if($estado == 2 && $cambioEstado == 2){ $tipo=5; $cron=0; }
	
	if($idUsuario != ""){
	
	$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
			VALUES ('$idSolicitud', '$tipo', '$idUsuario', '$fechaIngreso', '$observacion')";
	$base8->Execute($sql);
	
	}
	/*
	if($cron == 1){		
		$sql = "INSERT INTO solicitudmaterialvisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
				VALUES ('$idSolicitud', '6', '$idUsuario', '$fechaIngreso', 'Se Genera Proceso de Compra')";
		$base8->Execute($sql);
	}
	*/
	//print $sql;
	$respuesta= array($idSolicitud);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarSolicitudPresupuestoObra"){
   	visarSolicitudPresupuestoObra($json,$base8,$idSolicitud,$estado,$idUsuario,$cambioEstado,$observacion);
}

///////////////////////////////////VISAR SOLICITUD DE RECURSOS/////////////////////////////

function visarSolicitudRecursos($json,$base8,$idSolicitud,$estado,$idUsuario,$cambioEstado,$observacion){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $fecha = date('Y-m-d');
    if($estado == 1 && $cambioEstado == 1){ $tipo=2;}
	if($estado == 1 && $cambioEstado == 2){ $tipo=3;}
	//if($estado == 2 && $cambioEstado == 1){ $tipo=4; $cron=1; }
	//if($estado == 2 && $cambioEstado == 2){ $tipo=5; $cron=0; }
	
	if($idUsuario != ""){
	
	/*$sql = "INSERT INTO solicitudRecursoVisacion (solicitudmaterial_id, tipovisacion_id, usuario_id, solicitudmaterialvisacion_fecha, solicitudmaterialvisacion_comentario) 
			VALUES ('$idSolicitud', '$tipo', '$idUsuario', '$fechaIngreso', '$observacion')";*/

	$sql = "INSERT INTO solicitudRecursoVisacion (solicitudRecursoVisacion_fecha, solicitudRecursoVisacion_observacion, solicitudRecurso_id, usuario_nombre, tipovisacion_id) VALUES ('$fecha', '$observacion', $idSolicitud, '$idUsuario', $tipo)";
	$result = $base8->Execute($sql);
	
		if($result != FALSE){
			$error = 0;
			$msj = "El registro fue visado exitosamente.";
		}else{
			$error = 1;
			$msj = "Error al visar el registro. Intente nuevamente.";
		}

	}

	$sql2 = "select * from solicitudrecursovisacion where solicitudrecursovisacion.solicitudrecurso_id = $idSolicitud and solicitudrecursovisacion.tipovisacion_id = $tipo";
	$result2=$base8->GetRow($sql2);
	
	$idVisacion = $result2[0];

	$respuesta= array($idSolicitud,$error,$msj);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarSolicitudRecursos"){
   	visarSolicitudRecursos($json,$base8,$idSolicitud,$estado,$idUsuario,$cambioEstado,$observacion);
}

///////////////////////////////////VISAR SOLICITUDES DE PRESUPUESTO /////////////////////////////

function visarSolicitudesPresupuesto($json,$base8,$idSolicitud,$estado,$idUsuario,$cambioEstado,$observacion){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $fecha = date('Y-m-d');
    if($estado == 1 && $cambioEstado == 1){ $tipo=4;}
	if($estado == 1 && $cambioEstado == 2){ $tipo=5;}

//echo $idSolicitud;
	
	$sql = "select partida_id, obra_id, solicitudRecurso_cantidad, recurso_id from solicitudRecurso where solicitudRecurso_id = $idSolicitud";
	$result = $base8->GetRow($sql);

	// print_r($result);
	/*echo " query: ".$sql;
	echo " partida: ".$result[0];
	echo " obra: ".$result[1];
	echo " cantidad: ".$result[2];*/

	$partidaSol = $result[0];
	$obraSol = $result[1];
	$cantidadSol = $result[2];
	$recursoSol = $result[3];

	$sql = "select presupuesto_id from persever_LOGPRE.obraspresupuesto where persever_LOGPRE.obraspresupuesto.proyecto_codigo = $obraSol";
	$result = $base8->GetRow($sql);
	//echo $sql;
	//print_r($result);

	$presupuestoSol = $result[0];

	if($obraSol == 40){
		$presupuestoSol = 3;
	}

	$sql = "select presupuestocapitulo_id from persever_LOGPRE.presupuestopartida where persever_LOGPRE.presupuestopartida.presupuestopartida_id = $partidaSol";
	$result = $base8->GetRow($sql);

	$capituloSol = $result[0];

	
	$sql = "INSERT INTO persever_LOGPRE.presupuestorecursos (persever_LOGPRE.presupuestorecursos.presupuesto_id, persever_LOGPRE.presupuestorecursos.capitulo_codigo, persever_LOGPRE.presupuestorecursos.partida_codigo, persever_LOGPRE.presupuestorecursos.recurso_id, persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad) VALUES ($presupuestoSol, $capituloSol, $partidaSol, $recursoSol, $cantidadSol)";
	$result = $base8->Execute($sql);
	
//print($sql);
	$sql = "INSERT INTO solicitudRecursoVisacion (solicitudRecursoVisacion_fecha, solicitudRecursoVisacion_observacion, solicitudRecurso_id, usuario_nombre, tipovisacion_id) VALUES ('$fecha', '$observacion', $idSolicitud, '$idUsuario', $tipo)";
	$result = $base8->Execute($sql);
	
		if($result != FALSE){
			$error = 0;
			$msj = "El registro fue visado exitosamente.";
		}else{
			$error = 1;
			$msj = "Error al visar el registro. Intente nuevamente.";
		}

	//$sql = "INSERT INTO presupuestorecursos";

	$respuesta= array($idSolicitud,$error,$msj);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarSolicitudesPresupuesto"){
   	visarSolicitudesPresupuesto($json,$base8,$idSolicitud,$estado,$idUsuario,$cambioEstado,$observacion);
}


function cargar_menusTipoDocumento($json,$base8,$idMenu){
	$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "SELECT td.documento_codigo, td.documento_nombre 
			FROM ".PREFIJO."finanzas.tipodocumento td 
			JOIN ".PREFIJO."LOGOBR.tipomovimientodocumento tm ON td.documento_codigo = tm.tipodocumento_id WHERE tm.tipomovimiento_id = '$idMenu'";
	$results=$base8->GetArray($sql);	
	//print $sql;
	$respuesta['results']= $results;
    echo $json->encode($respuesta);
}

if ($id_funcion=="cargar_menusTipoDocumento"){
   	cargar_menusTipoDocumento($json,$base8,$idMenu);
}

function cargar_proveedores($json,$base2,$opcion){
	$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    
    $sql="SELECT ordencompra_estado
			FROM ".PREFIJO."LOGABA.ordencompra
			WHERE ordencompra_id = '$opcion'";
	$estadoOC=$base2->GetOne($sql);		
	if($estadoOC == 0){
	$sql = "SELECT p.proveedor_id, p.proveedor_nombre
			FROM ".PREFIJO."LOGABA.ordencompra o
			JOIN ".PREFIJO."LOGABA.cotizacion c ON o.cotizacion_id = c.cotizacion_id
			JOIN ".PREFIJO."logistica.proveedor p ON c.proveedor_id = p.proveedor_id
			WHERE o.ordencompra_id = '$opcion' AND o.ordencompra_estado = 0";
	$results=$base2->GetArray($sql);	
	$respuesta['results']= $results;
	}
	else 
	{
	$respuesta= 0;	
		
	}
	
    echo $json->encode($respuesta);
}

if ($id_funcion=="cargar_proveedores"){
   	cargar_proveedores($json,$base2,$opcion);
}

function cambiarValoresEntradaBodega($json,$base8,$base2,$valor,$fila,$idUsuario,$unidadMedida){
	//$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);

	$sql = "SELECT recurso_id 	
			FROM movimientobodegadetalletemp 
			WHERE fila_numero = '$fila' AND usuario_id = '$idUsuario'";
	$recursoId=$base8->GetOne($sql);

	$sql = "SELECT cantidad_base2 	
			FROM movimientobodegadetalletemp 
			WHERE fila_numero = '$fila' AND usuario_id = '$idUsuario'";
	$cantBase=$base8->GetOne($sql);
	
	$sql="SELECT recursoumedida_factor, umedida_id
     	   FROM recursoumedida WHERE recurso_id = '$recursoId' 
     	   AND recursoumedida_tipo = 'P'";
	 $umedidaP= $base2->GetRow($sql);
	
	$sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '$recursoId' 
     	   AND umedida_id = '$unidadMedida'";
	 $factor= $base2->GetOne($sql);
	
	 $cantPrinc= ($valor * $factor) / $umedidaP['recursoumedida_factor'];
	 $cantGuard= ($cantBase * $factor) / $umedidaP['recursoumedida_factor'];
	 //print $valor.'-'.$factor.'-'.$umedidaP['recursoumedida_factor'];
	 if($valor <= $cantGuard){

	 $sql="UPDATE movimientobodegadetalletemp SET  
	  	   cantidad_base = '$cantPrinc', 
	  	   umedida_id = '$unidadMedida', 
	  	   cantidad_digitada = '$valor'
	  	   WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	 $base8->Execute($sql);
	 $op=0;
	 }
	 else{
	 	 $sql="SELECT cantidad_base2 FROM movimientobodegadetalletemp 
	  	  	   WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	 $valor=$base8->GetOne($sql);
	 $op=1;	
	 }
	 
	//print $sql;
	$respuesta= array($op,$cantGuard,$fila,$umedidaP['umedida_id']);
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValoresEntradaBodega"){
   	cambiarValoresEntradaBodega($json,$base8,$base2,$valor,$fila,$idUsuario,$unidadMedida);
}

function cambiarValoresEntradaBodega2($json,$base8,$base2,$valor,$fila,$idUsuario,$unidadMedida){
	$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);

	$sql = "SELECT recurso_id 	
			FROM movimientobodegadetalletemp 
			WHERE fila_numero = '$fila' AND usuario_id = '$idUsuario'";
	$recursoId=$base8->GetOne($sql);	
	
	$sql="SELECT recursoumedida_factor, umedida_id
     	   FROM recursoumedida WHERE recurso_id = '$recursoId' 
     	   AND recursoumedida_tipo = 'P'";
	 $umedidaP= $base2->GetRow($sql);
	
	$sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '$recursoId' 
     	   AND umedida_id = '$unidadMedida'";
	 $factor= $base2->GetOne($sql);
	
	 $cantPrinc= ($valor * $factor) / $umedidaP['recursoumedida_factor'];

	 $sql="UPDATE movimientobodegadetalletemp SET  
	  	   cantidad_base = '$cantPrinc', 
	  	   umedida_id = '$unidadMedida', 
	  	   cantidad_digitada = '$valor'
	  	   WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	 $base8->Execute($sql);
	 
	//print $sql;
	$respuesta['results']= $results;
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValoresEntradaBodega2"){
   	cambiarValoresEntradaBodega2($json,$base8,$base2,$valor,$fila,$idUsuario,$unidadMedida);
}

function cambiarValoresEntradaBodega3($json,$base8,$base2,$valor,$fila,$idUsuario){
	$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);

	 $sql="UPDATE movimientobodegadetalletemp SET   
	  	   precio_unitario = '$valor'
	  	   WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	 $base8->Execute($sql);	 
	//print $sql;
	$respuesta['results']= $results;
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarValoresEntradaBodega3"){
   	cambiarValoresEntradaBodega3($json,$base8,$base2,$valor,$fila,$idUsuario);
}

function guardarEntradaBodega($json,$base8,$base2,$base11,$idTipoMovimiento,$idFolio,$idDocumento,$ordenCompra,$idProveedor,$fecha,$idUsuario,$idMoneda,$obra){
	//$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);
    $fechaActual=date('Y-m-d h:m:i');
    $fechaMon=date('Y-m-d');   // esta fecha debe ser la del movimiento
	$fechaMon=$fecha;
    $sql="SELECT fila_numero, recurso_id, umedida_idbase, cantidad_base, umedida_id, cantidad_digitada, precio_unitario  
	 	   FROM movimientobodegadetalletemp 
	  	   WHERE usuario_id = '$idUsuario'";
	$resultados= $base8->Execute($sql);	
	$cuenta_registros=$resultados->RecordCount();
	$results=$base8->GetArray($sql);
	
	if($cuenta_registros > 0){
	
	    $sql = "SELECT COUNT(movimientobodega.movimientobodega_id)
				FROM movimientobodega
				WHERE movimientobodega.movimientobodega_foliodoc = $idFolio 
				AND movimientobodega.ordencompra_id = $ordenCompra 
				AND movimientobodega.proveedor_id = $idProveedor";
		$NFolio=$base8->GetOne($sql);
		
		if($NFolio == 0){	    
		
			$sql="SELECT MAX(proyecto_obraid) FROM movimientobodega WHERE proyecto_id = '$obra'";
			$obraid= $base8->GetOne($sql)+1;
			
			$sql="INSERT INTO movimientobodega(tipomovimiento_id, movimientobodega_digitacion, movimientobodega_fecha, documento_id, movimientobodega_foliodoc, usuario_id, ordencompra_id, proyecto_id, proyecto_obraid, proveedor_id) 
				  VALUES('$idTipoMovimiento', '$fechaActual', '$fecha', '$idDocumento', '$idFolio', '$idUsuario', '$ordenCompra', '$obra', '$obraid', '$idProveedor')";
			$base8->Execute($sql);
			
			$sql="SELECT MAX(movimientobodega_id) FROM movimientobodega";
			$idMovBodega=$base8->GetOne($sql);
		
		}
		else{
		
			$sql = "SELECT movimientobodega.movimientobodega_id
					FROM movimientobodega
					WHERE movimientobodega.movimientobodega_foliodoc = $idFolio 
					AND movimientobodega.ordencompra_id = $ordenCompra";
			$idMovBodega=$base8->GetOne($sql);		
		
			}
		

	}
			
			for($y=0;$y<$cuenta_registros;$y++)
		 		{
		 		if($idMoneda == 3){ 
		 				$sql = "SELECT dolar_valor FROM dolar WHERE dolar_fecha = '$fechaMon'";
						$equivalencia=$base11->GetOne($sql);
		 		}
		 		if($idMoneda == 2){ 
		 				$sql="SELECT ufvalor FROM uf WHERE uffecha = '$fechaMon'";
	    				$equivalencia=$base11->GetOne($sql);
		 		}
		 		if($idMoneda == 1){
		 			    $equivalencia=1;
		 		}	
		 		$valorPeso=$results[$y][6]*$equivalencia;
			 		//if($results[$y][5] > 0 || $results[$y][6] != ''){    SE CAMBIO EL OR POR AND  //
                	if($results[$y][5] > 0 && $results[$y][6] != ''){				
						 $sql="INSERT INTO movimientobodegadetalle(movimientobodega_id, recurso_id, umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, moneda_id, movimientobodegadetalle_estado, partida_id, movimientobodegadetalle_equivalencia) 
						 		VALUES ('$idMovBodega','".$results[$y][1]."','".$results[$y][2]."','".$results[$y][3]."','".$results[$y][4]."','".$results[$y][5]."','$valorPeso', '1', 0, 0,'$equivalencia')";
				 		 $base8->Execute($sql);
			 		}
		 		}
		 		//print $equivalencia.'-'.$idMoneda;
		 		
	$sql="DELETE FROM movimientobodegadetalletemp WHERE usuario_id = '$idUsuario'";
	$base8->Execute($sql);
	
	$sql="SELECT MAX(movimientobodega_id) FROM movimientobodega WHERE proyecto_id = '$obra'";
	$movimientobodega_id= $base8->GetOne($sql);
	 	 		
	//print $sql;
	$respuesta= array($movimientobodega_id);
    echo $json->encode($respuesta);
}

if ($id_funcion=="guardarEntradaBodega"){
   	guardarEntradaBodega($json,$base8,$base2,$base11,$idTipoMovimiento,$idFolio,$idDocumento,$ordenCompra,$idProveedor,$fecha,$idUsuario,$idMoneda,$obra);
}

function traerCantidadBodega($json,$base8,$base2,$idRecurso,$idUMedida,$obra,$valor,$idUsuario,$fecha){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);

	 $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'E' 
		   AND mv.movimientobodega_fecha <= '$fecha'";
	 $resultadoP1=$base8->GetOne($sql);	
	 
	 $sql="SELECT SUM(cantidad_base) as cantidad   
	 	   FROM movimientobodegadetalletemp  
	 	   WHERE recurso_id = '$idRecurso' AND usuario_id = '$idUsuario'";
	 $resultadoP2=$base8->GetOne($sql);	
	 
	 $resultadoP = $resultadoP1 - $resultadoP2;

	 $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'S' 
		   AND mv.movimientobodega_fecha <= '$fecha'";
	 $resultadoM=$base8->GetOne($sql);
	 
	 /////////////////////////////////////POSTERIOR /////////////////////////////
	 
	 $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'E' 
		   AND mv.movimientobodega_fecha > '$fecha'";
	 $resultadoIngPost=$base8->GetOne($sql);
	 
	 $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'S' 
		   AND mv.movimientobodega_fecha > '$fecha'";
	 $resultadoSalPost=$base8->GetOne($sql);
	 
	 $tempR = $resultadoIngPost - $resultadoSalPost;
	 
	 if($tempR < 0 ){ $Temp = abs($tempR); }
	 
	 ///////////////////////////////////////////////////////////////////////////////	 
	 
	 $saldo = $resultadoP - $resultadoM;
	 
	 $saldo = $saldo - $Temp;
	 
	  $sql="SELECT umedida_idbase
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id  

	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' GROUP BY recurso_id ";
	 $baseUMP=$base8->GetOne($sql);	
	 
	 $sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '$idRecurso' 
     	   AND umedida_id = '$idUMedida'";
	 $factor= $base2->GetOne($sql);
	 
	 $sql="SELECT recursoumedida_factor
     	   FROM recursoumedida WHERE recurso_id = '$idRecurso' 
     	   AND recursoumedida_tipo = 'P'";
	 $umedidaP= $base2->GetOne($sql);
	 
	 $sql="SELECT umedida_nombre 
     	   FROM umedida WHERE umedida_id = '$baseUMP'";
	 $nombreUMP= $base2->GetOne($sql);
	 
	 //$cantPrinc= ($valor * $factor) / $umedidaP;
	 $cantPrinc= ($valor / $factor) ;
	 
	 
	 //print $cantPrinc.' - '.$saldo;
	 if($cantPrinc > $saldo){ $estado=1; }
	 else { $estado=0; }
	 
	 
	//print $sql;
	$respuesta= array($cantPrinc,$estado,$saldo,$nombreUMP);
    echo $json->encode($respuesta);
}

if ($id_funcion=="traerCantidadBodega"){
   	traerCantidadBodega($json,$base8,$base2,$idRecurso,$idUMedida,$obra,$valor,$idUsuario,$fecha);
}

//////////////////////////////////////////////////////////////////////////////////////

function generarTemporalSalidaBodega($json,$base8,$base2,$idUsuario,$obra,$idRecurso,$idUMedida,$valor,$idPartida,$opcion,$valor2,$idMoneda,$fecha){
	//$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);
	$fechaActual=date('Y-m-d');

	$sql="SELECT recursoumedida_factor, umedida_id
     	   FROM recursoumedida WHERE recurso_id = '$idRecurso' 
     	   AND recursoumedida_tipo = 'P'";
	 $umedidaP= $base2->GetRow($sql);
	
	$sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '$idRecurso' 
     	   AND umedida_id = '$idUMedida'";
	 $factor= $base2->GetOne($sql);

	 $cantPrinc= ($valor * $factor) / $umedidaP['recursoumedida_factor'];
	 
	 $sql="SELECT MAX(fila_numero) 
	  	   WHERE usuario_id = '$idUsuario'";
	 $fila=$base8->GetOne($sql)+1;
	 
	 //print 'dd'.$valor2;
	 
	 if($valor2 == 0 || $valor2 == "" || $valor2 == "undefined"){
	// $pmp = $base8->GetOne("SELECT PMP($obra,$idRecurso,'$fecha')");
				if($umedidaP[1] == $idUMedida){
							
				
				
				
				
				    $sql= " SELECT
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor) * 
							  (SELECT recursoumedida.recursoumedida_factor FROM recursoumedida WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso.") AS FIELD_1
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$fecha."'
							ORDER BY
							".PREFIJO."LOGOBR.movimientobodega.movimientobodega_digitacion DESC
							LIMIT 1";
						
				
				/*
				
					$sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM recursoumedida
							   WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso.")
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$fecha."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MAX(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$fecha."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
					*/
					 $pmp = $base2->GetOne($sql);
					 
					 if($pmp == ''){
					 /*
					  $sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM recursoumedida
							   WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso.")
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$fecha."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MIN(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$fecha."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
							 */
							  $sql= "   SELECT
										  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor) * 
										  (SELECT recursoumedida.recursoumedida_factor FROM recursoumedida WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso.") AS FIELD_1
										FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$fecha."'
										ORDER BY
										".PREFIJO."LOGOBR.movimientobodega.movimientobodega_digitacion DESC
										LIMIT 1";
							$pmp = $base2->GetOne($sql);
					 }				 
					 
					 
				}
				else{
					/*
							  
							   $sql= "   SELECT 
											  IF(".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = ".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_idbase,
				
												  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario ) /
													(SELECT recursoumedida.recursoumedida_factor
												   FROM recursoumedida
												   WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso." ),
												   ".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario
											  )
							  		    FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$fecha."'
										ORDER BY
										".PREFIJO."LOGOBR.movimientobodega.movimientobodega_digitacion DESC
										LIMIT 1";
										
							*/
							
							
								$sql= " SELECT									
											  IF(".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = ".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_idbase,
				
												  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario ) /
													(SELECT recursoumedida.recursoumedida_factor
												   FROM recursoumedida
												   WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso." ),
												   ".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario
											  )
										FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$fecha."'
										ORDER BY
											".PREFIJO."LOGOBR.movimientobodega.movimientobodega_digitacion DESC
										LIMIT 1";
														
								$pmp = $base2->GetOne($sql);
					 

					 
					 if($pmp == ''){
					 /*
					  $sql ="SELECT 
					          IF(".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = ".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_idbase,

								  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario ) /
									(SELECT recursoumedida.recursoumedida_factor
								   FROM recursoumedida
								   WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso." ),
								   ".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario
					  		  )

							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$fecha."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MIN(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$fecha."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
					 */
					 
					 $sql= " SELECT									
											  IF(".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = ".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_idbase,
				
												  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario ) /
													(SELECT recursoumedida.recursoumedida_factor
												   FROM recursoumedida
												   WHERE recursoumedida.umedida_id = ".$idUMedida." AND recursoumedida.recurso_id = ".$idRecurso." ),
												   ".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario
											  )
										FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$obra." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$fecha."'
										ORDER BY
											".PREFIJO."LOGOBR.movimientobodega.movimientobodega_digitacion DESC
										LIMIT 1";
														
								$pmp = $base2->GetOne($sql);
					 
					 $pmp = $base2->GetOne($sql);
					 
					 }
					
				}	
	 }
	 else{
	 $pmp = $valor2;
	 }	 
	 //print $sql;
	 if($idMoneda == 0 || $idMoneda == "" || $idMoneda == "undefined"){
	 
	 $sql="SELECT mvd.moneda_id
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' GROUP BY recurso_id ";
	 $moneda=$base8->GetOne($sql);		 
	 }
	 else{
	 $moneda = $idMoneda;
	 }
	 
	 
	 //////////////////////////////////////////
	 
	  $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'E' 
		   AND mv.movimientobodega_fecha <= '$fecha'";
	 $resultadoP1=$base8->GetOne($sql);	
	 
	 $sql="SELECT SUM(cantidad_base) as cantidad   
	 	   FROM movimientobodegadetalletemp  
	 	   WHERE recurso_id = '$idRecurso' AND usuario_id = '$idUsuario'";
	 $resultadoP2=$base8->GetOne($sql);	
	 
	 $resultadoP = $resultadoP1 - $resultadoP2;

	 $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'S' 
		   AND mv.movimientobodega_fecha <= '$fecha'";
	 $resultadoM=$base8->GetOne($sql);
	 
	 /////////////////////////////////////POSTERIOR /////////////////////////////
	 
	 $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'E' 
		   AND mv.movimientobodega_fecha > '$fecha'";
	 $resultadoIngPost=$base8->GetOne($sql);
	 
	 $sql="SELECT SUM(mvd.movimientobodegadetalle_cantidadbase) as cantidad   
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id 
	 	   JOIN tipomovimiento t ON mv.tipomovimiento_id = t.tipomovimiento_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' AND t.tipomovimiento_es = 'S' 
		   AND mv.movimientobodega_fecha > '$fecha'";
	 $resultadoSalPost=$base8->GetOne($sql);
	 
	 $tempR = $resultadoIngPost - $resultadoSalPost;
	 
	 if($tempR < 0 ){ $Temp = abs($tempR); }
	 
	 ///////////////////////////////////////////////////////////////////////////////	 
	 
	 $saldo = $resultadoP - $resultadoM;
	 
	 $saldo = $saldo - $Temp;
	 /*
	  $sql="SELECT umedida_idbase
	 	   FROM movimientobodegadetalle mvd 
	 	   JOIN movimientobodega mv ON mvd.movimientobodega_id = mv.movimientobodega_id  
	 	   WHERE mvd.recurso_id = '$idRecurso' AND mv.proyecto_id = '$obra' GROUP BY recurso_id ";
	 $baseUMP=$base8->GetOne($sql);	
	 */
	 
	 $sql="SELECT umedida_id
     	   FROM recursoumedida WHERE recurso_id = '$idRecurso' 
     	   AND recursoumedida_tipo = 'P'";
	 $baseUMP=$base2->GetOne($sql);
	 
	 $sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '$idRecurso' 
     	   AND umedida_id = '$idUMedida'";
	 $factor= $base2->GetOne($sql);
	 
	 $sql="SELECT recursoumedida_factor
     	   FROM recursoumedida WHERE recurso_id = '$idRecurso' 
     	   AND recursoumedida_tipo = 'P'";
	 $umedidaP= $base2->GetOne($sql);
	 
	 $sql="SELECT umedida_nombre 
     	   FROM umedida WHERE umedida_id = '$baseUMP'";
	 $nombreUMP= $base2->GetOne($sql);
	 
	 //$cantPrincip= ($valor * $factor) / $umedidaP;
	 
	 $cantPrincip= ($valor / $factor) ;
	 
	 //print $cantPrinc.' - '.$saldo;
	 if($cantPrincip > $saldo){ $estado=1; }
	 else { $estado=0; }
	 
	 if($estado == 0 || $opcion == 2){
	 ////////////////////////////////////////////
	 
	 $sql="INSERT INTO movimientobodegadetalletemp 
	 	   (fila_numero, recurso_id, umedida_idbase, cantidad_base, umedida_id, cantidad_digitada, precio_unitario, usuario_id, presupuestopartida_id, moneda_id) 
	 	   VALUES('$fila', '$idRecurso', '".$baseUMP."', '$cantPrincip', '$idUMedida', '$valor', '$pmp', '$idUsuario', '$idPartida', '$moneda')";
	 $base8->Execute($sql);
	 }
	//print $sql; 
	$respuesta= array($opcion);
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarTemporalSalidaBodega"){
   	generarTemporalSalidaBodega($json,$base8,$base2,$idUsuario,$obra,$idRecurso,$idUMedida,$valor,$idPartida,$opcion,$valor2,$idMoneda,$fecha);
}

function borrarTempSalidaBodega($json,$base8,$valor,$opcion){
	//$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);

	 $sql="DELETE FROM movimientobodegadetalletemp
	  	   WHERE movimientobodegadetalletemp_id = '$valor'";
	 $base8->Execute($sql);	 
	//print $sql;
	$respuesta= array($opcion); 
    echo $json->encode($respuesta); 
}

if ($id_funcion=="borrarTempSalidaBodega"){
   	borrarTempSalidaBodega($json,$base8,$valor,$opcion);
}

function guardarSalidaBodega($json,$base8,$base2,$idTipoMovimiento,$idFolio,$idDocumento,$idProveedor,$fecha,$idUsuario,$obra,$idObraDestino,$ordenCompra){
	//$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);
    $fechaActual=date('Y-m-d h:m:i');
    $sql="SELECT fila_numero, recurso_id, umedida_idbase, cantidad_base, umedida_id, cantidad_digitada, precio_unitario, presupuestopartida_id, moneda_id   
	 	   FROM movimientobodegadetalletemp 
	  	   WHERE usuario_id = '$idUsuario'";
	$resultados= $base8->Execute($sql);	
	$cuenta_registros=$resultados->RecordCount();
	$results=$base8->GetArray($sql);
	
	if($cuenta_registros > 0){		
		
		$sql="SELECT MAX(proyecto_obraid) FROM movimientobodega WHERE proyecto_id = '$obra'";
		$obraid= $base8->GetOne($sql)+1;
		
		$sql="INSERT INTO movimientobodega(tipomovimiento_id, movimientobodega_digitacion, movimientobodega_fecha, documento_id, movimientobodega_foliodoc, usuario_id, ordencompra_id, proyecto_id, proyecto_obraid, proveedor_id, proyecto_destinoid) 
			  VALUES('$idTipoMovimiento', '$fechaActual', '$fecha', '$idDocumento', '$idFolio', '$idUsuario', '$ordenCompra', '$obra', '$obraid', '$idProveedor', '$idObraDestino')";
		$base8->Execute($sql);
		
		$sql="SELECT MAX(movimientobodega_id) FROM movimientobodega";
		$idMovBodega=$base8->GetOne($sql);
	}
			
			for($y=0;$y<$cuenta_registros;$y++)
		 		{
				 $sql="INSERT INTO movimientobodegadetalle(movimientobodega_id, recurso_id, umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, moneda_id, movimientobodegadetalle_estado, partida_id) 
				 		VALUES ('$idMovBodega','".$results[$y][1]."','".$results[$y][2]."','".$results[$y][3]."','".$results[$y][4]."','".$results[$y][5]."','".$results[$y][6]."', '".$results[$y][8]."', 0, '".$results[$y][7]."')";
		 		 $base8->Execute($sql);
		 		}
		 		
	$sql="DELETE FROM movimientobodegadetalletemp WHERE usuario_id = '$idUsuario'";
	$base8->Execute($sql);
	 	 		
	$sql="SELECT MAX(movimientobodega_id) FROM movimientobodega WHERE proyecto_id = '$obra'";
	$movimientobodega_id= $base8->GetOne($sql);
	 	 		
	//print $sql;
	$respuesta= array($movimientobodega_id);
    echo $json->encode($respuesta);
}

if ($id_funcion=="guardarSalidaBodega"){
   	guardarSalidaBodega($json,$base8,$base2,$idTipoMovimiento,$idFolio,$idDocumento,$idProveedor,$fecha,$idUsuario,$obra,$idObraDestino,$ordenCompra);
}

function cargar_umedida($json,$base2,$opcion){
	$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    
    $sql = "SELECT umedida_nombre FROM recursoumedida JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recurso_id = '$opcion' AND recursoumedida_tipo = 'P' ";
	$NOMB=$base2->GetOne($sql);
    
	$sql = "SELECT umedida.umedida_id as id, CONCAT(umedida_nombre,' de ',recursoumedida_factor,' ','$NOMB') AS nom FROM recursoumedida JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recurso_id = '$opcion'  ORDER BY umedida_nombre ";
	$menus2=$base2->GetArray($sql);
	$respuesta["results"]=$menus2;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cargar_umedida"){
   	cargar_umedida($json,$base2,$opcion);
}

function generarAvancePartida($json,$base8,$idPartida,$obra,$fecha,$avance,$cantidad,$observacion,$pagina){
	$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $fechaActual=date('Y-m-d h:m:i'); 
      
	$sql = "INSERT INTO avance(proyecto_codigo, presupuestopartida_id, avance_fecha, avance_porcentaje, avance_cantidad, avance_observacion, avance_fechahora) 
			VALUES('$obra', '$idPartida', '$fecha', '$avance', '$cantidad', '$observacion', '$fechaActual')";
	$base8->Execute($sql);
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarAvancePartida"){
   	generarAvancePartida($json,$base8,$idPartida,$obra,$fecha,$avance,$cantidad,$observacion,$pagina);
}

function agregarControlManoObra($json,$base8,$base3,$idPartida,$idUsuario,$idRecurso,$horario,$obra,$fecha){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM); 
    //$fechaActual=date('m-Y');
    
	$separa = explode('-',$fecha);
	$ano = $separa[0];
	$mes = $separa[1];
	$dia = $separa[2];

    $fechaActual=$mes.'-'.$ano;
    
    $sql="SELECT SUM(turno.turno_factor)
		  FROM turno
  		  INNER JOIN manoobra ON (turno.turno_id = manoobra.turno_id)
		  WHERE
		  manoobra.personal_nif = $idRecurso AND 
		  manoobra.manoobra_fecha = '$fecha' AND 
		  manoobra.proyecto_codigo = $obra
		  GROUP BY manoobra.personal_nif";
    $valorFactor=$base8->GetOne($sql); 
    //print $sql;
	/*
    $sql="SELECT
			((SELECT SUM(variableperiodo.variableperiodo_valor) FROM variableperiodo
			 INNER JOIN altabaja ON (variableperiodo.personal_codigo =
			 altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
			 altabaja.proyecto_codigo) WHERE (variableperiodo.periodo_codigo =
			'$fechaActual')
			 AND (variableperiodo.proyecto_codigo = $obra) AND ((
			 variableperiodo.variable_codigo = 'H022') OR
			(variableperiodo.variable_codigo
			 = 'D024') OR (variableperiodo.variable_codigo = 'P021')) AND (
			 variableperiodo.personal_codigo = '$idRecurso'))  
 			+ 
		 ((SELECT `empresa`.empresa_tasa
			FROM `empresa`
		     INNER JOIN ".PREFIJO."GESPRO.proyecto ON (`empresa`.empresa_codigo =
		     ".PREFIJO."GESPRO.proyecto.empresa_codigo)
			WHERE (".PREFIJO."GESPRO.proyecto.proyecto_codigo = $obra))
			*
       	(SELECT SUM(variableperiodo.variableperiodo_valor) 
       	   FROM variableperiodo
	       INNER JOIN altabaja ON (variableperiodo.personal_codigo =
	       altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
	       altabaja.proyecto_codigo) WHERE (variableperiodo.periodo_codigo =
	       '$fechaActual') AND (variableperiodo.proyecto_codigo = $obra) AND (
	       variableperiodo.variable_codigo = 'H023') AND (
	       variableperiodo.personal_codigo = '$idRecurso'))       
       		/       
       100))/30       
		FROM variableperiodo
		     INNER JOIN altabaja ON (variableperiodo.personal_codigo =
		     altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
		     altabaja.proyecto_codigo)
		WHERE (variableperiodo.periodo_codigo = '$fechaActual') AND
		      (variableperiodo.proyecto_codigo = $obra) AND
		      ((variableperiodo.variable_codigo = 'H022') OR
		      (variableperiodo.variable_codigo = 'D024') OR
		      (variableperiodo.variable_codigo = 'P021')) AND
		      (variableperiodo.personal_codigo = '$idRecurso')
		      GROUP BY variableperiodo.personal_codigo";
		*/
		/*
		$sql="  SELECT 
				  `manoobra`.manoobra_valor
				FROM
				  `manoobra`
				WHERE
				  `manoobra`.manoobra_id = (SELECT
				  (SELECT MAX(m.manoobra_id) FROM manoobra AS m WHERE  m.personal_nif = $idRecurso AND  m.proyecto_codigo = $obra ) as id
				FROM
				  manoobra
				WHERE
				  manoobra.personal_nif = $idRecurso AND
				  manoobra.proyecto_codigo = $obra
				GROUP BY
				  manoobra.personal_nif)";
		$valor=$base8->GetOne($sql);      
		*/
		//if($valor == "" || $valor == 0){			
			$sql="SELECT variableperiodo.variableperiodo_valor / 30
		       	   FROM variableperiodo
			       INNER JOIN altabaja ON (variableperiodo.personal_codigo =
			       altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
			       altabaja.proyecto_codigo) WHERE (variableperiodo.proyecto_codigo = $obra) AND (
			       variableperiodo.variable_codigo = 'H001') AND (
			       variableperiodo.personal_codigo = '$idRecurso') AND (variableperiodo_valor <> 0) ";
			$valor=$base3->GetOne($sql);
			$estado=0; 
		//}
	//	else{
		//	$estado=0;		//1	
	//	}
		
		$sql="SELECT turno_factor FROM turno WHERE turno_id = $horario";
		$factor=$base8->GetOne($sql);
		$valor = $valor * $factor;
		//print '<BR>'.$factor;
		$facTemp = $valorFactor + $factor;
	if($facTemp <= 1){	
       // print $sql;
	$sql = "INSERT INTO manoobratemp(personal_nif, presupuestopartida_id, turno_id, manoobra_valor, estado, usuario_id, proyecto_codigo) 
			VALUES('$idRecurso', '$idPartida', '$horario', '$valor', '$estado','$idUsuario',$obra)";
	$base8->Execute($sql);
	$op=0;
	}
	else 
	{
	$op=1;	
	}
	$respuesta=array($pagina,$op);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarControlManoObra"){
   	agregarControlManoObra($json,$base8,$base3,$idPartida,$idUsuario,$idRecurso,$horario,$obra,$fecha);
}

function borrarControlManoObraTemp($json,$base8,$valor){
	$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
      
	$sql = "DELETE FROM manoobratemp WHERE manoobratemp_id = $valor";
	$base8->Execute($sql);
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarControlManoObraTemp"){
   	borrarControlManoObraTemp($json,$base8,$valor);
}

function ingresarControlManoObraFinal($json,$base8,$idUsuario,$obra,$fecha){
	$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $fechaActual=date('Y-m-d h:m:i'); 
      
	$sql = "SELECT personal_nif, presupuestopartida_id, turno_id, manoobra_valor, estado, proyecto_codigo FROM manoobratemp WHERE usuario_id = '$idUsuario'";
	$resultados= $base8->Execute($sql);	
	$cuenta_registros=$resultados->RecordCount();
	$results=$base8->GetArray($sql);
	
	if($cuenta_registros > 0){		
	
		
				for($y=0;$y<$cuenta_registros;$y++)
		 		{
					
					/*
					$sql="SELECT variableperiodo.variableperiodo_valor / 30
								   FROM variableperiodo
								   INNER JOIN altabaja ON (variableperiodo.personal_codigo =
								   altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
								   altabaja.proyecto_codigo) WHERE (variableperiodo.proyecto_codigo = ".$results[$y][5].") AND (
								   variableperiodo.variable_codigo = 'H001') AND (
								   variableperiodo.personal_codigo = '".$results[$y][0]."') AND (variableperiodo_valor <> 0) ";
							$valor=$base3->GetOne($sql);
					*/
					
					
				 $sql="INSERT INTO manoobra(manoobra_fecha ,proyecto_codigo, personal_nif, presupuestopartida_id, turno_id, manoobra_valor, manoobra_prov1, manoobra_prov2, manoobra_prov3, manoobra_estado) 
				 		VALUES ('$fecha', ".$results[$y][5].",'".$results[$y][0]."','".$results[$y][1]."','".$results[$y][2]."','".$results[$y][3]."','0','0', '0', '".$results[$y][4]."')";
		 		 $base8->Execute($sql);
		 		}		
	}	
	
	$sql = "DELETE FROM manoobratemp WHERE usuario_id = '$idUsuario'";
	$base8->Execute($sql);
	
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarControlManoObraFinal"){
   	ingresarControlManoObraFinal($json,$base8,$idUsuario,$obra,$fecha);
}

function traerPartidaPresup($json,$base4,$idPartida,$obra){
	//$respuesta= array();
	//$base4->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
      
	$sql = "SELECT partida.partida_nombre,
			  presupuestopartida.presupuestopartida_id
			FROM presupuestopartida
			  INNER JOIN partida ON (presupuestopartida.partida_id = partida.partida_codigo)
			  INNER JOIN presupuesto ON (presupuestopartida.presupuesto_id = presupuesto.presupuesto_id)
			WHERE
			  partida.partida_codigo = $idPartida AND 
			  presupuesto.proyecto_codigo = $obra
			  AND presupuesto.presupuesto_version = (SELECT
			  MAX(presupuesto_version) FROM presupuesto  WHERE
			  proyecto_codigo = $obra)
			  ORDER BY partida_nombre";
	$resultados= $base4->Execute($sql);	
	$cuenta_registros=$resultados->RecordCount();
	$nombrePartida=$base4->GetRow($sql);
	$respuesta=array($nombrePartida[0],$nombrePartida[1],$cuenta_registros);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="traerPartidaPresup"){
   	traerPartidaPresup($json,$base4,$idPartida,$obra);
}

function operacionManoObra($json,$base8,$base3,$idPartida,$obra,$pagina,$personal_nif,$fecha,$horario,$idManoObra){
	$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $fechaActual2=date('Y-m-d h:m:i'); 
      
	$sql = "SELECT turno_id, manoobra_id  
			FROM manoobra 
			WHERE personal_nif = '$personal_nif' AND proyecto_codigo = '$obra' 
			AND manoobra_fecha = '$fecha'";
	$resultados= $base8->Execute($sql);	
	$cuenta_registros=$resultados->RecordCount();
	$turn=$base8->GetRow($sql);
	//print $sql;
	
	if($cuenta_registros > 1){
		
		$sql = "DELETE  
				FROM manoobra 
				WHERE personal_nif = '$personal_nif' AND proyecto_codigo = '$obra' 
				AND manoobra_fecha = '$fecha' AND turno_id = '$horario'";
		$base8->Execute($sql);
	
	}	
	
	if($turn[0] != $horario){
		
		if($turn[0] == 3 && $cuenta_registros == 1){		
			$sql="DELETE FROM manoobra WHERE manoobra_id = '".$turn[1]."' ";
			$base8->Execute($sql);
		}
		
		if($horario == 3){		
			$sql="DELETE FROM manoobra WHERE personal_nif = '$personal_nif' 
			AND proyecto_codigo = '$obra' AND manoobra_fecha = '$fecha' ";
			$base8->Execute($sql);
		}			
		
		$separa = explode('-',$fecha);
		$ano = $separa[0];
		$mes = $separa[1];
		$dia = $separa[2];
	
	    $fechaActual=$mes.'-'.$ano;
		/*
	    $sql="SELECT
				((SELECT SUM(variableperiodo.variableperiodo_valor) FROM variableperiodo
				 INNER JOIN altabaja ON (variableperiodo.personal_codigo =
				 altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
				 altabaja.proyecto_codigo) WHERE (variableperiodo.periodo_codigo =
				'$fechaActual')
				 AND (variableperiodo.proyecto_codigo = $obra) AND ((
				 variableperiodo.variable_codigo = 'H022') OR
				(variableperiodo.variable_codigo
				 = 'D024') OR (variableperiodo.variable_codigo = 'P021')) AND (
				 variableperiodo.personal_codigo = '$personal_nif'))  
	 			+ 
			 ((SELECT `empresa`.empresa_tasa
				FROM `empresa`
			     INNER JOIN ".PREFIJO."GESPRO.proyecto ON (`empresa`.empresa_codigo =
			     ".PREFIJO."GESPRO.proyecto.empresa_codigo)
				WHERE (".PREFIJO."GESPRO.proyecto.proyecto_codigo = $obra))
				*
	       	(SELECT SUM(variableperiodo.variableperiodo_valor) 
	       	   FROM variableperiodo
		       INNER JOIN altabaja ON (variableperiodo.personal_codigo =
		       altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
		       altabaja.proyecto_codigo) WHERE (variableperiodo.periodo_codigo =
		       '$fechaActual') AND (variableperiodo.proyecto_codigo = $obra) AND (
		       variableperiodo.variable_codigo = 'H023') AND (
		       variableperiodo.personal_codigo = '$personal_nif'))       
	       		/       
	       100))/30       
			FROM variableperiodo
			     INNER JOIN altabaja ON (variableperiodo.personal_codigo =
			     altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
			     altabaja.proyecto_codigo)
			WHERE (variableperiodo.periodo_codigo = '$fechaActual') AND
			      (variableperiodo.proyecto_codigo = $obra) AND
			      ((variableperiodo.variable_codigo = 'H022') OR
			      (variableperiodo.variable_codigo = 'D024') OR
			      (variableperiodo.variable_codigo = 'P021')) AND
			      (variableperiodo.personal_codigo = '$personal_nif')
			      GROUP BY variableperiodo.personal_codigo";
			*/
			$sql="SELECT variableperiodo.variableperiodo_valor / 30
		       	   FROM variableperiodo
			       INNER JOIN altabaja ON (variableperiodo.personal_codigo =
			       altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
			       altabaja.proyecto_codigo) WHERE (variableperiodo.proyecto_codigo = $obra) AND (
			       variableperiodo.variable_codigo = 'H001') AND (
			       variableperiodo.personal_codigo = '$personal_nif') AND (variableperiodo_valor <> 0) ";
			$valor=$base3->GetOne($sql);      
			
			if($valor == "" || $valor == 0){			
				$sql="SELECT variableperiodo.variableperiodo_valor / 30
			       	   FROM variableperiodo
				       INNER JOIN altabaja ON (variableperiodo.personal_codigo =
				       altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
				       altabaja.proyecto_codigo) WHERE (variableperiodo.proyecto_codigo = $obra) AND (
				       variableperiodo.variable_codigo = 'H001') AND (
				       variableperiodo.personal_codigo = '$personal_nif') AND (variableperiodo_valor <> 0) ";
				$valor=$base3->GetOne($sql);
				$estado=0; 
			}
			else{
				$estado=1;			
			}
			
			$sql="SELECT turno_factor FROM turno WHERE turno_id = $horario";
			$factor=$base8->GetOne($sql);
			$valor = $valor * $factor;
			
	       // print $sql;
		$sql = "INSERT INTO manoobra(manoobra_fecha, proyecto_codigo, personal_nif, presupuestopartida_id, turno_id, manoobra_valor, manoobra_estado, manoobra_digitacion) 
				VALUES('$fecha', '$obra', '$personal_nif', '$idPartida', '$horario', '$valor', '$estado','$fechaActual2')";
		$base8->Execute($sql);				
			
			}
			else{
				$sql = "UPDATE manoobra SET presupuestopartida_id = '$idPartida' WHERE manoobra_id = '".$turn[1]."'";
				$base8->Execute($sql);	
			}	
			
	//	}	
	
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="operacionManoObra"){
   	operacionManoObra($json,$base8,$base3,$idPartida,$obra,$pagina,$personal_nif,$fecha,$horario,$idManoObra);
}

function validarFolio($json,$base8,$valor,$documento,$orden_compra){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
     if($documento == 'GDESP'){
	$sql = "SELECT COUNT(movimientobodega.movimientobodega_id)
			FROM movimientobodega
			WHERE movimientobodega.movimientobodega_foliodoc = $valor 
			AND movimientobodega.ordencompra_id = $orden_compra";
	$cantidad=$base8->GetOne($sql);
     }
     else{
     $cantidad=0;	
     }
	$respuesta=array($cantidad);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="validarFolio"){
   	validarFolio($json,$base8,$valor,$documento,$orden_compra);
}


function validarDetalleIngresoBodega($json,$base8,$base2,$idUsuario,$valor,$cantidad){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    $fila = $valor;
    
    $sql = "SELECT cantidad_base2 FROM movimientobodegadetalletemp WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	$cantInicial = $base8->GetOne($sql);
	
	
	$sql = "SELECT recurso_id, cantidad_base2, precio_unitariobase, umedida_id  	
			FROM movimientobodegadetalletemp 
			WHERE fila_numero = '$fila' AND usuario_id = '$idUsuario'";
	$recursoId=$base8->GetRow($sql);
	
	$sql="SELECT recursoumedida_factor, umedida_id
     	   FROM recursoumedida WHERE recurso_id = '".$recursoId[0]."' 
     	   AND recursoumedida_tipo = 'P'";
	 $umedidaP= $base2->GetRow($sql);
	
	 $sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '".$recursoId[0]."' 
     	   AND recursoumedida_tipo = 'P'";
	 $factor= $base2->GetOne($sql);
	 
	 $sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '".$recursoId[0]."' 
     	   AND umedida_id = '".$recursoId[3]."'";
	 $factorSec= $base2->GetOne($sql);
	 /*
	 if($umedidaP[1] == $recursoId[3]){
	 	  $cantPrinc= $cantidad;
	 	  $cantBas= $recursoId[1];
	 }
	 else{
	 	  $cantPrinc= $cantidad *  $factorSec;	
	 	  $cantBas = $recursoId[1] / $factorSec;
	 }
	 //print
	 */
	  
    $cantPrinc =  $cantidad / $factorSec;
	
	if($cantInicial >= $cantidad){
	
	
    $sql="UPDATE movimientobodegadetalletemp SET   
	  	   cantidad_digitada = '$cantidad',
	  	   cantidad_base = '$cantPrinc'
	  	   WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	$base8->Execute($sql);
    }
	 
	$sql = "SELECT precio_unitario FROM movimientobodegadetalletemp WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	$valorPrecio = $base8->GetOne($sql);
	
	$respuesta=array(0,$cantidad,$fila,$valorPrecio,$cantInicial,$cantPrinc,$cantInicial);
    echo $json->encode($respuesta);
    
}

if ($id_funcion=="validarDetalleIngresoBodega"){
   	validarDetalleIngresoBodega($json,$base8,$base2,$idUsuario,$valor,$cantidad,$idUMedida,$valorPrecio);
}

function agregarArriendo($json,$base8,$nombreArriendo,$gdespacho,$ocompra,$start_date,$end_date,$arriendoperiodo_id,$obra,$idUsuario,$detalleordencompra_id,$valor,$diaValor){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);

	$sql = "INSERT INTO arriendo (arriendo_nombre, proyecto_id, arriendo_gdespacho, ordencompra_id, 
			arriendoperiodo_id, arriendo_fdesde, arriendo_fhasta, arriendo_estado, detalleordencompra_id, arriendo_valordia, usuario_id) 
			VALUES ('$nombreArriendo', '$obra', '$gdespacho', '$ocompra', '$arriendoperiodo_id', '$start_date', '$end_date', '1', '$detalleordencompra_id', '$diaValor', '$idUsuario')";
	$base8->Execute($sql);

	$respuesta=array($ocompra);
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarArriendo"){
   	agregarArriendo($json,$base8,$nombreArriendo,$gdespacho,$ocompra,$start_date,$end_date,$arriendoperiodo_id,$obra,$idUsuario,$detalleordencompra_id,$valor,$diaValor);
}

function eliminarArriendo($json,$base8,$arriendo,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
    $sql = "SELECT COUNT(arriendocontrol_id) FROM arriendocontrol WHERE arriendo_id = $arriendo";
	$cantidad=$base8->GetOne($sql);
	if($cantidad == 0){
	$sql = "DELETE FROM arriendo WHERE arriendo_id = $arriendo";
	$base8->Execute($sql);
	$op=0;
	}
	else {
	$op=1;	
	}
	$respuesta=array($pagina,$op);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarArriendo"){
   	eliminarArriendo($json,$base8,$arriendo,$pagina);
}

function agregarArriendoControl($json,$base8,$arriendo,$start_date,$end_date,$idPartida,$idUsuario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
    //$sql = "SELECT COUNT(arriendocontrol_id) FROM arriendocontrol WHERE arriendo_id = $arriendo";
	//$cantidad=$base8->GetOne($sql);
	//if($cantidad == 0){
	$sql = "INSERT INTO arriendocontrol(arriendo_id, arriendocontrol_fdesde, arriendocontrol_fhasta, presupuestopartida_id, usuario_id) 
		    VALUES ('$arriendo', '$start_date', '$end_date', '$idPartida', '$idUsuario')";
	$base8->Execute($sql);
	//$op=0;
	//}
	//else {
	//$op=1;	
	//}
	$respuesta=array($arriendo,$op);
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarArriendoControl"){
   	agregarArriendoControl($json,$base8,$arriendo,$start_date,$end_date,$idPartida,$idUsuario);
}

function eliminarArriendoControl($json,$base8,$arriendo,$valor){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "DELETE FROM arriendocontrol WHERE arriendocontrol_id = $valor";
	$base8->Execute($sql);

	$respuesta=array($arriendo);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarArriendoControl"){
   	eliminarArriendoControl($json,$base8,$arriendo,$valor);
}

function agregarCajaChica($json,$base8,$obra,$start_date,$idDocumento,$idFolio,$valor,$idPartida,$idRecurso,$cantidad,$proveedor_id){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "INSERT INTO cajachica(proyecto_id, cajachica_fecha, documento_id, cajachica_foliodocto, cajachica_monto, presupuestopartida_id, recurso_id, cajachica_cantidad, proveedor_codigo) VALUES ('$obra', '$start_date', '$idDocumento', '$idFolio', '$valor', '$idPartida', '$idRecurso', '$cantidad', '$proveedor_id')";
	$base8->Execute($sql);

	$respuesta=array($obra);
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarCajaChica"){
   	agregarCajaChica($json,$base8,$obra,$start_date,$idDocumento,$idFolio,$valor,$idPartida,$idRecurso,$cantidad,$proveedor_id);
}


function eliminarCajaChica($json,$base8,$valor,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "DELETE FROM cajachica WHERE cajachica_id = $valor";
	$base8->Execute($sql);

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarCajaChica"){
   	eliminarCajaChica($json,$base8,$valor,$pagina);
}

function cambiarCantidadSolictudMaterial($json,$base8,$valor,$idDetalleSolicitud,$cantidad,$idSolicitud){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "UPDATE detallesolicitudmaterial SET detallesolicitudmaterial_cantidad = '$valor' WHERE detallesolicitudmaterial_id = $idDetalleSolicitud";
	$base8->Execute($sql);

	$respuesta=array($idSolicitud);
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarCantidadSolictudMaterial"){
   	cambiarCantidadSolictudMaterial($json,$base8,$valor,$idDetalleSolicitud,$cantidad,$idSolicitud);
}

function eliminarDetalleSolicitud($json,$base8,$idDetalleSolicitud,$idSolicitud,$valor){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "UPDATE detallesolicitudmaterial SET detallesolicitudmaterial_estado = '1', detallesolicitudmaterial_comentario = '$valor' WHERE detallesolicitudmaterial_id = $idDetalleSolicitud";
	$base8->Execute($sql);

	$respuesta=array($idDetalleSolicitud,$idSolicitud,1);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarDetalleSolicitud"){
   	eliminarDetalleSolicitud($json,$base8,$idDetalleSolicitud,$idSolicitud,$valor);
}

function ingresarSubContrato($json,$base8,$obra,$idUsuario,$nombreArriendo,$nombreArriendo,$ocompra,$start_date,$end_date,$facturacion,$manoobra,$material,$proveedor_id,$nfactura){
	//$respuesta= array();
	//$base8->debug=true;

    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $fecha_digitacion = date('Y-m-d H:m:s');
	$sql = "INSERT INTO subcontrato (proyecto_id, subcontrato_nombre, subcontrato_fechainicio, subcontrato_fechatermino, subcontrato_facturacion, ordencompra_id, subcontrato_estado, subcontrato_montomanoobra, subcontrato_montomaterial, usuario_id, proveedor_codigo, subcontrato_nfactura,subcontrato_fechahoradigitacion) VALUES
									($obra, '$nombreArriendo', '$start_date', '$end_date', '$facturacion', '$ocompra', 1, '$manoobra', '$material', '$idUsuario', $proveedor_id, $nfactura,'$fecha_digitacion')";
	$base8->Execute($sql);

	$respuesta=array($obra);
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarSubContrato"){
   	ingresarSubContrato($json,$base8,$obra,$idUsuario,$nombreArriendo,$nombreArriendo,$ocompra,$start_date,$end_date,$facturacion,$manoobra,$material,$proveedor_id,$nfactura);
}

function eliminarSubContrato($json,$base8,$valor,$pagina,$idUsuario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_ASSOC);    
	
	$fecha = date('Y-m-d H:i:s');
	
	$sql="  SELECT 
			  `subcontrato`.subcontrato_id, `subcontrato`.proyecto_id, `subcontrato`.subcontrato_nombre, `subcontrato`.subcontrato_fechainicio, `subcontrato`.subcontrato_fechatermino,
			  `subcontrato`.subcontrato_facturacion, `subcontrato`.ordencompra_id, `subcontrato`.subcontrato_estado, `subcontrato`.subcontrato_montomanoobra, `subcontrato`.subcontrato_montomaterial,
			  `subcontrato`.usuario_id, `subcontrato`.proveedor_codigo, `subcontrato`.subcontrato_nfactura
			FROM `subcontrato` WHERE `subcontrato`.subcontrato_id = $valor";
	$results=$base8->GetArray($sql);
	
	foreach($results as $result){
		
		$sql="INSERT INTO
			  `subcontrato_anulados`(
			  subcontrato_id,
			  proyecto_id,
			  subcontrato_nombre,
			  subcontrato_fechainicio,
			  subcontrato_fechatermino,
			  subcontrato_facturacion,
			  ordencompra_id,
			  subcontrato_estado,
			  subcontrato_montomanoobra,
			  subcontrato_montomaterial,
			  usuario_id,
			  proveedor_codigo,
			  subcontrato_nfactura,
			  usuario_idanula,
			  subcontrato_fechaanula)
			VALUES(
			  '".$result['subcontrato_id']."',
			  '".$result['proyecto_id']."',
			  '".$result['subcontrato_nombre']."',
			  '".$result['subcontrato_fechainicio']."',
			  '".$result['subcontrato_fechatermino']."',
			  '".$result['subcontrato_facturacion']."',
			  '".$result['ordencompra_id']."',
			  '".$result['subcontrato_estado']."',
			  '".$result['subcontrato_montomanoobra']."',
			  '".$result['subcontrato_montomaterial']."',
			  '".$result['usuario_id']."',
			  '".$result['proveedor_codigo']."',
			  '".$result['subcontrato_nfactura']."',
			  '".$idUsuario."',
			  '".$fecha."')";
		
	$base8->Execute($sql);			
		
	}	

	$sql = "DELETE FROM subcontrato WHERE subcontrato_id = $valor";
	$base8->Execute($sql);

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarSubContrato"){
   	eliminarSubContrato($json,$base8,$valor,$pagina,$idUsuario);
}


function agregarSubContratoPartida($json,$base8,$valor,$idPartida){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    

	$sql = "INSERT INTO subcontratopartida (subcontrato_id, presupuestopartida_id) VALUES ($valor, $idPartida)";
	$base8->Execute($sql);

	$respuesta=array($valor);
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarSubContratoPartida"){
   	agregarSubContratoPartida($json,$base8,$valor,$idPartida);
}

function eliminarSubContratoPartida($json,$base8,$valor,$idSubContrato){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    

	$sql = "DELETE FROM subcontratopartida WHERE subcontratopartida_id = $valor";
	$base8->Execute($sql);

	$respuesta=array($idSubContrato);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarSubContratoPartida"){
   	eliminarSubContratoPartida($json,$base8,$valor,$idSubContrato);
}

function ingresarEstadoDePago($json,$base8,$idSubContratoPartida,$start_date,$obra,$idUsuario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);  
    
    $sql="SELECT COUNT(subcontratopartida_id) FROM estadopagotemp WHERE usuario_id = '$idUsuario'";
	$cantidad=$base8->GetOne($sql);

	$sql = "SELECT 
			  MAX(estadopago.estadopago_folio) AS folio
			FROM
			  subcontratopartida
			  INNER JOIN estadopago ON (subcontratopartida.subcontratopartida_id = estadopago.subcontratopartida_id)
			  INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
			WHERE
			  subcontrato.proyecto_id = $obra
			GROUP BY
			  subcontrato.proyecto_id";
	$folio=$base8->GetOne($sql)+1;	

	if($cantidad > 0){
		for($x=1;$x<=$cantidad;$x++){
			 
			$sql="SELECT subcontratopartida_id, valor FROM estadopagotemp WHERE usuario_id = '$idUsuario' AND fila = $x";
			$temporales=$base8->GetRow($sql);
	
			$sql = "INSERT INTO estadopago (subcontratopartida_id, estadopago_fecha, estadopago_valor, estadopago_folio) VALUES
										   ('".$temporales[0]."', '$start_date', '".$temporales[1]."', $folio)";
			$base8->Execute($sql);
	
		}
	}
	$respuesta=array($idSubContratoPartida);
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarEstadoDePago"){
   	ingresarEstadoDePago($json,$base8,$idSubContratoPartida,$start_date,$obra,$idUsuario);
}

function eliminarEstadoDePago($json,$base8,$valor,$idSubContratoPartida,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    

	$sql = "DELETE FROM estadopago WHERE estadopago_id = $valor";
	$base8->Execute($sql);

	$respuesta=array($idSubContratoPartida,$pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarEstadoDePago"){
   	eliminarEstadoDePago($json,$base8,$valor,$idSubContratoPartida,$pagina);
}

function cambiarMontoEstadoPago($json,$base8,$valor,$idUsuario,$fila){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	$sql = "UPDATE estadopagotemp SET valor = $valor WHERE fila = $fila AND usuario_id = '$idUsuario'";
	$base8->Execute($sql);

	$respuesta=array($fila);
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarMontoEstadoPago"){
   	cambiarMontoEstadoPago($json,$base8,$valor,$idUsuario,$fila);
}

function borrarMovimientoBodega($json,$base8,$valor,$idUsuario,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
	$fechaActual=date('Y-m-d h:m:i');
    $base8->SetFetchMode(ADODB_FETCH_NUM);    

	$sql="SELECT tipomovimiento_id, movimientobodega_digitacion, movimientobodega_fecha, 
				 documento_id, movimientobodega_foliodoc, usuario_id, ordencompra_id, 
				 proyecto_id, proyecto_obraid, proveedor_id, proyecto_destinoid 
		  FROM movimientobodega WHERE movimientobodega_id = $valor";	
	$result=$base8->GetRow($sql);
	
	///////datos detalle movimiento bodega/////
	
	$sql="SELECT movimientobodegadetalle_id, movimientobodega_id, recurso_id, 
		         umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, 
		         movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, 
		         moneda_id, movimientobodegadetalle_estado, partida_id 
		  FROM movimientobodegadetalle WHERE movimientobodega_id = $valor";
	$results= $base8->Execute($sql);	
	$cuenta_registros=$results->RecordCount();
	$resultados=$base8->GetArray($sql);
	
		if($cuenta_registros > 0){	
			for($x=0;$x<$cuenta_registros;$x++)
				 {					 	

    				$sql="INSERT INTO movimientobodegadetalleelim 
    					  (movimientobodegadetalle_id, movimientobodega_id, recurso_id, 
    					  umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, 
    					  movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, 
    					  moneda_id, movimientobodegadetalle_estado, partida_id) 
    					  VALUES ('".$resultados[$x][0]."', '".$resultados[$x][1]."', '".$resultados[$x][2]."',
    					  		  '".$resultados[$x][3]."', '".$resultados[$x][4]."', '".$resultados[$x][5]."' 
    					  		  , '".$resultados[$x][6]."', '".$resultados[$x][7]."' 
    					  		  , '".$resultados[$x][8]."', '".$resultados[$x][9]."', '".$resultados[$x][10]."')";
    				$base8->Execute($sql); 
    				
    				$sql="DELETE FROM movimientobodegadetalle WHERE movimientobodegadetalle_id = '".$resultados[$x][0]."'";	
				 	$base8->Execute($sql);
				 }
				 
			$sql="INSERT INTO movimientobodegaelim (movimientobodega_id, tipomovimiento_id, movimientobodega_digitacion, movimientobodega_fecha, 
				 		 documento_id, movimientobodega_foliodoc, usuario_id, ordencompra_id, 
				 		 proyecto_id, proyecto_obraid, proveedor_id, proyecto_destinoid, 
				 		 usuario_idelim, movimientobodegaelim_fecha)
		  		  VALUES ('$valor', '".$result[0]."', '".$result[1]."', '".$result[2]."', 
		  		  		  '".$result[3]."', '".$result[4]."', '".$result[5]."', '".$result[6]."', 
		  		  		  '".$result[7]."', '".$result[8]."', '".$result[9]."', '".$result[10]."', 
		  		  		  '$idUsuario', '$fechaActual')";	
			$result=$base8->GetRow($sql);	

			$sql="DELETE FROM movimientobodega WHERE movimientobodega_id = $valor";	
			$base8->Execute($sql);
				
		}	
	

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="borrarMovimientoBodega"){
   	borrarMovimientoBodega($json,$base8,$valor,$idUsuario,$pagina);
}

function cargar_fechasCopre($json,$base8,$valor){
	$respuesta= array();
	$idProyecto=$_COOKIE['Obra'];
	//$base2->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT `copreqperiodo`.copreqperiodo_id, DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%d-%m-%Y') AS copreqperiodo_fecha 
        FROM `copreqperiodo` WHERE copreqperiodo_id < $valor AND
`copreqperiodo`.copreqperiodo_fecha >= ( SELECT
  `proyecto_inicioobra`
FROM
  `".PREFIJO."GESPRO`.`proyecto`
WHERE `".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto) ORDER BY `copreqperiodo`.copreqperiodo_id";
	$menus2=$base8->GetArray($sql);
	$respuesta["menu"]=$menus2;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="cargar_fechasCopre"){
   	cargar_fechasCopre($json,$base8,$valor);
}


///////////////////////////////////INGRESO NUEVO RECURSO A INVENTARIO///////////////////////

function ingresarRecursoInv($json,$base8,$idRecurso,$idInventario,$seleccion,$idRecursos){
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	
	
	$sql="SELECT 
  `".PREFIJO."LOGOBR`.`inventario`.inventario_id,
  `".PREFIJO."LOGOBR`.`inventario`.proyecto_id,
  `".PREFIJO."LOGOBR`.`inventario`.inventario_fecha,
  `".PREFIJO."LOGOBR`.`inventario`.inventario_aprobadopor,
  `".PREFIJO."LOGOBR`.`inventario`.inventario_aprobadofecha,
  `".PREFIJO."LOGOBR`.`inventario`.inventario_finalizadopor,
  `".PREFIJO."LOGOBR`.`inventario`.inventario_finalizadofecha,
  `".PREFIJO."LOGOBR`.`inventario`.inventario_estado
FROM
  `".PREFIJO."LOGOBR`.`inventario` 
  WHERE  `".PREFIJO."LOGOBR`.`inventario`.inventario_id='".$idInventario."'";	
	$result=$base8->GetRow($sql);
	
	
	$mensaje=0;
	if ($seleccion==1){
	
	$sql="SELECT SALDO_FISICO('$result[1]','$idRecurso','$result[2]')";
	$saldoFisico=$base8->GetOne($sql);
	$mensaje=0;
	/* $sql="SELECT SALDO_MONETARIO('$result[1]','$idRecurso','$result[2]')";
	$saldoMonetario=$base8->GetOne($sql); */
	

	
		if ($saldoFisico>0){
			/* $inventario=$saldoMonetario/$saldoFisico; */
			
			//TRAE VALOR PRECIO UNITARIO
			 $sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM `".PREFIJO."LOGABA`.recursoumedida
							   WHERE recursoumedida.recurso_id = ".$idRecurso." AND recursoumedida.recursoumedida_tipo = 'P')
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$result[1]." AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result[2]."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MAX(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$result[1]." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result[2]."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
					 $valor = $base8->GetOne($sql);
					 
					 if($valor == ''){
					 
					  $sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM `".PREFIJO."LOGABA`.recursoumedida
							   WHERE recursoumedida.recurso_id = ".$idRecurso." AND recursoumedida.recursoumedida_tipo = 'P')
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$result[1]." AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$result[2]."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MIN(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$result[1]." AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$idRecurso." AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$result[2]."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
							$valor = $base8->GetOne($sql);
					 }				 
							
							$sql ="SELECT 
									  COALESCE((SELECT
									  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase)
									FROM
									  movimientobodegadetalle
									  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
									  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  movimientobodegadetalle.recurso_id = mbd.recurso_id AND
									  movimientobodega.proyecto_id = mb.proyecto_id AND
									  tipomovimiento.tipomovimiento_es = 'E'),0) -
									  
									  COALESCE((SELECT
									  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase)
									FROM
									  movimientobodegadetalle
									  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
									  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  movimientobodegadetalle.recurso_id = mbd.recurso_id AND
									  movimientobodega.proyecto_id = mb.proyecto_id AND
									  tipomovimiento.tipomovimiento_es = 'S'),0) suma,
									 `".PREFIJO."LOGABA`.`umedida`.umedida_corto								  
									FROM
									  movimientobodegadetalle AS mbd
									  INNER JOIN movimientobodega AS mb ON (mbd.movimientobodega_id = mb.movimientobodega_id)
									  INNER JOIN tipomovimiento AS tm ON (mb.tipomovimiento_id = tm.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (mbd.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  mbd.recurso_id = ".$idRecurso." AND
									  mb.proyecto_id = '".$result[1]."'
									GROUP BY
									  mbd.recurso_id";
							$saldo = $base8->GetRow($sql);
							
							
			 $sql = "INSERT INTO inventariodetalle (inventario_id, recurso_id, inventariodetalle_valor,inventariodetalle_cantidad) VALUES 
															 ('$idInventario', '$idRecurso','$valor','".$saldo[0]."')";
			$base8->Execute($sql);
			}else{
			$mensaje=1;
			}
	}
	if ($seleccion==2){
	
	
	 	$sql="SELECT 
  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id,
  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS fisico
FROM
  ".PREFIJO."LOGOBR.movimientobodega
  INNER JOIN ".PREFIJO."LOGOBR.movimientobodegadetalle ON (".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id)
  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
  INNER JOIN `".PREFIJO."LOGABA`.`recurso` ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = `".PREFIJO."LOGABA`.`recurso`.recurso_id)
WHERE
  (movimientobodega.proyecto_id = '".$result[1]."') AND 
  (movimientobodega.movimientobodega_fecha <= '".$result[2]."') 
GROUP BY
  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id";	
  	$results= $base8->Execute($sql);	
	$cuenta_registros=$results->RecordCount();
	$resultados=$base8->GetArray($sql);

	
			if($cuenta_registros > 0){
			
    				for($x=0;$x<$cuenta_registros;$x++){
					
							if ($resultados[$x][1]>0){
							
							
							//TRAE VALOR PRECIO UNITARIO
			 $sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM `".PREFIJO."LOGABA`.recursoumedida
							   WHERE recursoumedida.recurso_id = '".$resultados[$x][0]."' AND recursoumedida.recursoumedida_tipo = 'P')
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$resultados[$x][0]."' AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result[2]."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MAX(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$resultados[$x][0]."' AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result[2]."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
					 $valor = $base8->GetOne($sql);
					 
					 if($valor == ''){
					 
					  $sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM `".PREFIJO."LOGABA`.recursoumedida
							   WHERE recursoumedida.recurso_id = '".$resultados[$x][0]."' AND recursoumedida.recursoumedida_tipo = 'P')
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$resultados[$x][0]."' AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$result[2]."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MIN(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$resultados[$x][0]."' AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$result[2]."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
							$valor = $base8->GetOne($sql);
					 }				 
							
							$sql ="SELECT 
									  COALESCE((SELECT
									  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase)
									FROM
									  movimientobodegadetalle
									  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
									  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  movimientobodegadetalle.recurso_id ='".$resultados[$x][0]."'  AND
									  movimientobodega.proyecto_id = '".$result[1]."' AND
									  tipomovimiento.tipomovimiento_es = 'E'),0) -
									  
									  COALESCE((SELECT
									  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase)
									FROM
									  movimientobodegadetalle
									  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
									  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  movimientobodegadetalle.recurso_id = '".$resultados[$x][0]."'  AND
									  movimientobodega.proyecto_id = '".$result[1]."' AND
									  tipomovimiento.tipomovimiento_es = 'S'),0) suma,
									 `".PREFIJO."LOGABA`.`umedida`.umedida_corto								  
									FROM
									 `".PREFIJO."LOGOBR`.movimientobodegadetalle AS mbd
									  INNER JOIN movimientobodega AS mb ON (mbd.movimientobodega_id = mb.movimientobodega_id)
									  INNER JOIN tipomovimiento AS tm ON (mb.tipomovimiento_id = tm.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (mbd.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  mbd.recurso_id = '".$resultados[$x][0]."' AND
									  mb.proyecto_id = '".$result[1]."'
									GROUP BY
									  mbd.recurso_id";
							$saldo = $base8->GetRow($sql);
							
							$saldoMonetario = $saldo[0];
							$c++;	$sql="INSERT INTO inventariodetalle(inventario_id, recurso_id, inventariodetalle_valor, inventariodetalle_cantidad)
									  VALUES('".$idInventario."', '".$resultados[$x][0]."', '".$valor."', '".$saldoMonetario."')";
								$base8->Execute($sql);
								}
    				}
			}					
	
	}	
	
	
	if ($seleccion==3){
		
					
	$recursosPorFamilia = split(",",$idRecursos);
	
	
	for($recurso=0;$recurso<=count($recursosPorFamilia)-1;$recurso++){
	
	
	$sql="SELECT SALDO_FISICO('$result[1]','$recursosPorFamilia[$recurso]','$result[2]')";
					$saldoFisico=$base8->GetOne($sql);
					
					/* $sql="SELECT SALDO_MONETARIO('$result[1]','$recursosPorFamilia[$recurso]','$result[2]')";
					$saldoMonetario=$base8->GetOne($sql); */
					
				
					
						if ($saldoFisico>0){
							//TRAE VALOR PRECIO UNITARIO
			 $sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM `".PREFIJO."LOGABA`.recursoumedida
							   WHERE recursoumedida.recurso_id = '".$recursosPorFamilia[$recurso]."' AND recursoumedida.recursoumedida_tipo = 'P')
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$recursosPorFamilia[$recurso]."' AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result[2]."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MAX(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$recursosPorFamilia[$recurso]."' AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '".$result[2]."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
					 $valor = $base8->GetOne($sql);
					 
					 if($valor == ''){
					 
					  $sql ="SELECT 
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * recursoumedida.recursoumedida_factor ) * 
								(SELECT recursoumedida.recursoumedida_factor
							   FROM `".PREFIJO."LOGABA`.recursoumedida
							   WHERE recursoumedida.recurso_id = '".$recursosPorFamilia[$recurso]."' AND recursoumedida.recursoumedida_tipo = 'P')
							
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND 
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$recursosPorFamilia[$recurso]."' AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND 
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$result[2]."' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha =
								   ( SELECT MIN(".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha)
									   FROM
										  ".PREFIJO."LOGOBR.movimientobodegadetalle
										  INNER JOIN `".PREFIJO."LOGABA`.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recurso.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
										  INNER JOIN `".PREFIJO."LOGABA`.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = recursoumedida.umedida_id)
										  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = recursoumedida.recurso_id)
										  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
										WHERE
										  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = '".$result[1]."' AND
										  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = '".$recursosPorFamilia[$recurso]."' AND
										  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
										  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha > '".$result[2]."' )
							ORDER BY
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha";
							$valor = $base8->GetOne($sql);
					 }				 
							
							$sql ="SELECT 
									  COALESCE((SELECT
									  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase)
									FROM
									  movimientobodegadetalle
									  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
									  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  movimientobodegadetalle.recurso_id = '".$recursosPorFamilia[$recurso]."' AND
									  movimientobodega.proyecto_id = '".$result[1]."' AND
									  tipomovimiento.tipomovimiento_es = 'E'),0) -
									  
									  COALESCE((SELECT
									  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase)
									FROM
									  movimientobodegadetalle
									  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
									  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  movimientobodegadetalle.recurso_id = '".$recursosPorFamilia[$recurso]."' AND
									  movimientobodega.proyecto_id =  '".$result[1]."' AND
									  tipomovimiento.tipomovimiento_es = 'S'),0) suma,
									 `".PREFIJO."LOGABA`.`umedida`.umedida_corto								  
									FROM
									 `".PREFIJO."LOGOBR`.movimientobodegadetalle AS mbd
									  INNER JOIN movimientobodega AS mb ON (mbd.movimientobodega_id = mb.movimientobodega_id)
									  INNER JOIN tipomovimiento AS tm ON (mb.tipomovimiento_id = tm.tipomovimiento_id)
									  INNER JOIN ".PREFIJO."LOGABA.umedida ON (mbd.umedida_idbase = ".PREFIJO."LOGABA.umedida.umedida_id)
									WHERE
									  mbd.recurso_id = '".$recursosPorFamilia[$recurso]."' AND
									  mb.proyecto_id = '".$result[1]."'
									GROUP BY
									  mbd.recurso_id";
							$saldo = $base8->GetRow($sql);
							
							$saldoMonetario = $saldo[0];
							 $sql = "INSERT INTO inventariodetalle (inventario_id, recurso_id, inventariodetalle_valor, inventariodetalle_cantidad) VALUES 
																			 ('$idInventario', '$recursosPorFamilia[$recurso]','$valor','$saldoMonetario')";
							$base8->Execute($sql);
							}
		}
		
	}
	//print $sql;
	$respuesta= array($idInventario,$mensaje);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="ingresarRecursoInv"){
   	ingresarRecursoInv($json,$base8,$idRecurso,$idInventario,$seleccion,$idRecursos);
}

///////////////////////////////////EDITAR INVENTARIO///////////////////////

function editarInventario($json,$base8,$idRecurso,$idInventario,$campo,$valor,$idProyecto,$fecha){
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	
	switch ($campo) {
	
	case "cuenta":
	
	$campoSaldo='saldo['.$idRecurso.']';
	
	$sql="SELECT SALDO_FISICO('$idProyecto','$idRecurso','$fecha')";
	$stock=$base8->GetOne($sql);
	$saldo=$valor-$stock;
	 $sql="UPDATE inventariodetalle SET inventariodetalle_cuenta = '$valor', inventariodetalle_saldo = '$saldo' 
	 WHERE inventario_id = '$idInventario' AND recurso_id = '$idRecurso'";
    	$base8->Execute($sql);
	
	break;
	
	case "obs":

	$campoSaldo='obs['.$idRecurso.']';
	
	 $sql="UPDATE inventariodetalle SET inventariodetalle_obs = '$valor' 
	 WHERE inventario_id = '$idInventario' AND recurso_id = '$idRecurso'";
    	$base8->Execute($sql);
	
	break;
	
	case "regularizacion":

	$campoSaldo='regularizacion['.$idRecurso.']';
	
	 $sql="UPDATE inventariodetalle SET tipomovimiento_id = '$valor' 
	 WHERE inventario_id = '$idInventario' AND recurso_id = '$idRecurso'";
    	$base8->Execute($sql);
	
	break;

	}

		
	//print $sql;
	$respuesta= array($idRecurso,$campoSaldo,$saldo);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="editarInventario"){
   	editarInventario($json,$base8,$idRecurso,$idInventario,$campo,$valor,$idProyecto,$fecha);
}


///////////////////////////////////VISAR INVENTARIO///////////////////////

function visarInventario($json,$base8,$idUsuario,$idInventario,$fecha){
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	
	$fechaActual=date('Y-m-d h:m:i');
	
	 $sql="SELECT COUNT(`inventariodetalle`.inventario_id) AS visado
	FROM
	  `inventario`
	  INNER JOIN `inventariodetalle` ON (`inventario`.inventario_id = `inventariodetalle`.inventario_id)
	WHERE
	  (`inventario`.inventario_id = '$idInventario') AND `inventariodetalle`.inventariodetalle_saldo<>0 AND 
	  (`inventariodetalle`.inventariodetalle_obs IS NULL OR `inventariodetalle`.inventariodetalle_obs='' OR `inventariodetalle`.tipomovimiento_id  IS NULL 
	  OR `inventariodetalle`.tipomovimiento_id ='0') 
	  ORDER BY tipomovimiento_id";
	$visado=$base8->GetOne($sql);
	
	if ($visado==0){
					$sql="SELECT 
					  `inventariodetalle`.inventariodetalle_id,
					  `inventariodetalle`.inventario_id,
					  `inventariodetalle`.recurso_id,
					  `inventariodetalle`.inventariodetalle_valor,
					  `inventariodetalle`.inventariodetalle_cuenta,
					  `inventariodetalle`.inventariodetalle_saldo,
					  `inventariodetalle`.tipomovimiento_id,
					  `inventariodetalle`.inventariodetalle_obs,
					  `inventario`.proyecto_id, 
					  `inventario`.inventario_aprobadofecha,
					  `inventario`.inventario_finalizadofecha,
					  `inventario`.inventario_finalizadofecha
					FROM
					  `inventario`
					  INNER JOIN `inventariodetalle` ON (`inventario`.inventario_id = `inventariodetalle`.inventario_id)
					WHERE
					  (`inventario`.inventario_id = '$idInventario') ORDER BY tipomovimiento_id";
				
					$results=$base8->GetArray($sql);
					foreach ($results as $result){
					
									if ($result[6]<>$tipoMovimiento && $result[5]<>0){
									$tipoMovimiento=$result[6];
									
									 $sql = "INSERT INTO movimientobodega (tipomovimiento_id, movimientobodega_digitacion, 
									movimientobodega_fecha, documento_id, movimientobodega_foliodoc, usuario_id, 
									ordencompra_id, proyecto_id, proyecto_obraid,proveedor_id,proyecto_destinoid) 
									VALUES 
								('$tipoMovimiento', '".$fechaActual."', '".$result[10]."','INVEN','$idInventario', 
								'$idUsuario','0', '".$result[8]."','$idProyecto','0','0')";
									//$base8->Execute($sql);
									
									
									$sql="SELECT MAX(movimientobodega_id) AS idmov FROM movimientobodega 
									WHERE movimientobodega_foliodoc='$idInventario' AND tipomovimiento_id= '$tipoMovimiento'";
									$idMovimientoBodega=$base8->GetOne($sql);
									
									}
					
					if ($result[5]<>0){
					 $sql = "INSERT INTO movimientobodegadetalle (movimientobodega_id, recurso_id, umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, 
					moneda_id, movimientobodegadetalle_estado, partida_id,movimientobodegadetalle_equivalencia) VALUES 
				 ('$idMovimientoBodega', '".$result[2]."', '".$umedidabase."', '".$result[5]."', 
				 '".$umedidabase."', '".$result[5]."', '".$result[3]."','1','0','0','1')";
				//	$base8->Execute($sql);
				}
				
				}
	

	  

	  
  
	 $sql = "UPDATE inventario SET inventario_aprobadopor = '$idUsuario', inventario_aprobadofecha = '$fechaActual', inventario_estado = 'V'  
	 WHERE inventario_id = '$idInventario'";
	$base8->Execute($sql);
	
	}

	
	//print $sql;
	$respuesta= array($idInventario,$visado);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarInventario"){
   	visarInventario($json,$base8,$idUsuario,$idInventario,$fecha);
}

///////////////////////////////////FINALIZAR INVENTARIO///////////////////////

function finalizarEditarInventario($json,$base8,$idUsuario,$idInventario,$fecha){
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$fechaActual=date('Y-m-d h:m:i');
	  $sql="SELECT 
	  `inventariodetalle`.inventariodetalle_id,
	  `inventariodetalle`.inventario_id,
	  `inventariodetalle`.recurso_id,
	  `inventariodetalle`.inventariodetalle_valor,
	  `inventariodetalle`.inventariodetalle_cuenta,
	  `inventariodetalle`.inventariodetalle_saldo,
	  `inventariodetalle`.tipomovimiento_id,
	  `inventariodetalle`.inventariodetalle_obs,
	  `inventario`.proyecto_id, 
	  `inventario`.inventario_aprobadofecha
	FROM
	  `inventario`
	  INNER JOIN `inventariodetalle` ON (`inventario`.inventario_id = `inventariodetalle`.inventario_id)
	WHERE
	  (`inventario`.inventario_id = '$idInventario') ORDER BY tipomovimiento_id";

	$results=$base8->GetArray($sql);
	$finalizo=1;
	foreach ($results as $result){

		if ($result[4]==0){
		$finalizo=0;
		}

	}
	 
	 if ($finalizo==1){
	 $sql = "UPDATE inventario SET inventario_finalizadopor = '$idUsuario', inventario_finalizadofecha = '$fechaActual' , inventario_estado = 'F'  
	 WHERE inventario_id = '$idInventario'";
	$base8->Execute($sql);
	}
	
	//print $sql;
	$respuesta= array($idInventario,$finalizo);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="finalizarEditarInventario"){
   	finalizarEditarInventario($json,$base8,$idUsuario,$idInventario,$fecha);
}

function validarCantidadesMovimBodega($json,$base8,$base2,$idMovimientoBodega,$fila,$cantidad,$cantidadDefecto,$cantidadInicial,$fecha,$opcion){
	//$respuesta= array();
	//$base8->debug=true;
    //$base8->SetFetchMode(ADODB_FETCH_NUM);

	if($opcion == 'S'){
	
	          $sql="SELECT ((SELECT SUM(mbd.movimientobodegadetalle_cantidadbase) FROM
					  `movimientobodegadetalle` AS mbd INNER JOIN `movimientobodega` AS mb ON (
					  mbd.movimientobodega_id = mb.movimientobodega_id) INNER JOIN `tipomovimiento`
					  tm ON (mb.tipomovimiento_id = tm.tipomovimiento_id) WHERE tm.tipomovimiento_es
					  = 'E' AND mbd.recurso_id = movimientobodegadetalle.recurso_id AND
					  mb.proyecto_id = movimientobodega.proyecto_id AND mb.movimientobodega_fecha <=
					  movimientobodega.movimientobodega_fecha AND mbd.movimientobodegadetalle_id !=
					  movimientobodegadetalle.movimientobodegadetalle_id) -
					  (SELECT SUM(
					  mbd.movimientobodegadetalle_cantidadbase) FROM `movimientobodegadetalle` AS
					  mbd INNER JOIN `movimientobodega` AS mb ON (mbd.movimientobodega_id =
					  mb.movimientobodega_id) INNER JOIN `tipomovimiento` tm ON (
					  mb.tipomovimiento_id = tm.tipomovimiento_id) WHERE tm.tipomovimiento_es = 'S'
					  AND mbd.recurso_id = movimientobodegadetalle.recurso_id AND mb.proyecto_id =
					  movimientobodega.proyecto_id AND mb.movimientobodega_fecha <=
					  movimientobodega.movimientobodega_fecha AND mbd.movimientobodegadetalle_id !=
					  movimientobodegadetalle.movimientobodegadetalle_id)) *
					  ".PREFIJO."LOGABA.recursoumedida.recursoumedida_factor AS suma
					  
					FROM
					  ".PREFIJO."LOGABA.recurso
					  INNER JOIN movimientobodegadetalle ON (".PREFIJO."LOGABA.recurso.recurso_id = movimientobodegadetalle.recurso_id)
					  INNER JOIN ".PREFIJO."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".PREFIJO."LOGABA.recursoumedida.recurso_id)
					  AND (movimientobodegadetalle.umedida_id = ".PREFIJO."LOGABA.recursoumedida.umedida_id)
					  INNER JOIN ".PREFIJO."LOGABA.umedida ON (".PREFIJO."LOGABA.recursoumedida.umedida_id = ".PREFIJO."LOGABA.umedida.umedida_id)
					  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
					  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
					WHERE
					  movimientobodegadetalle.movimientobodegadetalle_id = ".$idMovimientoBodega;
			 $cantidadIng=$base8->GetOne($sql);
			 
			 ////////////////////////////////////////////////////////////////////////////////////////////
			
			  $sql="SELECT 
					  movimientobodegadetalle.recurso_id,
					  movimientobodegadetalle.umedida_idbase,
					  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
					  movimientobodegadetalle.umedida_id,
					  movimientobodegadetalle.movimientobodegadetalle_cantidad,
					  movimientobodega.proyecto_id,
					  movimientobodega.movimientobodega_fecha,
					  tipomovimiento.tipomovimiento_es 
					FROM
					  ".PREFIJO."LOGABA.recurso
					  INNER JOIN movimientobodegadetalle ON (".PREFIJO."LOGABA.recurso.recurso_id = movimientobodegadetalle.recurso_id)
					  INNER JOIN ".PREFIJO."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".PREFIJO."LOGABA.recursoumedida.recurso_id)
					  AND (movimientobodegadetalle.umedida_id = ".PREFIJO."LOGABA.recursoumedida.umedida_id)
					  INNER JOIN ".PREFIJO."LOGABA.umedida ON (".PREFIJO."LOGABA.recursoumedida.umedida_id = ".PREFIJO."LOGABA.umedida.umedida_id)
					  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
					  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
					WHERE
					  movimientobodegadetalle.movimientobodegadetalle_id = ".$idMovimientoBodega;
			   $resultad=$base8->GetRow($sql);
			   
			  $sql="SELECT 
					  movimientobodegadetalle.movimientobodegadetalle_cantidadbase * ".PREFIJO."LOGABA.recursoumedida.recursoumedida_factor AS cantidad, 
					  tipomovimiento.tipomovimiento_es
					FROM
					  ".PREFIJO."LOGABA.recurso
					  INNER JOIN movimientobodegadetalle ON (".PREFIJO."LOGABA.recurso.recurso_id = movimientobodegadetalle.recurso_id)
					  INNER JOIN ".PREFIJO."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".PREFIJO."LOGABA.recursoumedida.recurso_id)
					  AND (movimientobodegadetalle.umedida_id = ".PREFIJO."LOGABA.recursoumedida.umedida_id)
					  INNER JOIN ".PREFIJO."LOGABA.umedida ON (".PREFIJO."LOGABA.recursoumedida.umedida_id = ".PREFIJO."LOGABA.umedida.umedida_id)
					  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
					  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
					WHERE
					  movimientobodegadetalle.recurso_id = ".$resultad[0]." AND 
					  movimientobodega.proyecto_id = ".$resultad[5]." AND 
					  movimientobodega.movimientobodega_fecha > '".$resultad[6]."' AND 
					  movimientobodegadetalle.umedida_id = ".$resultad[3]."
					ORDER BY
					  movimientobodega.movimientobodega_fecha ";					  
			   $results=$base8->Execute($sql);
			   $cuenta_registros=$results->RecordCount();
	           $resultados=$base8->GetArray($sql);

	
			if($cuenta_registros > 0){
    			  for($x=0;$x<$cuenta_registros;$x++){
					    if($resultados[$x][1] == 'S'){ 
						   $suma = $suma + $resultados[$x][0]; 
					    }
						if($resultados[$x][1] == 'E'){ 
						   break; 
					    }
				  }
				  
				$resto = $cantidadIng -  $suma; 
			}			
			
	}
			
	// $base8->Execute($sql);	 
	//print $sql;
	$respuesta= array($fila,$resto,$cantidad,$cantidadDefecto,$cantidadInicial,$opcion,$cantidadIng,$suma); 
    echo $json->encode($respuesta); 
}

if ($id_funcion=="validarCantidadesMovimBodega"){
   	validarCantidadesMovimBodega($json,$base8,$base2,$idMovimientoBodega,$fila,$cantidad,$cantidadDefecto,$cantidadInicial,$fecha,$opcion);
}

function agregarArriendoFinal($json,$base8,$nombreArriendo,$gdespacho,$ocompra,$start_date,$arriendoperiodo_id,$obra,$idUsuario,$detalleordencompra_id,$valor,$diaValor,$dias){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	
	$end_date = date('Y-m-d', strtotime($start_date." + ".$dias." days"));
	$end_date = date('Y-m-d', strtotime($end_date." - 1 days"));

	$sql = "INSERT INTO arriendo (arriendo_nombre, proyecto_id, arriendo_gdespacho, ordencompra_id, 
			arriendoperiodo_id, arriendo_fdesde, arriendo_fhasta, arriendo_estado, detalleordencompra_id, arriendo_valordia, usuario_id) 
			VALUES ('$nombreArriendo', '$obra', '$gdespacho', '$ocompra', '$arriendoperiodo_id', '$start_date', '$end_date', '1', '$detalleordencompra_id', '$diaValor', '$idUsuario')";
	$base8->Execute($sql);

	$respuesta=array($ocompra);
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarArriendoFinal"){
   	agregarArriendoFinal($json,$base8,$nombreArriendo,$gdespacho,$ocompra,$start_date,$arriendoperiodo_id,$obra,$idUsuario,$detalleordencompra_id,$valor,$diaValor,$dias);
}


function agregarArriendoControlFinal($json,$base8,$arriendo,$start_date,$end_date,$idPartida,$idUsuario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	$error=1;
	$sql = "SELECT arriendo_fdesde, arriendo_fhasta
			FROM arriendo
			WHERE arriendo_id = $arriendo";   
	$result = $base8->GetRow($sql); 
	


	
	if($start_date > $end_date){ $error=1; $mensaje="Error en Rangos de Fecha (Fecha Desde debe ser Menor a Fecha Hasta)"; }
	else{
	        	$sql = "SELECT arriendocontrol_fdesde, arriendocontrol_fhasta
						FROM arriendocontrol
						WHERE arriendo_id = $arriendo";
				 $results=$base8->Execute($sql);
				 $cuenta_registros=$results->RecordCount();
				 $resultados=$base8->GetArray($sql);
				 
			if($cuenta_registros > 0){
    			  for($x=0;$x<$cuenta_registros;$x++){
	//print $start_date.' >= '.$resultados[$x][0]." && ".$end_date." <= ".$resultados[$x][1];


						//print'ssss'.$cuenta_registros;
							 if($start_date > $resultados[$x][1] || ( $start_date < $resultados[$x][0] && $end_date <= $resultados[$x][0]))
							 {
							    $sql = "INSERT INTO arriendocontrol(arriendo_id, arriendocontrol_fdesde, arriendocontrol_fhasta, presupuestopartida_id, usuario_id) 
										VALUES ('$arriendo', '$start_date', '$end_date', '$idPartida', '$idUsuario')";
										//$base8->Execute($sql);
								$error=0;
								$mensaje='';
								
							 }
							 else{  $error=1; $mensaje="Error en Rangos de Fecha "; }
								
				 }
		    }		
			//else{
			if($cuenta_registros == 0){ $error=0; }
			    if(($start_date >= $result[0] && $end_date <= $result[1]) && $error==0)
						{		 //print 'dddd'.$error;
								$sql = "INSERT INTO arriendocontrol(arriendo_id, arriendocontrol_fdesde, arriendocontrol_fhasta, presupuestopartida_id, usuario_id) 
										VALUES ('$arriendo', '$start_date', '$end_date', '$idPartida', '$idUsuario')";
										$base8->Execute($sql);
								$error=0;
								$mensaje='';							 
						}
				else{ $error=1; $mensaje="Error en Rangos de Fecha ";  }			
		//	}

		
		}	

	$respuesta=array($arriendo,$op,$error,$mensaje);
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarArriendoControlFinal"){
   	agregarArriendoControlFinal($json,$base8,$arriendo,$start_date,$end_date,$idPartida,$idUsuario);
}

function modificarComentarioSolicitud($json,$base8,$idSolicitud,$comentario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$sql = "UPDATE solicitudmaterialvisacion SET solicitudmaterialvisacion_comentario = '$comentario'		
		WHERE tipovisacion_id = 1 AND solicitudmaterial_id = $idSolicitud ";
    $base8->Execute($sql);

	$respuesta=array($idSolicitud);
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificarComentarioSolicitud"){
   	modificarComentarioSolicitud($json,$base8,$idSolicitud,$comentario);
}

function arriendoTermino($json,$base8,$idArriendo,$idUsuario,$numeroGuia,$comentario,$start_date){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$sql = "UPDATE arriendo 
	        SET arriendo_estado = 2, 	
				arriendo_ftermino = '$start_date',
				usuario_termino = '$idUsuario',
				arriendo_comentariotermino = '$comentario', 
				arriendo_gdespachotermino = $numeroGuia
		    WHERE arriendo_id = $idArriendo ";
    $base8->Execute($sql);

	$respuesta=array($idArriendo);
    echo $json->encode($respuesta);
}

if ($id_funcion=="arriendoTermino"){
   	arriendoTermino($json,$base8,$idArriendo,$idUsuario,$numeroGuia,$comentario,$start_date);
}

function arriendoSolicitud($json,$base8,$idArriendo,$idUsuario,$cantidad,$comentario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "INSERT INTO solicitudarriendo (arriendo_id, solicitudarriendo_cantidad, solicitudarriendo_comentario, usuario_id, solicitudarriendo_fecha) 
	        VALUES ($idArriendo, $cantidad, '$comentario', '$idUsuario', '$fechaActual' ) ";
    $base8->Execute($sql);

	$respuesta=array($idArriendo);
    echo $json->encode($respuesta);
}

if ($id_funcion=="arriendoSolicitud"){
   	arriendoSolicitud($json,$base8,$idArriendo,$idUsuario,$cantidad,$comentario);
}

function generarExtensionArriendo($json,$base8,$idArriendoSolicitud){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "UPDATE solicitudarriendo SET solicitudarriendo_estado = 2 WHERE solicitudarriendo_id = $idArriendoSolicitud ";
    $base8->Execute($sql);	

	$respuesta=array($idArriendo);
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarExtensionArriendo"){
   	generarExtensionArriendo($json,$base8,$idArriendoSolicitud);
}

function modgenerarDetalleCotizacionArr($json,$base2,$base8,$base11,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$descuentoMonto,$precioUnitario,$cotizados,$marca,$idMedida,$total,$idDetalleCotizacion,$idCotizacion,$cantidad,$idSolicitudArriendo){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
	$marca = strtolower($marca); //minuscula
	$marca= ucwords($marca); //primera mayuscula

	$sql="UPDATE detallecotizacion SET detallecotizacion_cantidad = '$cotizados', umedida_id= '$idMedida', marca_id = '$marca', detallecotizacion_precio = '$precioUnitario', detallecotizacion_descuento = '$descuentoMonto', detallecotizacion_cantidadarriendo =  $cantidad WHERE detallecotizacion_id = '$idDetalleCotizacion'";
    $base2->Execute($sql);
	
	$sql="UPDATE solicitudarriendo SET solicitudarriendo_estado = 2 WHERE solicitudarriendo_id = $idSolicitudArriendo";
	$base8->Execute($sql);
	
	$sql="SELECT `arriendo`.proyecto_id, `arriendo`.ordencompra_id, `arriendo`.arriendo_fdesde, `arriendo`.arriendo_id
		  FROM `solicitudarriendo`
  		  INNER JOIN `arriendo` ON (`solicitudarriendo`.arriendo_id = `arriendo`.arriendo_id)
		  WHERE `solicitudarriendo`.solicitudarriendo_id = $idSolicitudArriendo";
	$arriendo=$base8->GetRow($sql);
	
	$sql="SELECT 
		  detalleordencompra.ordencompra_id,
		  detalleordencompra.detalleordencompra_id,
		  detallecotizacion.material_id,
		  detallecotizacion.umedida_id,
		  detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento AS detallecotizacion_precio,
		  recurso.recurso_nombre,
		  umedida.umedida_nombre,
		  detallecotizacion.detallecotizacion_cantidad,
		  umedida.umedida_corto,
		  umedida.umedida_dias,
		  cotizacion.moneda_id,
		  detallecotizacion.detallecotizacion_id,
  		  detallecotizacion.detallecotizacion_cantidadarriendo
		FROM
		  detallecotizacion
		  INNER JOIN detalleordencompra ON (detallecotizacion.detallecotizacion_id = detalleordencompra.detallecotizacion_id)
		  INNER JOIN recurso ON (detallecotizacion.material_id = recurso.recurso_id)
		  INNER JOIN umedida ON (detallecotizacion.umedida_id = umedida.umedida_id)
		  INNER JOIN ".PREFIJO."LOGOBR.detallesolicitudmaterial ON (detallecotizacion.detallesolicitudmaterial_id = ".PREFIJO."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  INNER JOIN ".PREFIJO."LOGOBR.solicitudmaterial ON (".PREFIJO."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".PREFIJO."LOGOBR.solicitudmaterial.solicitudmaterial_id)
		  INNER JOIN cotizacion ON (detallecotizacion.cotizacion_id = cotizacion.cotizacion_id)
		  INNER JOIN familia ON (recurso.familia_id = familia.familia_id)
		  INNER JOIN clase ON (familia.clase_id = clase.clase_id)
		WHERE
		  detalleordencompra.ordencompra_id = ".$arriendo[1]." AND 
		  ".PREFIJO."LOGOBR.solicitudmaterial.obra_id = ".$arriendo[0]." AND
		  detallecotizacion.detallecotizacion_id = $idDetalleCotizacion";
	$cotizacion=$base2->GetRow($sql);
	
				if($cotizacion[10] == 3){ 
		 				$sql = "SELECT dolar_valor FROM dolar WHERE dolar_fecha = '".$arriendo[2]."'";
						$equivalencia=$base11->GetOne($sql);
		 		}
		 		if($cotizacion[10] == 2){ 
		 				$sql="SELECT ufvalor FROM uf WHERE uffecha = '".$arriendo[2]."'";
	    				$equivalencia=$base11->GetOne($sql);
		 		}
		 		if($cotizacion[10] == 1){
		 			    $equivalencia=1;
		 		}	
	 
	 
    $valorDia = ($cotizacion[4] * $equivalencia) / ($cotizacion[9] * $cotizacion[12]);
	$precioCotizacion = $cotizacion[4] * $equivalencia;
	
	$end_date = date('Y-m-d', strtotime($arriendo[2]." + ".($cotizacion[9] * $cotizacion[12])." days"));
	$end_date = date('Y-m-d', strtotime($end_date." - 1 days"));
	
	$sql="UPDATE arriendo SET arriendo_fhasta = '$end_date', arriendo_valordia = '$valorDia' WHERE arriendo_id =  ".$arriendo[3]."";
    $base8->Execute($sql);
	
    $respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modgenerarDetalleCotizacionArr"){
   	modgenerarDetalleCotizacionArr($json,$base2,$base8,$base11,$idRecurso,$idProceso,$idSolicitudMaterial,$idUsuario,$descuentoMonto,$precioUnitario,$cotizados,$marca,$idMedida,$total,$idDetalleCotizacion,$idCotizacion,$cantidad,$idSolicitudArriendo);
}


function generarTemporalIngresoDetalle($json,$base8,$idUsuario,$idProyecto,$idPartida,$subcontrato_nombre,$idUMedida,$cantidad,$punitario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$total = $cantidad * $punitario;
	
	$sql = "INSERT INTO subcontratodetalletemp (subcontratodetalle_descripcion, presupuestopartida_id, umedida_id, subcontratodetalle_cantidad, subcontratodetalle_punitario, subcontratodetalle_total, usuario_id)
	        VALUES ('$subcontrato_nombre', '$idPartida', $idUMedida, '$cantidad', $punitario, '$total', '$idUsuario') ";
    $base8->Execute($sql);	

	$respuesta=array($idPartida);
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarTemporalIngresoDetalle"){
   	generarTemporalIngresoDetalle($json,$base8,$idUsuario,$idProyecto,$idPartida,$subcontrato_nombre,$idUMedida,$cantidad,$punitario);
}

function eliminarTemporalIngresoDetalle($json,$base8,$idSubContratoDetalle){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "DELETE FROM subcontratodetalletemp WHERE subcontratodetalle_id = $idSubContratoDetalle ";
    $base8->Execute($sql);	

	$respuesta=array($idPartida);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarTemporalIngresoDetalle"){
   	eliminarTemporalIngresoDetalle($json,$base8,$idSubContratoDetalle);
}

function guardarSubContrato($json,$base8,$idUsuario,$idProyecto,$nombreSubContrato,$idProveedor,$tipo,$start_date,$end_date,$tiposDocumentos,$documentosAnexos,$retencion){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "SELECT subcontratodetalle_descripcion, presupuestopartida_id, umedida_id, subcontratodetalle_cantidad, 
	        subcontratodetalle_punitario, subcontratodetalle_total
			FROM subcontratodetalletemp
			WHERE usuario_id = '$idUsuario'";
	$results=$base8->Execute($sql);
	$cuenta_registros=$results->RecordCount();
	$result=$base8->GetArray($sql);
	
	$sql = "SELECT MAX(subcontrato_folioobra) FROM subcontratoF WHERE proyecto_id = $idProyecto ";
	$folioObra=$base8->GetOne($sql)+1;
	
	$sql = "INSERT INTO subcontratoF (subcontrato_nombre, proveedor_id, proyecto_id, subcontrato_fecha, subcontrato_estado, usuario_id, ordencompra_id, subcontratotipo_id, subcontrato_folioobra, subcontrato_fechainicio, subcontrato_fechafinal, subcontrato_tipodocumentos, subcontrato_documentosanexos, subcontrato_retencion) 
	        VALUES ('$nombreSubContrato', $idProveedor, $idProyecto, '$fechaActual', 1, '$idUsuario', 0, $tipo, $folioObra, '$start_date', '$end_date', '$tiposDocumentos', '$documentosAnexos', '$retencion') ";
	$base8->Execute($sql);
	
	$sql = "SELECT MAX(subcontrato_id) FROM subcontratoF ";
	$idSubContrato=$base8->GetOne($sql);
				 
			if($cuenta_registros > 0){
    			  for($x=0;$x<$cuenta_registros;$x++){				  
				  
					   $sql="INSERT INTO subcontratodetalle (subcontratodetalle_descripcion, presupuestopartida_id, 
					         umedida_id, subcontratodetalle_cantidad, subcontratodetalle_punitario, 
							 subcontratodetalle_total, subcontrato_id )
					 		 VALUES ('".$result[$x][0]."', '".$result[$x][1]."', 
							  '".$result[$x][2]."', '".$result[$x][3]."', '".$result[$x][4]."',  
							  '".$result[$x][5]."', '".$idSubContrato."')";	
					   $base8->Execute($sql);				  
				  }				  
			}	  
			
	$sql="DELETE FROM subcontratodetalletemp WHERE usuario_id = '$idUsuario'";
	$base8->Execute($sql);
	
	$sql="INSERT INTO subcontratovisacion (subcontratovisacion_estado, subcontratovisacion_fecha, usuario_id, subcontratovisacion_comentario, subcontrato_id) 
	      VALUES (1, '$fechaActual', '$idUsuario', 'Se Crea Subcontrato', '".$idSubContrato."')";
	$base8->Execute($sql);
	
	///////////////////////////////////////////////CORREO///////////////////////////////////////////////////
	/*	
	 $sql="SELECT 
			  `".PREFIJO."remuneracion`.`personal`.personal_email,
			  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
			  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
			  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
			  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre
			FROM
			  `subcontratoF`
			  INNER JOIN `".PREFIJO."GESPRO`.`proyecto` ON (`subcontratoF`.proyecto_id = `".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo)
			  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_profesional = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
			WHERE
			  `subcontratoF`.subcontrato_id = $idSubContrato";
	  $datos=$base8->GetRow($sql);
	  
	 //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion SubContrato';
	  
      $cuerpo="Estimado(a), ".$datos[1]." ".$datos[2]." ud. tiene un nuevo SubContrato por Visar, N� :".$idSubContrato.", perteneciente a : ".$datos[4];
	  
   	 // $email='carlos3599@gmail.com';
	  $email=$datos[0];
   	  mail($email,$asunto,$cuerpo,$headers);	
	
	*/
	////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	

	$respuesta=array($idSubContrato);
    echo $json->encode($respuesta);
}

if ($id_funcion=="guardarSubContrato"){
   	guardarSubContrato($json,$base8,$idUsuario,$idProyecto,$nombreSubContrato,$idProveedor,$tipo,$start_date,$end_date,$tiposDocumentos,$documentosAnexos,$retencion);
}

function visarSubContrato($json,$base8,$idSubContrato,$idUsuario,$estado,$visacion,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "UPDATE subcontratoF SET subcontrato_estado = $estado WHERE subcontrato_id = $idSubContrato ";
    $base8->Execute($sql);	
	
	$sql = "INSERT INTO subcontratovisacion (subcontratovisacion_estado, subcontratovisacion_fecha, usuario_id, subcontrato_id) 
			VALUES ($visacion, '$fechaActual', '$idUsuario', $idSubContrato)";
	$base8->Execute($sql);
	
	////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	
	
	  if($estado == 2){
	  
	      $sql="SELECT 
				  ".PREFIJO."GESPRO.proyecto.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email
				FROM
				  ".PREFIJO."GESPRO.proyecto
				  INNER JOIN subcontratoF ON (".PREFIJO."GESPRO.proyecto.proyecto_codigo = subcontratoF.proyecto_id)
				  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (".PREFIJO."GESPRO.proyecto.proyecto_profesional = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				WHERE
				  subcontratoF.subcontrato_id = $idSubContrato";
	  
	  }
	  
	  if($estado == 3){
	  
	      $sql="SELECT 
				  ".PREFIJO."GESPRO.proyecto.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email
				FROM
				  ".PREFIJO."GESPRO.proyecto
				  INNER JOIN subcontratoF ON (".PREFIJO."GESPRO.proyecto.proyecto_codigo = subcontratoF.proyecto_id)
				  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (".PREFIJO."GESPRO.proyecto.proyecto_supervisor = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				WHERE
				  subcontratoF.subcontrato_id = $idSubContrato";
	  
	  }
	  
	  if($estado == 4){
	  
	      $sql="SELECT 
				  ".PREFIJO."GESPRO.proyecto.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email
				FROM
				  ".PREFIJO."GESPRO.proyecto
				  INNER JOIN subcontratoF ON (".PREFIJO."GESPRO.proyecto.proyecto_codigo = subcontratoF.proyecto_id)
				  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (".PREFIJO."GESPRO.proyecto.proyecto_administrativo = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				WHERE
				  subcontratoF.subcontrato_id = $idSubContrato";
	  
	  }
	  	
	  if($estado ==  5){
	
		  $sql="SELECT 
				  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email
				FROM
				  `".PREFIJO."GESPRO`.`proyecto`
				  INNER JOIN `subcontratoF` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = `subcontratoF`.proyecto_id)
				  INNER JOIN `".PREFIJO."remuneracion`.`empresa` ON (`".PREFIJO."GESPRO`.`proyecto`.empresa_codigo = `".PREFIJO."remuneracion`.`empresa`.empresa_codigo)
				  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (`".PREFIJO."remuneracion`.`empresa`.empresa_gerente = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				WHERE
				  `subcontratoF`.subcontrato_id = $idSubContrato";
	  
	  }
	  
	  $datos=$base8->GetRow($sql);
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@gmail.com";
	  
      $asunto='Visacion SubContrato';
	  
      $cuerpo="Estimado(a), ".$datos[1]." ".$datos[2]." ud. tiene un nuevo SubContrato por Visar, N� :".$idSubContrato.", perteneciente a : ".$datos[0];
	  

	//  $email=$datos[4];
   	  // mail($email,$asunto,$cuerpo,$headers);
	  
	  ////////////////////////////////////////////////////////////////////////////////////////////////////

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarSubContrato"){
   	visarSubContrato($json,$base8,$idSubContrato,$idUsuario,$estado,$visacion,$pagina);
}

function visarSubContratoG($json,$base8,$idSubContrato,$idUsuario,$estado,$visacion,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "UPDATE subcontratoF SET subcontrato_estado = $estado WHERE subcontrato_id = $idSubContrato ";
    $base8->Execute($sql);	
	
	$sql = "INSERT INTO subcontratovisacion (subcontratovisacion_estado, subcontratovisacion_fecha, usuario_id, subcontrato_id) 
			VALUES ($estado, '$fechaActual', '$idUsuario', $idSubContrato)";
	$base8->Execute($sql);
	
	////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	
	  $sql="SELECT 
			  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre,
			  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
			  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
			  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
			  `".PREFIJO."remuneracion`.`personal`.personal_email,
			  personal1.personal_nombre,
			  personal1.personal_apaterno,
			  personal1.personal_amaterno,
			  personal1.personal_email
			FROM
			  `".PREFIJO."GESPRO`.`proyecto`
			  INNER JOIN `subcontratoF` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = `subcontratoF`.proyecto_id)
			  INNER JOIN `".PREFIJO."remuneracion`.`empresa` ON (`".PREFIJO."GESPRO`.`proyecto`.empresa_codigo = `".PREFIJO."remuneracion`.`empresa`.empresa_codigo)
			  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (`".PREFIJO."remuneracion`.`empresa`.empresa_gerente = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
			  INNER JOIN `".PREFIJO."remuneracion`.`personal` personal1 ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_profesional = personal1.personal_usuariosistema)
			WHERE
			  `subcontratoF`.subcontrato_id = $idSubContrato";
	  $datos=$base8->GetRow($sql);
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion SubContrato';
	  /*
	  if($estado == 0){ //rechazo
       $cuerpo="Estimado(a), ".$datos[5]." ".$datos[6]." el SubContrato N� :".$idSubContrato.", perteneciente a : ".$datos[0].", ha sido Rechazado";
	   $email=$datos[8];
	  }
	  else{ //aprobacion
	  */
	   $cuerpo="Estimado(a), ".$datos[5]." ".$datos[6]." el SubContrato N� :".$idSubContrato.", perteneciente a : ".$datos[0].", ha sido Aprobado";
	   $email=$datos[8];
	 // }
   	 // $email='cvalenzuela@perseverancia.cl';
   	 //-------------- mail($email,$asunto,$cuerpo,$headers);
	  
	  ////////////////////////////////////////////////////////////////////////////////////////////////////

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarSubContratoG"){
   	visarSubContratoG($json,$base8,$idSubContrato,$idUsuario,$estado,$visacion,$pagina);
}

function rechazarSubContrato($json,$base8,$idSubContrato,$idUsuario,$estado,$visacion,$pagina,$comentario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "UPDATE subcontratoF SET subcontrato_estado = $estado WHERE subcontrato_id = $idSubContrato ";
    $base8->Execute($sql);	
	
	$sql = "INSERT INTO subcontratovisacion (subcontratovisacion_estado, subcontratovisacion_fecha, usuario_id, subcontratovisacion_comentario, subcontrato_id) 
			VALUES ($estado, '$fechaActual', '$idUsuario', '$comentario', $idSubContrato)";
	$base8->Execute($sql);
	
	////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	
	  $sql="SELECT 
			  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre,
			  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
			  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
			  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
			  `".PREFIJO."remuneracion`.`personal`.personal_email,
			  personal1.personal_nombre,
			  personal1.personal_apaterno,
			  personal1.personal_amaterno,
			  personal1.personal_email
			FROM
			  `".PREFIJO."GESPRO`.`proyecto`
			  INNER JOIN `subcontratoF` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = `subcontratoF`.proyecto_id)
			  INNER JOIN `".PREFIJO."remuneracion`.`empresa` ON (`".PREFIJO."GESPRO`.`proyecto`.empresa_codigo = `".PREFIJO."remuneracion`.`empresa`.empresa_codigo)
			  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (`".PREFIJO."remuneracion`.`empresa`.empresa_gerente = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
			  INNER JOIN `".PREFIJO."remuneracion`.`personal` personal1 ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_profesional = personal1.personal_usuariosistema)
			WHERE
			  `subcontratoF`.subcontrato_id = $idSubContrato";
	  $datos=$base8->GetRow($sql);
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion SubContrato';
	  
	 // if($estado == 0){ //rechazo
       $cuerpo="Estimado(a), ".$datos[5]." ".$datos[6]." el SubContrato N� :".$idSubContrato.", perteneciente a : ".$datos[0].", ha sido Rechazado";
	   $email=$datos[8];
	  /*
	  }
	  else{ //aprobacion
	   $cuerpo="Estimado(a), ".$datos[5]." ".$datos[6]." el SubContrato N� :".$idSubContrato.", perteneciente a : ".$datos[0].", ha sido Aprobado";
	   $email=$datos[8].',rmorales@perseverancia.cl';
	  }
   	 */
	 // $email='cvalenzuela@perseverancia.cl';
	  
   	 //--------------------- mail($email,$asunto,$cuerpo,$headers);
	  
	  ////////////////////////////////////////////////////////////////////////////////////////////////////

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="rechazarSubContrato"){
   	rechazarSubContrato($json,$base8,$idSubContrato,$idUsuario,$estado,$visacion,$pagina,$comentario);
}

function cambiarEstadoPagoTemp($json,$base8,$cantidad,$idPartida,$idUsuario,$fila,$total,$porcentaje,$valor,$idSubContratoDetalle){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	//$total = precio unit. x cantidad
	//$porcentaje = porcentaje actual de avance
	//$valor = valor actual de avance
	
	$sql = "DELETE FROM estadopagotemp WHERE usuario_id = '$idUsuario' AND fila = $fila ";
	$base8->Execute($sql);
	
	$cantidadF = $cantidad - $porcentaje;	

	
	$valorEstadoPago = ($total * $cantidadF) / 100;
	$valorEstadoPago = number_format(floor($valorEstadoPago) ,0, "," ,".");
    $valorEstadoPago = str_replace ( ".", "", $valorEstadoPago);
	
	$valorEstadoPago2 = ($total * $cantidad) / 100;
	$valorEstadoPago2 = number_format(floor($valorEstadoPago2) ,0, "," ,".");
    $valorEstadoPago2 = str_replace ( ".", "", $valorEstadoPago2);
	
	/////////////////////////////calcular retencion /////////////////////
	
	$sql="  SELECT 
			  `subcontratoF`.subcontrato_retencion
			FROM
			  `subcontratodetalle`
			  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
			WHERE
			  `subcontratodetalle`.subcontratodetalle_id = $idSubContratoDetalle";
	$retencion=$base8->GetOne($sql);
	
	$retencionValor = ($valorEstadoPago * $retencion) / 100;
	
	//////////////////////////////////////////////////////////////////////
	
	$sql = "INSERT INTO estadopagotemp (fila, valor, usuario_id, subcontratopartida_id, presupuestopartida_id, porcentaje, subcontratodetalle_id, estadopago_retencionvalor) 
	        VALUES ($fila, $valorEstadoPago, '$idUsuario', 0, $idPartida, '$cantidadF', $idSubContratoDetalle, $retencionValor) ";
    $base8->Execute($sql);	
	
	$sql = "SELECT SUM(estadopago_retencionvalor) FROM estadopagotemp WHERE usuario_id = '$idUsuario'";
	$retencionesSum=$base8->GetOne($sql);

	$respuesta=array($fila,$valorEstadoPago2,$cantidadF,$valorEstadoPago,$retencionesSum);
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarEstadoPagoTemp"){
   	cambiarEstadoPagoTemp($json,$base8,$cantidad,$idPartida,$idUsuario,$fila,$total,$porcentaje,$valor,$idSubContratoDetalle);
}

function guardarEstadoPago($json,$base8,$idSubContrato,$idUsuario,$fecha){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	$idProyecto=$_COOKIE['Obra'];
	$fechaActual=date('Y-m-d');
	
	$sql = "SELECT 
			  MAX(estadopago.estadopago_folio) AS folio
			FROM
			  subcontratopartida
			  INNER JOIN estadopago ON (subcontratopartida.subcontratopartida_id = estadopago.subcontratopartida_id)
			  INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
			WHERE
			  subcontrato.proyecto_id = $idProyecto
			GROUP BY
			  subcontrato.proyecto_id";
	$folio=$base8->GetOne($sql)+1;	
	
	$sql = "SELECT MAX(estadopago_transaccion) AS transaccion FROM estadopagoF ";
	$transaccion=$base8->GetOne($sql)+1;	
	
	$sql="SELECT valor, presupuestopartida_id, porcentaje, subcontratodetalle_id, estadopago_retencionvalor FROM estadopagotemp WHERE usuario_id = '$idUsuario'";
	$results=$base8->GetArray($sql);	
	
	foreach($results as $result){
	
	   $sql="INSERT INTO estadopagoF (presupuestopartida_id, estadopago_fecha, estadopago_valor, estadopago_folio, subcontratodetalle_id, estadopago_porcentaje, estadopago_transaccion, estadopago_retencionvalor, estadopago_estado) 
	         VALUES (".$result[1].", '$fecha', ".$result[0].", $folio, ".$result[3].", ".$result[2].", $transaccion, ".$result[4].", 1)";
	   $base8->Execute($sql);
	  
	}		
	
	$sql = "DELETE FROM estadopagotemp WHERE usuario_id = '$idUsuario' AND fila = $fila ";
	$base8->Execute($sql);
	
	$respuesta=array($idSubContrato);
    echo $json->encode($respuesta);
}

if ($id_funcion=="guardarEstadoPago"){
   	guardarEstadoPago($json,$base8,$idSubContrato,$idUsuario,$fecha);
}


function visarEstadoPago($json,$base8,$idEstadoPago,$idUsuario,$estado,$visacion,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "UPDATE estadopagoF SET estadopago_estado = $estado WHERE estadopago_transaccion = $idEstadoPago ";
    $base8->Execute($sql);	
	
	$sql = "INSERT INTO subcontratovisacion (subcontratovisacion_estado, subcontratovisacion_fecha, usuario_id, subcontrato_id) 
			VALUES ($estado, '$fechaActual', '$idUsuario', $idSubContrato)";
	//$base8->Execute($sql);
	
	////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	
	
	  $sql="SELECT 
			  ".PREFIJO."remuneracion.personal.personal_email,
			  ".PREFIJO."remuneracion.personal.personal_nombre,
			  ".PREFIJO."remuneracion.personal.personal_apaterno,
			  ".PREFIJO."remuneracion.personal.personal_amaterno,
			  ".PREFIJO."GESPRO.proyecto.proyecto_nombre
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			  INNER JOIN subcontratoF ON (subcontratodetalle.subcontrato_id = subcontratoF.subcontrato_id)
			  INNER JOIN ".PREFIJO."GESPRO.proyecto ON (subcontratoF.proyecto_id = ".PREFIJO."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN ".PREFIJO."remuneracion.personal ON (".PREFIJO."GESPRO.proyecto.proyecto_profesional = ".PREFIJO."remuneracion.personal.personal_usuariosistema)
			WHERE
			  `estadopagoF`.estadopago_transaccion = $idEstadoPago
			GROUP BY
			  `estadopagoF`.estadopago_transaccion";
	  $datos=$base8->GetRow($sql);
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion SubContrato';
	  
       $cuerpo="Estimado(a), ".$datos[1]." ".$datos[2]." el Estado de Pago N� :".$idEstadoPago.", perteneciente a : ".$datos[4].", ha sido Aprobado";
	   $email=$datos[0];
	  
   	 // $email='cvalenzuela@perseverancia.cl';
   	//------------------------  mail($email,$asunto,$cuerpo,$headers);
	  
	  ////////////////////////////////////////////////////////////////////////////////////////////////////

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarEstadoPago"){
   	visarEstadoPago($json,$base8,$idEstadoPago,$idUsuario,$estado,$visacion,$pagina);
}

function rechazarEstadoPago($json,$base8,$idEstadoPago,$idUsuario,$estado,$visacion,$pagina,$comentario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "UPDATE estadopagoF SET estadopago_estado = $estado, estadopago_comentario = '$comentario' WHERE estadopago_transaccion = $idEstadoPago ";
    $base8->Execute($sql);	
	
	$sql = "INSERT INTO subcontratovisacion (subcontratovisacion_estado, subcontratovisacion_fecha, usuario_id, subcontratovisacion_comentario, subcontrato_id) 
			VALUES ($estado, '$fechaActual', '$idUsuario', '$comentario', $idSubContrato)";
	//$base8->Execute($sql);
	
	////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	
	 $sql="SELECT 
			  ".PREFIJO."remuneracion.personal.personal_email,
			  ".PREFIJO."remuneracion.personal.personal_nombre,
			  ".PREFIJO."remuneracion.personal.personal_apaterno,
			  ".PREFIJO."remuneracion.personal.personal_amaterno,
			  ".PREFIJO."GESPRO.proyecto.proyecto_nombre
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			  INNER JOIN subcontratoF ON (subcontratodetalle.subcontrato_id = subcontratoF.subcontrato_id)
			  INNER JOIN ".PREFIJO."GESPRO.proyecto ON (subcontratoF.proyecto_id = ".PREFIJO."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN ".PREFIJO."remuneracion.personal ON (".PREFIJO."GESPRO.proyecto.proyecto_profesional = ".PREFIJO."remuneracion.personal.personal_usuariosistema)
			WHERE
			  `estadopagoF`.estadopago_transaccion = $idEstadoPago
			GROUP BY
			  `estadopagoF`.estadopago_transaccion";
	  $datos=$base8->GetRow($sql);
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion SubContrato';
	  
       $cuerpo="Estimado(a), ".$datos[1]." ".$datos[2]." el Estado de Pago N :".$idEstadoPago.", perteneciente a : ".$datos[4].", ha sido Rechazado por motivos: ".$comentario."";
	   $email=$datos[0];
	  
   	 // $email='cvalenzuela@perseverancia.cl';
   	//------------------------------------------  mail($email,$asunto,$cuerpo,$headers);
	  
	  ////////////////////////////////////////////////////////////////////////////////////////////////////

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="rechazarEstadoPago"){
   	rechazarEstadoPago($json,$base8,$idEstadoPago,$idUsuario,$estado,$visacion,$pagina,$comentario);
}



function visarEstadoPagoProf($json,$base8,$idEstadoPago,$idUsuario,$estado,$visacion,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	$sql = "UPDATE estadopagoF SET estadopago_estado = 1 WHERE estadopago_transaccion = $idEstadoPago ";
    $base8->Execute($sql);	
	
	$sql = "INSERT INTO subcontratovisacion (subcontratovisacion_estado, subcontratovisacion_fecha, usuario_id, subcontrato_id) 
			VALUES ($estado, '$fechaActual', '$idUsuario', $idSubContrato)";
	//$base8->Execute($sql);
	
	////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	
	  $sql="SELECT 
			  ".PREFIJO."remuneracion.personal.personal_email,
			  ".PREFIJO."remuneracion.personal.personal_nombre,
			  ".PREFIJO."remuneracion.personal.personal_apaterno,
			  ".PREFIJO."remuneracion.personal.personal_amaterno,
			  ".PREFIJO."GESPRO.proyecto.proyecto_nombre
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			  INNER JOIN subcontratoF ON (subcontratodetalle.subcontrato_id = subcontratoF.subcontrato_id)
			  INNER JOIN ".PREFIJO."GESPRO.proyecto ON (subcontratoF.proyecto_id = ".PREFIJO."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN `".PREFIJO."remuneracion`.`empresa` ON (".PREFIJO."GESPRO.proyecto.empresa_codigo = `".PREFIJO."remuneracion`.`empresa`.empresa_codigo)
			  INNER JOIN ".PREFIJO."remuneracion.personal ON (`".PREFIJO."remuneracion`.`empresa`.empresa_gerente = ".PREFIJO."remuneracion.personal.personal_usuariosistema)
			WHERE
			  `estadopagoF`.estadopago_transaccion = $idEstadoPago
			GROUP BY
			  `estadopagoF`.estadopago_transaccion";
	  $datos=$base8->GetRow($sql);
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion SubContrato';
	  
       $cuerpo="Estimado(a), ".$datos[1]." ".$datos[2].", tiene un nuevo Estado de Pago pro Aprobar, N° :".$idEstadoPago.", perteneciente a : ".$datos[4]."";
	   $email=$datos[0];
	  
   	 // $email='cvalenzuela@perseverancia.cl';
   	//----------------------------  mail($email,$asunto,$cuerpo,$headers);
	  
	  ////////////////////////////////////////////////////////////////////////////////////////////////////

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarEstadoPagoProf"){
   	visarEstadoPagoProf($json,$base8,$idEstadoPago,$idUsuario,$estado,$visacion,$pagina);
}


function cambiarEstadoPagoTempMod($json,$base8,$cantidad,$idPartida,$idUsuario,$fila,$total,$porcentaje,$valor,$idSubContratoDetalle,$estadoPagoF_id){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');
	
	//$total = precio unit. x cantidad
	//$porcentaje = porcentaje actual de avance
	//$valor = valor actual de avance
	
	$sql = "DELETE FROM estadopagotemp WHERE usuario_id = '$idUsuario' AND fila = $fila ";
	$base8->Execute($sql);
	
	$cantidadF = $cantidad - $porcentaje;	

	
	$valorEstadoPago = ($total * $cantidadF) / 100;
	$valorEstadoPago = number_format(floor($valorEstadoPago) ,0, "," ,".");
    $valorEstadoPago = str_replace ( ".", "", $valorEstadoPago);
	
	$valorEstadoPago2 = ($total * $cantidad) / 100;
	$valorEstadoPago2 = number_format(floor($valorEstadoPago2) ,0, "," ,".");
    $valorEstadoPago2 = str_replace ( ".", "", $valorEstadoPago2);
	
	/////////////////////////////calcular retencion /////////////////////
	
	$sql="  SELECT 
			  `subcontratoF`.subcontrato_retencion
			FROM
			  `subcontratodetalle`
			  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
			WHERE
			  `subcontratodetalle`.subcontratodetalle_id = $idSubContratoDetalle";
	$retencion=$base8->GetOne($sql);
	
	$retencionValor = ($valorEstadoPago * $retencion) / 100;
	
	$sql = "INSERT INTO estadopagotemp (fila, valor, usuario_id, subcontratopartida_id, presupuestopartida_id, porcentaje, subcontratodetalle_id, estadopagoF_id, estadopago_retencionvalor) 
	        VALUES ($fila, $valorEstadoPago, '$idUsuario', 0, $idPartida, '$cantidadF', $idSubContratoDetalle, $estadoPagoF_id, $retencionValor) ";
    $base8->Execute($sql);	
	
	$sql = "SELECT
  			  (SELECT SUM(ep.estadopago_retencionvalor) FROM estadopagoF AS ep WHERE ep.estadopago_transaccion = estadopagoF.estadopago_transaccion  AND ep.`estadopagoF_id` NOT IN (SELECT `estadopagotemp`.`estadopagoF_id` FROM `estadopagotemp` WHERE `estadopagotemp`.`usuario_id` = '$idUsuario') GROUP BY ep.estadopago_transaccion)
			FROM
			  estadopagoF
			WHERE
			  estadopagoF.estadopagoF_id = $estadoPagoF_id
			GROUP BY
			  estadopagoF.estadopago_transaccion";
	$retencionesSumTot=$base8->GetOne($sql);
	
	$sql = "SELECT SUM(estadopago_retencionvalor) FROM estadopagotemp WHERE usuario_id = '$idUsuario'";
	$retencionesSum=$base8->GetOne($sql);
	
	$retencionesSum = $retencionesSumTot + $retencionesSum;

	$respuesta=array($fila,$valorEstadoPago2,$cantidadF,$valorEstadoPago,$retencionesSum);
    echo $json->encode($respuesta);
}

if ($id_funcion=="cambiarEstadoPagoTempMod"){
   	cambiarEstadoPagoTempMod($json,$base8,$cantidad,$idPartida,$idUsuario,$fila,$total,$porcentaje,$valor,$idSubContratoDetalle,$estadoPagoF_id);
}


function guardarEstadoPagoMod($json,$base8,$idEstadoPago,$idUsuario,$fecha){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	$idProyecto=$_COOKIE['Obra'];
	$fechaActual=date('Y-m-d');
	
	$sql = "SELECT 
			  MAX(estadopago.estadopago_folio) AS folio
			FROM
			  subcontratopartida
			  INNER JOIN estadopago ON (subcontratopartida.subcontratopartida_id = estadopago.subcontratopartida_id)
			  INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
			WHERE
			  subcontrato.proyecto_id = $idProyecto
			GROUP BY
			  subcontrato.proyecto_id";
	//$folio=$base8->GetOne($sql)+1;	
	
	$sql = "SELECT MAX(estadopago_transaccion) AS transaccion FROM estadopagoF ";
	//$transaccion=$base8->GetOne($sql)+1;	
	
	$sql="SELECT valor, porcentaje, estadopagoF_id, estadopago_retencionvalor FROM estadopagotemp WHERE usuario_id = '$idUsuario'";
	$results=$base8->GetArray($sql);	
	
	foreach($results as $result){
	
	   $sql="UPDATE estadopagoF SET estadopago_retencionvalor = ".$result[3].",  estadopago_fecha = '$fecha', estadopago_valor = ".$result[0].", estadopago_porcentaje = ".$result[1]." WHERE estadopagoF_id = ".$result[2]."";
	   $base8->Execute($sql);
	  
	}		
	
	$sql = "DELETE FROM estadopagotemp WHERE usuario_id = '$idUsuario' AND fila = $fila ";
	$base8->Execute($sql);
	
	
	$respuesta=array($idSubContrato);
    echo $json->encode($respuesta);
}

if ($id_funcion=="guardarEstadoPagoMod"){
   	guardarEstadoPagoMod($json,$base8,$idEstadoPago,$idUsuario,$fecha);
}

function eliminarSubcontratoF($json,$base8,$idSubContrato,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);  	
	
	$sql = "DELETE FROM subcontratoF WHERE subcontrato_id = $idSubContrato ";
	$base8->Execute($sql);	
	
	$sql = "DELETE FROM subcontratodocumentos WHERE subcontrato_id = $idSubContrato";
	$base8->Execute($sql);
	
	$respuesta=array($idSubContrato,$pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarSubcontratoF"){
   	eliminarSubcontratoF($json,$base8,$idSubContrato,$pagina);
}

function validarRutExiste($json,$base9,$rut,$digito){
	//$respuesta= array();
	//$base9->debug=true;
    $base9->SetFetchMode(ADODB_FETCH_NUM);  	
	
	$sql = "SELECT 
			  COUNT(`proveedor`.proveedor_rut)
			FROM
			  `proveedor`
			WHERE
			  `proveedor`.proveedor_rut = '$rut' AND 
			  `proveedor`.proveedor_dv = '$digito'";
	$cantidad=$base9->GetOne($sql);	
	
	$respuesta=array($cantidad);
    echo $json->encode($respuesta);
}

if ($id_funcion=="validarRutExiste"){
   	validarRutExiste($json,$base9,$rut,$digito);
}


function generarTemporalIngresoDetalleAnexo($json,$base8,$idUsuario,$idProyecto,$idPartida,$subcontrato_nombre,$idUMedida,$cantidad,$punitario,$idAnexoDetalle,$subcontrato_id){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_ASSOC);    
	
	$fechaActual=date('Y-m-d');
	
	$total = $cantidad * $punitario;
		
	if($idAnexoDetalle == 0){
	
	//$sql = "SELECT anexo_id	FROM `anexodetalletemp`	WHERE usuario_id = '$idUsuario'";
	//$anexo=$base8->GetOne($sql);
	//print $anexo;	
	$sql = "INSERT INTO subcontratodetalletemp (subcontratodetalle_id, subcontratodetalle_descripcion, presupuestopartida_id, umedida_id, subcontratodetalle_cantidad, subcontratodetalle_punitario, subcontratodetalle_total, usuario_id, subcontrato_id)
	        VALUES (-1, '$subcontrato_nombre', '$idPartida', $idUMedida, '$cantidad', $punitario, '$total', '$idUsuario', $subcontrato_id) ";
    $base8->Execute($sql);
	
	}
	else{
		
		$sql="  SELECT 
				  SUM(`estadopagoF`.estadopago_porcentaje) porcentaje,
				  SUM(`estadopagoF`.estadopago_valor) valor
				FROM
				  `estadopagoF`
				WHERE
				  `estadopagoF`.subcontratodetalle_id = $idAnexoDetalle";
		$cantidades=$base8->GetRow($sql);
		
			if($cantidades['porcentaje'] < 100){
				
				$sql="SELECT 
						  `subcontratodetalle`.subcontratodetalle_cantidad,
						  `subcontratodetalle`.subcontratodetalle_punitario,
						  `subcontratodetalle`.subcontratodetalle_total
						FROM
						  `subcontratodetalle`
						WHERE
						  `subcontratodetalle`.subcontratodetalle_id = $idAnexoDetalle";
				$cantidadesOr=$base8->GetRow($sql);
				
				 $cantidadValidar = ($cantidadesOr['subcontratodetalle_cantidad'] * $cantidades['porcentaje']) / 100;
				
					if($cantidad < $cantidadValidar){
					
							
							$sql="  SELECT 
									  estadopagoF.estadopago_porcentaje,
									  estadopagoF.estadopago_valor,
									  estadopagoF.estadopagoF_id
									FROM
									  estadopagoF
									WHERE
									  estadopagoF.subcontratodetalle_id = $idAnexoDetalle";
							$resultado= $base8->Execute($sql);
						    $cuenta_registros=$resultado->RecordCount();
							$cantidadesOr=$base8->GetRow($sql);
						
								if($cuenta_registros > 0){
								
								
								}
							
								$sql = "UPDATE subcontratodetalletemp SET subcontratodetalle_cantidad = '$cantidad', subcontratodetalle_punitario = $punitario, subcontratodetalle_total = '$total'
										WHERE subcontratodetalle_id =  $idAnexoDetalle";
								$base8->Execute($sql); 
						
					}
		
			}
		
	}
    
	$respuesta=array($anexo);
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarTemporalIngresoDetalleAnexo"){
   	generarTemporalIngresoDetalleAnexo($json,$base8,$idUsuario,$idProyecto,$idPartida,$subcontrato_nombre,$idUMedida,$cantidad,$punitario,$idAnexoDetalle,$subcontrato_id);
}



function guardarAnexoSubContrato($json,$base8,$idSubContrato,$idUsuario){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM); 
	
	$fechaActual=date('Y-m-d');
	
	
	$sql = "SELECT 
			  `subcontratodetalle`.presupuestopartida_id,
			  `subcontratodetalle`.subcontratodetalle_descripcion,
			  `subcontratodetalle`.umedida_id,
			  `subcontratodetalle`.subcontratodetalle_cantidad,
			  `subcontratodetalle`.subcontratodetalle_punitario,
			  `subcontratodetalle`.subcontratodetalle_total,
			  `subcontratodetalle`.subcontrato_id ,
			  `subcontratodetalle`.subcontratodetalle_id   
			FROM
			  `subcontratodetalle`
			WHERE
			  `subcontratodetalle`.subcontrato_id = '$idSubContrato'";
	$results=$base8->Execute($sql);
	$cuenta_registros=$results->RecordCount();
	$results=$base8->GetArray($sql);
	
	$sql = "SELECT COALESCE(MAX(subcontratodetalle_version), 0) + 1 AS subcontratodetalle_version FROM subcontratodetalleversion WHERE subcontrato_id = $idSubContrato ";
	$version=$base8->GetOne($sql);
	
		 foreach($results as $result){
				  
					   $sql="INSERT INTO subcontratodetalleversion 
					        (presupuestopartida_id, subcontratodetalle_descripcion, 
					         umedida_id, subcontratodetalle_cantidad, 
							 subcontratodetalle_punitario, subcontratodetalle_total, 
							 subcontrato_id, subcontratodetalle_id, subcontratodetalle_version, subcontratodetalleversion_estado) 
					 		 VALUES ('".$result[0]."', '".$result[1]."', 
							  		 '".$result[2]."', '".$result[3]."', 
									 '".$result[4]."', '".$result[5]."', 
									 '".$result[6]."', '".$result[7]."', ".$version.", 1)"; 
					  $base8->Execute($sql);		  
					 //  print $sql;
		}				 
		
		$sql="DELETE FROM subcontratodetalle WHERE `subcontratodetalle`.subcontrato_id = '$idSubContrato'"; 
	    $base8->Execute($sql);
	
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
		$sql = "SELECT 
				  `subcontratodetalletemp`.presupuestopartida_id,
				  `subcontratodetalletemp`.subcontratodetalle_descripcion,
				  `subcontratodetalletemp`.umedida_id,
				  `subcontratodetalletemp`.subcontratodetalle_cantidad,
				  `subcontratodetalletemp`.subcontratodetalle_punitario,
				  `subcontratodetalletemp`.subcontratodetalle_total,
				  `subcontratodetalletemp`.subcontrato_id,
				  `subcontratodetalletemp`.subcontratodetalle_id  
				FROM
				  `subcontratodetalletemp`
				WHERE
				  `subcontratodetalletemp`.usuario_id = '$idUsuario'";
		$results=$base8->Execute($sql);
		$cuenta_registros=$results->RecordCount();
		$results2=$base8->GetArray($sql);	
	//	print $sql;
		       foreach($results2 as $result2)	{	  
				  
				  	  if($result2[7] <= 0){
				  
					   $sql="INSERT INTO subcontratodetalle 
					   		(presupuestopartida_id, 
							 subcontratodetalle_descripcion,  umedida_id, 
							 subcontratodetalle_cantidad, subcontratodetalle_punitario, 
							 subcontratodetalle_total, subcontrato_id
							  ) 
					 		 VALUES ('".$result2[0]."', 
							    	' ".$result2[1]."', '".$result2[2]."', 
									 '".$result2[3]."', '".$result2[4]."', 
									 '".$result2[5]."', '".$result2[6]."' 
									 )"; 
					   $base8->Execute($sql);
					   
					  }
					  
					  else {
						  
						$sql="INSERT INTO subcontratodetalle 
					   		(subcontratodetalle_id, presupuestopartida_id, 
							 subcontratodetalle_descripcion,  umedida_id, 
							 subcontratodetalle_cantidad, subcontratodetalle_punitario, 
							 subcontratodetalle_total, subcontrato_id ) 
					 		 VALUES ('".$result2[7]."','".$result2[0]."', 
							    	' ".$result2[1]."', '".$result2[2]."', 
									 '".$result2[3]."', '".$result2[4]."', 
									 '".$result2[5]."', '".$result2[6]."' 
									 )"; 
					   $base8->Execute($sql);
					     
					  }
					  
					//  print $sql;
			   }				  
 
			
		$sql="DELETE FROM subcontratodetalletemp WHERE usuario_id = '$idUsuario'";
		$base8->Execute($sql);
	
	
	///////////////////////////////////////////////CORREO///////////////////////////////////////////////////
		/*
	 $sql="SELECT 
			  `".PREFIJO."remuneracion`.`personal`.personal_email,
			  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
			  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
			  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
			  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre
			FROM
			  `subcontratoF`
			  INNER JOIN `".PREFIJO."GESPRO`.`proyecto` ON (`subcontratoF`.proyecto_id = `".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo)
			  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_profesional = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
			WHERE
			  `subcontratoF`.subcontrato_id = $idSubContrato";
	  $datos=$base8->GetRow($sql);
	  
	 //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion Anexo SubContrato';
	  
      $cuerpo="Estimado(a), ".$datos[1]." ".$datos[2]." ud. tiene un nuevo Anexo de SubContrato por Visar, N� :".$idAnexo.", perteneciente a : ".$datos[4];
	  
   	 // $email='cvalenzuela@perseverancia.cl';
	  $email=$datos[0];
   	  mail($email,$asunto,$cuerpo,$headers);	
	*/
	
	////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	

	$respuesta=array($idSubContrato);
    echo $json->encode($respuesta);
}

if ($id_funcion=="guardarAnexoSubContrato"){
   	guardarAnexoSubContrato($json,$base8,$idSubContrato,$idUsuario);
}


function deshabilitarProcesoCompra($json,$base2,$procesocompra_id,$comentario)
{
	//$respuesta= array();
	//$base8->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);    
	
	$fechaActual=date('Y-m-d');	
	
	$sql = "UPDATE procesocompra SET procesocompra_estado = 1, procesocompra_comentario = '$comentario'
	        WHERE procesocompra_id = $procesocompra_id";
    $base2->Execute($sql);	
	
	$sql = "SELECT detalleprocesocompra_id FROM `detalleprocesocompra` WHERE procesocompra_id = $procesocompra_id ";
	$resultado=$base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();	
	$results=$base2->GetArray($sql);
	    
	    if($cuenta_registros > 0){		
		
				for($x=0;$x<$cuenta_registros;$x++)
		 		{
				
				$sql="UPDATE detalleprocesocompra SET detalleprocesocompra_estado = 2, detalleprocesocompra_comentario = 'P.C Deshabilitado por, Encargado 				 				Abastecimiento' WHERE detalleprocesocompra_id = ".$results[$x][0]." ";
				$base2->Execute($sql);
				}
				
		}
	$respuesta=array($procesocompra_id);
    echo $json->encode($respuesta);
}

if ($id_funcion=="deshabilitarProcesoCompra"){
   	deshabilitarProcesoCompra($json,$base2,$procesocompra_id,$comentario);
}

function cargarDatosSubcontratista($json,$base9,$proveedor_id){
	$respuesta= array();
	//$base8->debug=true;
    $base9->SetFetchMode(ADODB_FETCH_NUM);    
	
	//$fechaActual=date('Y-m-d');	
	
	$sql = "SELECT proveedor_replegal, proveedor_repleg_rut, proveedor_repleg_rut_dv FROM proveedor WHERE proveedor_id = $proveedor_id";
    $results=$base9->GetRow($sql);		
    
	$respuesta["proveedor"]=$results;
    echo $json->encode($respuesta);
}
  
if ($id_funcion=="cargarDatosSubcontratista"){
   	cargarDatosSubcontratista($json,$base9,$proveedor_id);
}

function llenarTemporalCantidadInventario($json,$base8,$recurso_codigo,$cantidad,$nombreUsuario,$idObra){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	//$fechaActual=date('Y-m-d');	
	
	$sql="DELETE FROM inventariotemp WHERE recurso_codigo = $recurso_codigo AND usuario_codigo = '$nombreUsuario'";
	$base8->Execute($sql);
	
	$sql = "INSERT INTO inventariotemp (recurso_codigo, inventariotemp_cantidad, usuario_codigo,proyecto_codigo) VALUES ($recurso_codigo, '$cantidad',   		 		 		 	'$nombreUsuario',$idObra)";
    $base8->Execute($sql);		
    
	/*
	$sql="UPDATE inventariotemp SET proyecto_codigo = $idObra WHERE usuario_codigo = '$nombreUsuario'";
	$base8->Execute($sql);
	*/
	
	$respuesta=array($recurso_codigo);
    echo $json->encode($respuesta);
}
  
if ($id_funcion=="llenarTemporalCantidadInventario"){
   	llenarTemporalCantidadInventario($json,$base8,$recurso_codigo,$cantidad,$nombreUsuario,$idObra);
}



function guardarTempRegularizarInventario($json,$base8,$recurso_codigo,$idInventario,$nombreUsuario,$tiporegularizacion_codigo,$cantidad,$comentario,$folio,$idObra){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	//$fechaActual=date('Y-m-d');	
	
	//$sql="DELETE FROM inventariotempregularizacion WHERE recurso_codigo = $recurso_codigo AND usuario_codigo = '$nombreUsuario'";
	//$base8->Execute($sql);
	
	$sql = "INSERT INTO inventariotempregularizacion (recurso_codigo, usuario_codigo, tiporegularizacion_codigo, inventariotempregularizacion_cantidad, 	  		 			inventariotempregularizacion_comentario, inventariotempregularizacion_foliovale,proyecto_codigo) 
			VALUES ($recurso_codigo, '$nombreUsuario', '$tiporegularizacion_codigo', '$cantidad', '$comentario','$folio',$idObra)";
    $base8->Execute($sql);		
    
	$respuesta=array($recurso_codigo,$idInventario);
    echo $json->encode($respuesta);
}
  
if ($id_funcion=="guardarTempRegularizarInventario"){
   	guardarTempRegularizarInventario($json,$base8,$recurso_codigo,$idInventario,$nombreUsuario,$tiporegularizacion_codigo,$cantidad,$comentario,$folio,$idObra);
}


function eliminarTempRegularizarInventario($json,$base8,$recurso_codigo,$idInventario,$nombreUsuario,$idTemp){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);    
	
	//$fechaActual=date('Y-m-d');	
	
	$sql="DELETE FROM inventariotempregularizacion WHERE inventariotempregularizacion_codigo = $idTemp";
	$base8->Execute($sql);

    
	$respuesta=array($recurso_codigo,$idInventario);
    echo $json->encode($respuesta);
}
  
if ($id_funcion=="eliminarTempRegularizarInventario"){
   	eliminarTempRegularizarInventario($json,$base8,$recurso_codigo,$idInventario,$nombreUsuario,$idTemp);
}


function terminoRegularInventario($json,$base8,$base2,$recurso_codigo,$idInventario,$nombreUsuario,$idObra){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_ASSOC);    
	
	$fechaActual=date('Y-m-d');	
	$idProyecto=$_COOKIE['Obra'];
	
	
	$sql="UPDATE inventario SET inventario_estado = 2 WHERE inventario_codigo = $idInventario";
	$base8->Execute($sql);
	
	$sql="INSERT INTO inventariovisacion (inventario_codigo, inventario_estado, inventariovisacion_fecha, usuario_codigo,proyecto_codigo) 
		  VALUES ($idInventario, 2, '$fechaActual', '$nombreUsuario',$idObra)";
	$base8->Execute($sql);
	
	
			$sql="SELECT 
				  `inventario`.inventario_codigo,
				  DATE_FORMAT(`inventario`.inventario_fecha, '%d-%m-%Y') AS inventario_fecha,
				  `inventario`.usuario_codigo,
				  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre,
				  `inventario`.proyecto_codigo,
				  inventario.inventario_codigoproyecto
				 FROM
				  `".PREFIJO."GESPRO`.`proyecto`
				  INNER JOIN `inventario` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = `inventario`.proyecto_codigo)
				 WHERE
				  `inventario`.inventario_codigo = $idInventario";
		   $inventario=$base8->GetRow($sql);
	
	
	$sql="SELECT 
				  inventariodetalle.inventariodetalle_codigo,
				  inventariodetalle.inventario_codigo,
				  inventariodetalle.recurso_codigo,
				  inventariodetalle.inventariodetalle_punitario,
				  inventariodetalle.inventariodetalle_cantidad,
				  inventariodetalle.inventariodetalle_total,
				  inventariodetalle.tipomovimiento_codigo,
				  inventariodetalle.umedida_corto,
				  inventariodetalle.recurso_nombre,
				  DATE_FORMAT(inventariodetalle.inventariodetalle_fechaumov, '%d-%m-%Y') AS inventariodetalle_fechaumov,
				  inventariotemp.inventariotemp_cantidad,
				  inventariodetalle.inventariodetalle_cantidad - inventariotemp.inventariotemp_cantidad AS diferenciaCantidad,
				  SUM(inventariotempregularizacion.inventariotempregularizacion_cantidad) AS inventarioregularizacion_cantidad,
				  `tiporegularizacion`.tiporegularizacion_nombre,
				  inventariotempregularizacion.inventariotempregularizacion_cantidad,
				  inventariotempregularizacion.inventariotempregularizacion_comentario,
				  inventariotempregularizacion.inventariotempregularizacion_foliovale,
				  inventariodetalle.inventariodetalle_punitario * inventariotempregularizacion.inventariotempregularizacion_cantidad AS diferenciaValor,
				  inventariotempregularizacion.tiporegularizacion_codigo,
				   `".PREFIJO."LOGABA`.`umedida`.umedida_id,
  				  inventario.proyecto_codigo
				FROM
				   inventario
				   INNER JOIN inventariodetalle ON (inventario.inventario_codigo = inventariodetalle.inventario_codigo) AND (inventario.`proyecto_codigo` = `inventariodetalle`.`proyecto_codigo`)
				   INNER JOIN inventariotemp ON (inventariodetalle.recurso_codigo = inventariotemp.recurso_codigo) AND (inventariodetalle.`proyecto_codigo` = `inventariotemp`.`proyecto_codigo`)
				   LEFT OUTER JOIN inventariotempregularizacion ON (inventariodetalle.recurso_codigo = inventariotempregularizacion.recurso_codigo)
				   AND (inventariotemp.usuario_codigo = inventariotempregularizacion.usuario_codigo) AND (`inventariotemp`.`proyecto_codigo` = `inventariotempregularizacion`.`proyecto_codigo`)
				   INNER JOIN `tiporegularizacion` ON (inventariotempregularizacion.tiporegularizacion_codigo = `tiporegularizacion`.tiporegularizacion_codigo)
				   INNER JOIN `".PREFIJO."LOGABA`.`umedida` ON (inventariodetalle.umedida_corto = `".PREFIJO."LOGABA`.`umedida`.umedida_corto)
				WHERE
				  inventario.inventario_codigo = $idInventario AND 
				  inventario.proyecto_codigo = ".$inventario['proyecto_codigo']." AND 
				  inventariotemp.usuario_codigo = '".$inventario['usuario_codigo']."'
				GROUP BY
				  inventariodetalle.recurso_codigo
				HAVING
				  inventariodetalle.inventariodetalle_cantidad <> inventariotemp.inventariotemp_cantidad
				ORDER BY
				  inventariodetalle.recurso_nombre";	
	$results=$base8->GetArray($sql);
	
	$fechaActual=date('Y-m-d h:m:i');
    $fecha=date('Y-m-d');
	
	foreach($results as $result){
		
		
			$sql="SELECT
							  (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * ".PREFIJO."LOGABA.recursoumedida.recursoumedida_factor) *
							  (SELECT ".PREFIJO."LOGABA.recursoumedida.recursoumedida_factor FROM ".PREFIJO."LOGABA.recursoumedida WHERE ".PREFIJO."LOGABA.recursoumedida.umedida_id = ".$result['umedida_id']." AND ".PREFIJO."LOGABA.recursoumedida.recurso_id = ".$result['recurso_codigo'].") AS punitario
							FROM
							  ".PREFIJO."LOGOBR.movimientobodegadetalle
							  INNER JOIN ".PREFIJO."LOGABA.recurso ON (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".PREFIJO."LOGABA.recurso.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.movimientobodega ON (".PREFIJO."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN ".PREFIJO."LOGABA.recursoumedida ON (".PREFIJO."LOGOBR.movimientobodegadetalle.umedida_id = ".PREFIJO."LOGABA.recursoumedida.umedida_id)
							  AND (".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".PREFIJO."LOGABA.recursoumedida.recurso_id)
							  INNER JOIN ".PREFIJO."LOGOBR.tipomovimiento ON (".PREFIJO."LOGOBR.movimientobodega.tipomovimiento_id = ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_id)
							WHERE
							  ".PREFIJO."LOGOBR.movimientobodega.proyecto_id = ".$result['proyecto_codigo']." AND
							  ".PREFIJO."LOGOBR.movimientobodegadetalle.recurso_id = ".$result['recurso_codigo']." AND
							  ".PREFIJO."LOGOBR.tipomovimiento.tipomovimiento_es = 'E' AND
							  ".PREFIJO."LOGOBR.movimientobodega.movimientobodega_fecha <= '$fecha'
							ORDER BY
							".PREFIJO."LOGOBR.movimientobodega.movimientobodega_digitacion DESC
							LIMIT 1";
			$valorPeso=$base8->GetRow($sql); 
		
		$sql="INSERT INTO inventarioregularizacion (recurso_codigo, inventarioregularizacion_cantidad, tiporegularizacion_codigo, tiporegularizacion_comentario, inventariodetalle_codigo, inventarioregularizacion_foliovale, inventarioregularizacion_valor) 
			  VALUES (".$result['recurso_codigo'].", '".$result['inventariotempregularizacion_cantidad']."', ".$result['tiporegularizacion_codigo'].", '".$result['inventariotempregularizacion_comentario']."', ".$result['inventariodetalle_codigo'].", ".$result['inventariotempregularizacion_foliovale'].",'".$valorPeso['punitario']."')";
		$base8->Execute($sql);
		
		   $idProyecto=$result['proyecto_codigo'];
		   
		   
		
	}
	
	
	
	
	//////////////////////////////////////////////////////////////////ENVIO DE CORREO ///////////////////////////////////////////////////////////////////
	
		   $sql="   SELECT 
					  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre
					FROM
					  `".PREFIJO."GESPRO`.`proyecto`
					WHERE
					  `".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
		   $proyecto=$base8->GetRow($sql);
		   

		   
		   


		   $cuerpo.='	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
			<html xmlns="http://www.w3.org/1999/xhtml">
			<head>
			<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
			<title>Nuevo Control de Inventario</title>
			 <style type="text/css">
			body
			{
				font-family: Verdana, Helvetica, sans-serif;
				font-size: 10px;
				font-style: normal;
				color: #2D4B71;
			}
			</style>
			</head>
			<body><center>
	         <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
	         <tr >
	            <td width="100%" align="left" >Estimados: </td>
	         </tr>
			 <tr >
	            <td width="100%" align="left" >Se informa que ha Terminado la Regularizacion del control de Inventario en la Obra "'.$proyecto['proyecto_nombre'].'" con Folio N� '.$idInventario.' </td>
	         </tr>
			 <tr >
	            <td width="100%" align="left" >Para dar termino al proceso debe ser Aprobado por los Siguientes Perfiles: Jefe de Bodega, Profesional, Supervisor y Control de Gesti�n </td>
	         </tr>
			 </table><br><br>
			 
			 <table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
	         <tr height="25" bgcolor="#B5B5B5" > 
	            <th width="10%" align="center">Folio Inventario </th>
				<th width="10%" align="center">Correlativo Obra </th>
				<th width="20%" align="center" >Fecha de Control</th>
				<th width="20%" align="center" >Usuario </th>
				<th width="50%" align="center" >Proyecto </th>
	         </tr>
			 <tr >
	            <td align="center" >'.$inventario['inventario_codigo'].' </td>
				<td align="center" >'.$inventario['inventario_codigoproyecto'].' </td>
				<td align="center" >'.$inventario['inventario_fecha'].'</td>
				<td align="left" >'.$inventario['usuario_codigo'].' </td>
				<td align="left" >'.$inventario['proyecto_nombre'].' </td>
	         </tr>
			 </table><br><br>';
		
	
		 $sql="SELECT 
				  inventariodetalle.inventariodetalle_codigo,
				  inventariodetalle.inventario_codigo,
				  inventariodetalle.recurso_codigo,
				  inventariodetalle.inventariodetalle_punitario,
				  inventariodetalle.inventariodetalle_cantidad,
				  inventariodetalle.inventariodetalle_total,
				  inventariodetalle.tipomovimiento_codigo,
				  inventariodetalle.umedida_corto,
				  inventariodetalle.recurso_nombre,
				  DATE_FORMAT(inventariodetalle.inventariodetalle_fechaumov, '%d-%m-%Y') AS inventariodetalle_fechaumov,
				  inventariotemp.inventariotemp_cantidad,
				  inventariodetalle.inventariodetalle_cantidad - inventariotemp.inventariotemp_cantidad AS diferenciaCantidad,
				  SUM(inventariotempregularizacion.inventariotempregularizacion_cantidad) AS inventarioregularizacion_cantidad,
				  `tiporegularizacion`.tiporegularizacion_nombre,
				  inventariotempregularizacion.inventariotempregularizacion_cantidad,
				  inventariotempregularizacion.inventariotempregularizacion_comentario,
				  inventariotempregularizacion.inventariotempregularizacion_foliovale,
				  inventariodetalle.inventariodetalle_punitario * inventariotempregularizacion.inventariotempregularizacion_cantidad AS diferenciaValor
				FROM
				   inventario
				   INNER JOIN inventariodetalle ON (inventario.inventario_codigo = inventariodetalle.inventario_codigo) AND (inventario.`proyecto_codigo` = `inventariodetalle`.`proyecto_codigo`)
				   INNER JOIN inventariotemp ON (inventariodetalle.recurso_codigo = inventariotemp.recurso_codigo) AND (inventariodetalle.`proyecto_codigo` = `inventariotemp`.`proyecto_codigo`)
				   LEFT OUTER JOIN inventariotempregularizacion ON (inventariodetalle.recurso_codigo = inventariotempregularizacion.recurso_codigo)
				   AND (inventariotemp.usuario_codigo = inventariotempregularizacion.usuario_codigo) AND (`inventariotemp`.`proyecto_codigo` = `inventariotempregularizacion`.`proyecto_codigo`)
				   INNER JOIN `tiporegularizacion` ON (inventariotempregularizacion.tiporegularizacion_codigo = `tiporegularizacion`.tiporegularizacion_codigo)
				  
				WHERE
				  inventario.inventario_codigo = $idInventario AND 
				  inventario.proyecto_codigo = ".$inventario['proyecto_codigo']." AND 
				  inventariotemp.usuario_codigo = '".$inventario['usuario_codigo']."'
				GROUP BY
				  inventariodetalle.recurso_codigo
				HAVING
				  inventariodetalle.inventariodetalle_cantidad <> inventariotemp.inventariotemp_cantidad
				ORDER BY
				  inventariodetalle.recurso_nombre";		 
		 $results=$base8->GetArray($sql);	 
		 
		 foreach($results as $result)
		 {
			
			 $sql="SELECT 
					  `inventariotempregularizacion`.tiporegularizacion_codigo,
					  `inventariotempregularizacion`.inventariotempregularizacion_cantidad,
					  `inventariotempregularizacion`.inventariotempregularizacion_comentario,
					  `tiporegularizacion`.tiporegularizacion_nombre
				   FROM
					  `tiporegularizacion`
					  INNER JOIN `inventariotempregularizacion` ON (`tiporegularizacion`.tiporegularizacion_codigo = `inventariotempregularizacion`.tiporegularizacion_codigo)
					WHERE
					  `inventariotempregularizacion`.recurso_codigo = ".$result['recurso_codigo']." AND 
					  `inventariotempregularizacion`.usuario_codigo = '".$inventario['usuario_codigo']."' AND 
					  `inventariotempregularizacion`.proyecto_codigo = ".$inventario['proyecto_codigo']."";
             $detalles=$base8->GetArray($sql);
			 
			 foreach($detalles as $detalle){				 
				 
				 if($detalle['tiporegularizacion_codigo'] == 1) { $totalMermas = $totalMermas + $detalle['inventariotempregularizacion_cantidad']; } //mermas
				 if($detalle['tiporegularizacion_codigo'] == 2) { $totalPerdidas = $totalPerdidas + $detalle['inventariotempregularizacion_cantidad']; } //perdida
				 if($detalle['tiporegularizacion_codigo'] == 3) { $totalRobos = $totalRobos + $detalle['inventariotempregularizacion_cantidad']; } //robo
				 if($detalle['tiporegularizacion_codigo'] == 4) { $totalConsumoND = $totalConsumoND + $detalle['inventariotempregularizacion_cantidad']; } //consumo no digitado
			  	 if($detalle['tiporegularizacion_codigo'] == 5) { $totalConsumoNE = $totalConsumoNE + $detalle['inventariotempregularizacion_cantidad']; } //consumo no emitido
				 if($detalle['tiporegularizacion_codigo'] == 6) { $totalDevProv = $totalDevProv + $detalle['inventariotempregularizacion_cantidad']; } //devolucion proveedor no digitado				
				 if($detalle['tiporegularizacion_codigo'] == 1) { $totalMermasV = $totalMermasV + $detalle['inventariotempregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //mermas
				 if($detalle['tiporegularizacion_codigo'] == 2) { $totalPerdidasV = $totalPerdidasV + $detalle['inventariotempregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //perdida
				 if($detalle['tiporegularizacion_codigo'] == 3) { $totalRobosV = $totalRobosV + $detalle['inventariotempregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //robo
				 if($detalle['tiporegularizacion_codigo'] == 4) { $totalConsumoNDV = $totalConsumoNDV + $detalle['inventariotempregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //consumo no digitado
				 if($detalle['tiporegularizacion_codigo'] == 5) { $totalConsumoNEV = $totalConsumoNEV + $detalle['inventariotempregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //consumo no emitido
				 if($detalle['tiporegularizacion_codigo'] == 6) { $totalDevProvV = $totalDevProvV + $detalle['inventariotempregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //devolucion proveedor no digitado		
				 
			 }
			 
			 
		 }
		 
		 
		 $totales = $totalMermas + $totalPerdidas + $totalRobos + $totalConsumoND + $totalConsumoNE + $totalDevProv;
	     $totalesV = $totalMermasV + $totalPerdidasV + $totalRobosV + $totalConsumoNDV + $totalConsumoNEV + $totalDevProvV;
		 
		 $cuerpo.='
			 <br>
			 <table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
	         <tr height="25" bgcolor="#B5B5B5" > 
	            <th width="30%" align="center">DIFERENCIA TIPO</th>
				<th width="30%" align="center" >DIFERENCIA CANTIDAD</th>
				<th width="30%" align="center" >DIFERENCIA VALOR </th>
	         </tr>
			 <tr >
	            <td align="left" >MERMAS </td>
				<td align="right" >'.number_format($totalMermas,0,",",".").'</td>
				<td align="right" >'.number_format($totalMermasV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >PERDIDAS </td>
				<td align="right" >'.number_format($totalPerdidas,0,",",".").'</td>
				<td align="right" >'.number_format($totalPerdidasV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >ROBOS </td>
				<td align="right" >'.number_format($totalRobos,0,",",".").'</td>
				<td align="right" >'.number_format($totalRobosV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >CONSUMOS NO DIGITADOS </td>
				<td align="right" >'.number_format($totalConsumoND,0,",",".").'</td>
				<td align="right" >'.number_format($totalConsumoNDV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >CONSUMOS NO EMITIDOS </td>
				<td align="right" >'.number_format($totalConsumoNE,0,",",".").'</td>
				<td align="right" >'.number_format($totalConsumoNEV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >DEVOLUCION PROVEEDORES NO DIGITADOS </td>
				<td align="right" >'.number_format($totalDevProv,0,",",".").'</td>
				<td align="right" >'.number_format($totalDevProvV,0,",",".").' </td>
	         </tr>
			 <tr >
	            <th align="left" >TOTALES </th>
				<td align="right" >'.number_format($totales,0,",",".").'</td>
				<td align="right" >'.number_format($totalesV,0,",",".").' </td>
	         </tr>
			 </table><br><br>';	 
		 
		 
		 
			 
	$cuerpo.='<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25" bgcolor="#A6CFF9" > 
	            <th align="center" colspan="8">Informacion Sistema ".PREFIJO."logistica </th>
				<th align="center" colspan="3" >Inventario</th>
	         </tr>
	           <tr height="25" bgcolor="#A6CFF9" > 
	            <th width="10%" align="center">Codigo </th>
				<th width="20%" align="center" >Detalle del Recurso</th>
				<th width="5%" align="center" >UM </th>
				<th width="10%" align="center" >P. Unitario </th>
				<th width="5%" align="center" >Total Stock en Bodega </th>
				<th width="5%" align="center" >Valorizacion de Stock</th>
				<th width="5%" align="center" >Diferencia de Inventario</th>
				<th width="10%" align="center" >Valorizacion de Diferencias</th>
				<th width="10%" align="center" >Cantidad Regularizada</th>
				<th width="10%" align="center" >Tipo</th>
				<th width="10%" align="center" >Observacion</th>
	         </tr>';
			 
	foreach($results as $result){		 
			 
	$cuerpo.='<tr bgcolor="#A6CFF9">
	            <td align="center" >'.$result['recurso_codigo'].' </td>
				<td align="left" >'.$result['recurso_nombre'].'</td>
				<td align="center" >'.$result['umedida_corto'].' </td>
				<td align="right" >'.number_format($result['inventariodetalle_punitario'],0,",",".").' </td>
				<td align="right" >'.number_format($result['inventariodetalle_cantidad'],0,",",".").' </td>
				<td align="right" >'.number_format($result['inventariodetalle_total'],0,",",".").' </td>
				<td align="right" >'.number_format($result['inventariotempregularizacion_cantidad'],0,",",".").' </td>
				<td align="right" >'.number_format($result['diferenciaValor'],0,",",".").' </td>	
				<td align="center" ></td>	
				<td align="center" ></td>	
				<td align="center" ></td>				
	         </tr>';
			 
		
			$sql="SELECT 
					  `inventariotempregularizacion`.tiporegularizacion_codigo,
					  `inventariotempregularizacion`.inventariotempregularizacion_cantidad,
					  `inventariotempregularizacion`.inventariotempregularizacion_comentario,  
					  `tiporegularizacion`.tiporegularizacion_nombre
					FROM
					  `tiporegularizacion`
					  INNER JOIN `inventariotempregularizacion` ON (`tiporegularizacion`.tiporegularizacion_codigo = `inventariotempregularizacion`.tiporegularizacion_codigo)
										WHERE
					  `inventariotempregularizacion`.recurso_codigo = ".$result['recurso_codigo']." AND 
					  `inventariotempregularizacion`.usuario_codigo = '".$inventario['usuario_codigo']."'
					  AND `inventariotempregularizacion`.`proyecto_codigo` ='".$inventario['proyecto_codigo']."'";
            $detalles=$base8->GetArray($sql);
			
			foreach($detalles as $detalle)
			{
				
			$cuerpo.='<tr >
						<td align="center" > </td>
						<td align="center" ></td>
						<td align="left" > </td>
						<td align="right" > </td>
						<td align="right" > </td>
						<td align="right" ></td>
						<td align="center" > </td>
						<td align="center" > </td>	
						<td align="center" >'.number_format($detalle['inventariotempregularizacion_cantidad'],0,",",".").'</td>	
						<td align="center" >'.$detalle['tiporegularizacion_nombre'].'</td>	
						<td align="left" >'.$detalle['inventariotempregularizacion_comentario'].'</td>				
					 </tr>';	
		
				
			}
			
			
	}
	
    $cuerpo.='</table>';	
			 
	//$totales = $totalMermas + $totalPerdidas + $totalRobos + $totalConsumoND + $totalConsumoNE + $totalDevProv;
	//$totalesV = $totalMermasV + $totalPerdidasV + $totalRobosV + $totalConsumoNDV + $totalConsumoNEV + $totalDevProvV;
			 
			 
	$cuerpo.='</body>
			 </html>';
			 
			 $sql="	SELECT 
					  ".PREFIJO."innet.usuario.usuario_correo
					FROM
					  ".PREFIJO."innet.usuario
					  INNER JOIN ".PREFIJO."GESPRO.proyecto ON (".PREFIJO."innet.usuario.usuario_nombre = ".PREFIJO."GESPRO.proyecto.proyecto_gerente)
					WHERE
					  ".PREFIJO."GESPRO.proyecto.proyecto_codigo = $idProyecto ";
           $correo=$base8->GetOne($sql);
			 
			 
			  $asunto= 'Termino de Regularizacion del Control de Inventario';
			 //para el envío en formato HTML 
			  $headers= "MIME-Version: 1.0\r\n"; 
			  $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
			   		 
			  //dirección del remitente 
			  $headers.= "From: ".TITULO_WEB."  <robot@".DOMINIO.">\r\n"; 
		      //$correoListado=$correo.'cvalenzuela@perseverancia.cl';
			
			  mail($correo,$asunto,$cuerpo,$headers) ;
			 // mail('cvalenzuela@perseverancia.cl',$asunto,$cuerpo,$headers) ;
	
	///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

    
	$respuesta=array($recurso_codigo,$idInventario);
    echo $json->encode($respuesta);
}
  
if ($id_funcion=="terminoRegularInventario"){
   	terminoRegularInventario($json,$base8,$base2,$recurso_codigo,$idInventario,$nombreUsuario);
}


function visarControlInventario($json,$base8,$idInventario,$idUsuario,$visacion,$idObra){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_ASSOC);    
	
	$fechaActual=date('Y-m-d h:m:i');
    $fecha=date('Y-m-d');
	
	
	$sql = "UPDATE inventario SET inventario_estado = $visacion WHERE inventario_codigo = $idInventario ";
    $base8->Execute($sql);	
	
	$sql = "INSERT INTO inventariovisacion (inventario_codigo, inventario_estado, inventariovisacion_fecha, usuario_codigo,proyecto_codigo) 
			VALUES ($idInventario, '$visacion', '$fecha', '$idUsuario', '$idObra')";
	$base8->Execute($sql);
	
	///////////////////////////////////////////////////// ///////////////////////////////////////////////
	 
	 if($visacion == 11){
	 
		 $sql="  SELECT 
				  `inventarioregularizacion`.inventarioregularizacion_codigo,
				  `inventarioregularizacion`.recurso_codigo,
				  `inventarioregularizacion`.inventarioregularizacion_cantidad,
				  `inventarioregularizacion`.tiporegularizacion_codigo,
				  `inventarioregularizacion`.tiporegularizacion_comentario,
				  `inventarioregularizacion`.inventariodetalle_codigo,
				  `inventarioregularizacion`.inventarioregularizacion_foliovale,
				  `inventarioregularizacion`.inventarioregularizacion_valor,
				  `tiporegularizacion`.tipomovimiento_id,
				  `inventario`.usuario_codigo,
				  `inventario`.proyecto_codigo,
				  `".PREFIJO."LOGABA`.`umedida`.umedida_id
				FROM
				  `inventariodetalle`
				  INNER JOIN `inventarioregularizacion` ON (`inventariodetalle`.inventariodetalle_codigo = `inventarioregularizacion`.inventariodetalle_codigo)
				  INNER JOIN `tiporegularizacion` ON (`inventarioregularizacion`.tiporegularizacion_codigo = `tiporegularizacion`.tiporegularizacion_codigo)
				  INNER JOIN `inventario` ON (`inventariodetalle`.inventario_codigo = `inventario`.inventario_codigo)
				  INNER JOIN `".PREFIJO."LOGABA`.`umedida` ON (`inventariodetalle`.umedida_corto = `".PREFIJO."LOGABA`.`umedida`.umedida_corto)
				WHERE
				  `inventariodetalle`.inventario_codigo = $idInventario";
		  $results=$base8->GetArray($sql);
		  
		  foreach($results as $result){
		 
			    if($result['tiporegularizacion_codigo'] <= 3){	
				
				 
					$sql="SELECT MAX(proyecto_obraid) FROM movimientobodega WHERE proyecto_id = ".$result['proyecto_codigo']."";
					$obraid= $base8->GetOne($sql)+1;
					
					$sql="INSERT INTO movimientobodega(tipomovimiento_id, movimientobodega_digitacion, movimientobodega_fecha, documento_id, movimientobodega_foliodoc, usuario_id, ordencompra_id, proyecto_id, proyecto_obraid, proveedor_id) 
						  VALUES('".$result['tipomovimiento_id']."', '$fechaActual', '$fecha', 'VALCO', '0', '".$result['usuario_codigo']."', '0', '".$result['proyecto_codigo']."', '$obraid', '0')";
					$base8->Execute($sql);
					
					$sql="SELECT MAX(movimientobodega_id) FROM movimientobodega";
					$idMovBodega=$base8->GetOne($sql);
					
					//print 'dd'.$valorPeso['punitario'];
					$sql="INSERT INTO movimientobodegadetalle(movimientobodega_id, recurso_id, umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, moneda_id, movimientobodegadetalle_estado, partida_id, movimientobodegadetalle_equivalencia) 
								VALUES ('$idMovBodega','".$result['recurso_codigo']."','".$result['umedida_id']."','".$result['inventarioregularizacion_cantidad']."','".$result['umedida_id']."','".$result['inventarioregularizacion_cantidad']."','".$result['inventarioregularizacion_valor']."', '1', 0, 0,'1')";
					$base8->Execute($sql);
				   // print $sql;
				   
				   
				}
			
		   }
	  }
	  ////////////////////////////////////////////////////////////////////////////////////////////////////
	  
	  if($visacion == 11){ 	   
	  
	  			   $sql="SELECT 
						  `inventario`.usuario_codigo
						 FROM
						  `inventario`
						 WHERE
						  `inventario`.inventario_codigo = $idInventario";
				   $user=$base8->GetOne($sql);
	  
	  			   $sql="DELETE FROM inventariotemp WHERE usuario_codigo = '$user'";
				   $base8->Execute($sql);
					
				   $sql="DELETE FROM inventariotempregularizacion WHERE usuario_codigo = '$nombreUsuario'";
				   $base8->Execute($sql); 
	  }
	  
	  if($visacion == 4 || $visacion == 6 || $visacion == 8 || $visacion == 10 || $visacion == 12){
		  
		  		  $sql="SELECT 
						  inventariodetalle.inventariodetalle_codigo
						FROM
						  inventariodetalle
						WHERE
						  inventariodetalle.inventario_codigo = $idInventario";
				$detalles=$base8->GetArray($sql);
				
				foreach($detalles as $detalle){
					
					$sql="DELETE
						  FROM
						  `inventarioregularizacion`
					   	 WHERE
						  `inventarioregularizacion`.inventariodetalle_codigo = ".$detalle['inventariodetalle_codigo']."";
				   $base8->Execute($sql);
				   	
				}
		  
	  }

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="visarControlInventario"){
   	visarControlInventario($json,$base8,$idInventario,$idUsuario,$visacion,$idObra);
}


function rechazarControlInventario($json,$base8,$idInventario,$idUsuario,$visacion){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_ASSOC);    
	
	$fechaActual=date('Y-m-d h:m:i');
    $fecha=date('Y-m-d');
	
	$sql = "UPDATE inventario SET inventario_estado = $visacion WHERE inventario_codigo = $idInventario ";
    $base8->Execute($sql);	
	
	
	$sql = "INSERT INTO inventariovisacion (inventario_codigo, inventario_estado, inventariovisacion_fecha, usuario_codigo, proyecto_codigo) 
			VALUES ($idInventario, '$visacion', '$fecha', '$idUsuario', '$idObra')";
	$base8->Execute($sql);
	
	
	  ////////////////////////////////////////////////////////////////////////////////////////////////////

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="rechazarControlInventario"){
   	rechazarControlInventario($json,$base8,$idInventario,$idUsuario,$visacion,$idObra);
}


function envioCartaProveedor($json,$base12,$idProveedor){
	//$respuesta= array();
	//$base8->debug=true;
    $base12->SetFetchMode(ADODB_FETCH_ASSOC);    
	
	$fechaActual=date('Y-m-d h:m:i');
    $fecha=date('Y-m-d');
	
		$sql="  SELECT 
				  `evaluacionproveedor`.evaluacionproveedor_codigo,
				  `evaluacionproveedor`.usuario_codigo,
				  `evaluacionproveedor`.proyecto_codigo,
				  `evaluacionproveedor`.proveedor_codigo,
				  `evaluacionproveedor`.evaluacionproveedor_fecha,
				  DATE_FORMAT(`evaluacionproveedor`.evaluacionproveedor_fecha, '%m') mesEvaluacion,
				  DATE_FORMAT(`evaluacionproveedor`.evaluacionproveedor_fecha, '%Y') anoEvaluacion,
				  `evaluacionproveedor`.evaluacionproveedor_periodo,
				  `evaluacionproveedor`.nota1,
				  `evaluacionproveedor`.nota2,
				  `evaluacionproveedor`.nota3,
				  `evaluacionproveedor`.nota4,
				  `evaluacionproveedor`.nota5,
				  `evaluacionproveedor`.nota6,
				  `evaluacionproveedor`.nota7,
				  `evaluacionproveedor`.nota8,
				  `evaluacionproveedor`.nota9,
				  `evaluacionproveedor`.nota10,
				  `evaluacionproveedor`.nota11,
				  `evaluacionproveedor`.nota12,
				  `evaluacionproveedor`.promedio1,
				  `evaluacionproveedor`.promedio2,
				  `evaluacionproveedor`.promedio3,
				  `evaluacionproveedor`.promedio4,
				  `evaluacionproveedor`.promedio5,
				  `evaluacionproveedor`.ponderado1,
				  `evaluacionproveedor`.ponderado2,
				  `evaluacionproveedor`.ponderado3,
				  `evaluacionproveedor`.ponderado4,
				  `evaluacionproveedor`.ponderado5,
				  `evaluacionproveedor`.notafinal,
				  `evaluacionproveedor`.comentario,
				  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre
				FROM
				  `".PREFIJO."GESPRO`.`proyecto`
				  RIGHT OUTER JOIN `evaluacionproveedor` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = `evaluacionproveedor`.proyecto_codigo)
				WHERE
				  `evaluacionproveedor`.proveedor_codigo = ".$idProveedor."";
		 $resultado= $base12->Execute($sql);	
		 $cuenta_registros=$resultado->RecordCount();
		 $results= $base12->GetArray($sql);
		 
		  $x=0;
		  foreach($results as $result){
			 
			     $nota = $nota + $result['notafinal'];
			     $mesEvaluacion = $result['mesEvaluacion'];
				 $anoEvaluacion = $result['anoEvaluacion'];
				 $periodoEvaluacion = $result['evaluacionproveedor_periodo'];
				 
				 $x++;		 
				  
			 
		  }
		  
		  $notaFinal = $nota / $x;
		  
		  if($mesEvaluacion == '01'){ $mes='Enero'; $semestre="Primer"; }
		  if($mesEvaluacion == '02'){ $mes='Febrero'; $semestre="Primer"; }
		  if($mesEvaluacion == '03'){ $mes='Marzo'; $semestre="Primer"; }
		  if($mesEvaluacion == '04'){ $mes='Abril'; $semestre="Primer"; }
		  if($mesEvaluacion == '05'){ $mes='Mayo'; $semestre="Primer"; }
		  if($mesEvaluacion == '06'){ $mes='Junio'; $semestre="Primer"; }
		  if($mesEvaluacion == '07'){ $mes='Julio'; $semestre="Segundo"; }
		  if($mesEvaluacion == '08'){ $mes='Agosto'; $semestre="Segundo"; }
		  if($mesEvaluacion == '09'){ $mes='Septiembre'; $semestre="Segundo"; }
		  if($mesEvaluacion == '10'){ $mes='Octubre'; $semestre="Segundo"; }
		  if($mesEvaluacion == '11'){ $mes='Noviembre'; $semestre="Segundo"; }
		  if($mesEvaluacion == '12'){ $mes='Diciembre'; $semestre="Segundo"; }
		  
		  
		  
		  
		  
		  
		  
		 
		 $sql="SELECT
				  ".PREFIJO."logistica.proveedor.proveedor_nombre,
				  ".PREFIJO."logistica.proveedor.proveedor_email,
				  ".PREFIJO."logistica.proveedor.proveedor_contacto
				FROM
				  ".PREFIJO."logistica.proveedor
				WHERE
				  ".PREFIJO."logistica.proveedor.proveedor_id = ".$idProveedor."";
		 $resultsX= $base12->GetRow($sql);
		 
		// print $sql;
		  $cuerpo.='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
					<html xmlns="http://www.w3.org/1999/xhtml">
					<head>
					<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
					<title>Nuevo Control de Inventario</title>
					 <style type="text/css">
					body
					{
						font-family: Verdana, Helvetica, sans-serif;
						font-size: 10px;
						font-style: normal;
						color: #2D4B71;
					}
					</style>
					</head>
					<body><center>
					 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
					  <tr >
						<td width="100%" align="right" >Fecha : '.date('d-m-Y').'</td>
					 </tr>
					 <tr >
						<td width="100%" align="left" >Se�ores: </td>
					 </tr>
					  <tr >
						<td width="100%" align="left" >'.$resultsX['proveedor_nombre'].' </td>
					 </tr>
					  <tr >
						<td width="100%" align="left" >'.$resultsX['proveedor_contacto'].' </td>
					 </tr>
					  <tr >
						<td width="100%" align="left" >Estimados: </td>
					 </tr>
					 </table><br><br>
					  <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
					 <tr >
						<td width="100%" align="left" >Como es de su conocimiento el grupo perseverancia realiza evaluaciones semestrales a sus proveedores, con el fin de analizar aspectos relacionados con los productos y servicios prestados durante el periodo.</td>
					 </tr>
					 <tr >
						<td width="100%" align="left" >El mes de '.$mes.' se efectu� la evaluaci�n del '.$semestre.' semestre del a�o '.$anoEvaluacion.' a nuestros proveedores,  el motivo de esta es informar a usted los resultados de dicha evaluaci�n.</td>
					 </tr>
					 <tr >
						<td width="100%" align="left" >Para nuestra empresa es de gran importancia que se analicen los aspectos evaluados especialmente aquellos en los que se obtuvieron calificaciones menores a 4(si los hubiera); para que as� en conjunto generemos acciones de mejora.</td>
					 </tr>
					 <tr >
						<td width="100%" align="left" >Agradecemos su colaboraci�n durante este semestre y esperamos seguir contando con ustedes.</td>
					 </tr>
					  </table><br><br><br>
					  <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
					 <tr >
						<td width="100%" align="left" >Atentamente.</td>
					 </tr>
					 <tr >
						<td width="100%" align="center" >Grupo perseverancia.</td>
					 </tr>
					 <tr >
						<td width="100%" align="left" >Nota Final de Evaluacion: '.number_format($notaFinal ,2, "," ,".").'</td>
					 </tr>
					 </table><br><br>';
		 
		
	
	
	  ////////////////////////////////////////////////////////////////////////////////////////////////////
	  
	  $cuerpo.='</body>
			 </html>';
			 
			  $correoListado = $resultsX['proveedor_email'].',wbustos@perseverancia.cl';
			 
			  $asunto= 'Carta Evaluacion Proveedor';
			 
			 //para el envío en formato HTML 
			  $headers= "MIME-Version: 1.0\r\n"; 
			  $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
		 
			  //dirección del remitente 
			  $headers.= "From: Sistema de logistica  <robot@perseverancia.cl>\r\n"; 
		   
			 //---------------------------- mail($correoListado,$asunto,$cuerpo,$headers) ;
			 // mail('cvalenzuela@perseverancia.cl',$asunto,$cuerpo,$headers);
			  //mail('wbustos@perseverancia.cl',$asunto,$cuerpo,$headers);

	$respuesta=array($idProveedor);
    echo $json->encode($respuesta);
}

if ($id_funcion=="envioCartaProveedor"){
   	envioCartaProveedor($json,$base12,$idProveedor);
}

//funcion que contiene la query para actualizar fecha
//funcion que contiene la query para actualizar fecha
function editarFechaArriendoControl($json,$base8,$arriendo,$valor,$nuevaFecha,$fechaHasta,$idPartida){

	$base8->SetFetchMode(ADODB_FETCH_NUM);
   
   $sql="
   UPDATE `".PREFIJO."LOGPRE`.`presupuestopartida`
   INNER JOIN `".PREFIJO."LOGOBR`.`arriendocontrol` ON (`".PREFIJO."LOGOBR`.arriendocontrol.presupuestopartida_id  = `".PREFIJO."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
   SET `".PREFIJO."LOGOBR`.arriendocontrol.presupuestopartida_id = $idPartida
   WHERE `".PREFIJO."LOGOBR`.`arriendocontrol`.`arriendocontrol_id` = $valor
   ";
   $base8->Execute($sql);
   //print $sql;
	$sql = "UPDATE arriendocontrol 
	SET arriendocontrol_fdesde ='$nuevaFecha', 
	arriendocontrol_fhasta ='$fechaHasta'
	WHERE arriendocontrol_id = $valor";
	$base8->Execute($sql);
	//print $sql;
	$respuesta=$arriendo;
    echo $json->encode($respuesta);
}


if($id_funcion=="editarFechaArriendoControl")
{
	editarFechaArriendoControl($json,$base8,$arriendo,$valor,$nuevaFecha,$fechaHasta,$idPartida);
}

function agregarManoObraCosto($json,$base8,$obra,$start_date,$idDocumento,$valor,$idPartida){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "INSERT INTO manoobracosto(proyecto_codigo,manoobracosto_fecha,presupuestopartida_id,manoobracosto_monto) VALUES ('$obra', '$start_date', '$idPartida', '$valor')";
	$base8->Execute($sql);

	$respuesta=array($obra);
    echo $json->encode($respuesta);
}

if ($id_funcion=="agregarManoObraCosto"){
   	agregarManoObraCosto($json,$base8,$obra,$start_date,$idDocumento,$valor,$idPartida);
}


function eliminarManoObraCosto($json,$base8,$valor,$pagina){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "DELETE FROM manoobracosto WHERE manoobracosto_id = $valor";
	$base8->Execute($sql);

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarManoObraCosto"){
   	eliminarManoObraCosto($json,$base8,$valor,$pagina);
}



function actualizarFacturaEstadoPago($json,$base8,$idOperacion,$nombreUsuario,$numero){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    
	$sql = "UPDATE estadopagoF SET estadopago_factura = '$numero' WHERE estadopago_transaccion = $idOperacion";
	$base8->Execute($sql);

	$respuesta=array($pagina);
    echo $json->encode($respuesta);
}

if ($id_funcion=="actualizarFacturaEstadoPago"){
   	actualizarFacturaEstadoPago($json,$base8,$idOperacion,$nombreUsuario,$numero);
}

function visarAnexoSubcontrato($json,$base8,$idSubcontrato,$estadoSiguiente,$usuario)
{
	$base8->SetFetchMode(ADODB_FETCH_NUM);
	
	$fecha = date('Y-m-d H:i:s');

	$sql="SELECT subcontratodetalle_version FROM subcontratodetalleversion WHERE subcontratodetalleversion.subcontrato_id =$idSubcontrato";
	$version = $base8->GetOne($sql);


	$sql="SELECT tipovisacionsubcontrato_nombre FROM tipovisacionsubcontrato WHERE tipovisacionsubcontrato_id = $estadoSiguiente";	
	$comentario = $base8->GetOne($sql);

	$sql="INSERT INTO anexosubcontratovisacion(
			subcontrato_codigo,
			subcontrato_version,
			tipovisacionsubcontrato_comentario,
			tipovisacionsubcontrato_fecha,
			tipovisacionsubcontrato_id,
			usuario_codigo
			) 
			values(
			$idSubcontrato,
			$version,
			'$comentario',
			'$fecha',
			$estadoSiguiente,
			'$usuario'
			);";
	$base8->Execute($sql);		
	
	$sql="UPDATE subcontratodetalleversion SET subcontratodetalleversion_estado = $estadoSiguiente WHERE  subcontratodetalleversion.subcontrato_id = $idSubcontrato";	
	$base8->Execute($sql);				
	
		////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	$sql="SELECT subcontratodetalleversion_estado FROM subcontratodetalleversion WHERE subcontratodetalleversion.subcontrato_id =$idSubcontrato";
	$estado = $base8->GetOne($sql);
	
/*
  if($estado == 3){
	  
	      $sql="SELECT 
				  ".PREFIJO."remuneracion.personal.personal_nombre,
				  ".PREFIJO."remuneracion.personal.personal_apaterno,
				  ".PREFIJO."remuneracion.personal.personal_amaterno,
				  ".PREFIJO."remuneracion.personal.personal_email
				FROM
				  `anexosubcontratovisacion`
				  INNER JOIN ".PREFIJO."remuneracion.personal ON (`anexosubcontratovisacion`.usuario_codigo = ".PREFIJO."remuneracion.personal.personal_usuariosistema)
				WHERE
				  `anexosubcontratovisacion`.subcontrato_codigo = $idSubcontrato";
	     $datos=$base8->GetArray($sql);
  }
  */
  if($estado == 2){
	  
	      $sql="SELECT 
				  ".PREFIJO."GESPRO.proyecto.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email
				FROM
				  ".PREFIJO."GESPRO.proyecto
				  INNER JOIN subcontratoF ON (".PREFIJO."GESPRO.proyecto.proyecto_codigo = subcontratoF.proyecto_id)
				  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (".PREFIJO."GESPRO.proyecto.proyecto_profesional = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				WHERE
				  subcontratoF.subcontrato_id = $idSubcontrato";
	     $datos=$base8->GetArray($sql);
  }

	  if($estado == 3){
	  
	      $sql="SELECT 
				  ".PREFIJO."GESPRO.proyecto.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email
				FROM
				  ".PREFIJO."GESPRO.proyecto
				  INNER JOIN subcontratoF ON (".PREFIJO."GESPRO.proyecto.proyecto_codigo = subcontratoF.proyecto_id)
				  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (".PREFIJO."GESPRO.proyecto.proyecto_supervisor = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				WHERE
				  subcontratoF.subcontrato_id = $idSubcontrato";
	  
	  }	  	  
	  if($estado == 5){
	  
	      $sql="SELECT 
				  ".PREFIJO."GESPRO.proyecto.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email
				FROM
				  ".PREFIJO."GESPRO.proyecto
				  INNER JOIN subcontratoF ON (".PREFIJO."GESPRO.proyecto.proyecto_codigo = subcontratoF.proyecto_id)
				  INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (".PREFIJO."GESPRO.proyecto.proyecto_administrativo =                       	 	 	 	 	 	 	 	          `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				WHERE
				  subcontratoF.subcontrato_id = $idSubcontrato";
	  
	  }
	  if($estado ==  7){
	
		  $sql="SELECT 
				  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_nombre,
				  `".PREFIJO."remuneracion`.`personal`.personal_apaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_amaterno,
				  `".PREFIJO."remuneracion`.`personal`.personal_email

				   FROM
				  `".PREFIJO."GESPRO`.`proyecto`
				   INNER JOIN `subcontratoF` ON (`".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo = `subcontratoF`.proyecto_id)
				   INNER JOIN `".PREFIJO."remuneracion`.`empresa` ON (`".PREFIJO."GESPRO`.`proyecto`.empresa_codigo = `".PREFIJO."remuneracion`.`empresa`.empresa_codigo)
				   INNER JOIN `".PREFIJO."remuneracion`.`personal` ON (`".PREFIJO."remuneracion`.`empresa`.empresa_gerente = `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema)
				   WHERE
				  `subcontratoF`.subcontrato_id = $idSubcontrato";
	  
	  }
	//*/
	  
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Visacion Anexo SubContrato';
	  
	  
	  
	 // $sql="SELECT MAX(subcontratodetalle_version) FROM subcontratodetalleversion where subcontrato_id = $idSubcontrato";
	 // $version = $base8->GetOne($sql);
	  
	//  foreach($datos as $dato){
	  
      $cuerpo="Estimado(a), ".$dato[1]." ".$dato[2]." ud. tiene un nuevo Anexo SubContrato por Visar;
	   Version N� : $version  del Subcontrato N� : $idSubcontrato, perteneciente a : ".$dato[0];
	  
   	  $email='cortiz@perseverancia.cl,cvalenzuela@perseverancia.cl';
	 // $email=$datos[4];
	 
	// if($estadoSiguiente ==  3||$estadoSiguiente ==  4||$estadoSiguiente ==  5||$estadoSiguiente ==  6){
   	  
	 //------------------------ 	mail($dato[4],$asunto,$cuerpo,$headers);
		//mail('cvalenzuela@perseverancia.cl',$asunto,$cuerpo,$headers);
	// }
	 
	  $respuesta=1;
      echo $json->encode($respuesta);
}
if ($id_funcion=="visarAnexoSubcontrato"){
    visarAnexoSubcontrato($json,$base8,$idSubcontrato,$estadoSiguiente,$usuario);
}

//RECHAZAR
function rechazarVisarAnexoSubContrato($json,$base8,$idSubcontrato,$usuario,$comentario)
{
	
	$base8->SetFetchMode(ADODB_FETCH_NUM);
	
	$fecha = date('Y-m-d H:i:s');

	$sql="SELECT subcontratodetalle_version FROM subcontratodetalleversion 	WHERE subcontratodetalleversion.subcontrato_id =$idSubcontrato";
	$version = $base8->GetOne($sql);

		$sql="INSERT INTO anexosubcontratovisacion(
			subcontrato_codigo,
			subcontrato_version,
			tipovisacionsubcontrato_comentario,
			tipovisacionsubcontrato_fecha,
			tipovisacionsubcontrato_id,
			usuario_codigo
			) 
			values(
			$idSubcontrato,
			$version,
			'$comentario',
			'$fecha',
			1,
			'$usuario'
			);";
		    $base8->Execute($sql);	
			
			$sql="UPDATE subcontratodetalleversion SET subcontratodetalleversion_estado = 1
			WHERE  subcontratodetalleversion.subcontrato_id = $idSubcontrato";	
			$base8->Execute($sql);	
			
			////////////////////////////////////////////////CORREO ///////////////////////////////////////////////
	
	  $sql="SELECT 
			  ".PREFIJO."remuneracion.personal.personal_nombre,
			  ".PREFIJO."remuneracion.personal.personal_apaterno,
			  ".PREFIJO."remuneracion.personal.personal_amaterno,
			  ".PREFIJO."remuneracion.personal.personal_email,
			  `".PREFIJO."GESPRO`.`proyecto`.proyecto_nombre
			FROM
			  anexosubcontratovisacion
			  INNER JOIN ".PREFIJO."remuneracion.personal ON (anexosubcontratovisacion.usuario_codigo = ".PREFIJO."remuneracion.personal.personal_usuariosistema)
			  INNER JOIN `subcontratoF` ON (anexosubcontratovisacion.subcontrato_codigo = `subcontratoF`.subcontrato_id)
			  INNER JOIN `".PREFIJO."GESPRO`.`proyecto` ON (`subcontratoF`.proyecto_id = `".PREFIJO."GESPRO`.`proyecto`.proyecto_codigo)
			WHERE
			  `anexosubcontratovisacion`.subcontrato_codigo =  $idSubcontrato";
	   $datos=$base8->GetArray($sql);
	  
	  
	//	$sql="SELECT MAX(subcontratodetalle_version) FROM subcontratodetalleversion where subcontrato_id = $idSubcontrato";
	 // 	$version = $base8->GetOne($sql);

	//	$sql="SELECT usuario_codigo FROM anexosubcontratovisacion WHERE subcontrato_codigo=$idSubcontrato
	//	 GROUP BY usuario_codigo";
	//	$resul = $base8->GetArray($sql);
		
		foreach($datos as $dato)
		{
			
						   $headers= "MIME-Version: 1.0\r\n"; 
						   $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
					 
						   //direcci�n del remitente 
						   $headers.= "From: robot@perseverancia.cl";
						  
						   $asunto='Visacion Anexo SubContrato';
						  
						   $cuerpo="Estimado(a), ".$dato[0]." ".$dato[1]." el Anexo SubContrato Version N� : $version  del Subcontrato N� : $idSubcontrato, perteneciente a : ".$dato[4].", ha sido Rechazado";
						   
						   // $email=$dato[3];
						   
						   //$email ='cortiz@perseverancia.cl,cvalenzuela@perseverancia.cl';
						  // mail($fila[0],$asunto,$cuerpo,$headers);
						 //-------------------------  mail($dato[3],$asunto,$cuerpo,$headers);
						   //mail('cvalenzuela@perseverancia.cl',$asunto,$cuerpo,$headers); 
						  //para el env�o en formato HTML 
		
		
		
		}		  
			  $respuesta=1;
	
    		  echo $json->encode($respuesta);
}

if ($id_funcion=="rechazarVisarAnexoSubContrato"){
    rechazarVisarAnexoSubContrato($json,$base8,$idSubcontrato,$usuario,$comentario);
}


function eliminarAnexoSubContrato($json,$base8,$idSubContratoAnexo,$usuario_codigo)
{
	 	
	 $base8->SetFetchMode(ADODB_FETCH_ASSOC); 
	 //traigo el valor de  la mayor version
	 $sql="SELECT MAX(subcontratodetalle_version) FROM subcontratodetalleversion WHERE 
	 subcontratodetalleversion.subcontrato_id = $idSubContratoAnexo ";
	 $mayor_version = $base8->GetOne($sql);
	 
	 //si tiene estados de pago asociados
	 $sql="SELECT 
	 COUNT(`estadopagoF`.`subcontratodetalle_id`)
	 FROM
	 subcontratodetalleversion
	 INNER JOIN  `subcontratoF` ON (`subcontratoF`.`subcontrato_id`=`subcontratodetalleversion`.subcontrato_id)
	 INNER JOIN `estadopagoF` ON (`estadopagoF`.`subcontratodetalle_id`=`subcontratodetalleversion`.subcontratodetalle_id)
	 WHERE 
	 `subcontratodetalleversion`.subcontrato_id = $idSubContratoAnexo AND 
	 `subcontratodetalleversion`.`subcontratodetalle_version` = $mayor_version";
	 
	 $CantidadEstadosPago = $base8->GetOne($sql);
	 
	 if($CantidadEstadosPago>0)
	 {  
		  $respuesta=2;
	 }
	 else{
				     $sql="SELECT * FROM  `subcontratodetalle` where `subcontratodetalle`.`subcontrato_id` = $idSubContratoAnexo";
					 $results=$base8->GetArray($sql);		
					 $fecha = date('Y-m-d H:i:s');
					 foreach($results as $result)
					 {
						 //inserto lo seleccionado en la tabla ANULADOS
						 $sql="INSERT INTO subcontratodetalle_anulados(
						 subcontratodetalle_id,
						 subcontratodetalle_descripcion,
						 presupuestopartida_id,
						 umedida_id,
						 subcontratodetalle_cantidad,
						 subcontratodetalle_punitario,
						 subcontratodetalle_total,
						 subcontrato_id,
						 usuario_codigo,
						 subcontratodetalle_fechamod
						 )values
						 (
						 	'".$result['subcontratodetalle_id']."',
							'".$result['subcontratodetalle_descripcion']."',
						    '".$result['presupuestopartida_id']."',
							'".$result['umedida_id']."',
							'".$result['subcontratodetalle_cantidad']."',
							'".$result['subcontratodetalle_punitario']."',
							'".$result['subcontratodetalle_total']."',
							'".$result['subcontrato_id']."',
							'".$usuario_codigo."',
							'".$fecha."'
						 )";
						 $base8->Execute($sql);
				   //     print $sql;
					 }
						 
						 //Elimino los datos del primer select
						 $sql ="DELETE FROM subcontratodetalle WHERE `subcontratodetalle`.`subcontrato_id` = $idSubContratoAnexo";
					     $base8->Execute($sql);
						 
						 
						
						 //select de los datos de la mayor version
						 $sql ="SELECT * FROM subcontratodetalleversion WHERE 
								 `subcontratodetalleversion`.`subcontrato_id` =$idSubContratoAnexo 
								  AND subcontratodetalle_version =$mayor_version";
						  $results = $base8->GetArray($sql);
						  
						  foreach($results as $result)
						   {
							   
							   //inserto lo seleccionado de la tabla version a subcontratodetalle
							  $sql="INSERT INTO subcontratodetalle(
									 subcontratodetalle_id,
									 subcontratodetalle_descripcion,
									 presupuestopartida_id,
									 umedida_id,
									 subcontratodetalle_cantidad,
									 subcontratodetalle_punitario,
									 subcontratodetalle_total,
									 subcontrato_id
									 )values
									 (
										'".$result['subcontratodetalle_id']."',
										'".$result['subcontratodetalle_descripcion']."',
										'".$result['presupuestopartida_id']."',
										'".$result['umedida_id']."',
										'".$result['subcontratodetalle_cantidad']."',
										'".$result['subcontratodetalle_punitario']."',
										'".$result['subcontratodetalle_total']."',
										'".$result['subcontrato_id']."'
									 )";
									  $base8->Execute($sql);
							
						  } 
						 //por ultimo elimino el subcontrato detalle con la mayor o ultima version
						  $sql ="DELETE FROM subcontratodetalleversion WHERE 
						  subcontratodetalleversion.subcontrato_id = $idSubContratoAnexo 
						  and subcontratodetalleversion.subcontratodetalle_version = $mayor_version 
						  ";
						   $base8->Execute($sql);
						   $respuesta=1;
	}
	echo $json->encode($respuesta);
}

if ($id_funcion=="eliminarAnexoSubContrato"){
   	eliminarAnexoSubContrato($json,$base8,$idSubContratoAnexo,$usuario_codigo);
}


function validarDetalleIngresoBodega2($json,$base8,$base2,$idUsuario,$valor,$cantidad){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $base2->SetFetchMode(ADODB_FETCH_NUM);
    $fila = $valor;
    
    $sql = "SELECT cantidad_base FROM movimientobodegadetalletemp WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	$cantInicial = $base8->GetOne($sql);
	
	
	$sql = "SELECT recurso_id, cantidad_base, precio_unitariobase, umedida_id  	
			FROM movimientobodegadetalletemp 
			WHERE fila_numero = '$fila' AND usuario_id = '$idUsuario'";
	$recursoId=$base8->GetRow($sql);
	
	$sql="SELECT recursoumedida_factor, umedida_id
     	   FROM recursoumedida WHERE recurso_id = '".$recursoId[0]."' 
     	   AND recursoumedida_tipo = 'P'";
	 $umedidaP= $base2->GetRow($sql);
	
	 $sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '".$recursoId[0]."' 
     	   AND recursoumedida_tipo = 'P'";
	 $factor= $base2->GetOne($sql);
	 
	 $sql="SELECT recursoumedida_factor 
     	   FROM recursoumedida WHERE recurso_id = '".$recursoId[0]."' 
     	   AND umedida_id = '".$recursoId[3]."'";
	 $factorSec= $base2->GetOne($sql);
	 /*
	 if($umedidaP[1] == $recursoId[3]){
	 	  $cantPrinc= $cantidad;
	 	  $cantBas= $recursoId[1];
	 }
	 else{
	 	  $cantPrinc= $cantidad *  $factorSec;	
	 	  $cantBas = $recursoId[1] / $factorSec;
	 }
	 //print
	 */
	  
    $cantPrinc =  $cantidad / $factorSec;
	
	if($cantInicial >= $cantidad){
	
	
    $sql="UPDATE movimientobodegadetalletemp SET   
	  	   cantidad_digitada = '$cantidad',
	  	   cantidad_base = '$cantPrinc'
	  	   WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	$base8->Execute($sql);
    }
	 
	$sql = "SELECT precio_unitario FROM movimientobodegadetalletemp WHERE usuario_id = '$idUsuario' AND fila_numero = '$fila'";
	$valorPrecio = $base8->GetOne($sql);
	
	$respuesta=array(0,$cantidad,$fila,$valorPrecio,$cantInicial,$cantPrinc,$cantInicial);
    echo $json->encode($respuesta);
    
}

if ($id_funcion=="validarDetalleIngresoBodega2"){
   	validarDetalleIngresoBodega2($json,$base8,$base2,$idUsuario,$valor,$cantidad,$idUMedida,$valorPrecio);
}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////

function asignarObraUsuario($json,$base2,$idProceso,$usuarioAsignar,$idProyecto)
{
	 $base2->SetFetchMode(ADODB_FETCH_ASSOC);
	 
	 if($idProceso==0)
	 {
	 	$sql="INSERT INTO accesobras (usuario_id,proyecto_codigo) value ('$usuarioAsignar',$idProyecto)";
		$base2->Execute($sql);
		$respuesta=1;
	 }
	 
	 if($idProceso==1)
	 {
		$sql="DELETE FROM accesobras where usuario_id = '$usuarioAsignar' and proyecto_codigo='$idProyecto'"; 
		$base2->Execute($sql);
		$respuesta=1;
	 }
	 
	 
	 $respuesta=$sql;
	 
	 
	 echo $json->encode($respuesta);
}

if($id_funcion=="asignarObraUsuario"){
	
   	asignarObraUsuario($json,$base2,$idProceso,$usuarioAsignar,$idProyecto);

}



function aprobarMovientoBodega($json,$base8,$base6,$idMovimientoBodega,$tipoVisacion,$idUsuario,$idObra)
{
	session_start();
	$base8->SetFetchMode(ADODB_FETCH_ASSOC);
	$base6->SetFetchMode(ADODB_FETCH_ASSOC);
	$fechaActual=date('Y-m-d h:m:i');
	

	if ($_SESSION["datos_user"]["autentificado"] != "SI") {
	 	/*//si no existe, envio a la página de autentificacion
	 	header("Location: salir.php");
		print 'alert("Para realizar la visación se requiere iniciar sesión nuevamente.");';
        print 'window.location="?go=home";';	
		//ademas salgo de este script
		exit();*/
		print 'alert("Para realizar la visación se requiere iniciar sesión nuevamente.");';
		print 'window.location="?go=home";';
		$respuesta = 1;
	}else{	
	
		//aprueba jefe de bodega
		if($tipoVisacion==1)
		{
			$sql="SELECT tipovisacionmovimientobodega_nombre FROM tipovisacionmovimientobodega 
				  WHERE tipovisacionmovimientobodega_id = $tipoVisacion";
		    $comentario = $base8->GetOne($sql);
			
			$sql=" INSERT INTO movimientobodegabitacora 
				   (movimientobodega_id,
				   tipovisacionmovimientobodega_id,
				   usuario_codigo,
				   movimientobodegabitacora_comentario,
				   movimientobodegabitacora_fecha)
				   VALUES
				   (
				   		'$idMovimientoBodega','$tipoVisacion','$idUsuario','$comentario','$fechaActual'
				   )";
			$base8->Execute($sql);
			$sql="UPDATE movimientobodega SET movimientobodega_estado= 1 where movimientobodega_id = $idMovimientoBodega";
			$base8->Execute($sql);	
			
			// se guarda el cambio de estado como historial
			$sql="INSERT INTO movimientobodegavisacion 
		  (movimientobodega_id,movimientobodegavisacion_fecha, movimientobodegavisacion_usuario, movimientobodegavisacion_estado) 
		    VALUES 
		  ('$idMovimientoBodega',NOW(), '$idUsuario', '1')";	
		    $resultadoEstado1Visacion = $base8->Execute($sql);
		    
		      
			$resultado = $base8->Affected_Rows();
			
			
			if($resultado>0)
			{
				
						 
				 $sql="SELECT proyecto.`proyecto_profesional` from proyecto where proyecto.`proyecto_codigo` = $idObra";
				 $usuario_profesional = $base6->GetOne($sql);
				 
				 $profesional = explode(';',$usuario_profesional);
				 		 
	
				    $sql="	SELECT
							".PREFIJO."innet.usuario.usuario_correo,
							".PREFIJO."innet.usuario.usuario_nombreapellido
							FROM
							".PREFIJO."innet.usuario
							WHERE
							".PREFIJO."innet.usuario.usuario_nombre = '".$profesional[0]."'";
				    $data = $base8->GetRow($sql);
				    //para el env�o en formato HTML 
	      			$headers= "MIME-Version: 1.0\r\n"; 
	      			$headers.= "Content-type: text/html; charset=iso-8859-1\r\n";
	      			$headers.= "From: robot@perseverancia.cl";
	      			$asunto='Visacion Movimiento de Bodega';
					
					
					$cuerpo.="<b><u>Visacion Comprobante Bodega</u></b><br><br>";
	      			$cuerpo.="Estimado(a), ".$data['usuario_nombreapellido']." Usted tiene Pendiente Por Visar el Comprobante de Bodega N $idMovimientoBodega, 
					Favor Visar a la Brevedad.<br><br>";	
					//$cuerpo.="<a href=''>AQU� VISAR COMPROBANTE DE PAGO</a>";
			
			
	   	 			$email=$data['usuario_correo'];
		  		    mail($email,$asunto,$cuerpo,$headers);
					$respuesta=1;
			}	   
		}
		if($tipoVisacion==3)
		{
			
			$sql="SELECT tipovisacionmovimientobodega_nombre FROM tipovisacionmovimientobodega 
				  WHERE tipovisacionmovimientobodega_id = $tipoVisacion";
		    $comentario = $base8->GetOne($sql);
			
			$sql="SELECT tipovisacionmovimientobodega_nombre FROM tipovisacionmovimientobodega 
				  WHERE tipovisacionmovimientobodega_id = 5";
		    $comentarioFinal = $base8->GetOne($sql);
			
			
			$sql=" INSERT INTO movimientobodegabitacora 
				   (movimientobodega_id,
				   tipovisacionmovimientobodega_id,
				   usuario_codigo,
				   movimientobodegabitacora_comentario,
				   movimientobodegabitacora_fecha)
				   VALUES
				   (
				   		'$idMovimientoBodega','$tipoVisacion','$idUsuario','$comentario','$fechaActual'
				   )";	   
			$base8->Execute($sql);
			
			
			$sql=" INSERT INTO movimientobodegabitacora 
				   (movimientobodega_id,
				   tipovisacionmovimientobodega_id,
				   usuario_codigo,
				   movimientobodegabitacora_comentario,
				   movimientobodegabitacora_fecha)
				   VALUES
				   (
				   		'$idMovimientoBodega','$tipoVisacion','$idUsuario','$comentarioFinal','$fechaActual'
				   )";	   
			$base8->Execute($sql);
			
			$sql="UPDATE movimientobodega SET movimientobodega_estado= 3 where movimientobodega_id = $idMovimientoBodega";
			$base8->Execute($sql);
			
			// se guarda el cambio de estado como historial
			$sql="INSERT INTO movimientobodegavisacion 
		  (movimientobodega_id,movimientobodegavisacion_fecha, movimientobodegavisacion_usuario, movimientobodegavisacion_estado) 
		    VALUES 
		  ('$idMovimientoBodega',NOW(), '$idUsuario', '2')";	
		    $resultadoEstado2Visacion = $base8->Execute($sql);
			
		    $sql="UPDATE movimientobodega SET movimientobodega_estado= 5 where movimientobodega_id = $idMovimientoBodega";
			$base8->Execute($sql);
			$resultado = $base8->Affected_Rows();
			if($resultado>0)
			{
					
				 	$sql="SELECT proyecto.`proyecto_bodeguero` from proyecto where proyecto.`proyecto_codigo` = $idObra";
				    $usuario_bodeguero = $base6->GetOne($sql);
				 
				    $bodeguero = explode(';',$usuario_bodeguero);
				 		 
				 
				  $sql="	SELECT
							".PREFIJO."innet.usuario.usuario_correo,
							".PREFIJO."innet.usuario.usuario_nombreapellido
							FROM
							".PREFIJO."innet.usuario
							WHERE
							".PREFIJO."innet.usuario.usuario_nombre = '".$bodeguero[0]."'";
				    $data = $base8->GetRow($sql);
				    //para el env�o en formato HTML 
	      			$headers= "MIME-Version: 1.0\r\n"; 
	      			$headers.= "Content-type: text/html; charset=iso-8859-1\r\n";
	      			$headers.= "From: robot@perseverancia.cl";
	      			$asunto='Visacion Movimiento de Bodega';
					
					
					$cuerpo.="<b><u>Visacion Comprobante Bodega</u></b><br><br>";
	      			$cuerpo.="Estimado(a), El Comprobante de Bodega N $idMovimientoBodega, ha sido visado, favor revisar y cursar pago según corresponda.<br><br>";	
					//$cuerpo.="<a href=''>AQU� VISAR COMPROBANTE DE PAGO</a>";
			
			
	   	 			$email='mluque@perseverancia.cl';
		  		    mail($email,$asunto,$cuerpo,$headers);
					$respuesta=1;
			
			}	   
		}
	}
		 echo $json->encode($respuesta);

	
}
if($id_funcion=="aprobarMovientoBodega"){
	
 	aprobarMovientoBodega($json,$base8,$base6,$idMovimientoBodega,$tipoVisacion,$idUsuario,$idObra);
}

function cancelarMovimientoBodega($json,$base8,$base6,$idMovimientoBodega,$tipoVisacion,$idUsuario,$idObra,$texto)
{
	$base8->SetFetchMode(ADODB_FETCH_ASSOC);
	$fechaActual=date('Y-m-d h:m:i');
		$sql="SELECT tipomovimiento_id, movimientobodega_digitacion, movimientobodega_fecha, 
			  documento_id, movimientobodega_foliodoc, usuario_id, ordencompra_id, 
			  proyecto_id, proyecto_obraid, proveedor_id, proyecto_destinoid 
		      FROM movimientobodega WHERE movimientobodega_id = $idMovimientoBodega";	
	          $result=$base8->GetRow($sql);
	
			  ///////datos detalle movimiento bodega/////
	    $sql="SELECT movimientobodegadetalle_id, movimientobodega_id, recurso_id, 
		        umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, 
		        movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, 
		        moneda_id, movimientobodegadetalle_estado, partida_id 
		        FROM movimientobodegadetalle WHERE movimientobodega_id = $idMovimientoBodega";
	            $results= $base8->Execute($sql);	
	            $cuenta_registros=$results->RecordCount();
	            $resultados=$base8->GetArray($sql);
				
		if($cuenta_registros > 0)
		{
				  for($x=0;$x<$cuenta_registros;$x++)
				  {					 	
    				$sql="INSERT INTO movimientobodegadetalleelim 
    					  (movimientobodegadetalle_id, movimientobodega_id, recurso_id, 
    					  umedida_idbase, movimientobodegadetalle_cantidadbase, umedida_id, 
    					  movimientobodegadetalle_cantidad, movimientobodegadetalle_punitario, 
    					  moneda_id, movimientobodegadetalle_estado, partida_id) 
    					  VALUES 
						  ('".$resultados[$x][0]."', '".$resultados[$x][1]."', '".$resultados[$x][2]."',
    					   '".$resultados[$x][3]."', '".$resultados[$x][4]."', '".$resultados[$x][5]."' 
    					   ,'".$resultados[$x][6]."', '".$resultados[$x][7]."' 
    					   ,'".$resultados[$x][8]."', '".$resultados[$x][9]."', '".$resultados[$x][10]."')";
    					  $base8->Execute($sql); 
    				
    				      $sql="DELETE FROM movimientobodegadetalle WHERE movimientobodegadetalle_id = '".$resultados[$x][0]."'";	
				 	      $base8->Execute($sql);	 
				   }
				   $sql="INSERT INTO movimientobodegaelim (movimientobodega_id, tipomovimiento_id, movimientobodega_digitacion, movimientobodega_fecha, 
				 		  documento_id, movimientobodega_foliodoc, usuario_id, ordencompra_id, 
				 		  proyecto_id, proyecto_obraid, proveedor_id, proyecto_destinoid, 
				 		  usuario_idelim, movimientobodegaelim_fecha)
		  		          VALUES 
						  ('$valor', '".$result[0]."', '".$result[1]."', '".$result[2]."', 
		  		  		  '".$result[3]."', '".$result[4]."', '".$result[5]."', '".$result[6]."', 
		  		  		  '".$result[7]."', '".$result[8]."', '".$result[9]."', '".$result[10]."', 
		  		  		  '$idUsuario', '$fechaActual')";
			               $result=$base8->GetRow($sql);
						   	
			              $sql="DELETE FROM movimientobodega WHERE movimientobodega_id = $idMovimientoBodega";	
			              $base8->Execute($sql);
						  
						  
					$sql="SELECT tipovisacionmovimientobodega_nombre FROM tipovisacionmovimientobodega 
			  				WHERE tipovisacionmovimientobodega_id = $tipoVisacion";
	    			$comentario = $base8->GetOne($sql);  
					
					//------------------------------------------//	
					$sql=" INSERT INTO movimientobodegabitacora 
			   				(movimientobodega_id,
			  				tipovisacionmovimientobodega_id,
			   				usuario_codigo,
			  				movimientobodegabitacora_comentario,
							movimientobodegabitacora_fecha)
			   				VALUES
			   				(
			   						'$idMovimientoBodega','$tipoVisacion','$idUsuario','$texto','$fechaActual'
			  				)";
					$base8->Execute($sql);	  
					
					$sql=" INSERT INTO movimientobodegabitacora 
			   				(movimientobodega_id,
			  				tipovisacionmovimientobodega_id,
			   				usuario_codigo,
			  				movimientobodegabitacora_comentario,
							movimientobodegabitacora_fecha)
			   				VALUES
			   				(
			   						'$idMovimientoBodega','$tipoVisacion','$idUsuario','$comentario','$fechaActual'
			  				)";
					$base8->Execute($sql);
					$resultado = $base8->Affected_Rows();
					if($resultado>0)
					{
						if($tipoVisacion==4)
						{
							
							$sql="SELECT proyecto.`proyecto_bodeguero` from proyecto where proyecto.`proyecto_codigo` = $idObra";
							$usuario_bodeguero = $base6->GetOne($sql);
						 
							$bodeguero = explode(';',$usuario_bodeguero);
								 
						 
						 $sql="SELECT 
							    CONCAT(".PREFIJO."remuneracion.personal.personal_nombre, ' ',
								".PREFIJO."remuneracion.personal.personal_apaterno, ' ',
								".PREFIJO."remuneracion.personal.personal_amaterno) AS nombreProfesional,
								".PREFIJO."remuneracion.personal.personal_email AS correoProfesional,
								`".PREFIJO."remuneracion`.`personal`.personal_email
								FROM `".PREFIJO."remuneracion`.`personal` 
								WHERE `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema  = '".$bodeguero[0]."'";
							
							   
							   $data = $base6->GetRow($sql);
								    
									//para el env�o en formato HTML 
									$headers= "MIME-Version: 1.0\r\n"; 
									$headers.= "Content-type: text/html; charset=iso-8859-1\r\n";
									$headers.= "From: robot@perseverancia.cl";
									$asunto='Rechazo Visacion Anexo SubContrato';
									$cuerpo.="<b><u>Visaci�n Comprobante Bodega</u></b><br><br>";
									$cuerpo.="Estimado(a), ".$data['nombreProfesional']." El Profesional de Obra  Ha 		  	  													 									Rechazado el Comprobante de Bodega N� $idMovimientoBodega
									, Por lo Tanto, el Comprobante Fue Eliminado Y se debe Volver a Generar.<br><br>";	
									//$cuerpo.="<a href=''>AQUI VISAR COMPROBANTE DE PAGO</a>";
									
									//$email='cortiz@perseverancia.cl';
									//-------------------------------mail($data['correoProfesional'],$asunto,$cuerpo,$headers);
									$respuesta=1;
						}					
					}
	}
	// se guarda el cambio de estado como historial
		$sqlr="INSERT INTO movimientobodegavisacion 
	  (movimientobodega_id,movimientobodegavisacion_fecha, movimientobodegavisacion_usuario, movimientobodegavisacion_estado) 
	    VALUES 
	  ('$idMovimientoBodega',NOW(), '$idUsuario', '3')";	
    $resultadoEstadoVisacionRechazado = $base8->Execute($sqlr);

	echo $json->encode($respuesta);
}
if($id_funcion=="cancelarMovimientoBodega")
{
	cancelarMovimientoBodega($json,$base8,$base6,$idMovimientoBodega,$tipoVisacion,$idUsuario,$idObra,$texto);	
}


function modificarComentarioOrdenCompra($json,$base2,$comentario,$ocompra)
{
		$base2->SetFetchMode(ADODB_FETCH_ASSOC);
		
		$sql="UPDATE ordencompra SET ordencompra_comentario = '$comentario' WHERE ordencompra_id = $ocompra";
		$base2->Execute($sql);
		$respuesta=1;
		echo $json->encode($respuesta);
}

if($id_funcion=="modificarComentarioOrdenCompra")
{
	modificarComentarioOrdenCompra($json,$base2,$comentario,$ocompra);
}


function cambiarRecursoProcesoCompra($json,$base8,$detalleSolicitudId,$recursoId,$idProceso)
{
	$base8->SetFetchMode(ADODB_FETCH_ASSOC);
	
	$sql="UPDATE detallesolicitudmaterial SET recursoreferido_id = $recursoId WHERE detallesolicitudmaterial_id = $detalleSolicitudId";
	
	$base8->Execute($sql);
	
	$respuesta=$idProceso;
	
	echo $json->encode($respuesta);
}
if($id_funcion=="cambiarRecursoProcesoCompra")
{
	cambiarRecursoProcesoCompra($json,$base8,$detalleSolicitudId,$recursoId,$idProceso);
}





function eliminarRecursoSolicitudMaterial($json,$base8,$solicitudmaterial_id,$detallesolicitudmaterial_id,$recurso_nombre,$detallesolicitudmaterial_cantidad,$comentario,$usuario)
{
	
	$base8->SetFetchMode(ADODB_FETCH_ASSOC);
	
	   $sql="INSERT INTO detallesolicitudmaterial_anulado 
			(
				solicitudmaterial_id,
				detallesolicitudmaterial_id,
				recurso_nombre,
				cantidad_solicitada,
				fechahora,
				usuario_id,
				comentario
				) 
			VALUES 
			(
				$solicitudmaterial_id,
				$detallesolicitudmaterial_id,
				'$recurso_nombre',
				$detallesolicitudmaterial_cantidad,
				NOW(),
				'$usuario',
				'$comentario'
				
			)";
		    $base8->Execute($sql);
	
        $sql="DELETE FROM detallesolicitudmaterial WHERE solicitudmaterial_id = $solicitudmaterial_id 
		AND detallesolicitudmaterial_id = $detallesolicitudmaterial_id";
	   $base8->Execute($sql);
	   $respuesta=$solicitudmaterial_id;
	   echo $json->encode($respuesta);
	
	
}

if($id_funcion=="eliminarRecursoSolicitudMaterial")
{
	eliminarRecursoSolicitudMaterial($json,$base8,$solicitudmaterial_id,$detallesolicitudmaterial_id,$recurso_nombre,$detallesolicitudmaterial_cantidad,$comentario,$usuario);
}
function modificarDetalleCotizacion($json,$base2,$precioUnitario,$descuentoMonto,$total,$cotizados,$cantidad,$precioFlete,$idRecurso,$idProceso)
{
		$sql=
		"
			 UPDATE 
			 detallecotizacioningtemp SET 
			 detallecotizacioningtemp_cotizado = '$cotizados',  
			 detallecotizacioningtemp_valorunitario = '$precioUnitario',
			 detallecotizacioningtemp_descuento = '$descuentoMonto', 
			 detallecotizacioningtemp_total = '$total', 	 	 	 	  
			 detallecotizacioningtemp_cantidadarriendo = '$cantidad',
			 precio_flete = '$precioFlete' 
			 WHERE  procesocompra_id = '$idProceso' 
			 AND recurso_id = '$idRecurso'
	    ";
		$base2->Execute($sql);
		$respuesta=$idProceso; 
	    echo $json->encode($respuesta);
}

if($id_funcion=="modificarDetalleCotizacion")
{
	modificarDetalleCotizacion($json,$base2,$precioUnitario,$descuentoMonto,$total,$cotizados,$cantidad,$precioFlete,$idRecurso,$idProceso);
	
}


function modificarEstadoPagoRegularizacion($json,$base8,$subcontrato_id,$idPartida,$monto,$factura,$subcontrato_descripcion)
{
	
	$base8->SetFetchMode(ADODB_FETCH_ASSOC);
	
	
	$sql="	SELECT
  	`estadopago`.`estadopago_id`,
  	".PREFIJO."LOGPRE.presupuestopartida.presupuestopartida_id
	FROM
 	".PREFIJO."LOGPRE.presupuestopartida
  	INNER JOIN ".PREFIJO."LOGPRE.partida ON (".PREFIJO."LOGPRE.presupuestopartida.partida_id = ".PREFIJO."LOGPRE.partida.partida_codigo)
  	INNER JOIN estadopago ON (estadopago.subcontratopartida_id = ".PREFIJO."LOGPRE.presupuestopartida.presupuestopartida_id)
  	INNER JOIN `subcontratopartida` ON (`subcontratopartida`.presupuestopartida_id = estadopago.subcontratopartida_id)
	INNER JOIN `subcontrato` ON (`subcontrato`.`subcontrato_id`=`subcontratopartida`.`subcontrato_id`)
    WHERE
    subcontratopartida.subcontrato_id = $subcontrato_id
	GROUP BY
  	estadopago.estadopago_fecha";
	$data = $base8->GetRow($sql);
	
	
	$sql="UPDATE subcontratopartida SET `subcontratopartida`.presupuestopartida_id = $idPartida
	WHERE  `subcontratopartida`.`subcontrato_id` = $subcontrato_id
	";
	$base8->Execute($sql);
	
	
	$sql="UPDATE estadopago SET estadopago_valor = $monto 
	WHERE `estadopago`.`estadopago_id` = ".$data['estadopago_id']."";
	$base8->Execute($sql);
	
	$sql="UPDATE subcontrato SET subcontrato_facturacion = $factura, subcontrato_nombre = '$subcontrato_descripcion'    
	WHERE subcontrato_id = $subcontrato_id";
	$base8->Execute($sql);
	//print $sql;
	$respuesta=1;
    echo $json->encode($respuesta);
	
}
if($id_funcion=="modificarEstadoPagoRegularizacion")
{
	modificarEstadoPagoRegularizacion($json,$base8,$subcontrato_id,$idPartida,$monto,$factura,$subcontrato_descripcion);
	
}

function modificarDetalleArriendo($json,$base8,$base2,$idRecurso,$idArriendo,$gdespacho,$arriendo_nombre)
{
	$base8->SetFetchMode(ADODB_FETCH_ASSOC);
	$base2->SetFetchMode(ADODB_FETCH_ASSOC);
		
	$sql="
	SELECT 
	recurso_id,
	arriendo_id,
    ".PREFIJO."LOGABA.detallecotizacion.detallecotizacion_id	
	FROM
	".PREFIJO."GESPRO.proyecto
	INNER JOIN ".PREFIJO."remuneracion.empresa ON (".PREFIJO."GESPRO.proyecto.empresa_codigo = ".PREFIJO."remuneracion.empresa.empresa_codigo)
	INNER JOIN arriendo ON (".PREFIJO."GESPRO.proyecto.proyecto_codigo = arriendo.proyecto_id)
	INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
	INNER JOIN ".PREFIJO."LOGABA.detalleordencompra ON (arriendo.detalleordencompra_id = ".PREFIJO."LOGABA.detalleordencompra.detalleordencompra_id)
	INNER JOIN ".PREFIJO."LOGABA.detallecotizacion ON (".PREFIJO."LOGABA.detalleordencompra.detallecotizacion_id = ".PREFIJO."LOGABA.detallecotizacion.detallecotizacion_id)
	INNER JOIN ".PREFIJO."LOGABA.recurso ON (".PREFIJO."LOGABA.detallecotizacion.material_id = ".PREFIJO."LOGABA.recurso.recurso_id)
	INNER JOIN ".PREFIJO."LOGABA.umedida ON (".PREFIJO."LOGABA.detallecotizacion.umedida_id = ".PREFIJO."LOGABA.umedida.umedida_id)
	INNER JOIN `".PREFIJO."LOGABA`.`cotizacion` ON (".PREFIJO."LOGABA.detallecotizacion.cotizacion_id = `".PREFIJO."LOGABA`.`cotizacion`.cotizacion_id)
	WHERE
	`arriendo`.arriendo_id = $idArriendo
	";
	$data= $base8->GetRow($sql);
	
	$sql="UPDATE arriendo SET arriendo_gdespacho = $gdespacho ,arriendo_nombre = '$arriendo_nombre'
	WHERE arriendo_id = ".$data['arriendo_id']."";
	$base8->Execute($sql);
	
	$sql="UPDATE ".PREFIJO."LOGABA.detallecotizacion SET material_id = $idRecurso 
	WHERE  ".PREFIJO."LOGABA.detallecotizacion.detallecotizacion_id = ".$data['detallecotizacion_id']."";
	$base2->Execute($sql);
	
	
	$respuesta=1;
    echo $json->encode($respuesta);	
}

if($id_funcion=="modificarDetalleArriendo")
{
	modificarDetalleArriendo($json,$base8,$base2,$idRecurso,$idArriendo,$gdespacho,$arriendo_nombre);
	
}


function generarAvancePartida2($json,$base8,$idPartida,$obra,$fecha,$avance,$cantidad,$observacion,$pagina,$comentario){
	$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_ASSOC);
    $fechaActual=date('Y-m-d h:m:i'); 
    
    session_start();
    $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
      
	$sql = "INSERT INTO avance(proyecto_codigo, presupuestopartida_id, avance_fecha, avance_porcentaje, avance_cantidad, avance_observacion, avance_fechahora) 
			VALUES('$obra', '$idPartida', '$fecha', '$avance', '$cantidad', '$observacion', '$fechaActual')";
	$base8->Execute($sql);
	
	$sql = "SELECT MAX(avance_id) FROM avance";
	$idAvance=$base8->GetOne($sql); 
	
	$sql = "INSERT INTO avancemod (avancemod_fecha, avancemod_observacion, usuario_codigo, avance_id)
		    VALUES ('$fechaActual','$comentario','$nombreUsuario',$idAvance)";
	$base8->Execute($sql);
	
	
	$sql=" SELECT 
			  ".PREFIJO."LOGPRE.partida.partida_nombre
			FROM
			  ".PREFIJO."LOGPRE.partida
			  INNER JOIN ".PREFIJO."LOGPRE.presupuestopartida ON (".PREFIJO."LOGPRE.partida.partida_codigo = ".PREFIJO."LOGPRE.presupuestopartida.partida_id)
			WHERE
			  ".PREFIJO."LOGPRE.presupuestopartida.presupuestopartida_id = $idPartida";
    $nombrePartida=$base8->GetOne($sql); 
	
	
	$sql=" SELECT 
			  ".PREFIJO."GESPRO.proyecto.proyecto_nombre,
			  ".PREFIJO."remuneracion.personal.personal_email AS emailprofesional,
			  ".PREFIJO."remuneracion.personal.personal_nombre AS nombreprofesional,
			  ".PREFIJO."remuneracion.personal.personal_apaterno AS apellidoprofesional,
			  personal1.personal_email AS emailsupervisor,
			  personal1.personal_nombre AS nombresupervisor,
			  personal1.personal_apaterno AS apellidosupervisor,
			  personal2.personal_nombre AS nombregerente,
			  personal2.personal_apaterno AS apellidogerente,
			  personal2.personal_email AS emailgerente
			FROM
			  ".PREFIJO."remuneracion.personal
			  INNER JOIN ".PREFIJO."GESPRO.proyecto ON (".PREFIJO."remuneracion.personal.personal_usuariosistema = ".PREFIJO."GESPRO.proyecto.proyecto_profesional)
			  INNER JOIN ".PREFIJO."remuneracion.personal personal1 ON (".PREFIJO."GESPRO.proyecto.proyecto_supervisor = personal1.personal_usuariosistema)
			  INNER JOIN ".PREFIJO."remuneracion.personal personal2 ON (".PREFIJO."GESPRO.proyecto.proyecto_gerente = personal2.personal_usuariosistema)
			WHERE
			  ".PREFIJO."GESPRO.proyecto.proyecto_codigo = $obra";
	$resultProyecto=$base8->GetRow($sql);
	
	
	 ///////////////////////////////////////////////////PROFESIONAL//////////////////////////////////////////////////
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Reapertura de Partida Cerrada';

	  $cuerpo="Estimado(a), ".$resultProyecto['nombreprofesional']." ".$resultProyecto['apellidoprofesional']." se ha realizo una reapertura de la partida ".$nombrePartida.", en la Obra ".$resultProyecto['proyecto_nombre'].", 
	  		   por el usuario ".$nombreUsuario.", Observacion: ".$comentario."";
	  $email=$resultProyecto['emailprofesional'];
	 
   	  //$email='cvalenzuela@perseverancia.cl';
   	  //------------------------------mail($email,$asunto,$cuerpo,$headers);
   	  
   	  ///////////////////////////////////////////////////SUPERVISOR//////////////////////////////////////////////////
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Reapertura de Partida Cerrada';

	  $cuerpo="Estimado(a), ".$resultProyecto['nombresupervisor']." ".$resultProyecto['apellidosupervisor']." se ha realizo una reapertura de la partida ".$nombrePartida.", en la Obra ".$resultProyecto['proyecto_nombre'].", 
	  		   por el usuario ".$nombreUsuario.", Observacion: ".$comentario."";
	  $email=$resultProyecto['emailsupervisor'];
	 
   	 // $email='cvalenzuela@perseverancia.cl';
   	 //----------------------------- mail($email,$asunto,$cuerpo,$headers);
	  
	  ///////////////////////////////////////////////////GERENTE//////////////////////////////////////////////////
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Reapertura de Partida Cerrada';

	  $cuerpo="Estimado(a), ".$resultProyecto['nombregerente']." ".$resultProyecto['apellidogerente']." se ha realizo una reapertura de la partida ".$nombrePartida.", en la Obra ".$resultProyecto['proyecto_nombre'].", 
	  		   por el usuario ".$nombreUsuario.", Observacion: ".$comentario."";
	  $email=$resultProyecto['emailgerente'];
	 
   	  //$email='cvalenzuela@perseverancia.cl';
   	  //------------------------mail($email,$asunto,$cuerpo,$headers);
   	  
   	  ///////////////////////////////////////////////////AUDITOR//////////////////////////////////////////////////
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Reapertura de Partida Cerrada';

	  $cuerpo="Estimado(a), ".$nombreUsuario." se ha realizo una reapertura de la partida ".$nombrePartida.", en la Obra ".$resultProyecto['proyecto_nombre'].", 
	  		   por el usuario ".$nombreUsuario.", Observacion: ".$comentario."";
	  $email=$nombreUsuario.'@perseverancia.cl';
	 
   	  //$email='cvalenzuela@perseverancia.cl';
   	  //--------------------------mail($email,$asunto,$cuerpo,$headers);
	  
	  ///////////////////////////////////////////////////GTE. GENERAL//////////////////////////////////////////////////
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Reapertura de Partida Cerrada';

	  $cuerpo="Estimado(a), Arturo Vargas se ha realizo una reapertura de la partida ".$nombrePartida.", en la Obra ".$resultProyecto['proyecto_nombre'].", 
	  		   por el usuario ".$nombreUsuario.", Observacion: ".$comentario."";
	  $email='ava@perseverancia.cl';
	 
   	  //$email='cvalenzuela@perseverancia.cl';
   	  //-------------------------------mail($email,$asunto,$cuerpo,$headers);
	  
	  ///////////////////////////////////////////////////INFORMATICA//////////////////////////////////////////////////
	
	  //para el env�o en formato HTML 
      $headers= "MIME-Version: 1.0\r\n"; 
      $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
      //direcci�n del remitente 
      $headers.= "From: robot@perseverancia.cl";
	  
      $asunto='Reapertura de Partida Cerrada';

	  $cuerpo="Estimado(a)s, se ha realizo una reapertura de la partida ".$nombrePartida.", en la Obra ".$resultProyecto['proyecto_nombre'].", 
	  		   por el usuario ".$nombreUsuario.", Observacion: ".$comentario."";	 
   	  $email='informatica@perseverancia.cl';
   	  
   	 //----------------------- mail($email,$asunto,$cuerpo,$headers);
	
	
	
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="generarAvancePartida2"){
   	generarAvancePartida2($json,$base8,$idPartida,$obra,$fecha,$avance,$cantidad,$observacion,$pagina,$comentario);
}



function aprobarPresupuesto($json,$base4,$idPresupuesto,$estado)
{
	
	$base4->SetFetchMode(ADODB_FETCH_ASSOC);
	
	$fechaActual=date('Y-m-d'); 
	
	session_start();
    $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$idProyecto=$_COOKIE['Obra'];
	
	
	$sql="  UPDATE presupuesto SET presupuestoestado_id = $estado
			WHERE presupuesto_id = $idPresupuesto ";
	$base4->Execute($sql);
	
	$sql=" SELECT 
			  presupuestoestado.presupuestoestado_nombre
			FROM
			  presupuestoestado
			WHERE
			  presupuestoestado.presupuestoestado_id = $estado";
	$comentario=$base4->GetOne($sql);
	
	$sql=" INSERT INTO
			   presupuestovisacion(
			   presupuesto_id,
			   usuario_codigo,
			   presupuestovisacion_comentario,
			   presupuestovisacion_fecha,
			   presupuestoestado_id)
			VALUES(
			   $idPresupuesto,
			  '$nombreUsuario',
			  '$comentario',
			  '$fechaActual',
			   $estado)";
	$base4->Execute($sql);
	
	
	
    
	
	
	
	//print $sql;
	$respuesta=1;
    echo $json->encode($respuesta);
	
}
if($id_funcion=="aprobarPresupuesto")
{
	aprobarPresupuesto($json,$base4,$idPresupuesto,$estado);
	
}



function contabilizarFiniquitos($json,$base2,$nif)
{
		$sql=
		"
			 UPDATE 
			 detallecotizacioningtemp SET 
			 detallecotizacioningtemp_cotizado = '$cotizados',  
			 detallecotizacioningtemp_valorunitario = '$precioUnitario',
			 detallecotizacioningtemp_descuento = '$descuentoMonto', 
			 detallecotizacioningtemp_total = '$total', 	 	 	 	  
			 detallecotizacioningtemp_cantidadarriendo = '$cantidad',
			 precio_flete = '$precioFlete' 
			 WHERE  procesocompra_id = '$idProceso' 
			 AND recurso_id = '$idRecurso'
	    ";
		$base2->Execute($sql);
		$respuesta=$idProceso; 
	    echo $json->encode($respuesta);
}

if($id_funcion=="contabilizarFiniquitos")
{
	contabilizarFiniquitos($json,$base2,$nif);
	
}



function aprobarVisacionPresupuesto($json,$base4,$base6,$idProyecto,$idUsuario,$idPresupuesto,$observacion,$perfilCodigo)
{
	$base4->SetFetchMode(ADODB_FETCH_ASSOC);

	$fechaActual=date('Y-m-d');
	
	
	
	if($perfilCodigo == 30){ $estado = 2; }
	if($perfilCodigo == 330){ $estado = 3; }
	if($perfilCodigo == 150 || $perfilCodigo == 80){ $estado= 5; }
	if($perfilCodigo == 90){ $estado = 7; }
	if($perfilCodigo == 340){ $estado = 9; }
	
	
		$sql=" INSERT INTO
				  presupuestovisacion(
				  presupuesto_id,
				  usuario_codigo,
				  presupuestovisacion_comentario,
				  presupuestovisacion_fecha,
				  presupuestoestado_id)
				VALUES(
				  $idPresupuesto,
				  '$idUsuario',
				  '$observacion',
				  '$fechaActual',
				  $estado)";
		$base4->Execute($sql);
		//print $sql;
		
		
		$sql="UPDATE presupuesto SET presupuestoestado_id = $estado where presupuesto_id = $idPresupuesto";
		$base4->Execute($sql);	

			
			
			 
			 $sql="SELECT proyecto.`proyecto_nombre` from proyecto where proyecto.`proyecto_codigo` = $idProyecto";
			 $nombreProyecto = $base6->GetOne($sql);
			 
			 $profesional = explode(';',$usuario_profesional);
			 		 
			 /*
			 $sql="SELECT 
				   CONCAT(".PREFIJO."remuneracion.personal.personal_nombre, ' ',
				   ".PREFIJO."remuneracion.personal.personal_apaterno, ' ',
				   ".PREFIJO."remuneracion.personal.personal_amaterno) AS nombreProfesional,
				   ".PREFIJO."remuneracion.personal.personal_email AS correoProfesional,
				   `".PREFIJO."remuneracion`.`personal`.personal_email
					FROM `".PREFIJO."remuneracion`.`personal` 
					WHERE `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema = '".$profesional[0]."'";
				   $data = $base6->GetRow($sql);
			    */  
			    //para el env�o en formato HTML 
      			$headers= "MIME-Version: 1.0\r\n"; 
      			$headers.= "Content-type: text/html; charset=iso-8859-1\r\n";
      			$headers.= "From: robot@perseverancia.cl";
      			$asunto='Visacion de Presupuesto';
				
				
				$cuerpo.="<b><u>Visacion de Presupuesto</u></b><br><br>";
      			$cuerpo.="Estimado(a), ".$data['nombreProfesional']." Usted tiene Pendiente Por Visar el Prespuesto N $idPresupuesto,  Proyecto : $nombreProyecto
				Favor Visar a la Brevedad.<br><br>";	
						
		
   	 			$email='cvalenzuela@perseverancia.cl';
	  			//-----------------------mail($email,$asunto,$cuerpo,$headers);
				$respuesta=1;
			   
	            $respuesta=$idProceso; 
	    		echo $json->encode($respuesta);
}	

if($id_funcion=="aprobarVisacionPresupuesto")
{
	aprobarVisacionPresupuesto($json,$base4,$base6,$idProyecto,$idUsuario,$idPresupuesto,$observacion,$perfilCodigo);
	
}



function rechazarVisacionPresupuesto($json,$base4,$base6,$idProyecto,$idUsuario,$idPresupuesto,$observacion,$perfilCodigo)
{
	$base4->SetFetchMode(ADODB_FETCH_ASSOC);

	$fechaActual=date('Y-m-d');
	
	
	
	if($perfilCodigo == 330){ $estado = 4; }
	if($perfilCodigo == 150 || $perfilCodigo == 80){ $estado= 6; }
	if($perfilCodigo == 90){ $estado = 8; }
	if($perfilCodigo == 340){ $estado = 10; }
	
	
		$sql=" INSERT INTO
				  presupuestovisacion(
				  presupuesto_id,
				  usuario_codigo,
				  presupuestovisacion_comentario,
				  presupuestovisacion_fecha,
				  presupuestoestado_id)
				VALUES(
				  $idPresupuesto,
				  '$idUsuario',
				  '$observacion',
				  '$fechaActual',
				  $estado)";
		$base4->Execute($sql);
		
		
		
		$sql="UPDATE presupuesto SET presupuestoestado_id = $estado where presupuesto_id = $idPresupuesto";
		$base4->Execute($sql);	

			
			
			 
			 $sql="SELECT proyecto.`proyecto_nombre` from proyecto where proyecto.`proyecto_codigo` = $idProyecto";
			 $nombreProyecto = $base6->GetOne($sql);
			 
			 $profesional = explode(';',$usuario_profesional);
			 		 
			 /*
			 $sql="SELECT 
				   CONCAT(".PREFIJO."remuneracion.personal.personal_nombre, ' ',
				   ".PREFIJO."remuneracion.personal.personal_apaterno, ' ',
				   ".PREFIJO."remuneracion.personal.personal_amaterno) AS nombreProfesional,
				   ".PREFIJO."remuneracion.personal.personal_email AS correoProfesional,
				   `".PREFIJO."remuneracion`.`personal`.personal_email
					FROM `".PREFIJO."remuneracion`.`personal` 
					WHERE `".PREFIJO."remuneracion`.`personal`.personal_usuariosistema = '".$profesional[0]."'";
				   $data = $base6->GetRow($sql);
			    */  
			    //para el env�o en formato HTML 
      			$headers= "MIME-Version: 1.0\r\n"; 
      			$headers.= "Content-type: text/html; charset=iso-8859-1\r\n";
      			$headers.= "From: robot@perseverancia.cl";
      			$asunto='Visacion de Presupuesto';
				
				
				$cuerpo.="<b><u>Visacion de Presupuesto</u></b><br><br>";
      			$cuerpo.="Estimado(a), ".$data['nombreProfesional']." Usted tiene Pendiente Por Visar el Prespuesto N $idPresupuesto,  Proyecto : $nombreProyecto
				Favor Visar a la Brevedad.<br><br>";	
						
		
   	 			$email='cvalenzuela@perseverancia.cl';
	  			//------------------------------------mail($email,$asunto,$cuerpo,$headers);
				$respuesta=1;
				
				$respuesta=$idProceso; 
	    		echo $json->encode($respuesta);
			   
	 
}	
 
if($id_funcion=="rechazarVisacionPresupuesto")
{
	rechazarVisacionPresupuesto($json,$base4,$base6,$idProyecto,$idUsuario,$idPresupuesto,$observacion,$perfilCodigo);
	
}


function modificarDetalleCargo($json,$base3,$codigoCargo,$pagina,$opcion,$cargoNombre,$cargoSueldo){
	//$respuesta= array();
	//$base->debug=true;
    $base3->SetFetchMode(ADODB_FETCH_NUM);
	if ($opcion == 0){	
	$sql = "INSERT INTO cargos (cargos_nombre, cargos_sueldobase) VALUES ('$cargoNombre', '$cargoSueldo')";
	$base3->Execute($sql);
	}
	if ($opcion != 0 ){	
	$sql = "UPDATE cargos SET cargos_nombre = '$cargoNombre', cargos_sueldobase = '$cargoSueldo' WHERE cargos_codigo = $codigoCargo ";
	$base3->Execute($sql);
	}
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificarDetalleCargo"){
   	modificarDetalleCargo($json,$base3,$codigoCargo,$pagina,$opcion,$cargoNombre,$cargoSueldo);
}

function buscarPersonal($json,$base3,$codigoPersonal){
	//$respuesta= array();
	//$base->debug=true;
    $base3->SetFetchMode(ADODB_FETCH_NUM);

	$sql = "SELECT 
			  COUNT(personal.personal_codigo)
			FROM
			  personal
			WHERE
			  personal.personal_rut = $codigoPersonal ";
	$respuesta = $base3->GetOne($sql);
 
    echo $json->encode($respuesta);
}

if ($id_funcion=="buscarPersonal"){
   	buscarPersonal($json,$base3,$codigoPersonal);
}


function modificarDetallePersonal($json,$base3,$codigoPersonal,$pagina,$opcion,$rut,$rutdv,$nombres,$apaterno,$amaterno,$fnacimiento,$direccion,$comuna,$nacionalidad){
	//$respuesta= array();
	//$base->debug=true;
    $base3->SetFetchMode(ADODB_FETCH_NUM);
	if ($opcion == 0){	
	$sql = "INSERT INTO personal (personal_rut, 
	                            personal_dv,
	                            personal_nombres,
	                            personal_apaterno,
								personal_amaterno,
								personal_fnacimiento,
								personal_direccion,
								comuna_codigo,
								nacionalidad_codigo) 
								VALUES (
								'$rut', 
								'$rutdv',
								'$nombres',
								'$apaterno',
								'$amaterno',
								'$fnacimiento',
								'$direccion',
								 $comuna,
								 $nacionalidad)";
	$base3->Execute($sql);
	}
	if ($opcion != 0 ){	
	$sql = "UPDATE personal SET personal_rut = '$rut', 
	                            personal_dv = '$rutdv',
	                            personal_nombres = '$nombres',
	                            personal_apaterno = '$apaterno',
	                            personal_amaterno = '$amaterno',
	                            personal_fnacimiento = '$fnacimiento',
	                            personal_direccion = '$direccion',
	                            comuna_codigo = $comuna,
	                            nacionalidad_codigo = $nacionalidad 
	                            WHERE personal_codigo = $codigoPersonal ";
	$base3->Execute($sql);
	}
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificarDetallePersonal"){
   	modificarDetallePersonal($json,$base3,$codigoPersonal,$pagina,$opcion,$rut,$rutdv,$nombres,$apaterno,$amaterno,$fnacimiento,$direccion,$comuna,$nacionalidad);
}



function modificarDetallePersonal2($json,$base3,$codigoPersonal,$pagina,$opcion,$idProyecto,$ingresoCodigo,$numcontrato,$fingreso,$fsalida,$cargo){
	//$respuesta= array();
	//$base->debug=true;
    $base3->SetFetchMode(ADODB_FETCH_NUM);
    
    $fechaActual=date('Y-m-d'); 
    
    session_start();
    $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
    
	if ($opcion == 0){	
	$sql = "INSERT INTO
			  ingresosalida(
			  ingresosalida_numcontrato,
			  personal_codigo,
			  proyecto_codigo,
			  cargos_codigo,
			  ingresosalida_fingreso,
			  ingresosalida_fegreso,
			  usuario_codigo,
			  ingresosalida_fdigitacion)
			VALUES(
			  $numcontrato,
			  $codigoPersonal,
			  $idProyecto,
			  $cargo,
			  '$fingreso',
			  '$fsalida',
			  '$nombreUsuario',
			  '$fechaActual')";
	$base3->Execute($sql);
	}
	if ($opcion != 0 ){	
	$sql = "UPDATE ingresosalida SET ingresosalida_numcontrato = $numcontrato, 
	                            cargos_codigo = $cargo,
	                            ingresosalida_fingreso = '$fingreso',
	                            ingresosalida_fegreso = '$fsalida',
	                            usuario_codigo = '$nombreUsuario',
	                            ingresosalida_fdigitacion = '$fechaActual'
	                            WHERE ingresosalida_codigo = $ingresoCodigo ";
	$base3->Execute($sql);
	}
	//print $sql;
	$respuesta=$pagina;	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="modificarDetallePersonal2"){
   	modificarDetallePersonal2($json,$base3,$codigoPersonal,$pagina,$opcion,$idProyecto,$ingresoCodigo,$numcontrato,$fingreso,$fsalida,$cargo);
}


function cargarPartidaBusqueda($json,$base4,$codigoPartida,$numero){
	//$respuesta= array();
	//$base->debug=true;
    $base4->SetFetchMode(ADODB_FETCH_NUM);
    $idProyecto=$_COOKIE['Obra'];
	
	$sql = "SELECT pp.presupuestopartida_id
			FROM presupuestopartida AS pp
			JOIN partida AS p ON pp.partida_id = p.partida_codigo
			JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
			WHERE pr.proyecto_codigo = '$idProyecto'
			AND presupuesto_version = (SELECT
			MAX(presupuesto_version) FROM presupuesto  WHERE
			proyecto_codigo = '$idProyecto')
            AND p.partida_codigo = $codigoPartida
			ORDER BY p.partida_nombre";
			
	$respuestax = $base4->GetOne($sql);
	
    $respuesta=array($respuestax,$numero);
    echo $json->encode($respuesta);
	
}

if ($id_funcion=="cargarPartidaBusqueda"){
   	cargarPartidaBusqueda($json,$base4,$codigoPartida,$numero);
}


function cargarManoObraDiario($json,$base8,$arrayPartida,$arrayTurno,$arrayPersonal,$arr,$fecha,$arraySueldo,$numeroReg){
	//$arr= array();
	//$base->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
    $idProyecto=$_COOKIE['Obra'];
	$fechaActual=date('Y-m-d'); 
    
    session_start();
    $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

   
     $partida = explode(",", $arrayPartida);
     $turno = explode(",", $arrayTurno);
     $personal = explode(",", $arrayPersonal);
     $sueldo = explode(",", $arraySueldo);
     //echo "partida=".$partida[0];
    // echo "num=".$arr;
	 for($i=0;$i<$numeroReg;$i++){
	 		//echo $partida[$i]; 
	 		
	 		 $sql="SELECT turno_id
	 		       FROM manoobra
	 		       WHERE personal_codigo = '".$personal[$i]."' 
	 		       AND manoobra_fecha = '$fecha' 
	 		       AND proyecto_codigo = $idProyecto ";
			 //print $sql;
			 $resultado= $base8->Execute($sql);	
			 $cuenta_registros=$resultado->RecordCount();
			 $result= $base8->GetOne($sql);
   
             if($cuenta_registros > 0){
             	
				     if($result == 3){
				     	
						$sql="DELETE FROM manoobra
						       WHERE personal_codigo = '".$personal[$i]."' 
				 		       AND manoobra_fecha = '$fecha' 
				 		       AND proyecto_codigo = $idProyecto  ";
						$base8->Execute($sql);
				     }
					 if($result == $turno[$i]){
				     	
						$sql="DELETE FROM manoobra
						       WHERE personal_codigo = '".$personal[$i]."' 
				 		       AND manoobra_fecha = '$fecha' 
				 		       AND proyecto_codigo = $idProyecto 
				 		       AND turno_id = '".$turno[$i]."' ";
						$base8->Execute($sql);
				     }
					 
					 $sql=" INSERT INTO
							  manoobra(
							  manoobra_fecha,
							  proyecto_codigo,
							  presupuestopartida_id,
							  turno_id,
							  manoobra_valor,
							  manoobra_prov1,
							  manoobra_prov2,
							  manoobra_estado,
							  manoobra_digitacion,
							  personal_codigo,
							  usuario_codigo)
							VALUES(
							  '$fecha',
							  $idProyecto,
							  '".$partida[$i]."',
							  '".$turno[$i]."',
							  '".($sueldo[$i]/30)."',
							  0,
							  0,
							  0,
							  '$fechaActual',
							  '".$personal[$i]."',
							  '$nombreUsuario')";
				     $base8->Execute($sql);
				
             }
			 else{
     
				     $sql=" INSERT INTO
							  manoobra(
							  manoobra_fecha,
							  proyecto_codigo,
							  presupuestopartida_id,
							  turno_id,
							  manoobra_valor,
							  manoobra_prov1,
							  manoobra_prov2,
							  manoobra_estado,
							  manoobra_digitacion,
							  personal_codigo,
							  usuario_codigo)
							VALUES(
							  '$fecha',
							  $idProyecto,
							  '".$partida[$i]."',
							  '".$turno[$i]."',
							  '".($sueldo[$i]/30)."',
							  0,
							  0,
							  0,
							  '$fechaActual',
							  '".$personal[$i]."',
							  '$nombreUsuario')";
				     $base8->Execute($sql);
					 //print $sql;
			 
			 }
			 
	 }
	 
    $respuesta=array($respuestax);
    echo $json->encode($respuesta);
	
}

if ($id_funcion=="cargarManoObraDiario"){
   	cargarManoObraDiario($json,$base8,$arrayPartida,$arrayTurno,$arrayPersonal,$arr,$fecha,$arraySueldo,$numeroReg);
}


function validarCodigoBarra($json,$base2,$codigo){
	//$respuesta= array();
	//$base2->debug=true;
    $base2->SetFetchMode(ADODB_FETCH_NUM);
   
	$sql = "SELECT 
			  COUNT(recurso.recurso_id) AS cantidad
			FROM
			  recurso
			WHERE
			  recurso.recurso_codigobarra = '$codigo' OR 
			  recurso.recurso_codigobarra2 = '$codigo'";
					
	$respuesta=$base2->GetOne($sql);
	//$respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="validarCodigoBarra"){
   	validarCodigoBarra($json,$base2,$codigo);
}



function actualizarCargaManoObra($json,$base8,$base4,$rut,$dato,$opcion,$fecha,$turno){
	//$respuesta= array();
	//$base8->debug=true;
    $base8->SetFetchMode(ADODB_FETCH_NUM);
	
	$fechaActual=date('Y-m-d h:m:i'); 
    session_start();
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];	 
   
   /*
    * 
    * $sql="SELECT
				manoobra.manoobra_fecha,
				manoobra.proyecto_codigo,
				manoobra.presupuestopartida_id,
				manoobra.turno_id,
				manoobra.manoobra_valor,
				manoobra.manoobra_estado,
				manoobra.manoobra_digitacion,
				manoobra.personal_codigo,
				manoobra.usuario_codigo
				FROM
				manoobra
				WHERE
				manoobra.proyecto_codigo = 10001 AND
				manoobra.personal_codigo = 15380392";
    
    * 
    */
   
   
   if($opcion == 1){
   	
	  $sql="SELECT COUNT(proyecto_codigo) FROM manoobra	
	  		WHERE proyecto_codigo = $idProyecto AND manoobra.personal_codigo = $rut AND manoobra_fecha = '$fecha' AND turno_id = $dato";
   	  $cantidad=$base8->GetOne($sql);
	  
	  $sql="SELECT
			persever_remuneracion.cargos.cargos_sueldobase / 30 as sueldo
			FROM
			persever_remuneracion.ingresosalida
			INNER JOIN persever_remuneracion.cargos ON persever_remuneracion.cargos.cargos_codigo = persever_remuneracion.ingresosalida.cargos_codigo
			INNER JOIN persever_remuneracion.personal ON persever_remuneracion.personal.personal_codigo = persever_remuneracion.ingresosalida.personal_codigo
			WHERE
			persever_remuneracion.personal.personal_rut = $rut AND
			persever_remuneracion.ingresosalida.proyecto_codigo = $idProyecto";
	  $sueldo=$base8->GetOne($sql);
	  
	  $sql="DELETE FROM manoobra
	        WHERE proyecto_codigo = $idProyecto AND manoobra.personal_codigo = $rut AND manoobra_fecha = '$fecha' AND turno_id = $dato";
	  $base8->Execute($sql);
	  
				if($dato == 3 ){	  
	  
			                     $sql="DELETE FROM manoobra
			                           WHERE proyecto_codigo = $idProyecto AND manoobra.personal_codigo = $rut AND manoobra_fecha = '$fecha'";
				  	             $base8->Execute($sql);
				  	            
				}  	            
				  	              
							     $sql=" INSERT INTO
										  manoobra(
										  manoobra_fecha,
										  proyecto_codigo,
										  presupuestopartida_id,
										  turno_id,
										  manoobra_valor,
										  manoobra_prov1,
										  manoobra_prov2,
										  manoobra_estado,
										  manoobra_digitacion,
										  personal_codigo,
										  usuario_codigo)
										VALUES(
										  '$fecha',
										   $idProyecto,
										  '0',
										  '$dato',
										  '$sueldo',
										   0,
										   0,
										   0,
										  '$fechaActual',
										  '$rut',
										  '$nombreUsuario')";
							     $base8->Execute($sql);  
				

				  
	}

    if($opcion == 2){
    	
		
		        $sql2="  SELECT
						MAX(presupuestopartida.presupuestopartida_id)
						FROM
						presupuestopartida
						INNER JOIN presupuestocapitulo ON presupuestocapitulo.presupuestocapitulo_id = presupuestopartida.presupuestocapitulo_id
						INNER JOIN presupuesto ON presupuesto.presupuesto_id = presupuestocapitulo.presupuesto_id
						WHERE
						presupuestopartida.partida_id = $dato AND
						presupuesto.proyecto_codigo = $idProyecto ";
		        $partida=$base4->GetOne($sql2);
		        
		        $sql="UPDATE manoobra SET presupuestopartida_id = $partida  
		        	  WHERE proyecto_codigo = $idProyecto AND manoobra.personal_codigo = $rut AND manoobra_fecha = '$fecha' AND turno_id = $turno";
		        $base8->Execute($sql);
		       // print $sql;
    }
   
   

					
	//$respuesta=$sql;
	//$respuesta= array($idProceso);	    
    echo $json->encode($respuesta);
}

if ($id_funcion=="actualizarCargaManoObra"){
   	actualizarCargaManoObra($json,$base8,$base4,$rut,$dato,$opcion,$fecha,$turno);
}




function cancelarVisacionMovimientoBodega($json,$base8,$base6,$idMovimientoBodega,$tipoVisacion,$idUsuario,$idObra,$texto)
{
	$base8->SetFetchMode(ADODB_FETCH_ASSOC);
	$fechaActual=date('Y-m-d h:m:i');

						  

	// se guarda el cambio de estado como historial
		$sql="INSERT INTO movimientobodegavisacion 
	  (movimientobodega_id,movimientobodegavisacion_fecha, movimientobodegavisacion_usuario, movimientobodegavisacion_estado) 
	    VALUES 
	  ('$idMovimientoBodega',NOW(), '$idUsuario', '3')";	
    $resultadoEstadoVisacionRechazado = $base8->Execute($sql);
    
    
   	$sql="SELECT proyecto.`proyecto_bodeguero` from proyecto where proyecto.`proyecto_codigo` = $idObra";
	$usuario_bodeguero = $base6->GetOne($sql);
			 
	$bodeguero = explode(';',$usuario_bodeguero);
    
    $sql="	SELECT
						".PREFIJO."innet.usuario.usuario_correo,
						".PREFIJO."innet.usuario.usuario_nombreapellido
						FROM
						".PREFIJO."innet.usuario
						WHERE
						".PREFIJO."innet.usuario.usuario_nombre = '".$bodeguero[0]."'";
			    $data = $base8->GetRow($sql);
			    //para el env�o en formato HTML 
      			$headers= "MIME-Version: 1.0\r\n"; 
      			$headers.= "Content-type: text/html; charset=iso-8859-1\r\n";
      			$headers.= "From: robot@perseverancia.cl";
      			$asunto='Visacion Movimiento de Bodega';
				
				
				$cuerpo.="<b><u>Visacion Comprobante Bodega</u></b><br><br>";
      			$cuerpo.="Estimado(a), ".$data['usuario_nombreapellido']." El Comprobante de Bodega N $idMovimientoBodega ha sido rechazado, favor revisar, 
				Favor Visar a la Brevedad.<br><br>";	
				//$cuerpo.="<a href=''>AQU� VISAR COMPROBANTE DE PAGO</a>";
		
		
   	 			$email=$data['usuario_correo'];
	  		    mail($email,$asunto,$cuerpo,$headers);
				$respuesta=1;
    

	echo $json->encode($respuesta);
}
if($id_funcion=="cancelarVisacionMovimientoBodega")
{
	cancelarVisacionMovimientoBodega($json,$base8,$base6,$idMovimientoBodega,$tipoVisacion,$idUsuario,$idObra,$texto);	
}

?>