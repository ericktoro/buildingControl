<?
//Inicio la sesi?
session_start();

//1
//echo "output:".$_SESSION["data_usuario"]["usuario"] ;
if ($_SESSION["datos_user"]["autentificado"] != "SI") {
 	//si no existe, envio a la p?ina de autentificacion
	
 	header("Location: salir.php");
	//ademas salgo de este script
	
	exit();
}

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

// Librerias necesarias

	include("lib/config.php");
	
/*	
	
$sql="SELECT personal_session FROM personal WHERE personal_usuariosistema = '".$_SESSION["datos_user"]["personal_usuariosistema"]."'";
$idSes=$base3->GetOne($sql);
//print $sql;

if($_SESSION['id']['duplicado'] != $idSes){
		
	header("Location: salir.php");
	//ademas salgo de este script
	exit();
	
}	
	
*/
		// Contenidos
	$contents = array('home'=>'home.php',
	                  'cambioPassword'=>'cambioPassword.php',
					  'usuarios'=>'usuarios.php',
					  'operacionUsuario'=>'operacionUsuario.php',
					  'menus'=>'menus.php',
					  'operacionMenus'=>'operacionMenus.php',
					  'subMenus'=>'subMenus.php',
					  'operacionSubMenus'=>'operacionSubMenus.php',
					  'permisos'=>'permisos.php',
					  'videotutoriales'=>'videotutoriales.php',
					  'operacionVideo'=>'operacionVideo.php',
                      //CONTENIDOS LOGABA
					  'accesoObras'=>'logaba/accesoObras.php',
					  'unidadesMedidas'=>'logaba/unidadesMedidas.php',
					  'operacionUnidadMedida'=>'logaba/operacionUnidadMedida.php',
					  'familias'=>'logaba/familias.php',
					  'operacionFamilia'=>'logaba/operacionFamilia.php',
					  'recursos'=>'logaba/recursos.php',
					  'codigosBarra'=>'logaba/codigosBarra.php',
					  'operacionRecursoNew'=>'logaba/operacionRecursoNew.php',
					  'operacionRecursoEdit'=>'logaba/operacionRecursoEdit.php',
					  'operacionRecursoElim'=>'logaba/operacionRecursoElim.php',
					  'operacionRecursoReferidoEdit'=>'logaba/operacionRecursoReferidoEdit.php',
					  'operacionRecursoReferidoElim'=>'logaba/operacionRecursoReferidoElim.php',
					  'procesoCompra'=>'logaba/procesoCompra.php',
					  'misProcesosCompras'=>'logaba/misProcesosCompras.php',
                      'analisisDePrecio'=>'logaba/analisisDePrecio.php',
					  'proveedores'=>'logaba/proveedores.php',
					  'operacionProveedor'=>'logaba/operacionProveedor.php',
				      'ordenesDeCompra'=>'logaba/ordenesDeCompra.php',
					  'examinadorProcesosCompra'=>'logaba/examinadorProcesosCompra.php',
					  'liberarSolicitudMaterial'=>'logaba/liberarSolicitudMaterial.php',
	                  'examinadorCompraPorPartida'=>'logaba/examinadorCompraPorPartida.php',
					  'procesoCompraPendientes'=>'logaba/procesoCompraPendientes.php',
					  'mantenedorProcesosCompra'=>'logaba/mantenedorProcesosCompra.php',
					  'solicitudesExtensionArriendos'=>'logaba/solicitudesExtensionArriendos.php',
					  'evaluacionProveedor'=>'logaba/evaluacionProveedor.php',
					  'formasDePago'=>'logaba/formasDePago.php',
					  'operacionFormasDePago'=>'logaba/operacionFormasDePago.php',
					  'rubros'=>'logaba/rubros.php',
					  'operacionRubros'=>'logaba/operacionRubros.php',
					  'deshabilitarProcesoCompra'=>'logaba/deshabilitarProcesoCompra.php',
					  'facturarA'=>'logaba/facturarA.php',
					  'examinadorEvaluacionProveedores'=>'logaba/examinadorEvaluacionProveedores.php',
					  'examinadorEvaluacionProveedorPromedio'=>'logaba/examinadorEvaluacionProveedorPromedio.php',
                      //CONTENIDOS LOGPRE
					  'capitulos'=>'logpre/capitulos.php',
					  'operacionCapitulo'=>'logpre/operacionCapitulo.php',
					  'partidas'=>'logpre/partidas.php',
					  'operacionPartida'=>'logpre/operacionPartida.php',
					  'presupuestos'=>'logpre/presupuestos.php',
					  'operacionPresupuesto'=>'logpre/operacionPresupuesto.php',
					  'operacionPresupuestoEdit'=>'logpre/operacionPresupuestoEdit.php',
					  'operacionPresupuestoElim'=>'logpre/operacionPresupuestoElim.php',
					  'presupuestosCompletos'=>'logpre/presupuestosCompletos.php',
					  'operacionPresupuestoCompletoNew'=>'logpre/operacionPresupuestoCompletoNew.php',
					  'operacionPresupuestoCompletoEdit'=>'logpre/operacionPresupuestoCompletoEdit.php',
					  'reportePresupuestos'=>'logpre/reportePresupuestos.php',
					  'visarPresupuesto'=>'logpre/visarPresupuesto.php', 
					  //CONTENIDOS LOGOBR
					  'solicitudMateriales'=>'logobr/solicitudMateriales.php',
					  'visarSolicitudObra'=>'logobr/visarSolicitudObra.php',
					  'entradaBodega'=>'logobr/entradaBodega.php',
					  'salidaBodega'=>'logobr/salidaBodega.php',
					  'examinadorSolicitudes'=>'logobr/examinadorSolicitudes.php',
					  'valesImprimir'=>'logobr/valesImprimir.php',
					  'manoObra'=>'logobr/manoObra.php',
					  'avances'=>'logobr/avances.php' ,
					  'examinadorMovimientoBodega'=>'logobr/examinadorMovimientoBodega.php',
					  'examinadorManoObra'=>'logobr/examinadorManoObra.php',
					  'reporteCopre'=>'logobr/reporteCopreq.php',
					  'mantenedorMovimientoBodega'=>'logobr/mantenedorMovimientoBodega.php',
					  'sqlserver'=>'logobr/sqlserver.php',
					  'arriendos'=>'logobr/arriendos.php',
					  'arriendosControl'=>'logobr/arriendosControl.php',
					  'cajaChica'=>'logobr/cajaChica.php',
					  'subContratos'=>'logobr/subContratos.php',
					  'estadoPagos'=>'logobr/estadoPagos.php',
					  'estadoOrdenesCompra'=>'logobr/estadoOrdenesCompra.php',
					  'informeCopre'=>'logobr/informeCopre.php',
					  'controlInventario'=>'logobr/controlInventario.php',
					  'valesCajaChica'=>'logobr/valesCajaChica.php',
					  'examinadorMovimientoMaterial'=>'logobr/examinadorMovimientoMaterial.php',
					  'detalleManoObra'=>'logobr/detalleManoObra.php',
					  'informeHistoricoPrecios'=>'logobr/informeHistoricoPrecios.php',
					  'informeSubContrato'=>'logobr/informeSubContrato.php',
	                  'examinadorCopreCerrado'=>'logobr/examinadorCopreCerrado.php',
					  'tomaRecursoInventario'=>'logobr/tomaRecursoInventario.php',
					  'editarRecursoInventario'=>'logobr/editarRecursoInventario.php', 
					  'tomaRecursoInventario'=>'logobr/tomaRecursoInventario.php',
				      'tratos'=>'logobr/tratos.php', 
					  'detalleInventario'=>'logobr/detalleInventario.php', 
					  'materialesPendientes'=>'logobr/materialesPendientes.php', 
					  'prestamosNoIngresados'=>'logobr/prestamosNoIngresados.php',
					  'reporteManoObraCosto'=>'logobr/reporteManoObraCosto.php', 
					  'mantenedorMaterialesPartidas'=>'logobr/mantenedorMaterialesPartidas.php',
					  'examinadorArriendos'=>'logobr/examinadorArriendos.php',
					  'terminoArriendo'=>'logobr/terminoArriendo.php',
					  'solicitudExtensionArriendo'=>'logobr/solicitudExtensionArriendo.php',
					  'ingresoSubcontrato'=>'logobr/ingresoSubcontrato.php',
					  'mantenedorSubContrato'=>'logobr/mantenedorSubContrato.php',
					  'visarSubContrato'=>'logobr/visarSubContrato.php',
					  'estadoDePago'=>'logobr/estadoDePago.php',
					  'visarEstadoPago'=>'logobr/visarEstadoPago.php',
					  'examinadorSubContratos'=>'logobr/examinadorSubContratos.php',
					  'informeCopreFinal'=>'logobr/informeCopreFinal.php',
					  'reprocesarManoObra'=>'logobr/reprocesarManoObra.php',
					  'examinadorPartidas'=>'logobr/examinadorPartidas.php',
					  'ingresoAnexoSubcontrato'=>'logobr/ingresoAnexoSubcontrato.php',
					  'reprocesarManoObraPersonalSuperior'=>'logobr/reprocesarManoObraPersonalSuperior.php',
					  'reporteManoObraPersonalSuperior'=>'logobr/reporteManoObraPersonalSuperior.php',
					  'mantenedorAnexosContratos'=>'logobr/mantenedorAnexosContratos.php',
					  'examinadorEstadosDePagos'=>'logobr/examinadorEstadosDePagos.php',
					  'examinadorProveedores'=>'logobr/examinadorProveedores.php',
					  'editarDatosSubcontratista'=>'logobr/editarDatosSubcontratista.php', 
					  'conciliacionManoObra'=>'logobr/conciliacionManoObra.php', 
					  'conciliacionManoObraSup'=>'logobr/conciliacionManoObraSup.php',
					  'visacionControlInventario'=>'logobr/visacionControlInventario.php',
					  'examinadorControlInventarios'=>'logobr/examinadorControlInventarios.php',
					  'ingresoManoObraCosto'=>'logobr/ingresoManoObraCosto.php',
					  'informeManoObraCosto'=>'logobr/informeManoObraCosto.php',
					  'mantenedorCajasChicas'=>'logobr/mantenedorCajasChicas.php',
					  'visarAnexoSubcontrato'=>'logobr/visarAnexoSubcontrato.php',
					  'examinadorAnexoSubcontrato'=>'logobr/examinadorAnexoSubcontrato.php',
					  'visarMovimientoBodega'=>'logobr/visarMovimientoBodega.php',
					  'subirFirmas'=>'logobr/subirFirmas.php',
					  'examinadorStockBodega'=>'logobr/examinadorStockBodega.php',
					  'mantenedorSolicitudes'=>'logobr/mantenedorSolicitudes.php',
					  'editarPeriodo'=>'logobr/editarPeriodo.php',
					  'mantenedorEstadoPagoRegularizacion'=>'logobr/mantenedorEstadoPagoRegularizacion.php',
					  'mantenedorArriendos'=>'logobr/mantenedorArriendos.php',
					  'examinadorOrdenCompra'=>'logobr/examinadorOrdenCompra.php',
					  'examinarEstadoPagoRegularizacion'=>'logobr/examinarEstadoPagoRegularizacion.php',
					  'planificacionDePartidas'=>'logobr/planificacionDePartidas.php',
					  'mantenedorCargos'=>'logobr/mantenedorCargos.php',
					  'mantenedorPersonal'=>'logobr/mantenedorPersonal.php',
					  'cargarManoObra'=>'logobr/cargarManoObra.php',
					  'reporteConsolidadoCompras'=>'logobr/reporteConsolidadoCompras.php',
					  'cargarManoObraFecha'=>'logobr/cargarManoObraFecha.php',
					  'reprocesoManoObra'=>'logobr/reprocesoManoObra.php',
					  'adjuntarArchivo'=>'logobr/adjuntarArchivo.php',
					  'visarSolicitudRecurso'=>'logobr/visarSolicitudRecurso.php',				    
					  'visarSolicitudes'=>'logobr/visarSolicitudes.php',
					  'informePresupuesto'=>'logobr/informePresupuesto.php',
					  );				  
				 
					  
	//rescate del contenido solicitado 
	
	if($_COOKIE['Obra'] <> ''){
	
	$go=$_GET['go'];
	
	}
	else{
		
	$go = "home";
	
	}
		

	
	//si el contenido pedido no existe lo derivo al home
	if (!$go) $go = "home";
	//$cambioPass=$base->GetOne("SELECT usuario_passw FROM usuario WHERE usuario_id=".$_SESSION["datos_user"]["usuario_id"]);
	//print $cambioPass;
	//if ($cambioPass == 1) $go = "cambioPassword";
	// Incluye contenidos para el template.
	include("contenido/".$contents[$go]);
	//include("contenido/logaba/".$contents_aba[$go]);


	//incluye menus para el usuario 
	include("contenido/menu.php");
	
	//incluye accesos sistemas 
	include("contenido/accesoSistemas.php");
	
	//incluye obras de acceso
	include("contenido/listadoObras.php");
	
	//incluye accesos sistemas 
	//include("contenido/chat.php");
	//include("contenido/chatPrivado.php");
	
	//incluye avisos sobre pendientes por visar
	//include("contenido/avisos_pendientes.php");
	
	$fecha= date("d-m-Y H:i:s");	
	$fechachat= date("Y-m-d");
	$nombre= $_SESSION['datos_user']['usuario_nombreapellido'];

	
	$sql="SELECT proyecto_nombre FROM proyecto 
		  WHERE proyecto_codigo = '".$_COOKIE['Obra']."'";
	$obra=$base6->GetOne($sql);
	
	$sql="SELECT empresa_codigo FROM proyecto WHERE proyecto_codigo = '".$_COOKIE['Obra']."'";
	$obra_codigo=$base6->GetOne($sql);
	
	$sql="SELECT COUNT(chat_destino) FROM msg WHERE chat_destino = '$nombreUsuario' AND chat_estado = 1 AND	chat_fecha >= '$fechachat'";
	//$cantidad=$base5->GetOne($sql);
	
	if($cantidad == 0){ $iconoChat=LOGO_CHAT; }
	if($cantidad == 1){ $iconoChat=LOGO_CHAT1; }
	if($cantidad == 2){ $iconoChat=LOGO_CHAT2; }
	if($cantidad == 3){ $iconoChat=LOGO_CHAT3; }
	if($cantidad == 4){ $iconoChat=LOGO_CHAT4; }
	if($cantidad == 5){ $iconoChat=LOGO_CHAT5; }
	if($cantidad == 6){ $iconoChat=LOGO_CHAT6; }
	if($cantidad == 7){ $iconoChat=LOGO_CHAT7; }
	if($cantidad == 8){ $iconoChat=LOGO_CHAT8; }
	if($cantidad == 9){ $iconoChat=LOGO_CHAT9; }
	if($cantidad == 10){ $iconoChat=LOGO_CHAT10; }
	if($cantidad > 10){ $iconoChat=LOGO_CHAT11; }
    // $iconoChat=LOGO_CHAT;
	//carga del template  con el contenido correspondiente
	
	//////////////////////////////////////////////////////////////

    if($_COOKIE['Obra'] <> ''){
	$sql= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = ".$_COOKIE['Obra']." ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetRow($sql);
	
	}
	
	if($cuenta_registros > 0){ $periodo = $rs['periodo_codigo']; }
	else{ $periodo = "No Hay Periodo Activo"; } 
	
	///////////////////////////////////////////////////////////////
	
	$smarty->assign( "fecha", $fecha);
	$smarty->assign( "nombre", $nombre);
	$smarty->assign( "ape_pat", $ape_pat);
	$smarty->assign( "ape_mat", $ape_mat);
	$smarty->assign( "nom_niv", $nom_niv);
	$smarty->assign( "obra", $obra);
	$smarty->assign( "IMAGENES_DIR", IMAGENES_DIR);
	$smarty->assign( "logo", LOGO );
	$smarty->assign( "titulo_web", TITULO_WEB);
	$smarty->assign( "script_body",$script_body);
	//IMAGENES
	$smarty->assign( "logo_usuario", LOGO_USUARIO );
	$smarty->assign( "logo_obra", LOGO_OBRA );
	$smarty->assign( "logo_chat", $iconoChat );
	$smarty->assign( "logo_chat_priv", LOGO_CHAT_PRIV );
	$smarty->assign( "acceso_sistemas", ACCESO_SISTEMAS );
	$smarty->assign( "obras", OBRAS );
	$smarty->assign( "pollo", POLLO );
	$smarty->assign( "home", HOME );
	$smarty->assign( "intranet", INTRANET );
	$smarty->assign( "salir", SALIR );
	$smarty->assign( "logo_constructora", $img );
	$smarty->assign( "esfera", ESFERA );
	$smarty->assign( "copre_logo", COPRE_LOGO );
	$smarty->assign( "firefox", FIREFOX );
	$smarty->assign( "iexplorer", IEXPLORER );
    $smarty->assign( "video", VIDEO );
	$smarty->assign( "pdfimg", PDFIMG );
	//CONTENIDOS WEB
	$smarty->assign( "contenido", $contenido);
	$smarty->assign( "sistemas",$sistemas);
	$smarty->assign( "chats",$chats);
	$smarty->assign( "chatsPriv",$chatsPriv);
	$smarty->assign( "obras_listado",$obras_listado);
	$smarty->assign( "contenido_avisos",$contenido_avisos);
	$smarty->assign( "periodo",$periodo);

 
	//MENU SUPERIOR
	$smarty->assign( "menu",$menu);
	$smarty->assign( "menu_js",MENU_ADMINISTRADOR);
	//CSS VENTANAS PROTOTYPE
	$smarty->assign( "default_ventanas_css",DEFAULT_VENTANAS);
	$smarty->assign( "estilo_ventanas_css",ESTILO_VENTANAS);
	//CSS

	$smarty->assign( "estilo_css", ESTILO_CSS);
	$smarty->assign( "estilo_tabla", ESTILO_TABLA);
	$smarty->assign( "validacion_css", VALIDACION_CSS);
	$smarty->assign( "calendario_css", CALENDARIO_CSS);
	$smarty->assign( "paginacion_alin_css", PAGINACION_ALIN_CSS);
	$smarty->assign( "jquery_ui_css", JQUERY_UI_CSS);
	$smarty->assign( "prototip_css", PROTOTIP_CSS);	
	$smarty->assign( "jquery_bootstrap_css", JQUERY_BOOTSTRAP_CSS);
	$smarty->assign( "jquery_bootstrap_min_css", JQUERY_BOOTSTRAP_MIN_CSS);
	$smarty->assign( "fileinput_css", FILEINPUT_CSS);
	$smarty->assign( "fileinput_min_css", FILEINPUT_MIN_CSS);
	
	//JS
	$smarty->assign( "funciones_sistema", FUNCIONES_SISTEMA);
	$smarty->assign( "funciones_logaba", FUNCIONES_LOGABA);
	$smarty->assign( "funciones_logpre", FUNCIONES_LOGPRE);
	$smarty->assign( "funciones_logobr", FUNCIONES_LOGOBR);
	$smarty->assign( "prototype", PROTOTYPE);
	$smarty->assign( "funciones_globales", FUNCIONES_GLOBALES);
	$smarty->assign( "jquery_ui", JQUERY_UI);
	$smarty->assign( "prototip", PROTOTIP);
	$smarty->assign( "tools_jquery", TOOLS_JQUERY);
	$smarty->assign( "flash_player", FLASH_PLAYER); 
	$smarty->assign( "jquery_bootstrap", JQUERY_BOOTSTRAP);
	$smarty->assign( "jquery_bootstrap_min", JQUERY_BOOTSTRAP_MIN);
	$smarty->assign( "jquery_bootstrap_transition", JQUERY_BOOTSTRAP_TRANSITION);
	$smarty->assign( "jquery_bootstrap_dropdown", JQUERY_BOOTSTRAP_DROPDOWN);
	$smarty->assign( "jquery_bootstrap_tab", JQUERY_BOOTSTRAP_TAB);
	$smarty->assign( "jquery_bootstrap_application", JQUERY_BOOTSTRAP_APPLICATION);
	$smarty->assign( "jquery_bootstrap_collapse", JQUERY_BOOTSTRAP_COLLAPSE);
	$smarty->assign( "jquery_bootstrap_modal", JQUERY_BOOTSTRAP_MODAL);
	$smarty->assign( "fileinput_js", FILEINPUT_JS);
	$smarty->assign( "fileinput_min_js", FILEINPUT_MIN_JS);
	$smarty->assign( "fileinput_es_js", FILEINPUT_ES);
	//JSON
	//$smarty->assign( "json", JSON);
	//TABLAS
	$smarty->assign( "paginacion", PAGINACION);
	$smarty->assign( "tablas", TABLAS);
	//VALIDACIONES
	$smarty->assign( "validacion", VALIDACION);
	$smarty->assign( "factabulous", FACTABULOUS);
	$smarty->assign( "objeto_validacion", $validacion_obj);
	$smarty->assign( "efectos", EFECTOS);
	//VENTANAS PROTOYPE
	$smarty->assign( "windows",WINDOWS);
	$smarty->assign( "windows_efectos",WINDOWS_EFFECTS);
	$smarty->assign( "prototype",PROTOTYPE);
	$smarty->assign( "ventanas_prototype",VENTANAS_PROTOTYPE);
	$smarty->assign( "efectos",EFECTOS);
	$smarty->assign( "debug",DEBUG);
	$smarty->assign( "scriptaculous",SCRIPTACULOUS);
	//CALENDARIO JQUERY
	$smarty->assign( "jquery",JQUERY);
	$smarty->assign( "date",DATE);
	$smarty->assign( "jquery_data",JQUERY_DATA);
	
	$smarty->assign( "jquery_main",JQUERY_MAIN);
	
    //TEMPLATE	
	$smarty->display('Principal.tpl');
	
?>
