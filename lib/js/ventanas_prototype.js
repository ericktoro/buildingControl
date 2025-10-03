// JavaScript Document Sistema de Reservas

var op = 0.2;
var op2 = 0.4;
var ver= true;
var maximizar = false;
var tops=110;
var lefts=120;
var widths=790;
var heights=350;
var className="alphacube"; 
var blurClassName="blur_os_x";

var carpeta="administrador_ventanas.php?go=" 	
	
function ventana(opcion,opcion2,opcion3,opcion4,opcion5,opcion6,opcion7,opcion8)
{
switch(opcion)
{
case 1:
  var titulo="Listado de Recursos";
  var pagina=carpeta+"reporteRecurso";
  var tops=110;
  var lefts=120;
  var widths=790;
  var heights=350;
  break 
  
case 2:
  var titulo="Listado de Detalle Presupuesto";
  var pagina=carpeta+"reportePresupuesto&id_get="+opcion2;
  var tops=110;
  var lefts=120;
  var widths=790;
  var heights=350;
  break    
  
case 3:
	  var titulo="Ingresar Capitulo";
	  var pagina=carpeta+"ingresarCapituloPresu&idPresupuesto="+opcion2;
	  var tops=110;
	  var lefts=400;
	  var widths=400;
	  var heights=350;
	  break
	  
case 4:
	  var titulo="Ingresar Capitulo Existente";
	  var pagina=carpeta+"ingresarCapituloPresuExis&idPresupuesto="+opcion2;
	  var tops=110;
	  var lefts=400;
	  var widths=400;
	  var heights=350;
	  break	  
  
case 5:
  var titulo="Ingresar Partida";
  var pagina=carpeta+"ingresarPartidaPresu&idPresupuesto="+opcion2+"&idCapitulo="+opcion3;
  var tops=110;
  var lefts=400;
  var widths=400;
  var heights=350;
  break 
  
case 6:
  var titulo="Ingresar Recurso";
  var idCap = document.getElementById('capitulo_id');
  var pagina=carpeta+"ingresaRecursosPresu&idPresupuesto="+opcion2+"&idPartida="+opcion3+"&idCapitulo="+idCap.value+"&raiz="+opcion4;
  var tops=110;
  var lefts=400;
  var widths=400;
  var heights=350;
  break 
  
case 7:
  var titulo="Ingresar Mano Obra";
  var idCap = document.getElementById('capitulo_id');
  var pagina=carpeta+"ingresaManoObraPresu&idPresupuesto="+opcion2+"&idPartida="+opcion3+"&idCapitulo="+idCap.value;
  var tops=110;
  var lefts=400;
  var widths=400;
  var heights=350;
  break   
  
case 8:
  var titulo="Ingresar Recurso";
  var idCap = document.getElementById('capitulo_id');
  var pagina=carpeta+"ingresaRecursosSubPresu&idPresupuesto="+opcion2+"&idPartida="+opcion3+"&idCapitulo="+idCap.value+"&idRecursoPadreUnica="+opcion4+"&raiz="+opcion5;
  var tops=110;
  var lefts=400;
  var widths=400;
  var heights=350;
  break   
  
case 9:
	  var titulo="Ingresar Partida Existente";
	  var pagina=carpeta+"ingresarPartidaPresuExis&idPresupuesto="+opcion2+"&idCapitulo="+opcion3;
	  var tops=110;
	  var lefts=400;
	  var widths=400;
	  var heights=350;
	  break   
	  
case 10:
	  var titulo="Ordenar Capitulos";
	  var pagina=carpeta+"ordenarCapitulo&idPresupuesto="+opcion2;
	  var tops=110;
	  var lefts=400;
	  var widths=400;
	  var heights=350;
	  break
	  
case 11:
	  var titulo="Ingresar Sub Partida Existente";
	  var idCap = document.getElementById('capitulo_id');
	  var pagina=carpeta+"ingresaRecursosSubPresuExis&idPresupuesto="+opcion2+"&idPartida="+opcion3+"&idCapitulo="+idCap.value+"&idRecursoPadreUnica="+opcion4+"&raiz="+opcion5;
	  var tops=110;
	  var lefts=400;
	  var widths=400;
	  var heights=350;
	  break  	  
	  
case 12:
	  var titulo="Detalle Presupuesto";
	  var pagina=carpeta+"mantenedorPresupuesto&id_get="+opcion2;
	  var tops=110;
	  var lefts=120;
	  var widths=790;
	  var heights=350;
	  break 
	  
case 13:
	  var titulo="Ingresar Fechas";
	  var pagina=carpeta+"solicitudMaterialesFechas&id_get="+opcion2;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=340;
	  break 
	  
case 14:
	  var titulo="Materiales Referidos";
	  var pagina=carpeta+"materialesReferidos&id_get="+opcion2+"&idPresupuestoRecurso="+opcion3+"&raiz="+opcion4+"&obra="+opcion5;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=340;
	  break 	
	  
case 15:
	  var titulo="Ingresar Recurso";
	  var pagina=carpeta+"ingresarMaterialSolic&raiz="+opcion2+"&idPartida="+opcion3;
	  var tops=110;
	  var lefts=400;
	  var widths=400;
	  var heights=350;
	  break 	  
	  
case 16:
	  var titulo="Detalle Solicitud";
	  var pagina=carpeta+"detalleSolicitudMaterial&id_get="+opcion2;
	  var tops=110;
	  var lefts=170;
	  var widths=790;
	  var heights=350;
	  break 	  
	  
case 17:
	  var titulo="Fechas Solicitud";
	  var pagina=carpeta+"solicitudMaterialesFechasVisar&id_get="+opcion2;
	  var tops=20;
	  var lefts=210;
	  var widths=350;
	  var heights=250;
	  break 	 
	  
case 18:
	  var titulo="Visar Solicitud";
	  var pagina=carpeta+"visarSolicitudObraEstado&id_get="+opcion2+"&estado="+opcion3+"&usuario="+opcion4;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=340;
	  break 	  
	  
case 19:
	  var titulo="Asignar Solicitud(es)"; 
	  var pagina=carpeta+"asignarSolicitud&registros="+opcion2;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=340;
	  break 	
	  
case 20:
	  var titulo="Comentarios Solicitud";
	  var pagina=carpeta+"comentariosSolicitud&id_get="+opcion2;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=340;
	  break	  
	  
case 21:
	  var titulo="Detalle Proceso de Compra";
	  var pagina=carpeta+"detalleProcesoCompra&id_get="+opcion2;
	  var tops=110;
	  var lefts=120;
	  var widths=790;
	  var heights=350;
	  break	  
	  
case 22:
	  var titulo="Comentarios Solicitud";
	  var pagina=carpeta+"comentariosSolicitud&id_get="+opcion2;
	  var tops=20;
	  var lefts=170;
	  var widths=440;
	  var heights=260;
	  break	 	
	  
case 23:
	  var titulo="Cotizacion de Material(es)";
	  var pagina=carpeta+"cotizacionMateriales&id_get="+opcion2;
	  var tops=110;
	  var lefts=20;
	  var widths=890;
	  var heights=350;
	  break	  
	  
case 24:
	  var titulo="Unidad Medida Secundaria";
	  var pagina=carpeta+"agregarUnidadMedida&id_get="+opcion2+"&idProceso="+opcion3+"&idSolicitudMaterial="+opcion4+"&idUsuario="+opcion5;
	  var tops=20;
	  var lefts=470;
	  var widths=250;
	  var heights=260;
	  break
	  
case 25:
	  var titulo="Agregar Proveedor";
	  var pagina=carpeta+"agregarProveedor&id_get="+opcion2;
	  var tops=20;
	  var lefts=70;
	  var widths=650;
	  var heights=290;
	  break	 
	  
case 26:
	  var titulo="Mail Proveedor";
	  var idProveedors = document.getElementById('idProveedor');
	  var pagina=carpeta+"agregarMailProveedor&idProceso="+opcion2+"&idProveedor="+idProveedors.value;
	  var tops=20;
	  var lefts=470;
	  var widths=250;
	  var heights=200;
	  break	  
	  
case 27:
	  var titulo="Generar Correos";
	  var pagina=carpeta+"asignarMailProveedor&idProceso="+opcion2;
	  var tops=20;
	  var lefts=400;
	  var widths=320;
	  var heights=260;
	  break	  
	  
case 28:
	  var titulo="Ingresar Cotizacion de Material(es)";
	  var pagina=carpeta+"ingresarCotizacionMateriales&id_get="+opcion2;
	  var tops=20;
	  var lefts=15;
	  var widths=1170;	  
	  var heights=600;
	  break	  	  
	  
case 29:
	  var titulo="Ingresar Detalle Cotizacion de Material";
	  var pagina=carpeta+"ingresarDetalleCotizacionMateriales&idRecurso="+opcion2+"&idProceso="+opcion3+"&idSolicitudMaterial="+opcion4+"&idUsuario="+opcion5+"&cantidad="+opcion6+"&uMedida="+opcion7;
	 
	 var altura = opcion8 * 35;
	 
	  var tops=altura;
	  var lefts=250;
	  var widths=550;	  
	  var heights=350;
	  break	  
	  
case 30:
	  var titulo="Unidad Medida Secundaria";
	  var pagina=carpeta+"agregarUnidadMedida&id_get="+opcion2+"&idProceso="+opcion3+"&idSolicitudMaterial="+opcion4+"&idUsuario="+opcion5+"&opcion="+opcion6;
	  var tops=5;
	  var lefts=70;
	  var widths=250;
	  var heights=260;
	  break	
	  
case 31:
	  var titulo="Ver Cotizaciones del Proceso de Compra N: "+opcion2;
	  var pagina=carpeta+"cotizacionesGeneradas&id_get="+opcion2;
	  var tops=110;
	  var lefts=20;
	  var widths=1000;	  
	  var heights=450;
	  break		  
	  
case 32:
	  var titulo="Ver Cotizacion de Material(es)";
	  var pagina=carpeta+"verCotizacionMateriales&id_get="+opcion2+"&cotizacion_id="+opcion3+"&opcion="+opcion4;
	  var tops=10;
	  var lefts=10;
	  var widths=950;	  
	  var heights=400;
	  break	  
	  
case 33:
	  var titulo="Analisis de Compra";
	  var pagina=carpeta+"analisisDeCompra&id_get="+opcion2;
	  var tops=110;
	  var lefts=20;
	  var widths=890;	  
	  var heights=350;
	  var maximizar= true;
	  break
	  
case 34:
	  var titulo="Analisis de Compra";
	  var pagina=carpeta+"analisisDeCompraVer&id_get="+opcion2;
	  //alert(pagina);
	  var tops=110;
	  var lefts=20;
	  var widths=890;	  
	  var heights=350;
	  var maximizar= true;
	  break	  
	  
case 35:
	  var titulo="Orden de Compra";
	  var pagina=carpeta+"ordenDeCompra&id_get="+opcion2;
	  var tops=110;
	  var lefts=300;
	  var widths=480;	  
	  var heights=280;
	  break	  	  
	  
case 36:
	  var titulo="Modificar Detalle Cotizacion de Material";
	  var pagina=carpeta+"modificarDetalleCotizacionMateriales&idRecurso="+opcion2+"&idProceso="+opcion3+"&idSolicitudMaterial="+opcion4+"&idUsuario="+opcion5+"&idCotizacion="+opcion6;
	  
	  var altura = opcion7 * 45;
	 
	  var tops=altura;
	  var lefts=340;
	  var widths=400;	  
	  var heights=300;
	  break	  
	  
case 37:
	  var titulo="Detalle Pedido Bodega";
	  var idTipoMovimiento = document.getElementById('tipomovimiento_id');
	  var pagina=carpeta+"agregarDetallePedidoBodega&nombreUsuario="+opcion2+"&obra="+opcion3+"&opcion="+opcion4+"&opPrecio="+opcion5+"&idTipoMovimiento="+idTipoMovimiento.value;
	  var tops=210;
	  var lefts=250;
	  var widths=500;
	  var heights=340;
	  break	  

case 38:
	  var titulo="Ver Programacion Entrega";
	  var pagina=carpeta+"verProgramacionEntrega&idDetalleSolicitudMaterial="+opcion2;
	  var tops=310;
	  var lefts=320;
	  var widths=400;
	  var heights=300;
	  break
	  
case 39:
	  var titulo="Ver Observacion";
	  var pagina=carpeta+"verObservacion&idSolicitudMaterial="+opcion2;
	  var tops=310;
	  var lefts=320;
	  var widths=400;
	  var heights=300;
	  break 	
	  
case 40:
	  var titulo="Ver Bitacora";
	  var pagina=carpeta+"verBitacora&idDetalleSolicitudMaterial="+opcion2;
	  var tops=310;
	  var lefts=220;
	  var widths=550;
	  var heights=300;
	  break 
	  
case 41:
	  var titulo=opcion2;
	  var pagina=carpeta+"avancePartida&idPartida="+opcion3+"&pagina="+opcion4;
	  var tops=210;
	  var lefts=300;
	  var widths=480;
	  var heights=300;
	  break 	  
	  
case 42:
	  var titulo="Modificar Analisis de Compra";
	  var pagina=carpeta+"analisisDeCompraMod&id_get="+opcion2;
	  var tops=110;
	  var lefts=20;
	  var widths=890;	  
	  var heights=350;
	  var maximizar= true;
	  break	 
	  
case 43:
	  var titulo="Fechas Solicitud";
	  var pagina=carpeta+"verProgramacionEntrega&idDetalleSolicitudMaterial="+opcion2;
	  var tops=220;
	  var lefts=410;
	  var widths=350;
	  var heights=250;
	  break 	  
	  
case 44:
	  var titulo="Mano Obra";
	  var pagina=carpeta+"operacionManoObra&personal_nif="+opcion2+"&pagina="+opcion3+"&fecha="+opcion4+"&idManoObra="+opcion5+"&turno="+opcion6+"&obra="+opcion7;
	  var tops=220;
	  var lefts=310;
	  var widths=450;
	  var heights=250;
	  break 	 
	  
case 45:
	  var titulo="PDF";
	  var pagina=carpeta+"imprimirFolio&id_get="+opcion2;
	  var tops=110;
	  var lefts=300;
	  var widths=450;	  
	  var heights=250;
	  break	  	
	  
case 46:
	  var titulo="Buscar Proveedor";
	  var pagina=carpeta+"buscarProveedor";
	  var tops=110;
	  var lefts=290;
	  var widths=600;	  
	  var heights=350;
	  break	  	 
	  
case 47:
	  var titulo="Modificar Detalle";	  
	  var div6 = document.getElementById('tipomovimiento_id');
	  var pagina=carpeta+"modificarDetalleIngresoMovBod&id_get="+opcion2+"&tipo="+div6.value;
	//  alert(pagina);
	  var tops=210;
	  var lefts=290;
	  var widths=470;	  
	  var heights=300;
	  break	 	  
	  
case 48:
	  var titulo="Ingresar Arriendo";
	  var pagina=carpeta+"ingresarArriendo";
	  var tops=110;
	  var lefts=290;
	  var widths=470;	  
	  var heights=350;
	  break	 
	  
case 49:
	  var titulo="Comentario Solicitud Material";
	  var pagina=carpeta+"comentarioSolicitudMaterial&id_get="+opcion2;
	  var tops=110;
	  var lefts=290;
	  var widths=470;	  
	  var heights=350;
	  break	 	  
	  
case 50:
	  var titulo="Ingresar Regularizacion";
	  var pagina=carpeta+"ingresarSubContrato";
	  var tops=110;
	  var lefts=290;
	  var widths=650;	  
	  var heights=400;
	  break
	  
case 51:
	  var titulo="Ingresar Estado de Pago";
	  var pagina=carpeta+"ingresarEstadoDePago&idSubContratoPartida="+opcion2;
	  var tops=110;
	  var lefts=290;
	  var widths=450;	  
	  var heights=220;
	  break
	  
case 52:
	  var titulo="Ingresar Estado de Pago";
	  var pagina=carpeta+"ingresarEstadoDePago2&idSubContratoPartida="+opcion2;
	  var tops=210;
	  var lefts=290;
	  var widths=450;	  
	  var heights=220;
	  break
	  
case 53:
	  var titulo="Materiales";
	  var pagina=carpeta+"copreMaterial&idPartida="+opcion2+"&fecha="+opcion3;
	  var tops=100;
	  var lefts=100;
	  var widths=850;	  
	  var heights=350;
	  break	  
	  
case 54:
	  var titulo="SubContrato";
	  var pagina=carpeta+"copreSubcontrato&idPartida="+opcion2+"&fecha="+opcion3;
	  var tops=100;
	  var lefts=100;
	  var widths=850;	  
	  var heights=350;
	  break	  
	  
case 55:
	  var titulo="Arriendos & Otros Gastos";
	  var pagina=carpeta+"copreArriendos&idPartida="+opcion2+"&fecha="+opcion3;
	  var tops=100;
	  var lefts=100;
	  var widths=850;	  
	  var heights=350;
	  break	  
	  
case 56:
	  var titulo="Mano de Obra";
	  var pagina=carpeta+"copreManoObra&idPartida="+opcion2+"&fecha="+opcion3;
	  var tops=100;
	  var lefts=100;
	  var widths=850;	  
	  var heights=350;
	  break	  
	  
case 57:
	  var titulo="Chat";
	  var pagina=carpeta+"chatPrivado&usuarioId="+opcion2;
	  var tops=110;
	  var lefts=650;
	  var widths=250;	  
	  var heights=350;
	  break	
	  
case 58:
	  var titulo="Prestamo";
	  var pagina=carpeta+"coprePrestamo&idProyecto="+opcion2+"&idProyectoDestino="+opcion3;
	  var tops=100;
	  var lefts=100;
	  var widths=850;	  
	  var heights=350;
	  break	  
	  
case 59:
	  var titulo="Cierre Copre";
	  var pagina=carpeta+"copreCierre&idCoprePeriodo="+opcion2+"&idCoprePeriodo2="+opcion3;
	  var tops=100;
	  var lefts=200;
	  var widths=550;  
	  var heights=350;
	  break
	  
case 60:
	  var titulo="Comentario"; 
	  var pagina=carpeta+"verComentarioEliminacion&idDetalleSolicitudMaterial="+opcion2;
	  var tops=210;
	  var lefts=220;
	  var widths=550;
	  var heights=300;
	  break 
	  
case 61:
	  var titulo="Edicion Movimiento Bodega";
	  var pagina=carpeta+"editarMovimientoBodega&idMovimientoBodega="+opcion2+"&pagina="+opcion3;
	  var tops=210;
	  var lefts=20;
	  var widths=900;
	  var heights=450;
	  break 
	  
case 62:
	  var titulo="Mano de Obra";
	  var pagina=carpeta+"examinadorDetalleManoObra&nif="+opcion2+"&periodoInicial="+opcion3+"&periodoActual="+opcion4+"&obra="+opcion5;
	  var tops=110;
	  var lefts=20;
	  var widths=900;
	  var heights=400;
	  break 
	  
case 63:
	  var titulo="Modificar Orden de Compra";
	  var pagina=carpeta+"modificarOrdenDeCompra&id_get="+opcion2;
	  var tops=110;
	  var lefts=110;
	  var widths=860;	  
	  var heights=300;
	  break	  
	  
case 64:
	  var titulo="Re Asignar Solicitud";
	  var pagina=carpeta+"reAsignarSolicitud&id_get="+opcion2;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=200;
	  break 	
	  
case 65:
	  var titulo="Edicion Movimiento Bodega";
	  var pagina=carpeta+"editarMovimientoBodegaMatPar&idMovimientoBodega="+opcion2+"&pagina="+opcion3;
	  var tops=110;
	  var lefts=20;
	  var widths=950;
	  var heights=400;
	  break 
	  
case 66:
	  var titulo="Ingresar Arriendo";
	  var pagina=carpeta+"ingresarArriendoFinal";
	  var tops=110;
	  var lefts=290;
	  var widths=600;	  
	  var heights=400;
	  break	 
	  
case 67:
	  var titulo="Terminar Arriendo";
	  var pagina=carpeta+"terminarArriendo&idArriendo="+opcion2;
	  var tops=110;
	  var lefts=290;
	  var widths=570;	  
	  var heights=400;
	  break	
	  
case 68:
	  var titulo="Solicitud de Extension de Arriendo";
	  var pagina=carpeta+"solicitarExtensionArriendo&idArriendo="+opcion2;
	  var tops=110;
	  var lefts=290;
	  var widths=570;	  
	  var heights=400;
	  break	
	  
case 69:
	  var titulo="Comentario Solicitud";
	  var pagina=carpeta+"comentarioSolicitarExtensionArriendo&idArriendoSolicitud="+opcion2;
	  var tops=110;
	  var lefts=290;
	  var widths=350;	  
	  var heights=250;
	  break
	  
case 70:
	  var titulo="Solicitud Extension de Arriendo";
	  var pagina=carpeta+"generarExtensionArriendo&idArriendoSolicitud="+opcion2;
	  var tops=110;
	  var lefts=390;
	  var widths=400;	  
	  var heights=300;
	  break	 
	  
case 71:
	  var titulo="Modificar Detalle Cotizacion de Material";
	  var pagina=carpeta+"modificarDetalleCotizacionMaterialesArr&idRecurso="+opcion2+"&idProceso="+opcion3+"&idSolicitudMaterial="+opcion4+"&idUsuario="+opcion5+"&idCotizacion="+opcion6+"&idSolicitudArriendo="+opcion7;
	  var tops=110;
	  var lefts=340;
	  var widths=400;	  
	  var heights=300;
	  break	  
	  
case 72:
	  var titulo="Detalle SubContrato";
	  var pagina=carpeta+"agregarDetalleSubContrato";
	  var tops=210;
	  var lefts=350;
	  var widths=450;
	  var heights=340;
	  break	  	
	  
case 73:
	  var titulo="Sub Contrato";
	  var pagina=carpeta+"subContratoImprimir&id_get="+opcion2;
	  var tops=110;
	  var lefts=300;
	  var widths=450;	  
	  var heights=250;
	  break	  
	  
case 74:
	  var titulo="Documentacion SubContrato";
	  var pagina=carpeta+"documentacionSubContrato&id_get="+opcion2+"&opcion="+opcion3;
	  var tops=110;
	  var lefts=200;
	  var widths=550;	  
	  var heights=350;
	  break	 

case 75:
	  var titulo="Rechazar Sub Contrato";
	  var pagina=carpeta+"rechazoSubContrato&idSubContrato="+opcion2+"&nombreUsuario="+opcion3+"&estado="+opcion4+"&visacion="+opcion5+"&pagina="+opcion6;
	  var tops=110;
	  var lefts=390;
	  var widths=400;	  
	  var heights=300;
	  break	 
	  
case 76:
	  var titulo="Comentarios";
	  var pagina=carpeta+"comentarioSubContrato&idSubContrato="+opcion2;
	  var tops=110;
	  var lefts=200;
	  var widths=550;	  
	  var heights=350;
	  break	
	  
case 77:
	  var titulo="Estados de Pago";
	  var pagina=carpeta+"estadosPagoSubContrato&idSubContrato="+opcion2;
	  var tops=110;
	  var lefts=10;
	  var widths=1020;	  
	  var heights=400;
	  break	
	  
case 78:
	  var titulo="Nuevo Estado de Pago";
	  var pagina=carpeta+"nuevoEstadoDePago&idSubContrato="+opcion2;
	  var tops=110;
	  var lefts=10;
	  var widths=1000;	  
	  var heights=350;
	  break	
	  
case 79:
	  var titulo="Rechazar Estado de Pago";
	  var pagina=carpeta+"rechazoEstadoPago&idEstadoPago="+opcion2+"&nombreUsuario="+opcion3+"&estado="+opcion4+"&visacion="+opcion5+"&pagina="+opcion6;
	  var tops=110;
	  var lefts=390;
	  var widths=400;	  
	  var heights=300;
	  break	 
	  
case 80:
	  var titulo="Comentarios";
	  var pagina=carpeta+"comentarioEstadoPago&idEstadoPago="+opcion2;
	  var tops=10;
	  var lefts=200;
	  var widths=550;	  
	  var heights=350;
	  break	
	  
case 81:
	  var titulo="Modificar Estado de Pago";
	  var pagina=carpeta+"modificarEstadoDePago&idEstadoPago="+opcion2;
	  var tops=7;
	  var lefts=2;
	  var widths=1000;	  
	  var heights=350;
	  break	
	  
case 82:
	  var titulo="Modificar Detalle Subcontrato";
	  var pagina=carpeta+"ingresoAnexoSubcontratoDetalle&idDetalleSubcontrato="+opcion2+"&subcontrato_id="+opcion3;
	  var tops=150;
	  var lefts=250;
	  var widths=450;
	  var heights=340;
	  break	
	  
case 83:
	  var titulo="Detalle Mano de Obra";
	  var pagina=carpeta+"detalleExaminarManoObraPersonalSup&personal_nif="+opcion2+"&fechaIngreso="+opcion3;
	  var tops=150;
	  var lefts=250;
	  var widths=650;
	  var heights=340;
	  break	
	  
case 84:
	  var titulo="Deshabilitar Proceso de Compra";
	  var pagina=carpeta+"comentarioDeshabilitarProcesoCompra&procesocompra_id="+opcion2;
	  var tops=150;
	  var lefts=400;
	  var widths=550;	  
	  var heights=350;
	  break	
	  
case 85:
	  var titulo="Modificar O.C - Facturar A:";
	  var pagina=carpeta+"facturarA&ordencompra_id="+opcion2;
	  var tops=150;
	  var lefts=400;
	  var widths=550;	  
	  var heights=350;
	  break
	  
case 86:
	  var titulo="Ticket de Soporte";
	  var pagina="../incidencias/administrador_ventanas.php?go=listadoSoporte&opcion2="+opcion2;
	  var tops=110;
	  var lefts=20;
	  var widths=1200;
	  var heights=450;
	  break 
	  
case 87:
	  var titulo=opcion2;
	  var pagina=carpeta+"avancePartidaProyeccion&idPartida="+opcion3+"&listar="+opcion4;
	  var tops=210;
	  var lefts=300;
	  var widths=480;
	  var heights=300;
	  break 
	  
case 88:
	  var titulo="Regularizar Inventario";
	  var pagina=carpeta+"inventarioRegularizar&recurso_codigo="+opcion2+"&idInventario="+opcion3;
	  var tops=210;
	  var lefts=300;
	  var widths=600;
	  var heights=300;
	  break 
	  
case 89:
	  var titulo="Rechazar Control de Inventario";
	  var pagina=carpeta+"rechazoControlInventario&idInventario="+opcion2+"&idUsuario="+opcion3+"&visacion="+opcion4;
	  var tops=110;
	  var lefts=390;
	  var widths=400;	  
	  var heights=300;
	  break	
	  
case 90:
	  var titulo="Buscar Proveedor";
	  var pagina=carpeta+"buscarProveedor";
	  var tops=10;
	  var lefts=20;
	  var widths=470;	  
	  var heights=300;
	  break	  
	  
case 91:
	  var titulo="Editar Fecha Control Arriendo";
	  var pagina=carpeta+"editarFechaArriendoControl&arriendo_control="+opcion2+"&arriendo_id="+opcion3;
	  var tops=400;
	  var lefts=300;
	  var widths=500;
	  var heights=300;
	  break  
	  
case 92:
	  var titulo="Edicion Caja Chica";
	  var pagina=carpeta+"editarCajaChica&idCajaChica="+opcion2+"&pagina="+opcion3;
	  var tops=110;
	  var lefts=200;
	  var widths=600;
	  var heights=400;
	  break 
	  
case 93: 
	  var titulo="Videos";
	  var pagina=carpeta+"videos&nombreVideo="+opcion2;
	  var tops=110;
	  var lefts=200;
	  var widths=600;
	  var heights=380;
	  break 
case 94: 
	  var titulo="Anexo Sub Contrato";
	  var pagina=carpeta+"AnexoSubContrato&idSubContrato="+opcion2;
	  var tops=110;
	  var lefts=300;
	  var widths=700;
	  var heights=250;
	  break 	
case 95: 
	  var titulo="Rechazo Visacion Anexo Sub Contrato";
	  var pagina=carpeta+"rechazoAnexoSubContrato&idSubContrato="+opcion2+"&nombreUsuario="+opcion3+"&pagina="+opcion4;
	  var tops=110;
	  var lefts=300;
	  var widths=700;
	  var heights=250;
	  break 	
	  
case 96:
	  var titulo="Comentarios";
	  var pagina=carpeta+"comentarioAnexoSubContrato&idSubContrato="+opcion2;
	  var tops=110;
	  var lefts=200;
	  var widths=550;	  
	  var heights=350;
	  break	
	  
case 97:

	  var usuario = document.getElementById('user');
	  var obra = document.getElementById('idObra');	
	  var titulo="Comentarios";
	  var pagina=carpeta+"comentarioVisacionMovimientoBodega&tipoVisacion="+opcion2+'&idMovimientoBodega='+opcion3+'&idObra='+obra.value+'&idUsuario='+usuario.value;
	  var tops=110;
	  var lefts=200;
	  var widths=550;	  
	  var heights=350;
	  break	
	  
case 98:
	  var titulo="Editar Observaciones";
	  var pagina=carpeta+"editarObservacionesOrdenCompra&ordenCompra="+opcion2;
	  var tops=110;
	  var lefts=200;
	  var widths=550;	  
	  var heights=350;
	  break	
	  
case 99:
	  var titulo="Cambiar Recurso";
	  var pagina=carpeta+"cambiarRecurso&detalle_solicitud_id="+opcion2+'&idProceso='+opcion3;
	  var tops=110;
	  var lefts=200;
	  var widths=650;	  
	  var heights=400;
	  break   

case 100:
	  var titulo="Anular Proceso de Compra";
	  var pagina=carpeta+"comentarioDeshabilitarProcesoCompraAnular&procesocompra_id="+opcion2;
	  var tops=150;
	  var lefts=400;
	  var widths=550;	  
	  var heights=350;
	  break		
	  
case 101:
	  var titulo="Deshabilitar Recurso";
	  var pagina=carpeta+"deshabilitarRecurso&procesocompra_id="+opcion2+"&detalle_solicitud_id="+opcion3;
	  var tops=30;
	  var lefts=120;
	  var widths=550;	  
	  var heights=250;
	  break	    
	  
case 102:
	  var titulo="Detalle Recurso";
	  var pagina=carpeta+"eliminarRecurso&solicitud_id="+opcion2+"&estado="+opcion3;
	  var tops=150;
	  var lefts=350;
	  var widths=700;	  
	  var heights=500;
	  break	 
	    
case 103:
	  var titulo="Comentario";
	  var pagina=carpeta+"comentarioRecurso&solicitudmaterial_id="+opcion2+"&detallesolicitudmaterial_id="+opcion3+"&recurso_nombre="+opcion4+"&detallesolicitudmaterial_cantidad="+opcion5;
	  var tops=80;
	  var lefts=100;
	  var widths=500;	  
	  var heights=350;
	  break	 	
case 104:
	  var titulo="Nuevo Recurso";
	  var pagina=carpeta+"ingresarRecursoNuevo";
	  var tops=150;
	  var lefts=350;
	  var widths=700;	  
	  var heights=500;
	  break	 
case 105:
	  var titulo="Modificar Detalle Cotizacion";
	  var pagina=carpeta+"modificarDetalleCotizacion&recurso_id="+opcion2+'&idProceso='+opcion3;
	  var tops=80;
	  var lefts=200;
	  var widths=600;	  
	  var heights=400;
	  break	 
case 106:
	  var titulo="Modificar Subcontrato";
	  var pagina=carpeta+"modificarSubcontratoRegularizacion&subcontrato_id="+opcion2;
	  var tops=80;
	  var lefts=350;
	  var widths=600;	  
	  var heights=400;
	  break	 	  
	  
case 107:
	  var titulo="Modificar Arriendo";
	  var pagina=carpeta+"modificarDetalleArriendo&arriendo_id="+opcion2;
	  var tops=80;
	  var lefts=350;
	  var widths=600;	  
	  var heights=400;
	  break			
	  
case 108:
	  var titulo=opcion2;
	  var pagina=carpeta+"avancePartida2&idPartida="+opcion3+"&pagina="+opcion4;
	  var tops=210;
	  var lefts=300;
	  var widths=480;
	  var heights=300;
	  break 	 
	  
case 109:
	  var titulo="Comentario Visacion Presupuesto";
	  var pagina=carpeta+"comentarioVisacionPresupuesto&id_get="+opcion2;
	  var tops=110;
	  var lefts=290;
	  var widths=470;	  
	  var heights=350;
	  break	 	 
	  
case 110:
	  var titulo="Aprobar Presupuesto";
	  var pagina=carpeta+"aprobarVisacionPresupuesto&id_get="+opcion2+"&perfilCodigo="+opcion3;
	  var tops=110;
	  var lefts=290;
	  var widths=470;	  
	  var heights=350;
	  break	 
	  
case 111:
	  var titulo="Rechazar Presupuesto";
	  var pagina=carpeta+"rechazarVisacionPresupuesto&id_get="+opcion2+"&perfilCodigo="+opcion3;
	  var tops=110;
	  var lefts=290;
	  var widths=470;	  
	  var heights=350;
	  break	 
	  
case 112:
	  var titulo="Visar Arriendo";
	  var pagina=carpeta+"ventanaVisarArriendo&arriendoControlId="+opcion2+"&arriendoId="+opcion3+"&perfilId="+opcion4;
	  var tops=300;
	  var lefts=700;
	  var widths=500;
	  var heights=140;
	  break	

case 113:
	  var titulo="Solicitar Recurso";
	  var pagina=carpeta+"ingresarMaterialSolicNuevo&raiz="+opcion2+"&idPartida="+opcion3;
	  var tops=110;
	  var lefts=400;
	  var widths=400;
	  var heights=350;
	  break   

case 114:
	  var titulo="Visar Solicitud de Recurso";
	  var pagina=carpeta+"visarSolicitudRecursoEstado&id_get="+opcion2+"&estado="+opcion3+"&usuario="+opcion4;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=340;
	  break 

case 115:
	  var titulo="Visar Solicitudes de Recursos";
	  var pagina=carpeta+"visarSolicitudesPresupuesto&id_get="+opcion2+"&estado="+opcion3;
	  var tops=110;
	  var lefts=360;
	  var widths=440;
	  var heights=340;
	  break 

case 116:
	  var titulo="Visar Solicitud";
	  var pagina=carpeta+"visarSolicitudObraEstado2&id_get="+opcion2+"&estado="+opcion3+"&usuario="+opcion4;
	  var tops=110;
	  var lefts=170;
	  var widths=790;
	  var heights=350;
	  break 

case 117:
	  var titulo="Liberar Solicitud";
	  var pagina=carpeta+"liberarSolicitudMaterial&id_get="+opcion2+"&usuario="+opcion3;
	  var tops=110;
	  var lefts=170;
	  var widths=790;
	  var heights=350;
	  break 	  

}

   // lefts = (screen.width-450)/2
   // tops= (screen.height-450)/2

//opcion = new Window('opcion', {className: $className, blurClassName: $blurClassName, title: titulo, top:tops, left:lefts, width:widths, height:heights, url: pagina, showEffectOptions: {duration:op}, hideEffectOptions: {duration:op2}, showEffect:Effect.Grow, hideEffect: Effect.Shrink }) 
win = new Window('ventana', {className: "alphacube", blurClassName: "blur_os_x", destroyOnClose: true, recenterAuto:true, url: pagina, maximizable: true, title: titulo, top:tops, left:lefts, width:widths, height:heights, zIndex:50,  showEffectOptions: {duration:op}, hideEffectOptions: {duration:op2}, showEffect:Effect.Grow, hideEffect: Effect.Shrink })
//win.getContent().update("<iframe width='190' height='120' src='"+pagina+"'></iframe><a onClick='Javascript:win.close();'>cerrar</a>"); 
win.show(ver); 

//win.refresh();
}

function ventanaDialogos(mensaje){
	
opcion2=Dialog.alert(mensaje, 
			 {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			 height:100, okLabel: "Cerrar", ok:function(win) { return true; }}); 
opcion2.show(); 
opcion2.refresh();

}


function popup(alto,ancho){
	var div = document.getElementById('copreqperiodo_id');
	var div2 = document.getElementById('copreqperiodo_id2');
	var url = 'administrador_ventanas.php?go=informeCopre2&copreqperiodo_id='+div.value+
	'&copreqperiodo_id2='+div2.value+'&accion=dameLaTabla'; 
			window.open(url,null,"height="+alto+",width="+ancho+",status=yes,toolbar=no,menubar=no,location=no,resizable=yes,scrollbars=no");	
}

function popup2(alto,ancho){
	var div = document.getElementById('copreqperiodo_id');
	var div2 = document.getElementById('copreqperiodo_id2');
	var url = 'administrador_ventanas.php?go=informeCopreFinal2&copreqperiodo_id='+div.value+
	'&copreqperiodo_id2='+div2.value+'&accion=dameLaTabla'; 
			window.open(url,null,"height="+alto+",width="+ancho+",status=yes,toolbar=no,menubar=no,location=no,resizable=yes,scrollbars=no");	
}


function ventanaDialegs(){

opcion=Dialog.confirm("Desea Cambiar la Cantidad ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs2(idSubContrato,idUsuario,estado,visacion,pagina){

opcion=Dialog.confirm("Esta Seguro que desea enviar a Visar ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { visarSubContrato(idSubContrato,idUsuario,estado,visacion,pagina); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs3(idSubContrato,idUsuario,estado,visacion,pagina){

opcion=Dialog.confirm("Esta Seguro que desea aprobar SubContrato ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { visarSubContratoG(idSubContrato,idUsuario,estado,visacion,pagina); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs4(idEstadoPago,idUsuario,estado,visacion,pagina){

opcion=Dialog.confirm("Esta Seguro que desea aprobar Estado de Pago ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { visarEstadoPago(idEstadoPago,idUsuario,estado,visacion,pagina); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs5(idEstadoPago,idUsuario,estado,visacion,pagina){

opcion=Dialog.confirm("Esta Seguro que desea aprobar Estado de Pago ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { visarEstadoPagoProf(idEstadoPago,idUsuario,estado,visacion,pagina); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs6(idSubContrato,pagina){

opcion=Dialog.confirm("Esta Seguro que desea eliminar Subcontrato ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { eliminarSubcontratoF(idSubContrato,pagina); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs7(idInventario,nombreUsuario){

opcion=Dialog.confirm("Esta Seguro que desea Finalizar el Control de Inventario ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { terminoRegularInventario(idInventario,nombreUsuario); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs8(idInventario,idUsuario,visacion){

opcion=Dialog.confirm("Esta Seguro que desea aprobar el Control de Inventario ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { visarControlInventario(idInventario,idUsuario,visacion); return true;} }); 	
opcion.show(); 
opcion.refresh()
}


function ventanaDialegs9(ordencompra_id,idUsuario,opcion2){

opcion=Dialog.confirm("Esta Seguro que desea Cancelar la O.C. ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { cancelarOCompra(ordencompra_id,idUsuario,opcion2); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs10(cajachica,pagina){

opcion=Dialog.confirm("Esta Seguro que desea Eliminar el Registro ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { eliminarCajaChica(cajachica,pagina); return true;} }); 	
opcion.show(); 
opcion.refresh()
}


function ventanaDialegs11(movimientobodega_id,pagina,nombreUsuario){

opcion=Dialog.confirm("Esta Seguro que desea Eliminar el Registro ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { borrarMovimientoBodega(movimientobodega_id,pagina,nombreUsuario); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs12(idOperacion,nombreUsuario,numero){

opcion=Dialog.confirm("Esta Seguro que desea Actualizar el Registro ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { actualizarFacturaEstadoPago(idOperacion,nombreUsuario,numero); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs13(idSubContrato,idUsuario,estado,pagina){

opcion=Dialog.confirm("Esta Seguro que desea enviar a Visar ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { visarAnexoSubContrato(idSubContrato,idUsuario,estado,pagina); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs14(idPresupuesto,estado){

opcion=Dialog.confirm("Esta Seguro que desea aprobar el Presupuesto ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { aprobarPresupuesto(idPresupuesto,estado); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

/*
function ventanaDialegs15(idPresupuesto,estado){

opcion=Dialog.confirm("Esta Seguro que desea rechazar el Presupuesto ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { rechazarPresupuesto(idPresupuesto,estado); return true;} }); 	
opcion.show(); 
opcion.refresh()
}*/


function ventanaDialegsAnexoSubContrato(idSubcontrato){

opcion=Dialog.confirm("¿Esta Seguro que desea Eliminar este Anexo de Sub Contrato?", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:360, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) {eliminarAnexoSubContrato(idSubcontrato); return true;} }); 	
opcion.show(); 
opcion.refresh()
}


function ventanaDialegsAnexoSubContrato2(idSubcontrato){

opcion=Dialog.confirm("¿Esta Seguro que desea Eliminar este Anexo de Sub Contrato?", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:360, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) {eliminarAnexoSubContrato2(idSubcontrato); return true;} }); 	
opcion.show(); 
opcion.refresh()
}







function ventanaDialegsEstadoPago(estado_pago){

opcion=Dialog.confirm("Mensaje:\n Verificar Que el estado de pago no este Facturado ¿Esta Seguro que desea Eliminar el Estado de Pago?", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:360, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { eliminarEstadoPago(estado_pago); return true;} }); 	
opcion.show(); 
opcion.refresh()
}



function ventanaDialegs14(valor,pagina,idUsuario){

opcion=Dialog.confirm("Esta Seguro que desea anular registro ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { eliminarSubContrato(valor,pagina,idUsuario); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

function ventanaDialegs15(tipoVisacion,idMoviminetoBodega){

opcion=Dialog.confirm("Esta Seguro que desea aprobar este Movimiento ??", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { aprobarMovientoBodega(tipoVisacion,idMoviminetoBodega); return true;} }); 	
opcion.show(); 
opcion.refresh()
}

