<?php
//Inicio la sesi?
session_start();


// Librerias necesarias
include("lib/config.php");
	
if ($_SESSION["datos_user"]["autentificado"] != "SI") {
 	//si no existe, envio a la página de autentificacion
 	header("Location: salir.php");
	//ademas salgo de este script
	exit();
}
	
	// Contenidos
$contents = array(//CONTENIDOS SISTEMA
					  'chat'=>'chat.php', 
					  'tablaAjaxChat'=>'tablaAjaxChat.php',
					  'tablaAjaxUsuarios'=>'tablaAjaxUsuarios.php',
					  'chatPrivado'=>'chatPrivado.php', 
					  'videos'=>'videos.php',
	                  //CONTENIDOS LOGABA 
					  'reporteRecurso'=>'logaba/reporteRecurso.php',   
					  'asignarSolicitud'=>'logaba/asignarSolicitud.php',
					  'comentariosSolicitud'=>'logaba/comentariosSolicitud.php',
					  'detalleProcesoCompra'=>'logaba/detalleProcesoCompra.php',
					  'cotizacionMateriales'=>'logaba/cotizacionMateriales.php',
					  'agregarUnidadMedida'=>'logaba/agregarUnidadMedida.php',
					  'agregarProveedor'=>'logaba/agregarProveedor.php',
					  'agregarMailProveedor'=>'logaba/agregarMailProveedor.php',
					  'asignarMailProveedor'=>'logaba/asignarMailProveedor.php',
					  'ingresarCotizacionMateriales'=>'logaba/ingresarCotizacionMateriales.php',
					  'ingresarDetalleCotizacionMateriales'=>'logaba/ingresarDetalleCotizacionMateriales.php',
					  'cotizacionesGeneradas'=>'logaba/cotizacionesGeneradas.php',
					  'verCotizacionMateriales'=>'logaba/verCotizacionMateriales.php',
					  'deshabilitarRecurso'=>'logaba/deshabilitarRecurso.php',
					  'analisisDeCompra'=>'logaba/analisisDeCompra.php',					  
					  'analisisDeCompraVer'=>'logaba/analisisDeCompraVer.php',
					  'ordenDeCompra'=>'logaba/ordenDeCompra.php',
					  'modificarDetalleCotizacionMateriales'=>'logaba/modificarDetalleCotizacionMateriales.php',
					  'analisisDeCompraMod'=>'logaba/analisisDeCompraMod.php',
					  'modificarOrdenDeCompra'=>'logaba/modificarOrdenDeCompra.php',
					  'reAsignarSolicitud'=>'logaba/reAsignarSolicitud.php',
					  'comentarioSolicitarExtensionArriendo'=>'logaba/comentarioSolicitarExtensionArriendo.php',
					  'generarExtensionArriendo'=>'logaba/generarExtensionArriendo.php',
					  'modificarDetalleCotizacionMaterialesArr'=>'logaba/modificarDetalleCotizacionMaterialesArr.php',					  
					  'comentarioDeshabilitarProcesoCompra'=>'logaba/comentarioDeshabilitarProcesoCompra.php',
					  'comentarioDeshabilitarProcesoCompraAnular'=>'logaba/comentarioDeshabilitarProcesoCompraAnular.php',
					  'ingresarRecursoNuevo'=>'logaba/ingresarRecursoNuevo.php',
					  'modificarDetalleCotizacion'=>'logaba/modificarDetalleCotizacion.php',					  
					  'facturarA'=>'logaba/facturarA.php',
					  'editarObservacionesOrdenCompra'=>'logaba/editarObservacionesOrdenCompra.php',
					  'cambiarRecurso'=>'logaba/cambiarRecurso.php',
	                  //CONTENIDOS LOGPRE
					  'reportePresupuesto'=>'logpre/reportePresupuesto.php',
					  'ingresarPartidaPresu'=>'logpre/ingresarPartidaPresu.php',  
					  'ingresaRecursosPresu'=>'logpre/ingresaRecursosPresu.php',
					  'ingresaManoObraPresu'=>'logpre/ingresaManoObraPresu.php',
					  'ingresaRecursosSubPresu'=>'logpre/ingresaRecursosSubPresu.php',
					  'ingresarCapituloPresu'=>'logpre/ingresarCapituloPresu.php',
					  'ingresarCapituloPresuExis'=>'logpre/ingresarCapituloPresuExis.php',
					  'ingresarPartidaPresuExis'=>'logpre/ingresarPartidaPresuExis.php',
					  'ordenarCapitulo'=>'logpre/ordenarCapitulo.php',
					  'ingresaRecursosSubPresuExis'=>'logpre/ingresaRecursosSubPresuExis.php',
					  'mantenedorPresupuesto'=>'logpre/mantenedorPresupuesto.php',
					  'comentarioVisacionPresupuesto'=>'logpre/comentarioVisacionPresupuesto.php',
					  'aprobarVisacionPresupuesto'=>'logpre/aprobarVisacionPresupuesto.php',
					  'rechazarVisacionPresupuesto'=>'logpre/rechazarVisacionPresupuesto.php',
					  //CONTENIDOS LOGOBR
					  'solicitudMaterialesFechas'=>'logobr/solicitudMaterialesFechas.php',
					  'tablaAjaxPresupuestoFechas2'=>'logobr/tablaAjaxPresupuestoFechas2.php',
					  'materialesReferidos'=>'logobr/materialesReferidos.php',
					  'ingresarMaterialSolic'=>'logobr/ingresarMaterialSolic.php',
					  'detalleSolicitudMaterial'=>'logobr/detalleSolicitudMaterial.php',
					  'solicitudMaterialesFechasVisar'=>'logobr/solicitudMaterialesFechasVisar.php',
					  'visarSolicitudObraEstado'=>'logobr/visarSolicitudObraEstado.php',
					  'agregarDetallePedidoBodega'=>'logobr/agregarDetallePedidoBodega.php',
					  'verProgramacionEntrega'=>'logobr/verProgramacionEntrega.php',
					  'verObservacion'=>'logobr/verObservacion.php',
					  'verBitacora'=>'logobr/verBitacora.php',
					  'avancePartida'=>'logobr/avancePartida.php',
					  'operacionManoObra'=>'logobr/operacionManoObra.php',
					  'imprimirFolio'=>'logobr/imprimirFolio.php',
					  'buscarProveedor'=>'logobr/buscarProveedor.php',
					  'modificarDetalleIngresoMovBod'=>'logobr/modificarDetalleIngresoMovBod.php',
					  'ingresarArriendo'=>'logobr/ingresarArriendo.php',
					  'comentarioSolicitudMaterial'=>'logobr/comentarioSolicitudMaterial.php',
					  'ingresarSubContrato'=>'logobr/ingresarSubContrato.php',
					  'ingresarEstadoDePago'=>'logobr/ingresarEstadoDePago.php',
					  'ingresarEstadoDePago2'=>'logobr/ingresarEstadoDePago2.php',
					  'copreMaterial'=>'logobr/copreMaterial.php',
					  'copreSubcontrato'=>'logobr/copreSubcontrato.php',
					  'copreArriendos'=>'logobr/copreArriendos.php',
					  'copreManoObra'=>'logobr/copreManoObra.php',
					  'informeCopre2'=>'logobr/informeCopre2.php',
	                  'coprePrestamo'=>'logobr/coprePrestamo.php',
		              'copreCierre'=>'logobr/copreCierre.php',
	                  'verComentarioEliminacion'=>'logobr/verComentarioEliminacion.php', 
					  'editarMovimientoBodega'=>'logobr/editarMovimientoBodega.php', 
					  'examinadorDetalleManoObra'=>'logobr/examinadorDetalleManoObra.php', 
					  'editarMovimientoBodegaMatPar'=>'logobr/editarMovimientoBodegaMatPar.php',
					  'ingresarArriendoFinal'=>'logobr/ingresarArriendoFinal.php',
					  'terminarArriendo'=>'logobr/terminarArriendo.php',
					  'solicitarExtensionArriendo'=>'logobr/solicitarExtensionArriendo.php',
					  'agregarDetalleSubContrato'=>'logobr/agregarDetalleSubContrato.php',
					  'subContratoImprimir'=>'logobr/subContratoImprimir.php',
					  'documentacionSubContrato'=>'logobr/documentacionSubContrato.php',
					  'rechazoSubContrato'=>'logobr/rechazoSubContrato.php',
					  'rechazoAnexoSubContrato'=>'logobr/rechazoAnexoSubContrato.php',
					  'comentarioSubContrato'=>'logobr/comentarioSubContrato.php',
					  'nuevoEstadoDePago'=>'logobr/nuevoEstadoDePago.php',
					  'estadosPagoSubContrato'=>'logobr/estadosPagoSubContrato.php',
					  'rechazoEstadoPago'=>'logobr/rechazoEstadoPago.php',
					  'comentarioEstadoPago'=>'logobr/comentarioEstadoPago.php',
					  'modificarEstadoDePago'=>'logobr/modificarEstadoDePago.php',
					  'informeCopreFinal2'=>'logobr/informeCopreFinal2.php',
					  'ingresoAnexoSubcontratoDetalle'=>'logobr/ingresoAnexoSubcontratoDetalle.php',
					  'detalleExaminarManoObraPersonalSup'=>'logobr/detalleExaminarManoObraPersonalSup.php',
					  'avancePartidaProyeccion'=>'logobr/avancePartidaProyeccion.php',
					  'inventarioRegularizar'=>'logobr/inventarioRegularizar.php',
					  'rechazoControlInventario'=>'logobr/rechazoControlInventario.php',
					  'editarFechaArriendoControl'=>'logobr/editarFechaArriendoControl.php',
					  'editarCajaChica'=>'logobr/editarCajaChica.php',
					  'AnexoSubContrato'=>'logobr/anexoSubContrato.php', 
					  'comentarioAnexoSubContrato'=>'logobr/comentarioAnexoSubContrato.php',  
					  'comentarioVisacionMovimientoBodega'=>'logobr/comentarioVisacionMovimientoBodega.php',
					  'eliminarRecurso'=>'logobr/eliminarRecurso.php',
					  'comentarioRecurso'=>'logobr/comentarioRecurso.php',
					  'modificarSubcontratoRegularizacion'=>'logobr/modificarSubcontratoRegularizacion.php',
					  'modificarDetalleArriendo'=>'logobr/modificarDetalleArriendo.php',
					  'avancePartida2'=>'logobr/avancePartida2.php',
					  'adjuntarArchivo'=>'logobr/adjuntarArchivo.php',
					  'ventanaVisarArriendo'=>'logobr/ventanaVisarArriendo.php',
					  'adjuntarManoObra'=>'logobr/adjuntarManoObra.php',
					  'tablaAjaxManoObraExcel'=>'logobr/tablaAjaxManoObraExcel.php',
					  'visarArriendoControl'=>'logobr/visarArriendoControl.php',
					  'ingresarMaterialSolicNuevo'=>'logobr/ingresarMaterialSolicNuevo.php',
					  'visarSolicitudRecursoEstado'=>'logobr/visarSolicitudRecursoEstado.php',
					  'visarSolicitudesPresupuesto'=>'logobr/visarSolicitudesPresupuesto.php',
					  'visarSolicitudObraEstado2'=>'logobr/visarSolicitudObraEstado2.php',
					  'liberarSolicitudMaterial'=>'logobr/liberarSolicitudMaterial.php'
					    );

	//rescate del contenido solicitado
	$go=$_GET['go'];
	
	//si el contenido pedido no existe lo derivo al home
	if (!$go) $go = "home";

	// Incluye contenidos para el template.
	include("contenido/".$contents[$go]);
		
	//carga del template  con el contenido correspondiente
	$smarty->assign( "contenido", $contenido);
	$smarty->assign( "script_body",$script_body);
	//CSS VENTANAS PROTOTYPE
	$smarty->assign( "default_ventanas_css",DEFAULT_VENTANAS);
	$smarty->assign( "estilo_ventanas_css",ESTILO_VENTANAS);
	//CSS
	$smarty->assign( "estilo_css", ESTILO_CSS);
	$smarty->assign( "estilo_tabla", ESTILO_TABLA);
	$smarty->assign( "paginacion_tabla", PAGINACION_TABLA);
	$smarty->assign( "validacion_css", VALIDACION_CSS);
	$smarty->assign( "calendario_css", CALENDARIO_CSS);
	$smarty->assign( "paginacion_alin_css", PAGINACION_ALIN_CSS);
	$smarty->assign( "jquery_ui_css", JQUERY_UI_CSS);
	$smarty->assign( "jquery_bootstrap_css", JQUERY_BOOTSTRAP_CSS);
	$smarty->assign( "jquery_bootstrap_min_css", JQUERY_BOOTSTRAP_MIN_CSS);
	//JS
	$smarty->assign( "funciones_sistema", FUNCIONES_SISTEMA);
	$smarty->assign( "funciones_logaba", FUNCIONES_LOGABA);
	$smarty->assign( "funciones_logpre", FUNCIONES_LOGPRE);
	$smarty->assign( "funciones_logobr", FUNCIONES_LOGOBR);
	$smarty->assign( "prototype", PROTOTYPE);
	$smarty->assign( "funciones_globales", FUNCIONES_GLOBALES);
	$smarty->assign( "jquery_ui", JQUERY_UI);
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
	//TEMPLATE
	$smarty->display('Ventanas.tpl');
	
?>
