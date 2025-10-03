///FUNCIONES LOGOBR

//////////////////////////////////////////////////////////////OBJETO AJAX////////////////////////////////////////////////////////
function createAjax()
{
	var obj = false;
	
	if(window.XMLHttpRequest)
	{
		try 
		{
			//Mozilla - Firefox, etc
			obj = new XMLHttpRequest();
		}
		catch (e)
		{
			request = false;
		}		
	}
	else if (window.ActiveXObject)
	{
		try
		{
			obj = new ActiveXObject("Msxml2.XMLHTTP");
		}
		catch (e)
		{
			try
			{
				obj = new ActiveXObject("Microsoft.XMLHTTP");				
			}
			catch (e)
			{
				obj = false;
			}				
		}		
	}
	if (obj)
	{
		return obj;
	}
	else
	{
		return null;
	}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function eliminarAnexoSubContrato(idSubcontrato)
{
	var usuario =  document.getElementById('usuario');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarAnexoSubContrato&idSubcontrato='+idSubcontrato
	+'&usuario_codigo='+usuario.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarAnexoSubContrato
	}
		);
}

function  res_eliminarAnexoSubContrato(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText); 
	
	if(respuesta==1)
	{
		//parent.win.close();
		refrescarTablaAnexoSubContrato2();
    }
    if(respuesta==2)
    {
    	ventanaDialogos('El Anexo ya tiene estados de pago generados, por lo tanto no se puede eliminar');
    }
}

function eliminarEstadoPago(estadopago_transaccion)
{
	
	var usuario = document.getElementById('usuario');
	//var estadopago_transaccion = document.getElementById('estadopago_transaccion');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarEstadoPagoF&estado_transaccion='+estadopago_transaccion
	+'&usuario_codigo='+usuario.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarEstadoPago
	}
		);	
}
function res_eliminarEstadoPago(originalRequest)
{
	alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta);
	
	if(respuesta==1)
	{
		refrescarTablaMantenedorEstadosDePago2();
	}
	
}





var request = createAjax();

function refrescarTablaRecursosObra(idPartida,raiz,idRecurso)
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxRecursos.php?idPartida='+idPartida+'&raiz='+raiz+'&idRecurso='+idRecurso+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaRecursosObra;
		request.send(null);
	}

function llenarTablaRecursosObra()
	{
		var div = document.getElementById('solicitudMaterial');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaRecursosNewObra(idPartida,raiz)
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxRecursosNew.php?idPartida='+idPartida+'&raiz='+raiz+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaRecursosNewObra;
		requestx.send(null);
	}

function llenarTablaRecursosNewObra()
	{
		var div = window.parent.document.getElementById('solicitudMaterialNew');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
			 parent.win.close();
		}	
	}

//////////////////////////////////////////INGRESAR CANTIDAD SOLICITUD MATERIAL ///////////////////////////////////////

function ingresarCantidadPresupuestoObra(cantidad,idRecursoPresu,idRecursoPadre,raiz) {
	
var proyecto = window.parent.document.getElementById('idProyecto');	
var usuario = window.parent.document.getElementById('idUsuario');	

var url='lib/consulta_json.php';
var pars = 'id_funcion=ingresarCantidadPresupuestoObra&cantidad='+cantidad+'&idRecursoPresu='+idRecursoPresu+'&idRecursoPadre='+idRecursoPadre
+'&raiz='+raiz+'&idProyecto='+proyecto.value+'&idUsuario='+usuario.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ingresarCantidadPresupuestoObra
	}
		);

}

function res_ingresarCantidadPresupuestoObra(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
var idPartida = window.parent.document.getElementById('presupuestopartida_id');	

refrescarTablaRecursosObra(idPartida.value,respuesta[0],respuesta[1]);

}	
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function fechaCargar(){	
var $j = jQuery.noConflict();
   // alert('s');
   $j(document).ready(function()
    {       
      $j('#start_date').datepicker(
      { dateFormat: 'yy-mm-dd',
        minDate: '-3Y',
        maxDate: '+5Y', 
        changeMonth: true,
        changeYear: true,
        numberOfMonths: 1,
        dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 
                     'Junio', 'Julio', 'Agosto', 'Septiembre', 
                     'Octubre', 'Noviembre', 'Diciembre'],
        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr',
                          'May', 'Jun', 'Jul', 'Ago', 
                           'Sep', 'Oct', 'Nov', 'Dic']  
      });                              
	   $j("#demo td[title]").tooltip({
			position: "bottom right"
		});
	   $j("#demo img[title]").tooltip({
			position: "center right"
		});
	   
	   $j("#demo :input").tooltip({
			position: "center right",
			events: {
					input: 'mouseover, mouseout',
					checkbox: 'mouseover, mouseout',
					date: 'mouseover, mouseout'
			}

		});
		
		
  }); 
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function agregarFechaPresupuestoObra(idRegistro){
	
var cantidad = document.getElementById('cantidadFecha');	
var fecha = document.getElementById('start_date');	

if(parseFloat(cantidad.value) <= 0) { 
			alert("Cantidad Menor a 0"); return;
		}
		
if(fecha.value == "") { 
			alert("Ingrese Fecha"); return;
		}		
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=agregarFechaPresupuestoObra&idRegistro='+idRegistro+'&cantidad='+cantidad.value+'&fecha='+fecha.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_agregarFechaPresupuestoObra
	}
		);

}

function res_agregarFechaPresupuestoObra(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);

refrescarTablaFechasObra(respuesta[0]);
refrescarTablaFechaObra2(respuesta[0]);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaFechasObra(idFechaSolicitud)
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxPresupuestoFechas.php?idFechaSolicitud='+idFechaSolicitud+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaFechasObra;
		requestx.send(null);
	}

function llenarTablaFechasObra()
	{
		var div = document.getElementById('fechasPresuObra');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requests = createAjax();

function refrescarTablaFechaObra2(idFechaSolicitud)
	{
		var method = 'post';
		var url = 'administrador_ventanas.php?go=tablaAjaxPresupuestoFechas2&idFechaSolicitud='+idFechaSolicitud+'&accion=dameLaTabla';
		//alert(url);
		requests.open(method,url);		
		requests.onreadystatechange = llenarTablaFechasObra2;
		requests.send(null);
	}

function llenarTablaFechasObra2()
	{
		var div = document.getElementById('fechasPresuObra2');	
		if (requests.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requests.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requests.responseText;	
		}	
	}	
	
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function validarMontoFechaPresu(cantidad){
		var inp = document.getElementById('cantidadFechaFinal');
		var inp2 = document.getElementById('cantidadFecha');

		if(parseFloat(cantidad) > parseFloat(inp.value)) { 
			inp2.value = inp.value; 
			ventanaDialogos("Cantidad Supera Monto Solicitado!!"); return; 			 
		}
}

function borrarFechaPresuObraTemp(idFechaTemp,idRegistro){

var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarFechaPresuObraTemp&idFechaTemp='+idFechaTemp+'&idRegistro='+idRegistro;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarFechaPresuObraTemp
	}
		);

}

function res_borrarFechaPresuObraTemp(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);

refrescarTablaFechasObra(respuesta[0]);
refrescarTablaFechaObra2(respuesta[0]);
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function agregarSolicitudPresupuestoObra(idProyecto,idUsuario){
	
	var idPartida = document.getElementById('presupuestopartida_id');
	var fecha = document.getElementById('start_date');
	var obs = document.getElementById('observacion');

		if(idPartida.value == "") { 
			ventanaDialogos("Seleccione Partida"); return; 			 
		}
		if(fecha.value == "") { 
			ventanaDialogos("Seleccione Fecha Obra"); return; 			 
		}
	/*	if(obs.value == "") { 
			ventanaDialogos("Ingrese Observacion"); return; 			 
		}
	*/
var url='lib/consulta_json.php';
var pars = 'id_funcion=agregarSolicitudPresupuestoObra&idProyecto='+idProyecto+'&idUsuario='+idUsuario+'&idPartida='+idPartida.value+'&fecha='+fecha.value+'&observacion='+obs.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_agregarSolicitudPresupuestoObra
	}
		);

}

function res_agregarSolicitudPresupuestoObra(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[1]);
if(respuesta[1] == 1){ ventanaDialogos('Existen Materiales sin Fechas Asignadas'); }
else{ window.location.href='administrador.php?go=solicitudMateriales'; }	
}	

function asignarReferido(idRecurso,idPresupuestoRecurso,raiz,obra,usuario){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=asignarReferido&idRecurso='+idRecurso+'&idPresupuestoRecurso='+idPresupuestoRecurso+'&raiz='+raiz+'&obra='+obra+'&idUsuario='+usuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_asignarReferido
		}
			);	
}

function res_asignarReferido(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//window.location.href='administrador.php?go=solicitudMateriales';	
}

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function ingresarRecursoSolic(idRecurso,cantidadN,raiz,idUsuario,idProyecto,idPartida) {

var nombreFinal = "cantidadRendimiento"+cantidadN;	
var cantidad = document.getElementById(nombreFinal);	
var url='lib/consulta_json.php';
var pars = 'id_funcion=ingresarRecursoSolic&idRecurso='+idRecurso+'&cantidad='+cantidad.value+'&raiz='+raiz+'&idUsuario='+idUsuario+'&idProyecto='+idProyecto+'&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ingresarRecursoSolic
 
	}
		);

}

function res_ingresarRecursoSolic(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//window.location.href='administrador.php?go=solicitudMateriales';	
	refrescarTablaRecursosNewObra(respuesta[0],respuesta[1]);
}

////////////////////////////////////////////// ENVIAR SOLICITUD DE RECURSO //////////////////////////////////////////////

function enviarSolicitudRecurso(idRecurso,cantidadN,raiz,idUsuario,idProyecto,idPartida) {

var nombreFinal = "cantidadRendimiento"+cantidadN;	
var cantidad = document.getElementById(nombreFinal);
var observacion = $j("#observacionRecurso").val();
var cantidadRendimiento = $j("#cantidadRendimiento").val();
var fecha = $j("#fecha").val();

	if((cantidad.value <= 0)||(cantidad.value == '')){
		alert("Debe ingresar una cantidad valida");
	}else
	if(observacion == ''){
		alert("Debe ingresar una observación para la solicitud de este recurso");
	}else{
		var url='lib/consulta_json.php';
		var pars = 'id_funcion=ingresarRecursoPresupuestoSolc&idRecurso='+idRecurso+'&cantidad='+cantidad.value+'&raiz='+raiz+'&idUsuario='+idUsuario+'&idProyecto='+idProyecto+'&idPartida='+idPartida+'&observacion='+observacion+'&fecha='+fecha;
		//alert (pars);
		var myAjax = new Ajax.Request(
			url,
			{
				method: 'post',
				parameters : pars,
			    onComplete: res_enviarRecursoSolic
			}
		);
	}
}

function res_enviarRecursoSolic(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText); 
	if(respuesta[1] == 0){
		alert(respuesta[2]); 
		//alert(respuesta[4]); 
		refrescarTablaRecursosNewObra(respuesta[0],respuesta[3]);
		enviarCorreoSolicitudRecursoPresupuesto(respuesta[4]);
		//refrescarTablaRecursosObra(respuesta[0]);	
		// window.location.href='administrador.php?go=solicitudMateriales';	
	}else if(respuesta[1] == 1){
		alert(respuesta[2]); 
	}
	//window.location.href='administrador.php?go=solicitudMateriales';	
	//refrescarTablaRecursosNewObra(respuesta[0],respuesta[1]);
}

/////////////////ENVIAR CORREO DE APROBACION DE RECURSO //////////////

function enviarAprobacionRecurso(solicitudRecursoID)
	{	

	var url='contenido/logobr/enviarCorreoAprobacionRecurso.php';
	var pars = 'solicitudRecursoID='+solicitudRecursoID;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_correoAprobacionRecursos
	 
		}
	);
}

function res_correoAprobacionRecursos(resp){
	eval("var respuesta=" + resp.responseText); 
	if(respuesta[0] == 0){
		alert(respuesta[1]);
		//$j("#enviar").attr("disabled", "disabled");

	}else
	if(respuesta[0] == 1){
		alert(respuesta[1]);
	}
}

/////////////////ENVIAR CORREO AL GERENTE DE CONSTRUCCION POR SOLICITUD DE RECURSOS PARA EL PRESUPUESTO //////////////

function enviarCorreoSolicitudRecursoPresupuesto(solicitudRecursoID)
	{	

	var url='contenido/logobr/enviarCorreoSolicitudRecursoPresupuesto.php';
	var pars = 'solicitudRecursoID='+solicitudRecursoID;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_correoSolicitudRecursos
	 
		}
	);
}

function res_correoSolicitudRecursos(resp){
	eval("var respuesta=" + resp.responseText); 
	if(respuesta[0] == 0){
		alert(respuesta[1]);
	}else
	if(respuesta[0] == 1){
		alert(respuesta[1]);
	}
}

////////////////////////////////////ELIMINAR RECURSO AGREGADO SOLICITUD //////////////////////////////////////////////

function eliminarMaterialSolic(idRecurso,raiz,idPartida) {
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=eliminarMaterialSolic&idRecurso='+idRecurso+'&raiz='+raiz+'&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarMaterialSolic
 
	}
		);

}

function res_eliminarMaterialSolic(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//window.location.href='administrador.php?go=solicitudMateriales';	
	refrescarTablaRecursosNewObra(respuesta[0],respuesta[1]);
}

////////////////////////////////////VACIAR TEMPORALES SOLICITUD MATER //////////////////////////////////////////////

function vaciarTemporales(idUsuario,idProyecto,idPartida) {
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=vaciarTemporales&idUsuario='+idUsuario+'&idProyecto='+idProyecto+'&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_vaciarTemporales
 
	}
		);

}

function res_vaciarTemporales(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//window.location.href='administrador.php?go=solicitudMateriales';
	refrescarTablaRecursosObra(respuesta[0]); 
	refrescarTablaRecursosNewObra(respuesta[0])
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaRecursosObra2(idSolicitud,raiz,idRecurso)
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxRecursosVisar.php?idSolicitud='+idSolicitud+'&raiz='+raiz+'&idRecurso='+idRecurso+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaRecursosObra2;
		request.send(null);
	}

function llenarTablaRecursosObra2()
	{
		var div = document.getElementById('solicitudMaterial');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////

function visarSolicitudPresupuestoObra(idSolicitud,estado,usuario){
	
	var cambioEstad = document.getElementById('cambioEstado');
	var obser = document.getElementById('observacion');
	var enviarS = document.getElementById('enviar');
	enviarS.disabled="disabled";
	if(obser.value == "" && cambioEstad.value == 2){ ventanaDialogos("Ingrese Comentario"); return; }
	
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=visarSolicitudPresupuestoObra&idSolicitud='+idSolicitud+'&estado='+estado+'&idUsuario='+usuario+'&cambioEstado='+cambioEstad.value+'&observacion='+obser.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_visarSolicitudPresupuestoObra
		}
			);	
}

function res_visarSolicitudPresupuestoObra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//window.location.href='administrador.php?go=visarSolicitudObra';
	refrescarTablaVisacionSolicitudObra2();
}

////////////////////////////////////////////////////////////////////////////////////////////////

function visarSolicitudRecursoEstado(idSolicitud,estado,usuario){
	//alert(idSolicitud);
	var cambioEstad = $j("#cambioEstado").val();
	var obser = $j("#observacion").val();
	
	if(obser == ""){ 
		alert("Debe ingresar una observacion"); 
	}else{

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=visarSolicitudRecursos&idSolicitud='+idSolicitud+'&estado='+estado+'&idUsuario='+usuario+'&cambioEstado='+cambioEstad+'&observacion='+obser;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_visarSolicitudRecursoEstado
		}
	);	

	}
}

function res_visarSolicitudRecursoEstado(res){
	//alert(res.responseText);
	eval("var respuesta=" + res.responseText); 
	//alert(respuesta[0]);
	if(respuesta[1] == 0){
		alert(respuesta[2]);
		refrescarTablaVisacionSolicitudRecurso();
		enviarAprobacionRecurso(respuesta[0]);	
	}else
	if(respuesta[1] == 1){
		alert(respuesta[2]);

	}
	
	//window.location.href='administrador.php?go=visarSolicitudRecursos';
	//refrescarTablaVisacionSolicitudObra2();
}

////////////////////////////////////////////////////////////////////////////////////////////////

function visarSolicitudesPresupuesto(idSolicitud,estado){
	//alert(idSolicitud);
	//alert(estado);
	
	
	var cambioEstad = $j("#cambioEstado").val();
	var obser = $j("#observacion").val();
	var usuario = $j("#usuarioPresupuesto").val();
	
	if(obser == ""){ 
		alert("Debe ingresar una observacion"); 
	}else{

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=visarSolicitudesPresupuesto&idSolicitud='+idSolicitud+'&estado='+estado+'&idUsuario='+usuario+'&cambioEstado='+cambioEstad+'&observacion='+obser;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_visarSolicitudesPresupuesto
		}
	);	

	}
}

function res_visarSolicitudesPresupuesto(res){
	//alert(res.responseText);
	eval("var respuesta=" + res.responseText); 
	//alert(respuesta[2]);
	if(respuesta[1] == 0){
		alert(respuesta[2]);
		//enviarAprobacionRecurso(respuesta[0]);
		refrescarTablaVisacionSolicitudesPresupuesto();
		enviarAprobacionPresupuesto(respuesta[0]);	
	}else
	if(respuesta[1] == 1){
		alert(respuesta[2]);

	}
	
}

/////////////////ENVIAR CORREO LUEGO DE SER APROBADO EL PRESUPUESTO //////////////
//enviarCorreoSolicitudRecursoPresupuesto
function enviarAprobacionPresupuesto(solicitudRecursoID)
	{	

	var url='contenido/logobr/enviarCorreoAprobacionPresupuesto.php';
	var pars = 'solicitudRecursoID='+solicitudRecursoID;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_correoAprobacionPresupuesto
	 
		}
	);
}

function res_correoAprobacionPresupuesto(resp){
	eval("var respuesta=" + resp.responseText); 
	if(respuesta[0] == 0){
		alert(respuesta[1]);
	}else
	if(respuesta[0] == 1){
		alert(respuesta[1]);
	}
}


/*********************************************************************************************************/
var request = createAjax();

function refrescarTablaVisacionSolicitudesPresupuesto()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxVisarSolicitudesPresupuesto.php';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaVisacionSolicitudesPresupuesto;
		requestx.send(null);
	}

function llenarTablaVisacionSolicitudesPresupuesto()
	{
		var div = window.parent.document.getElementById('solicitudRecursosVisarPresupuesto');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
			 parent.win.close();
		}	
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaVisacionSolicitudObra()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxVisarSolicitudObra.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaVisacionSolicitudObra;
		request.send(null);
	}

function llenarTablaVisacionSolicitudObra()
	{
		var div = document.getElementById('solicitudMaterialVisar');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


var request = createAjax();

function refrescarTablaVisacionSolicitudRecurso()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxVisarSolicitudRecurso.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaVisacionSolicitudRecurso;
		requestx.send(null);
	}

function llenarTablaVisacionSolicitudRecurso()
	{
		var div = window.parent.document.getElementById('solicitudRecursosVisar');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
			 parent.win.close();
		}	
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaVisacionSolicitudObra2()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxVisarSolicitudObra.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaVisacionSolicitudObra2;
		request.send(null);
	}

function llenarTablaVisacionSolicitudObra2()
	{
		var div = window.parent.document.getElementById('solicitudMaterialVisar');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

//////////////////////////////////////////CARGAR COMBOS MENUS 2///////////////////////////////////////////////

function cargar_menusTipoDocumento(idMenu) {
var div = document.getElementById('proveedor_id');
var div2 = document.getElementById('orden_compra');
var div3 = document.getElementById('personal_id');
var div4 = document.getElementById('proyecto_destinoid');
var div5 = document.getElementById('tipomovimiento_id');
var div6 = document.getElementById('busqueda');

div.value=''; div.disabled = "disabled";
div2.value='0'; div2.disabled = "disabled";
div3.value=''; div3.disabled = "disabled";
div4.value=''; div4.disabled = "disabled";
div6.style.display='none';
var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_menusTipoDocumento&idMenu='+idMenu;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_menusTipoDocumento
 
	}
		);
}

function res_cargar_menusTipoDocumento(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
var idMenu2 = document.getElementsByName("documento_id")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
	     var op=document.createElement("option");
		 op.appendChild(document.createTextNode(""));
		 op.setAttribute("value","");
		 idMenu2.appendChild(op);
      for (x=0;x<=(respuesta["results"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["results"][x][1]));
		 op.setAttribute("value",respuesta["results"][x][0]);
		 if(respuesta["results"][x][0]==respuesta["results"])op.setAttribute("selected","selected");						
		 idMenu2.appendChild(op);						
		 }
}	

//////////////////////////////////////////CARGAR COMBOS MENUS 2///////////////////////////////////////////////

function cargar_menusTipoDocumento2(idMenu) {

var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_menusTipoDocumento&idMenu='+idMenu;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_menusTipoDocumento2
 
	}
		);
}

function res_cargar_menusTipoDocumento2(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
var idMenu2 = document.getElementsByName("documento_id")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
      for (x=0;x<=(respuesta["results"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["results"][x][1]));
		 op.setAttribute("value",respuesta["results"][x][0]);
		 if(respuesta["results"][x][0]==respuesta["results"])op.setAttribute("selected","selected");						
		 idMenu2.appendChild(op);						
		 }
}	



//////////////////////////////////////////////////////////////////////////////////////////////

function activarOptions(opcion){
	//alert(opcion);
	var div = document.getElementById('proveedor_id');
	var div2 = document.getElementById('orden_compra');
	var div3 = document.getElementById('personal_id');
	var div4 = document.getElementById('proyecto_destinoid');
	var div5 = document.getElementById('tipomovimiento_id');	
	var div6 = document.getElementById('busqueda');
	
	//alert(div5.value);
	if(opcion == 'FACTU' || opcion == 'BOLET'){ div.disabled = ""; div2.value=0; div2.disabled = "disabled"; div3.value=''; div3.disabled = "disabled"; div4.disabled = "disabled"; div6.style.display=''; }
	else if(opcion == 'GDESP'){ div2.disabled = ""; div4.disabled = "disabled"; div6.style.display='none'; }
	else if(opcion == 'VALCO' && div5.value != 'EDBO'){ div3.disabled = ""; div2.value=''; div2.disabled = "disabled"; div4.disabled = "disabled"; div6.style.display='none'; }
	else if(opcion == 'GINTE' && div5.value == 'SDPT' || div5.value == 'SPTM' || div5.value == 'STRA'){ div2.disabled = "disabled"; div3.disabled = "disabled"; div4.disabled = ""; div6.style.display='none'; }
	else if(opcion == 'GINTE' && div5.value == 'SDPV'){ div2.disabled = ""; div3.disabled = "disabled"; div4.disabled = ""; div.disabled = ""; div6.style.display='none'; }
	else if(opcion == 'GINTE' && div5.value == 'EPTA') { div2.disabled = "disabled"; div.disabled = "disabled"; div4.disabled='';  div6.style.display='none'; }
	
	else if(opcion == 'VALCO' && div5.value == 'EDBO') { div2.value=0;  div2.disabled = "disabled"; div.disabled = "disabled"; div4.disabled='disabled';  div6.style.display='none'; }
	
	else { div.value=''; div.disabled = "disabled";  div6.style.display='none'; div4.value='';}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDetalleBodega()
	{
		var div = document.getElementById('proveedor_id');
		var div2 = document.getElementById('orden_compra');
		var ocompra = div2.value;
		var div3 = document.getElementById('personal_id');
		var div4 = document.getElementById('documento_id');
		var div5 = document.getElementById('folio');
		var div6 = document.getElementById('tipomovimiento_id');
		
		if(div4.value == 'GINTE'){
			if(div5.value == ""){ ventanaDialogos("Ingrese Folio"); return; }
			ocompra= div5.value;
		}
		
		//alert(div4.value);
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxEntradaBodega.php?ordenCompra='+ocompra+'&tipoDocumento='+div4.value+'&tipo='+div6.value+'&folio='+div5.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);
		request.onreadystatechange = llenarTablaDetalleBodega;
		request.send(null);
	}

function llenarTablaDetalleBodega()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

//////////////////////////////////////////CARGAR COMBOS MENUS 2///////////////////////////////////////////////

function cargar_proveedores(opcion) {
var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_proveedores&opcion='+opcion;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_proveedores
 
	}
		);
}

function res_cargar_proveedores(originalRequest){
//alert(originalRequest.responseText);
if(originalRequest.responseText == 0){
	ventanaDialogos('Orden de Compra Anulada');
	var div = document.getElementById('orden_compra');
	div.value = "";
}
else{
var div = document.getElementById('proveedor_id');
div.disabled='';
eval("var respuesta=" + originalRequest.responseText);
var idMenu2 = document.getElementsByName("proveedor_id")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
      for (x=0;x<=(respuesta["results"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["results"][x][1]));
		 op.setAttribute("value",respuesta["results"][x][0]);
		 if(respuesta["results"][x][0]==respuesta["results"])op.setAttribute("selected","selected");						
		 idMenu2.appendChild(op);						
		 }
}      
}	

////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarValoresEntradaBodega(valor,fila,usuario){
	
	var idUMedida = 'presupuestopartida_id'+fila;	
	var unidadMedida = document.getElementById(idUMedida);	
	
	if(valor < 0){ ventanaDialogos("Cantidad debe ser Superior a 0"); return; }	
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarValoresEntradaBodega&valor='+valor+'&fila='+fila+'&idUsuario='+usuario+'&unidadMedida='+unidadMedida.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarValoresEntradaBodega
		}
			);	
}

function res_cambiarValoresEntradaBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	
	 
	
	if(respuesta[0] == 1){ 
		
		var idUMedidax = 'presupuestopartida_id'+respuesta[2];
		var idUMedidaz = document.getElementById(idUMedidax);
		var num = idUMedidaz.options.length;

		for (i=0;i<num;i++){
		    if(respuesta[3] == idUMedidaz[i].value){
		    	idUMedidaz[i].selected="selected";
		    }
		} 
		
		
				var idUMedida = 'cantidad'+respuesta[2];	
				var unidadMedida = document.getElementById(idUMedida);
				unidadMedida.value = parseInt(respuesta[1]);
				ventanaDialogos("No Puede Ingresar un Numero Mayor a: "+parseInt(respuesta[1])); return; 
	}
	
	
	
	
	//window.location.href='administrador.php?go=visarSolicitudObra';
	//refrescarTablaVisacionSolicitudObra();
}

////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarValoresEntradaBodega2(unidadMedida,fila,usuario){
	
	var valor2 = 'cantidad'+fila;	
	var valorT = document.getElementById(valor2);
	//alert(valorT.value);
	if(valorT.value < 0){ ventanaDialogos("Cantidad debe ser Superior a 0"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarValoresEntradaBodega2&valor='+valorT.value+'&fila='+fila+'&idUsuario='+usuario+'&unidadMedida='+unidadMedida;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarValoresEntradaBodega2
		}
			);	
}

function res_cambiarValoresEntradaBodega2(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//window.location.href='administrador.php?go=visarSolicitudObra';
	//refrescarTablaVisacionSolicitudObra();
	
	
	
}

////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarValoresEntradaBodega3(valor,fila,usuario){
	
	var valor2 = 'precio'+fila;	
	var valorT = document.getElementById(valor2);
	//alert(valorT.value);
	if(valorT.value < 0){ ventanaDialogos("Cantidad debe ser Superior a 0"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarValoresEntradaBodega3&valor='+valorT.value+'&fila='+fila+'&idUsuario='+usuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarValoresEntradaBodega3
		}
			);	
}

function res_cambiarValoresEntradaBodega3(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//window.location.href='administrador.php?go=visarSolicitudObra';
	//refrescarTablaVisacionSolicitudObra();
}

////////////////////////////////////////////////////////////////////////////////////////////////

function validarFolio(valor){
	
	var div = document.getElementById('documento_id');
	var div3 = document.getElementById('orden_compra');
	var div2 = document.getElementById('folio');
	//alert(div.value);
	if(div.value == ''){ div2.value=''; ventanaDialogos("Seleccione Tipo Documento"); return; }
	if(div3.value == ''){ div2.value=''; ventanaDialogos("Ingrese Orden de Compra"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=validarFolio&valor='+valor+'&documento='+div.value+'&orden_compra='+div3.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_validarFolio
		}
			);	
}

function res_validarFolio(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	var div2 = document.getElementById('folio');
	
	if(respuesta[0] > 0){ ventanaDialogos("Folio Ingresado, los datos seran agregados al Folio N�: "+div2.value); return; }
	
	//window.location.href='administrador.php?go=visarSolicitudObra';
	//refrescarTablaVisacionSolicitudObra();
}

////////////////////////////////////////////////////////////////////////////////////////////////

function guardarEntradaBodega(usuario,idMoneda,obra,opcion){
	//alert(usuario);
	var idTipoMovimiento = document.getElementById('tipomovimiento_id'); // tipo movimiento
	var idFolio = document.getElementById('folio');
	var idDocumento = document.getElementById('documento_id'); //tipo documento
	if(opcion == 'GDESP'){
		var ordenCompras = document.getElementById('orden_compra');
		var ordenCompra = ordenCompras.value;
	}
	if(opcion == 'VALCO' || opcion == 'BOLET' || opcion == 'FACTU' || opcion == 'GINTE'){
		var ordenCompra = 0;
	}
	var idProveedor = document.getElementById('proveedor_id');
	//var valorT = document.getElementById('personal_id');
	var fecha = document.getElementById('start_date');
	
	if(idDocumento.value == '' || idDocumento.value < 1){ ventanaDialogos("Seleccione Tipo Documento"); return; }
	if(idFolio.value == '' || idFolio.value < 1){ ventanaDialogos("Ingrese Folio"); return; }
	if(ordenCompra.value == '' || ordenCompra.value < 1){ ventanaDialogos("Ingrese Orden de Compra"); return; }

	if(opcion == 'BOLET' || opcion == 'FACTU'){
		if(idProveedor.value == ''){ ventanaDialogos("Seleccione Proveedor"); return; }
	}
	
	var boton = document.getElementById('guardars');
	boton.disabled="disabled";
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=guardarEntradaBodega&idTipoMovimiento='+idTipoMovimiento.value+'&idFolio='+idFolio.value+'&idDocumento='+idDocumento.value+'&ordenCompra='+ordenCompra+'&idProveedor='+idProveedor.value+'&fecha='+fecha.value+'&idUsuario='+usuario+'&idMoneda='+idMoneda+'&obra='+obra;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_guardarEntradaBodega
		}
			);	
}

function res_guardarEntradaBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	var guarda = document.getElementById('guardars');
	var generars = document.getElementById('generar');
	var iddivs = document.getElementById('iddiv');
	guarda.disabled="disabled";
	generars.disabled="disabled";
	//reenvios(respuesta[0]);
	//reenvios2();
	
	window.location.href = "?go=entradaBodega&ver=1";
	//window.location.href = "valeBodega.php?id_get="+respuesta[0];
}

function reenvios(folio){
	//window.location.href = "valeBodega.php?id_get="+folio;
	ventana(45,folio);
}

function reenvios2(){
	//window.location.href = "?go=entradaBodega";
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDetalleBodega2()
	{
		var div = document.getElementById('proveedor_id');
		var div2 = document.getElementById('orden_compra');
		var div3 = document.getElementById('personal_id');
		var div4 = document.getElementById('documento_id');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSalidaBodega.php?ordenCompra='+div2.value+'&tipoDocumento='+div4.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);
		request.onreadystatechange = llenarTablaDetalleBodega;
		request.send(null);
	}

////////////////////////////////////////////////////////////////////////////////////////////////

function traerCantidadBodega(valor,obra,idUsuario){
	
	var idRecursos = document.getElementById('idRecurso');
	var idUMedidas = document.getElementById('idUMedida');
	var cotizados = document.getElementById('cotizado');
	var fecha = window.parent.document.getElementById('start_date');
	//alert(valorT.value);
	if(idRecursos.value == ""){ cotizados.value = ''; ventanaDialogos("Ingrese Recurso"); return; }
	if(idUMedidas.value == ""){ cotizados.value = ''; ventanaDialogos("Ingrese Unidad de Medida"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=traerCantidadBodega&idRecurso='+idRecursos.value+'&idUMedida='+idUMedidas.value+'&obra='+obra+'&valor='+cotizados.value+'&idUsuario='+idUsuario+'&fecha='+fecha.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_traerCantidadBodega
		}
			);	
}

function res_traerCantidadBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	var cotizados = document.getElementById('cotizado');
	
	if(respuesta[1]== 1){ cotizados.value=''; ventanaDialogos("Pedido Mayor a Stock en Bodega, Saldo: "+respuesta[2]+" - "+respuesta[3]); return; }

	//window.location.href='administrador.php?go=visarSolicitudObra';
	//refrescarTablaVisacionSolicitudObra();
}

////////////////////////////////////////////////////////////////////////////////////////////////

function generarTemporalSalidaBodega(idUsuario,obra,opcion,op){
	
	
	var idRecursos = document.getElementById('idRecurso');
	var idUMedidas = document.getElementById('idUMedida');
	var cotizados = document.getElementById('cotizado');
	var presupuestopartida_ids = document.getElementById('presupuestopartida_id');
	var fecha = window.parent.document.getElementById('start_date');
	if(op == 2){
	var valors = document.getElementById('valor');
	var val = valors.value;
	var idMonedas = document.getElementById('idMoneda');
	var idMon = idMonedas.value;
	}
	
	if(idRecursos.value == ""){ ventanaDialogos("Ingrese Recurso"); return; }
	if(idUMedidas.value == ""){ ventanaDialogos("Ingrese Unidad de Medida"); return; }
	if(cotizados.value == ""){ ventanaDialogos("Ingrese Cantidad"); return; }
	if(presupuestopartida_ids.value == ""){ ventanaDialogos("Seleccione Partida"); return; }
	if(op == 2){
		if(val == "" || val == 0){ ventanaDialogos("Ingrese Valor"); return; }
	}
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarTemporalSalidaBodega&idUsuario='+idUsuario+'&obra='+obra+'&idRecurso='+idRecursos.value+'&idUMedida='+idUMedidas.value+'&valor='+cotizados.value+'&idPartida='+presupuestopartida_ids.value+'&opcion='+opcion+'&valor2='+val+'&idMoneda='+idMon+'&fecha='+fecha.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_generarTemporalSalidaBodega
		}
			);	
}

function res_generarTemporalSalidaBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	var div = window.parent.document.getElementById('tipomovimiento_id');
	//alert(div.value);	
	
	if(div.value == 'SCON' || div.value == 'SDPT' || div.value == 'SDPV' || div.value == 'SPTM'){ refrescarTablaDetalleBodegaS(); }
	if(div.value != 'SCON' && div.value != 'SDPT' && div.value != 'SDPV' && div.value != 'SPTM'){ refrescarTablaDetalleBodegaM(); }
}

////////////////////////////////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDetalleBodegaM()
	{
		//var div = document.getElementById('proveedor_id');
		//var div2 = document.getElementById('orden_compra');
		//alert('ssssssss');
		var div3 =1;
		var div4 = window.parent.document.getElementById('documento_id');
		var div5 = window.parent.document.getElementById('tipomovimiento_id');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxEntradaBodega.php?ordenCompra='+div3+'&tipoDocumento='+div4.value+'&tipo='+div5.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);
		request.onreadystatechange = TablaDetalleBodegaM;
		request.send(null);
	}

function TablaDetalleBodegaM()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDetalleBodegaS()
	{
		//var div = document.getElementById('proveedor_id');
		//var div2 = document.getElementById('orden_compra');
		//var div3 = document.getElementById('personal_id');
		var div4 = window.parent.document.getElementById('documento_id');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSalidaBodega.php?tipoDocumento='+div4.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);
		request.onreadystatechange = llenarTablaDetalleBodegaS;
		request.send(null);
	}

function llenarTablaDetalleBodegaS()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////

function borrarTempSalidaBodega(valor,opcion){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=borrarTempSalidaBodega&valor='+valor+'&opcion='+opcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_borrarTempSalidaBodega
		}
			);	
}

function res_borrarTempSalidaBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	if(respuesta[0]=='1'){ refrescarTablaDetalleBodegaS(); }
	if(respuesta[0]=='2'){ refrescarTablaDetalleBodegaM(); }
}

function guardarSalidaBodega(usuario,obra){
	
	var idTipoMovimiento = document.getElementById('tipomovimiento_id'); // tipo movimiento
	var idFolio = document.getElementById('folio');
	var idDocumento = document.getElementById('documento_id'); //tipo documento
	//var ordenCompra = document.getElementById('orden_compra');
	var idProveedor = document.getElementById('proveedor_id');
	//var valorT = document.getElementById('personal_id');
	var fecha = document.getElementById('start_date');
	if(idTipoMovimiento.value == 'SDPT' || idTipoMovimiento.value == 'SPTM' || idTipoMovimiento.value == 'STRA'){
	  var idObraDestinos = document.getElementById('proyecto_destinoid');
	  var idObraDestino = idObraDestinos.value;
	}
	else{ var idObraDestino = 0; }
	
	if(idTipoMovimiento.value == 'SDPV'){
		var ordenCompras = document.getElementById('orden_compra');
		var ordenCompra = ordenCompras.value;
	}
	else{
		var ordenCompra = 0;
	}
	
	if(idDocumento.value == '' || idDocumento.value < 1){ ventanaDialogos("Seleccione Tipo Documento"); }
	if(idFolio.value == '' || idFolio.value < 1){ ventanaDialogos("Ingrese Folio"); return; }
	//if(ordenCompra.value == '' || ordenCompra.value < 1){ ventanaDialogos("Ingrese Orden de Compra"); return; }
	if(idTipoMovimiento.value == 'SDPV' && (idProveedor.value == '' || idProveedor.value == 0)) { ventanaDialogos("Seleccione Proveedor"); return; }
	if(idTipoMovimiento.value == 'SDPV' && (ordenCompras.value <= 0 || ordenCompras.value == '')) { ventanaDialogos("Ingrese Numero de Orden"); return; }
	if(idTipoMovimiento.value == 'SPTM' && idObraDestinos.value == 0){ ventanaDialogos("Seleccione Obra de Destino"); return; }

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=guardarSalidaBodega&idTipoMovimiento='+idTipoMovimiento.value+'&idFolio='+idFolio.value+'&idDocumento='+idDocumento.value+'&idProveedor='+idProveedor.value+'&fecha='+fecha.value+'&idUsuario='+usuario+'&obra='+obra+'&idObraDestino='+idObraDestino+'&ordenCompra='+ordenCompra;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_guardarSalidaBodega
		}
			);	
}

function res_guardarSalidaBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	var guarda = document.getElementById('guardars');
	var generars = document.getElementById('generar');
	guarda.disabled="disabled";
	generars.disabled="disabled";
	window.location.href = "?go=salidaBodega&ver=1";
	//window.location.href = "valeBodega.php?id_get="+respuesta[0];
	
}


////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaObrasExaminadorSolicitud()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxObraExaminadorSol.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaObrasExaminadorSolicitud;
		requestx.send(null);
	}

function llenarTablaObrasExaminadorSolicitud()
	{
		var div = window.parent.document.getElementById('obras');
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}	
	}

///////////////////////////////////////////////////////////////////////

function refrescarExaminadorSolicitud(){
	
	window.location.href='administrador.php?go=examinadorSolicitudes';
}

////////////////////////////////CARGAR COMBOS UNIDAD MEDIDA//////////////////////////////////////

function cargar_umedida(opcion) {
var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_umedida&opcion='+opcion;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_umedida
 
	}
		);
}

function res_cargar_umedida(originalRequest){
//alert(originalRequest.responseText);
var div = document.getElementById('idUMedida');
div.disabled='';
eval("var respuesta=" + originalRequest.responseText);
var idMenu2 = document.getElementsByName("idUMedida")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
      for (x=0;x<=(respuesta["results"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["results"][x][1]));
		 op.setAttribute("value",respuesta["results"][x][0]);
		 if(respuesta["results"][x][0]==respuesta["results"])op.setAttribute("selected","selected");						
		 idMenu2.appendChild(op);						
		 }
}	

function limpiarExaminadorSolicitud(){
	
	var solicitudmaterial_ids = document.getElementById('solicitudmaterial_id');
	var start_dates = document.getElementById('start_date');
	var partida_nombres = document.getElementById('partida_nombre');
	var recurso_nombres = document.getElementById('recurso_nombre');
	
	solicitudmaterial_ids.value="";
	start_dates.value="";
	partida_nombres.value="";
	recurso_nombres.value="";
	
	window.location.href='administrador.php?go=examinadorSolicitudes';
	
}


function limpiarExaminadorMovimientoBodega(){
	
	
	var ordencompra_ids = document.getElementById('ordencompra_id');
	var start_dates = document.getElementById('start_date');
	var end_dates = document.getElementById('end_date');
	var recurso_nombres = document.getElementById('recurso_nombre');
	
	
	
	ordencompra_ids.value="";
	start_dates.value="";
	end_dates.value="";
	recurso_nombres.value="";
	
	window.location.href='administrador.php?go=examinadorMovimientoBodega';
	
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaManoObra()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxManoObra.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaManoObra;
		requestx.send(null);
	}

function llenarTablaManoObra()
	{
		var div = document.getElementById('detalle');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}	
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaManoObraIngresado()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxManoObraIngresado.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaManoObraIngresado;
		request.send(null);
	}

function llenarTablaManoObraIngresado()
	{
		var div = document.getElementById('detalleIngresado');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaAvancePartida(pagina)
	{
	    var div = document.getElementById('idPartida');
	    /*
	    if(div.value == "") { 
			ventanaDialogos("Seleccione Partida"); return; 			 
		}
	    */
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxAvances.php?idPartida='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaAvancePartida;
		request.send(null);
	}

function llenarTablaAvancePartida()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaAvancePartida2(pagina)
	{
	    var div = window.parent.document.getElementById('idPartida');
	    /*
	    if(div.value == "") { 
			ventanaDialogos("Seleccione Partida"); return; 			 
		}
	    */
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxAvances.php?idPartida='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaAvancePartida2;
		request.send(null);
	}

function llenarTablaAvancePartida2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}	
	}

////////////////////////////////////////////////////////////////////////////////////////////////

function generarAvancePartida(idPartida,obra,pagina){
	
	var fechas = document.getElementById('start_date');
	var avances = document.getElementById('avance');
	var cantidads = document.getElementById('cantidad');
	var observacions = document.getElementById('observacion');
	//alert(valorT.value);
	if(avances.value == ""){ ventanaDialogos("Ingrese Avance"); return; }
	if(avances.value >100){ventanaDialogos("Avance no puede ser mayor al 100%");  avances.value =""; return; }
	if(cantidads.value == ""){ ventanaDialogos("Ingrese Cantidad"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarAvancePartida&idPartida='+idPartida+'&obra='+obra+'&fecha='+fechas.value+'&avance='+avances.value+'&cantidad='+cantidads.value+'&observacion='+observacions.value+'&pagina='+pagina;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_generarAvancePartida
		}
			);	
}

function res_generarAvancePartida(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	refrescarTablaAvancePartida2(respuesta[0]);
	//refrescarTablaVisacionSolicitudObra();
}

function paginarTablaAvances(pagina){
	refrescarTablaAvancePartida(pagina);
}


////////////////////////////////////////////////////////////////////////////////////////////////

function agregarControlManoObra(idUsuario){	
	
	var idRecursos = document.getElementById('idRecurso');
	var idPartidas = document.getElementById('idPartida');
	var fechas = document.getElementById('start_date');
	var obras = document.getElementById('idObra');
	
	var i;
    for (i=0;i<document.radios.horario.length;i++){
       if (document.radios.horario[i].checked)
          break;
    }
    var tipoMar = document.radios.horario[i].value;
	//alert(tipoMar);

	if(idRecursos.value == ""){ ventanaDialogos("Ingrese Personal"); return; }
	if(idPartidas.value == ""){ ventanaDialogos("Ingrese Partida"); return; }
	if(fechas.value == ""){ ventanaDialogos("Ingrese Fecha"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarControlManoObra&idPartida='+idPartidas.value+'&idUsuario='+idUsuario+'&idRecurso='+idRecursos.value+'&horario='+tipoMar+'&obra='+obras.value+'&fecha='+fechas.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_agregarControlManoObra
		}
			);	
}

function res_agregarControlManoObra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	if(respuesta[1] == 1) { ventanaDialogos("No se Registro Ingreso, Supera turnos Diarios"); }
	refrescarTablaManoObra2();
	refrescarTablaManoObra();
}



///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesty = createAjax();

function refrescarTablaManoObra2()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxManoObraIngresado.php?accion=dameLaTabla';
		//alert(url);
		requesty.open(method,url);		
		requesty.onreadystatechange = llenarTablaManoObra2;
		requesty.send(null);
	}

function llenarTablaManoObra2()
	{
		var div = document.getElementById('detalleIngresado');	
		if (requesty.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesty.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesty.responseText;	
		}
	}



////////////////////////////////////////////////////////////////////////////////////////////////

function borrarControlManoObraTemp(valor){
	
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=borrarControlManoObraTemp&valor='+valor;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_borrarControlManoObraTemp
		}
			);	
}

function res_borrarControlManoObraTemp(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	refrescarTablaManoObra2();
	refrescarTablaManoObra();
}

///////////////////////////////////////////////////////////////////////////////////////////////

function ingresarControlManoObraFinal(idUsuario,obra){
	
	var div = document.getElementById('start_date');		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarControlManoObraFinal&idUsuario='+idUsuario+'&obra='+obra+'&fecha='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_ingresarControlManoObraFinal
		}
			);	
}

function res_ingresarControlManoObraFinal(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	refrescarTablaManoObra2();
	refrescarTablaManoObra();
}



///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorManoObra(pagina)
	{
	    var div = document.getElementById('start_date');
	    var div2 = document.getElementById('end_date');
	    
	    if(div.value == "") { ventanaDialogos("Seleccione Fecha Desde"); return; }
	    if(div2.value == "") { ventanaDialogos("Seleccione Fecha Hasta"); return; }
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorManoObra.php?start_date='+div.value+'&end_date='+div2.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExaminadorManoObra;
		request.send(null);
	}

function llenarTablaExaminadorManoObra()
	{
		var div = document.getElementById('examinador');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			// parent.win.close();
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaExaminadorMO(pagina){
	refrescarTablaExaminadorManoObra(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorManoObra2(pagina)
	{
	    var div = window.parent.document.getElementById('start_date');
	    var div2 = window.parent.document.getElementById('end_date');
	    
	    if(div.value == "") { ventanaDialogos("Seleccione Fecha Desde"); return; }
	    if(div2.value == "") { ventanaDialogos("Seleccione Fecha Hasta"); return; }
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorManoObra.php?start_date='+div.value+'&end_date='+div2.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExaminadorManoObra2;
		request.send(null);
	}

function llenarTablaExaminadorManoObra2()
	{
		var div = window.parent.document.getElementById('examinador');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}
	}



///////////////////////////////////////////////////////////////////////////////////////////////

function traerPartidaPresup(idPartida,obra){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=traerPartidaPresup&idPartida='+idPartida+'&obra='+obra;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_traerPartidaPresup
		}
			);	
}

function res_traerPartidaPresup(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	var div = document.getElementById('partida');
	var div2 = document.getElementById('idPartida');
	var div3 = document.getElementById('idPartidas');
	if(respuesta[2] == '0'){ ventanaDialogos("Partida 'NO' Encontrada!! "); div.value=""; div2.value=""; div3.value=""; }
	else { div.value=respuesta[0]; div2.value=respuesta[1]; }
}

///////////////////////////////////////////////////////////////////////////////////////////////

function operacionManoObra(pagina,personal_nif,fecha,obra,idManoObra,turno){
	
	var div = document.getElementById('idPartida');
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=operacionManoObra&idPartida='+div.value+'&obra='+obra+'&pagina='+pagina
	+'&personal_nif='+personal_nif+'&fecha='+fecha+'&horario='+turno+'&idManoObra='+idManoObra;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_operacionManoObra
		}
			);	
}

function res_operacionManoObra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	refrescarTablaExaminadorManoObra2(respuesta[0]);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaObrasInfCopre()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxObras.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaObrasInfCopre;
		request.send(null);
	}

function llenarTablaObrasInfCopre()
	{
		var div = window.parent.document.getElementById('obras');
		if (request.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaProveedoresBuscar(rut,pagina)
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxBuscarProveedores.php?rut='+rut+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaProveedoresBuscar;
		request.send(null);
	}

function llenarTablaProveedoresBuscar()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaBuscarProveedores(rut,pagina){
		 refrescarTablaProveedoresBuscar(rut,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////

function cargarProveedorBusqueda(id,nombre){
	//alert(id+' - '+nombre);
	var proveedors_id = window.parent.document.getElementById('proveedor_id');
	var num = proveedors_id.options.length;

	for (i=0;i<num;i++){
	    if(id == proveedors_id[i].value){
	    	proveedors_id[i].selected="selected";
	    }
	} 
	
}	


///////////////////////////////////////////////////////////////////////////////////////////////

function validarDetalleIngresoBodega(idUsuario,valor){
	
	var div = document.getElementById('cantidad');
	//var div2 = document.getElementById('idUMedida');
	//var div3 = document.getElementById('precio');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=validarDetalleIngresoBodega&idUsuario='+idUsuario+'&valor='+valor+'&cantidad='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_validarDetalleIngresoBodega
		}
			);	
}

function res_validarDetalleIngresoBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	var div = document.getElementById('cantidad');
	
	cant='cantidad'+respuesta[2];
	//prec='precio'+respuesta[4];
	tot='total'+respuesta[2];
	var div4 = window.parent.document.getElementById(cant);
	//var div5 = window.parent.document.getElementById(prec);
	var div6 = window.parent.document.getElementById(tot);
	//var div6 = window.parent.document.getElementById('cantidad');
	
	//if(respuesta[0] == '1'){ ventanaDialogos("Supera Cantidad Maxima Permitida!! "); div.value = respuesta[1];  }
	//else{
		//part='presupuestopartida_id'+respuesta[4];
	//	var proveedors_id = window.parent.document.getElementById(part);
	//	var num = proveedors_id.options.length;

	//	for (i=0;i<num;i++){
	//	    if(respuesta[3] == proveedors_id[i].value){
	//	    	proveedors_id[i].selected="selected";
	//	    }
	//	} 
	
	if(parseFloat(respuesta[1]) > parseFloat(respuesta[6])) { ventanaDialogos("Supera Cantidad Maxima Permitida!! "); div.value = respuesta[6];  }
	else{
		div4.value=respuesta[1];
		//div5.value=respuesta[2];
		div6.value = respuesta[1] * respuesta[3];

	}
	
	
	
	//div3.value = respuesta[2];
	
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendos(pagina)
	{
	    var div = document.getElementById('busqueda');
	    //var periodo = $j("#cbxPeriodo").val();
        
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendos.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaArriendos;
		request.send(null);
	}

function llenarTablaArriendos()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}

function paginarTablaArriendos(pagina){
	refrescarTablaArriendos(pagina);
}


//////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaArriendoDetalleOC(opcion)
	{	    
		var div = document.getElementById('nombreArriendo');
		var div2 = document.getElementById('gdespacho');	
		var div3 = document.getElementById('ocompra');
		var div4 = document.getElementById('start_date');
		var div5 = document.getElementById('end_date');
		var div6 = document.getElementById('arriendoperiodo_id');
		
		if(div.value == ''){ ventanaDialogos("Ingrese Nombre de Arriendo"); return; }
		if(div2.value == ''){ ventanaDialogos("Ingrese Guia Despacho"); return; }
		if(div3.value == ''){ ventanaDialogos("Ingrese Orden de Compra"); return; }
		if(div6.value == ''){ ventanaDialogos("Seleccione Periodo"); return; }
		if(div4.value == ''){ ventanaDialogos("Ingrese Fecha Desde"); return; }
		if(div5.value == ''){ ventanaDialogos("Ingrese Fecha Hasta"); return; }
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosDetalleOC.php?ocompra='+div3.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url); 
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaArriendoDetalleOC;
		requestx.send(null);
	}

function llenarTablaArriendoDetalleOC()
	{
		var div = document.getElementById('detalleOC');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function agregarArriendo(obra,idUsuario,detalleordencompra_id,ocompra,valor){
	
	var div = document.getElementById('nombreArriendo');
	var div2 = document.getElementById('gdespacho');	
	var div3 = document.getElementById('ocompra');
	var div4 = document.getElementById('start_date');
	var div5 = document.getElementById('end_date');
	var div6 = document.getElementById('arriendoperiodo_id');
	
	if(div.value == ''){ ventanaDialogos("Ingrese Nombre de Arriendo"); return; }
	if(div2.value == ''){ ventanaDialogos("Ingrese Guia Despacho"); return; }
	if(div3.value == ''){ ventanaDialogos("Ingrese Orden de Compra"); return; }
	if(div6.value == ''){ ventanaDialogos("Seleccione Periodo"); return; }
	if(div4.value == ''){ ventanaDialogos("Ingrese Fecha Desde"); return; }
	if(div5.value == ''){ ventanaDialogos("Ingrese Fecha Hasta"); return; }
	
	diaValor = 'valordia'+valor;
	var div7 = document.getElementById(diaValor);
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarArriendo&nombreArriendo='+div.value+'&gdespacho='+div2.value
	+'&ocompra='+div3.value+'&start_date='+div4.value+'&end_date='+div5.value+'&arriendoperiodo_id='
	+div6.value+'&obra='+obra+'&idUsuario='+idUsuario+'&detalleordencompra_id='+detalleordencompra_id
	+'&valor='+valor+'&diaValor='+div7.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_agregarArriendo
		}
			);	
}

function res_agregarArriendo(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	refrescarTablaArriendoDetalleOC(respuesta[0]);
	refrescarTablaArriendos2(1)
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendos2(pagina)
	{
	    var div = window.parent.document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendos.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaArriendos2;
		request.send(null);
	}

function llenarTablaArriendos2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}



///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarArriendo(arriendo,pagina){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarArriendo&arriendo='+arriendo+'&pagina='+pagina;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarArriendo
		}
			);	
}

function res_eliminarArriendo(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	if(respuesta[0] == 1){ ventanaDialogos("No se puede Eliminar el Arriendo, Existen Consumos Asociados "); }
	refrescarTablaArriendos(respuesta[0]);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaCargarArriendo(idArriendo)
	{
	    var div = document.getElementById('idArriendo');
	    div.value=idArriendo;
	
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosDetalle.php?idArriendo='+idArriendo+'&accion=dameLaTabla';
		//alert(url); 
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarTablaCargarArriendo;
		requestz.send(null);
	}

function llenarTablaCargarArriendo()
	{
		var div = document.getElementById('detalleArriendo');	
		if (requestz.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestz.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestz.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function agregarArriendoControl(idUsuario){
	
	var div = document.getElementById('idArriendo');
	var div2 = document.getElementById('start_date');
	var div3 = document.getElementById('end_date');
	var div4 = document.getElementById('presupuestopartida_id');
	
	if(div.value == ''){ ventanaDialogos("Seleccione Arriendo"); return; }
	if(div2.value == ''){ ventanaDialogos("Ingrese Fecha Desde"); return; }
	if(div3.value == ''){ ventanaDialogos("Ingrese Fecha Hasta"); return; }
	if(div4.value == ''){ ventanaDialogos("Seleccione Partida"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarArriendoControl&arriendo='+div.value+'&start_date='+div2.value
	+'&end_date='+div3.value+'&idPartida='+div4.value+'&idUsuario='+idUsuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_agregarArriendoControl
		}
			);	
}

function res_agregarArriendoControl(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	var div2 = document.getElementById('start_date');
	var div3 = document.getElementById('end_date');
	var div4 = document.getElementById('presupuestopartida_id');
	
	div2.value = '';
	div3.value = '';
	div4.value = '';
	
	refrescarTablaCargarArriendo(respuesta[0]);
}

///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarArriendoControl(valor,arriendo){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarArriendoControl&arriendo='+arriendo+'&valor='+valor;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarArriendoControl
		}
			);	
}

function res_eliminarArriendoControl(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	refrescarTablaCargarArriendo(respuesta[0]);
}


//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCajaChica(pagina)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxCajaChica.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaCajaChica;
		request.send(null);
	}

function llenarTablaCajaChica()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center>" +
					"<img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

function paginarTablaCajaChica(pagina){
	refrescarTablaCajaChica(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////

function agregarCajaChica(obra){
	
	var div2 = document.getElementById('start_date');
	var div3 = document.getElementById('documento_id');
	var div4 = document.getElementById('folio');
	var div5 = document.getElementById('monto');
	var div6 = document.getElementById('presupuestopartida_id');
	var div7 = document.getElementById('idRecurso');
	var div8 = document.getElementById('cantidad');
	var div9 = document.getElementById('proveedor_id');
	
	if(div4.value == ''){ ventanaDialogos("Ingrese Folio"); return; }
	if(div5.value == ''){ ventanaDialogos("Ingrese Monto"); return; }
	if(div8.value == ''){ ventanaDialogos("Ingrese Cantidad"); return; }
	if(div7.value == ''){ ventanaDialogos("Ingrese Recurso"); return; }
		
	if(div3.value == 'FACTU' && div9.value == ''){ ventanaDialogos("Seleccione Proveedor"); return; }	
		
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarCajaChica&obra='+obra+'&start_date='+div2.value+'&idDocumento='+div3.value
	+'&idFolio='+div4.value+'&valor='+div5.value+'&idPartida='+div6.value+'&idRecurso='+div7.value+'&cantidad='+div8.value+'&proveedor_id='+div9.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post', 
			parameters : pars,
		    onComplete: res_agregarCajaChica
		}
			);	
}

function res_agregarCajaChica(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	var div4 = document.getElementById('folio');
	var div5 = document.getElementById('monto');
	var div7 = document.getElementById('idRecurso');
	var div8 = document.getElementById('recurso');
	
	div4.value = '';
	div5.value = '';
	div7.value = '';
	div8.value = '';
	refrescarTablaCajaChica(1);
}


///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarCajaChica(valor,pagina){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarCajaChica&valor='+valor+'&pagina='+pagina;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarCajaChica
		}
			);	
}

function res_eliminarCajaChica(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	refrescarTablaCajaChica(respuesta[0]);
}

///////////////////////////////////////////////////////////////////////////////////////////////

function cambiarCantidadSolictudMaterial(valor,idDetalleSolicitud,cantidad,idSolicitud){

	if(valor == 0 || valor == ''){ refrescarTablaRecursosObra2(idSolicitud); ventanaDialogos("Valor No Puede Ser 0"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarCantidadSolictudMaterial&valor='+valor+'&idDetalleSolicitud='+idDetalleSolicitud
	+'&cantidad='+cantidad+'&idSolicitud='+idSolicitud;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarCantidadSolictudMaterial
		}
			);	
}

function res_cambiarCantidadSolictudMaterial(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	refrescarTablaRecursosObra2(respuesta[0]);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaDetalleSolicitudCancelar(idDetalleSolicitud,idSolicitud,opcion)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxDetalleSolicitudCancelar.php?idDetalleSolicitud='+idDetalleSolicitud+'&idSolicitud='+idSolicitud+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url); 
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaDetalleSolicitudCancelar;
		requestx.send(null);
	}

function llenarTablaDetalleSolicitudCancelar()
	{
		var div = document.getElementById('solicitudMaterialBorrar');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center>" +
					"<img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarDetalleSolicitud(idDetalleSolicitud,idSolicitud){

	var div = document.getElementById('comentario');
	if(div.value == ''){ ventanaDialogos("Debe Ingresar un Comentario"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarDetalleSolicitud&idDetalleSolicitud='+idDetalleSolicitud
	+'&idSolicitud='+idSolicitud+'&valor='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarDetalleSolicitud
		}
			);	
}

function res_eliminarDetalleSolicitud(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	refrescarTablaDetalleSolicitudCancelar(respuesta[0],respuesta[1],1);
	refrescarTablaRecursosObra2(respuesta[1]);
}


//////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaSubContratos(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratos.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarTablaSubContratos;
		requestz.send(null);
	}

function llenarTablaSubContratos()
	{
		var div = document.getElementById('detalle');	
		if (requestz.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestz.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestz.responseText;	
		}
	}

function paginarTablaSubContratos(pagina){
	refrescarTablaSubContratos(pagina);
}


///////////////////////////////////////////////////////////////////////////////////////////////

function ingresarSubContrato(obra,idUsuario){
	
	var div = document.getElementById('nombreArriendo');
	var div2 = document.getElementById('ocompra');
	var div3 = document.getElementById('start_date');
	var div4 = document.getElementById('end_date');	
	var div5 = document.getElementById('facturacion');
	var div6 = document.getElementById('manoobra');
	var div7 = document.getElementById('material');
	var div8 = document.getElementById('proveedor_id');
	var div9 = document.getElementById('nfactura');

	
	if(div.value == ''){ ventanaDialogos("Ingrese Nombre Arriendo"); return; }
	if(div2.value == ''){ ventanaDialogos("Ingrese Orden de Compra"); return; }
	if(div3.value == ''){ ventanaDialogos("Ingrese Fecha Desde"); return; }
	if(div4.value == ''){ ventanaDialogos("Ingrese Fecha Hasta"); return; }
	if(div5.value == ''){ ventanaDialogos("Ingrese Monto Facturacion"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarSubContrato&obra='+obra+'&idUsuario='+idUsuario+'&nombreArriendo='+div.value+'&ocompra='+div2.value
	+'&start_date='+div3.value+'&end_date='+div4.value+'&facturacion='+div5.value+'&manoobra='+div6.value+'&material='+div7.value+'&proveedor_id='+div8.value+'&nfactura='+div9.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post', 
			parameters : pars,
		    onComplete: res_ingresarSubContrato
		}
			);	
}

function res_ingresarSubContrato(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	var div = document.getElementById('nombreArriendo');
	var div2 = document.getElementById('ocompra');
	var div3 = document.getElementById('start_date');
	var div4 = document.getElementById('end_date');	
	var div5 = document.getElementById('facturacion');
	var div6 = document.getElementById('manoobra');
	var div7 = document.getElementById('material');
	var div8 = document.getElementById('proveedor_id');
	var div9 = document.getElementById('nfactura');

	
	div.value = '';
	div2.value = '';
	div3.value = '';
	div4.value = '';
	div5.value = '';
	div6.value = '';
	div7.value = '';
	div8.value = '';
	div9.value = '';
	refrescarTablaSubContratos2(1);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaSubContratos2(pagina)
	{
	    var div = window.parent.document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratos.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaSubContratos2;
		request.send(null);
	}

function llenarTablaSubContratos2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarSubContrato(valor,pagina,idUsuario){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarSubContrato&valor='+valor+'&pagina='+pagina+'&idUsuario='+idUsuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarSubContrato
		}
			);	
}

function res_eliminarSubContrato(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaSubContratos(respuesta[0]);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var requesty = createAjax();

function refrescarTablaCargarSubContrato(idSubContrato)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratosPartida.php?idSubContrato='+idSubContrato+'&accion=dameLaTabla';
		//alert(url); 
		requesty.open(method,url);		
		requesty.onreadystatechange = llenarTablaCargarSubContrato;
		requesty.send(null);
	}

function llenarTablaCargarSubContrato()
	{
		var div = document.getElementById('detalleSubContrato');	
		if (requesty.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesty.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesty.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function agregarSubContratoPartida(valor){
		
	var div = document.getElementById('idPartida');	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarSubContratoPartida&valor='+valor+'&idPartida='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_agregarSubContratoPartida
		}
			);	
}

function res_agregarSubContratoPartida(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaCargarSubContrato(respuesta[0]);
}

///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarSubContratoPartida(valor,idSubContrato){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarSubContratoPartida&valor='+valor+'&idSubContrato='+idSubContrato;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarSubContratoPartida
		}
			);	
}

function res_eliminarSubContratoPartida(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaCargarSubContrato(respuesta[0]);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaEstadoPago(idSubContratoPartida,pagina)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratosPartidaControl.php?idSubContratoPartida='+idSubContratoPartida+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaEstadoPago;
		request.send(null);
	}

function llenarTablaEstadoPago()
	{
		var div = document.getElementById('detalleEstadoPago');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

function paginarTablaEstadoPago(pagina,idSubContratoPartida){
	refrescarTablaEstadoPago(idSubContratoPartida,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////

function ingresarEstadoDePago(idSubContratoPartida,obra,idUsuario){
		
	var div2 = document.getElementById('start_date');
	var div = document.getElementById('Aceptar');
	div.disabled="disabled";
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarEstadoDePago&idSubContratoPartida='+idSubContratoPartida+'&start_date='+div2.value+'&obra='+obra+'&idUsuario='+idUsuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_ingresarEstadoDePago
		}
			);	
}

function res_ingresarEstadoDePago(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaEstadoPago4(respuesta[0]);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaEstadoPago2(idSubContratoPartida)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratosPartidaControl.php?idSubContratoPartida='+idSubContratoPartida+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaEstadoPago2;
		request.send(null);
	}

function llenarTablaEstadoPago2()
	{
		var div = window.parent.document.getElementById('detalleEstadoPago');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarEstadoDePago(valor,idSubContratoPartida,pagina){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarEstadoDePago&valor='+valor+'&idSubContratoPartida='+idSubContratoPartida+'&pagina='+pagina;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarEstadoDePago
		}
			);	
}

function res_eliminarEstadoDePago(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaEstadoPago(respuesta[0],respuesta[1]);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaSubContratos3(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratos2.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaSubContratos3;
		requestx.send(null);
	}

function llenarTablaSubContratos3()
	{
		var div = document.getElementById('detalle');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
	}

function paginarTablaSubContratos3(pagina){
	refrescarTablaSubContratos3(pagina);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCargarSubContrato3(idSubContrato)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratosEstadoPago.php?idSubContrato='+idSubContrato+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaCargarSubContrato3;
		request.send(null);
	}

function llenarTablaCargarSubContrato3()
	{
		var div = document.getElementById('detalleSubContrato');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////

function cambiarMontoEstadoPago(valor,idUsuario,fila){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarMontoEstadoPago&valor='+valor+'&idUsuario='+idUsuario+'&fila='+fila;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarMontoEstadoPago
		}
			);	
}

function res_cambiarMontoEstadoPago(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaEstadoPago4(idSubContrato)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxSubContratosEstadoPago.php?idSubContrato='+idSubContrato+'&accion=dameLaTabla';
		//alert(url); 

		request.open(method,url);		
		request.onreadystatechange = llenarTablaEstadoPago4;
		request.send(null);
	}

function llenarTablaEstadoPago4()
	{
		var div = window.parent.document.getElementById('detalleSubContrato');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorSolicitudes(pagina)
	{
		var div = document.getElementById('tipomovimiento_id');
		var div2 = document.getElementById('documento_id');
		var div3 = document.getElementById('folio_id');
		var div4 = document.getElementById('start_date');
		var div5 = document.getElementById('end_date');
		var div8 = document.getElementById('ordencompra_id');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorMovimientoBodega.php?tipomovimiento_id='+div.value+
		'&documento_id='+div2.value+'&folio_id='+div3.value+'&start_date='+div4.value+
		'&end_date='+div5.value+'&ordencompra_id='+div8.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);
		request.onreadystatechange = llenarTablaMantenedorSolicitudes;
		request.send(null);
	}

function llenarTablaMantenedorSolicitudes()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

function paginarTablaMantenedorMovBod(pagina){
		 refrescarTablaMantenedorSolicitudes(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////

function borrarMovimientoBodega(valor,pagina,idUsuario){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=borrarMovimientoBodega&valor='+valor+'&idUsuario='+idUsuario+'&pagina='+pagina;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_borrarMovimientoBodega
		}
			);	
}

function res_borrarMovimientoBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaMantenedorSolicitudes(respuesta[0]);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaObrasExamSol()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxObrasSolMat.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaObrasExamSol;
		request.send(null);
	}

function llenarTablaObrasExamSol()
	{
		var div = document.getElementById('obras');
		if (request.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorSolicitudes(pagina)
	{
		var div = document.getElementById('solicitudmaterial_id');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('idPartida');
		var div4 = document.getElementById('idRecurso');
		var div5 = document.getElementById('ticket');
		if (div5.checked){
			div5.value=1;
		}else{
			div5.value=2;
		}
		var div6 = document.getElementById('end_date');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorSolicitudes.php?solicitudmaterial_id='+div.value+'&start_date='+div2.value+'&partida_nombre='+div3.value+'&recurso_nombre='+div4.value+'&ticket='+div5.value+'&pagina='+pagina+'&end_date='+div6.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExaminadorSolicitudes;
		request.send(null);
	}

function llenarTablaExaminadorSolicitudes()
	{
		var div = document.getElementById('detalle');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablasExaminadorSolicitudes(pagina){  
	refrescarTablaExaminadorSolicitudes(pagina);
}

/////////////////////////////////////////CARGAR COMBOS MENUS 2///////////////////////////////////////////////

function cargar_fechasCopre(valor) {

var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_fechasCopre&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_fechasCopre
 
	}
		);
}

function res_cargar_fechasCopre(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
var idMenu2 = document.getElementsByName("copreqperiodo_id2")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
	     
      for (x=0;x<=(respuesta["menu"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["menu"][x][1]));
		 op.setAttribute("value",respuesta["menu"][x][0]);
		 if(respuesta["menu"][x][0]==respuesta["menu"])op.setAttribute("selected","selected");						
		 idMenu2.appendChild(op);						
		 }
   
}	


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function refrescarTablaCopre(){
	//refrescarTablaCopre1();
	//refrescarTablaCopre2();
	//refrescarTablaCopre3();
	//refrescarTablaCopre4();
	div = document.getElementById('up');
	div.style.display = '';
	popup(550,1020);
}


///////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCopre1()
	{
		var div = document.getElementById('copreqperiodo_id');
		var div2 = document.getElementById('copreqperiodo_id2');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxInformeCopre.php?copreqperiodo_id='+div.value+
		'&copreqperiodo_id2='+div2.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);
		request.onreadystatechange = llenarTablaCopre1;
		request.send(null);
	}

function llenarTablaCopre1()
	{
		var div = document.getElementById('superiorIzq');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaCopre2()
	{
		var div = document.getElementById('copreqperiodo_id');
		var div2 = document.getElementById('copreqperiodo_id2');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxInformeCopre2.php?copreqperiodo_id='+div.value+
		'&copreqperiodo_id2='+div2.value+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);
		requestx.onreadystatechange = llenarTablaCopre2;
		requestx.send(null);
	}

function llenarTablaCopre2()
	{
		var div = document.getElementById('superiorDer');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////

var requesty = createAjax();

function refrescarTablaCopre3()
	{
		var div = document.getElementById('copreqperiodo_id');
		var div2 = document.getElementById('copreqperiodo_id2');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxInformeCopre3.php?copreqperiodo_id='+div.value+
		'&copreqperiodo_id2='+div2.value+'&accion=dameLaTabla';
		//alert(url);
		requesty.open(method,url);
		requesty.onreadystatechange = llenarTablaCopre3;
		requesty.send(null);
	}

function llenarTablaCopre3()
	{
		var div = document.getElementById('inferiorIzq');	
		if (requesty.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesty.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesty.responseText;	
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaCopre4()
	{
		var div = document.getElementById('copreqperiodo_id');
		var div2 = document.getElementById('copreqperiodo_id2');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxInformeCopre4.php?copreqperiodo_id='+div.value+
		'&copreqperiodo_id2='+div2.value+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);
		requestz.onreadystatechange = llenarTablaCopre4;
		requestz.send(null);
	}

function llenarTablaCopre4()
	{
		var div = document.getElementById('inferiorDer');	
		if (requestz.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestz.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestz.responseText;	
		}
	}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function efectoDatos(){
	Effect.toggle('datos', 'slide');
}

function muestraIcono(opcion){
	div = document.getElementById('up');
	div2 = document.getElementById('down');
	
	if(opcion == 1){ div.style.display = 'none'; div2.style.display = ''; }
	else{ div.style.display = ''; div2.style.display = 'none'; }
}

////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaCabecera(capitulo,partida,columna){

	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxInformeCopreCabecera.php?capitulo='+capitulo+
	'&partida='+partida+'&columna='+columna+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaCabecera;
	request.send(null);
}

function llenarTablaCabecera()
{
	var div = document.getElementById('cabecera');	

	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}


////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaDetalleMaterialCopre(idRecurso,idPartida,fecha){

	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxCopreDetalleMaterial.php?idRecurso='+idRecurso+
	'&idPartida='+idPartida+'&fecha='+fecha+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaDetalleMaterialCopre;
	request.send(null);
}

function llenarTablaDetalleMaterialCopre()
{
	var div = document.getElementById('detalle');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}


////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaDetalleSubContraoCopre(idRecurso,idPartida,fecha){

	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxCopreDetalleSubContrato.php?idRecurso='+idRecurso+
	'&idPartida='+idPartida+'&fecha='+fecha+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaDetalleSubContraoCopre;
	request.send(null);
}

function llenarTablaDetalleSubContraoCopre()
{
	var div = document.getElementById('detalle');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaDetalleArriendo(idRecurso,idPartida,fecha){

	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxCopreDetalleArriendo.php?idRecurso='+idRecurso+
	'&idPartida='+idPartida+'&fecha='+fecha+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaDetalleArriendo;
	request.send(null);
}

function llenarTablaDetalleArriendo()
{
	var div = document.getElementById('detalle');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaObrasOC()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxObrasOC.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaObrasOC;
		request.send(null);
	}

function llenarTablaObrasOC()
	{
		var div = document.getElementById('obras');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	
function obtenerControlInventario(idProyecto,opcion){
	
	var fecha = document.getElementById('start_date');
   if(opcion == 1){ window.location.href='pdfControlInventario.php?idProyecto='+idProyecto+'&fecha='+fecha.value; }
   else {  window.location.href='contenido/logobr/exportaciones/excelControlInventario.php?idProyecto='+idProyecto+'&fecha='+fecha.value; }
}

////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaExaminadorMovimientoMaterial(pagina){
	var div = document.getElementById('idRecurso');
	
	if(div.value == ""){ ventanaDialogos('Ingrese Nombre del Material'); return; }
	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxExaminadorMovimientoMaterial.php?pagina='+pagina+
	'&idRecurso='+div.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaExaminadorMovimientoMaterial;
	request.send(null);
}

function llenarTablaExaminadorMovimientoMaterial()
{
	var div = document.getElementById('examinador');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

function paginarTablaExaminadorMat(pagina){
	refrescarTablaExaminadorMovimientoMaterial(pagina);	
}

function limpiarEstadoOrdenesCompra(){
		
	window.location.href='administrador.php?go=estadoOrdenesCompra';
	
}

function pfdEstadoOrdenesC(action,action2)   {
     var x=document.forms.form;
     x.action=action;
	 x.submit();
	 x.action=action2;
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaEstadoOrdenesCompra(pagina)
	{
		var div3 = document.getElementById('recurso_nombre');
		var div4 = document.getElementById('ordencompra_id');
		var div5 = document.getElementById('partida_nombre');

		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxEstadoOrdenesCompra.php?recurso_nombre='+div3.value+'&ordencompra_id='+div4.value+'&partida_nombre='+div5.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaEstadoOrdenes;
		request.send(null);
	}

function llenarTablaEstadoOrdenes()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

function paginarTablaEstadoOrdenes(pagina){
	refrescarTablaEstadoOrdenesCompra(pagina);	
}
////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaInformeHistoricoPrecios(pagina){
	var div = document.getElementById('idProveedor');
	var div2 = document.getElementById('idPartida');
	var div3 = document.getElementById('idRecurso');
	var div4 = document.getElementById('start_date');
	var div5 = document.getElementById('end_date');
	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxInformeHistoricoPrecios.php?pagina='+pagina+
	'&idProveedor='+div.value+'&idPartida='+div2.value+'&idRecurso='+div3.value
	+'&start_date='+div4.value+'&end_date='+div5.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaInformeHistoricoPrecios;
	request.send(null);
}

function llenarTablaInformeHistoricoPrecios()
{
	var div = document.getElementById('examinador');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

function paginarTablasInformeHistoricoPrecios(pagina){
	refrescarTablaInformeHistoricoPrecios(pagina);
}

function limpiarDetalleManoObra(){
		
	window.location.href='administrador.php?go=detalleManoObra';
	
}

function pfdDetalleManoO(action,action2)   {
     var x=document.forms.form;
     x.action=action;
	 x.submit();
	 x.action=action2;
}

function excelDetalleManoO(action,action2)   {
     var x=document.forms.form;
     x.action=action;
	 x.submit();
	 x.action=action2;
}


////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaInformeSubContrato(pagina){
	var div = document.getElementById('idProveedor');
	var div2 = document.getElementById('idPartida');
	var div3 = document.getElementById('ordenCompra');
	var div4 = document.getElementById('start_date');
	var div5 = document.getElementById('end_date');
	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxInformeSubContrato.php?pagina='+pagina+
	'&idProveedor='+div.value+'&idPartida='+div2.value+'&ordenCompra='+div3.value
	+'&start_date='+div4.value+'&end_date='+div5.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaInformeSubContrato;
	request.send(null);
}

function llenarTablaInformeSubContrato()
{
	var div = document.getElementById('examinador');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

///////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarInformeCopre2(copreqperiodo_id,copreqperiodo_id2)
	{
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxInformeCopre.php?copreqperiodo_id='+copreqperiodo_id+
		'&copreqperiodo_id2='+copreqperiodo_id2+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);
		requestz.onreadystatechange = llenarTablaCopre1;
		requestz.send(null);
	}

function llenarTablaCopre1()
	{
		var div = document.getElementById('detalle');	
		if (requestz.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestz.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestz.responseText;	
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaDetallePrestamoCopre(idRecurso,idProyecto,idProyectoDestino){

	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxCopreDetallePrestamo.php?idRecurso='+idRecurso+
	'&idProyecto='+idProyecto+'&idProyectoDestino='+idProyectoDestino+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaDetallePrestamoCopre;
	request.send(null);
}

function llenarTablaDetallePrestamoCopre()
{
	var div = document.getElementById('detalle');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}


////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaCierreCopre(idCoprePeriodo){

	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxCopreCierrePeriodo.php?idCoprePeriodo='+idCoprePeriodo+
	'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaCierreCopre;
	request.send(null);
}

function llenarTablaCierreCopre()
{
	var div = document.getElementById('detalle');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaRecursosInventario(pagina){
	
	var div = document.getElementById('idRecurso');
	 	 div1 = document.getElementById('idInventario');
		 div2 = document.getElementById('recurso');
	

	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxRecursosInventario.php?pagina='+pagina+
	'&idRecurso='+div.value+'&idInventario='+div1.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaRecursosInventario;
	request.send(null);
	div.value ="";
	div2.value ="";
	div2.focus();
}

function llenarTablaRecursosInventario()
{
	var div = document.getElementById('inventario');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

function paginarTablaRecursosInv(pagina){
	refrescarTablaRecursosInventario(pagina);	
}

///////////////////////////////////////////////////////////////////////////////////////////////

function ingresarRecursoInv(){
	
	var div1 = document.getElementById('idInventario');
	var div2 = document.getElementById('idRecurso');
	var div3 = document.getElementById('seleccion');
	var div4 =  document.getElementById('recursos');
	var div5 = document.getElementById("idRecursos");	

	
	if (div3.value == 3){
		
		cadenaValores = new String()
		if (!hasOptions(div4)) { ventanaDialogos("Debe Ingresar al menos un Recurso"); return; }
		for (var i=0; i<div4.options.length; i++) {
		var o = div4.options[i];
		
		if (o.selected) {
			cadenaValores = cadenaValores + div4.options[i].value + ","
		}
		
		o.selected=false;
		}
		div5.value = cadenaValores.substr(0,cadenaValores.length-1);
	}
		
	if(div5.value == '' && div3.value == 3){ ventanaDialogos("Debe Seleccionar al menos un Recurso"); return; }

	if(div2.value == '' && div3.value == 1){ ventanaDialogos("Ingrese Recurso"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarRecursoInv&idRecursos='+div5.value+
	'&idInventario='+div1.value+
	'&idRecurso='+div2.value+'&seleccion='+div3.value;

	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post', 
			parameters : pars,
		    onComplete: res_ingresarRecursoInv
		}
			);	
}

function res_ingresarRecursoInv(originalRequest){
	div6=document.getElementById('recurso');
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	if (respuesta[1]>0){
		
		ventanaDialogos('El recurso '+div6.value+' No tiene un saldo Fisico Positivo');
		div6.value='';
		}

	refrescarTablaRecursosInventario(1);
}

function seleccionCantidadRecurso(a){
	
	var div1 = document.getElementById('porRecurso');
	var div2 = document.getElementById('todos');

	var div3 = document.getElementById('verRec1');
	var div4 = document.getElementById('verRec2');
	var div5 = document.getElementById('seleccion');
	var div6 = document.getElementById('porFamilia1');
	var div7 = document.getElementById('porFamilia2');
	var div8 = document.getElementById('verListadoRecursos');
	var div9 = document.getElementById('porFamilia');

	
	 if (a==2){
		 div1.style.visibility='hidden';
		 div2.style.visibility='visible';
		 div3.style.visibility='hidden';
		 div4.style.visibility='hidden';
		 div6.style.visibility='hidden';
		 div7.style.visibility='hidden';
		 div8.style.visibility='hidden';
		 div9.style.visibility='hidden';
		 div5.value=2;
	 }
	 if (a==1){
		 div2.style.visibility='hidden';
		 div1.style.visibility="visible";
		 div3.style.visibility="visible";
		 div4.style.visibility="visible";
		 div6.style.visibility='hidden';
		 div7.style.visibility='hidden';
		 div8.style.visibility='hidden';
		 div9.style.visibility='hidden';
		 div5.value=1;
		 
	 }
	 
	  if (a==3){
		 div2.style.visibility='hidden';
		 div1.style.visibility="hidden";
		 div3.style.visibility="hidden";
		 div4.style.visibility="hidden";
		 div6.style.visibility="visible";
		 div7.style.visibility='visible';
		 div8.style.visibility='visible';
		 div9.style.visibility='visible';
		 div5.value=3;
		 
	 }


}


///////////////////////////////////////////////////////////////////////////////////////////////

function llenarCampoSaldoInv(campoSaldo,saldo)
{
	var div = document.getElementById(campoSaldo);	
	div.value=saldo;
	
}

function editarInventario(valor,idRecurso,campo){
	
	var div1 = document.getElementById('idInventario');
	var div2 = document.getElementById('fecha');

	var proyecto = document.getElementById('idProyecto');
	
	if(div1.value == ''){ ventanaDialogos("No existe inventario "+div1.value); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=editarInventario&idProyecto='+proyecto.value+'&idInventario='+div1.value+'&idRecurso='+idRecurso+'&valor='+valor+'&campo='+campo+'&fecha='+div2.value;

	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post', 
			parameters : pars,
		    onComplete: res_editarInventario
		}
			);	
	

}


function res_editarInventario(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);

	if (respuesta[1].substring(0,5)=='saldo'){
	llenarCampoSaldoInv(respuesta[1],respuesta[2]);
	}

	
}

////////////////////////////////////////////////////////////////////////////////////////////////

function visarInventario(){
	
	var div1 = document.getElementById('idInventario');
	var div2 = document.getElementById('idUsuario');
	var div3 = document.getElementById('fecha');
	

	
	if(div1.value == ''){ ventanaDialogos("No existe inventario "+div1.value); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=visarInventario&idInventario='+div1.value+'&idUsuario='+div2.value+'&fecha='+div3.value;

	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post', 
			parameters : pars,
		    onComplete: res_visarInventario
		}
			);	
	

}


function res_visarInventario(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);

		if (respuesta[1]>0){
		ventanaDialogos("Debe ingresar la regularizaci&oacute;n y observaci&oacute;n correspondiente en todos los registros"); return; 
		}else{
			enviarCorreoInventario(2);
		}
		
		
	
  refrescarTablaEditarInventario(1);

	
}

////////////////////////////////////////////////////////////////////////////////////////////////

function finalizarEditarInventario(){
	
	var div1 = document.getElementById('idInventario');
	var div2 = document.getElementById('idUsuario');
	var div3 = document.getElementById('fecha');
	

	
	if(div1.value == ''){ ventanaDialogos("No existe inventario "+div1.value); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=finalizarEditarInventario&idInventario='+div1.value+'&idUsuario='+div2.value+'&fecha='+div3.value;

	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post', 
			parameters : pars,
		    onComplete: res_finalizarEditarInventario
		}
			);	
	

}


function res_finalizarEditarInventario(originalRequest){
	alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
		if (respuesta[1]==0){
		ventanaDialogos("Debe ingresar la cantidad en bodega en todos los registros "); return; 
		}else{
			enviarCorreoInventario(1);
		}

  refrescarTablaEditarInventario(1);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaTratos(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxTratos.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaTratos;
		request.send(null);
	}

function llenarTablaTratos()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}


////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function enviarCorreoInventario(estado)
	{	
		var div1 = document.getElementById('idInventario');
		var ruta = 'enviarCorreoInventario.php';
	
		if(div1.value == ''){ ventanaDialogos("No existe inventario "+div1.value); return; }
			 
		var method = 'post';
		var url = 'contenido/logobr/'+ruta+'?idInventario='+div1.value+'&estado='+estado+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaEnviarInventario;
		requestx.send(null);
	
	
	}

function llenarTablaEnviarInventario()
	{
		var div = document.getElementById('enviarCorreo');

		if (requestx.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
	}


////////////////////////////////////////////////////////////////////////////////////////////////

function refrescarTablaExaminadorSolicitudesExcel(pagina)
	{
		var div = document.getElementById('solicitudmaterial_id');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('idPartida');
		var div4 = document.getElementById('idRecurso');
		var div5 = document.getElementById('ticket');
		if (div5.checked){
			div5.value=1;
		}else{
			div5.value=2;
		}
		var div6 = document.getElementById('end_date');
		
		window.location.href='contenido/logobr/exportaciones/examinadorSolicitudesExcel.php?solicitudmaterial_id='+div.value+'&start_date='+div2.value+'&partida_nombre='+div3.value+'&recurso_nombre='+div4.value+'&ticket='+div5.value+'&end_date='+div6.value;
	
	}

////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();
function refrescarTablaDetalleInventario(pagina){
	
	var  div1 = document.getElementById('idInventario');
	var div2 = document.getElementById('regularizados');
		if (div2.checked){
			div2.value=1;
		}else{
			div2.value=2;
		}	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxDetalleInventario.php?pagina='+pagina+
	'&regularizados='+div2.value+'&idInventario='+div1.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaDetalleInventario;
	request.send(null);
}

function llenarTablaDetalleInventario()
{
	var div = document.getElementById('detalleInventario');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

function paginarTablaDetalleInv(pagina){
	refrescarTablaDetalleInventario(pagina);	
}

////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();
function refrescarTablaMaterialesPendientes(pagina){
	
	var  div1 = document.getElementById('idProyecto');	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxMaterialesPendientes.php?pagina='+pagina+
	'&idProyecto='+div1.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaMaterialesPendientes;
	request.send(null);
}

function llenarTablaMaterialesPendientes()
{
	var div = document.getElementById('materialesPendientes');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

function paginarTablaMaterialesPen(pagina){
	refrescarTablaMaterialesPendientes(pagina);	
}

////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();
function refrescarTablaPrestamosNoIngresados(pagina){	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxPrestamosNoIngresados.php?pagina='+pagina+
	'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaPrestamosNoIngresados;
	request.send(null);
}

function llenarTablaPrestamosNoIngresados()
{
	var div = document.getElementById('prestamosNoIngresados');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

function paginarTablaPrestamosNoIng(pagina){
	refrescarTablaPrestamosNoIngresados(pagina);	
}

////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function verRecursosFamilia(IdFamilia)
	{	

	
		if(IdFamilia == ''){ ventanaDialogos("No existe Familia "+IdFamilia); return; }
			 
		var method = 'post';
		var url = 'contenido/logobr/listadoRecursoFamilia.php?idFamilia='+IdFamilia+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = listarRecursoFamilia;
		requestx.send(null);
	
	
	}

function listarRecursoFamilia()
	{
		var div44 = document.getElementById('verListadoRecursos');

		if (requestx.readyState == 1)
		{	
			
			div44.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div44.style.background = '';	
			 div44.innerHTML = requestx.responseText;	
		}
	}

	
function hasOptions(obj) {
	if (obj!=null && obj.options!=null) {
		return true; 
	}
	return false;
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function validarCantidadesMovimBodega(fila,idMovimientoBodega,opcion){
	
	var cantidadx = fila+'folio';
	var cantidady = fila+'folio2';
	var cantidadz = fila+'folio3';
	
	var cantidad = document.getElementById(cantidadx);
	var cantidadDefecto = document.getElementById(cantidady);
	var cantidadInicial = document.getElementById(cantidadz);
	
	
	var fecha = window.parent.document.getElementById('start_date');
	
	if(cantidad.value == "" || cantidad.value == 0 || cantidad.value < 0){ cantidadDefecto.value = ''; ventanaDialogos("Ingrese Cantidad"); return; }		
		
	if(opcion == 'E')	{
		if(parseFloat(cantidad.value) > parseFloat(cantidadDefecto.value)){ 
			ventanaDialogos("Cantidad Supera el Maximo Permitido !!, Maximo: '"+cantidadDefecto.value+"'");  
		    cantidad.value = cantidadInicial.value;
			return;
		}		
		
	}
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=validarCantidadesMovimBodega&idMovimientoBodega='+idMovimientoBodega+'&fila='+fila+'&cantidad='+cantidad.value+'&cantidadDefecto='+cantidadDefecto.value+'&cantidadInicial='+cantidadInicial.value+'&fecha='+fecha.value+'&opcion='+opcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_validarCantidadesMovimBodega
		}
			);	
}

function res_validarCantidadesMovimBodega(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	//array($fila,$resto,$cantidad,$cantidadDefecto,$cantidadInicial,$opcion,$cantidadIng,$suma); 
	var cantidadx = respuesta[0]+'folio';	
	var cantidad = document.getElementById(cantidadx);
	if(respuesta[5] == 'S'){
		if(respuesta[2] > respuesta[1]){ 
				cantidad.value = respuesta[4]; 
				ventanaDialogos("Pedido Mayor a Stock en Bodega, Saldo: "+respuesta[1]+", Antes de Modificar, Favor validar Correctamente la Informacion !!"); 
				return;
		}
	}
	//window.location.href='administrador.php?go=visarSolicitudObra';
	//refrescarTablaVisacionSolicitudObra();
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaManoObraCosto(pagina)
	{
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('idRecurso');
		var div4 = document.getElementById('idCargo');
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxReporteManoObraCosto.php?start_date='+div.value+'&end_date='+div2.value+'&idRecurso='+div3.value+'&idCargo='+div4.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaManoObraCosto;
		request.send(null);
	}

function llenarTablaManoObraCosto()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaManoObraCosto(pagina){
	refrescarTablaManoObraCosto(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

function pfdDetalleManoObraCosto(){
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('idRecurso');
		var div4 = document.getElementById('idCargo');
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
        window.location.href='reporteManoObraCostoPdf.php?start_date='+div.value+'&end_date='+div2.value+'&idRecurso='+div3.value+'&idCargo='+div4.value;
		
	}
	
////////////////////////////////////////////////////////////////////////////////////////////////

function xlsDetalleManoObraCosto(){
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('idRecurso');
		var div4 = document.getElementById('idCargo');
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
        window.location.href='../logistica/contenido/logobr/exportaciones/excelReporteManoObraCosto.php?start_date='+div.value+'&end_date='+div2.value+'&idRecurso='+div3.value+'&idCargo='+div4.value;

	}
	
////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();
function refrescarTablaMantenedorMaterPartidas(pagina){	

	var div = document.getElementById('folio');
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxMantenedorMaterialesPartidas.php?pagina='+pagina+'&folio='+div.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarTablaMantenedorMaterPartidas;
	request.send(null);
}

function llenarTablaMantenedorMaterPartidas()
{
	var div = document.getElementById('detalle');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
	
}

function paginarTablaPrestamosNoIng(pagina){
	refrescarTablaPrestamosNoIngresados(pagina);	
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaObrasIHP()
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxObrasIHP.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaObrasIHP;
		request.send(null);
	}

function llenarTablaObrasIHP()
	{
		var div = document.getElementById('obras');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaArriendoDetalleOCFinal(opcion)
	{	    
		var div = document.getElementById('nombreArriendo');
		var div2 = document.getElementById('gdespacho');	
		var div3 = document.getElementById('ocompra');
		var div4 = document.getElementById('start_date');
		var div6 = document.getElementById('arriendoperiodo_id');
		
		if(div.value == ''){ ventanaDialogos("Ingrese Nombre de Arriendo"); return; }
		if(div2.value == ''){ ventanaDialogos("Ingrese Guia Despacho"); return; }
		if(div3.value == ''){ ventanaDialogos("Ingrese Orden de Compra"); return; }
		if(div6.value == ''){ ventanaDialogos("Seleccione Periodo"); return; }
		if(div4.value == ''){ ventanaDialogos("Ingrese Fecha Desde"); return; }
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosDetalleOCFinal.php?ocompra='+div3.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url); 
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaArriendoDetalleOCFinal;
		requestx.send(null);
	}

function llenarTablaArriendoDetalleOCFinal()
	{
		var div = document.getElementById('detalleOC');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarValorDia(valor,fila){

	

	var nombreFinal = "precio"+fila;	
	var cantidad = document.getElementById(nombreFinal);
	
	var nombreFinal2 = "valordia"+fila;	
	var cantidad2 = document.getElementById(nombreFinal2);
	
	var nombreFinal3 = "factor"+fila;	
	var cantidad3 = document.getElementById(nombreFinal3);
	
	if(valor < 1){ cantidad3.value = 1; 
	               cantidad2.value = parseFloat(cantidad.value) / 1;
				   ventanaDialogos("Cantidad de Dias no debe ser Menor a 1"); return; }
    
	cantidad2.value = parseFloat(cantidad.value) / parseFloat(valor);

}

///////////////////////////////////////////////////////////////////////////////////////////////

function agregarArriendoFinal(obra,idUsuario,detalleordencompra_id,ocompra,valor,opcion){
	
	var div = document.getElementById('nombreArriendo');
	var div2 = document.getElementById('gdespacho');	
	var div3 = document.getElementById('ocompra');
	var div4 = document.getElementById('start_date');
	var div6 = document.getElementById('arriendoperiodo_id');
	
	if(div.value == ''){ ventanaDialogos("Ingrese Nombre de Arriendo"); return; }
	if(div2.value == ''){ ventanaDialogos("Ingrese Guia Despacho"); return; }
	if(div3.value == ''){ ventanaDialogos("Ingrese Orden de Compra"); return; }
	if(div6.value == ''){ ventanaDialogos("Seleccione Periodo"); return; }
	if(div4.value == ''){ ventanaDialogos("Ingrese Fecha Desde"); return; }
	
	diaValor = 'valordia'+valor;
	var div7 = document.getElementById(diaValor);
	var nombreFinal = "factor"+valor;	
	var div8 = document.getElementById(nombreFinal);
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarArriendoFinal&nombreArriendo='+div.value+'&gdespacho='+div2.value
	+'&ocompra='+div3.value+'&start_date='+div4.value+'&arriendoperiodo_id='
	+div6.value+'&obra='+obra+'&idUsuario='+idUsuario+'&detalleordencompra_id='+detalleordencompra_id
	+'&valor='+valor+'&diaValor='+div7.value+'&dias='+div8.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_agregarArriendoFinal
		}
			);	
}

function res_agregarArriendoFinal(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	refrescarTablaArriendoDetalleOCFinal(respuesta[0]);
	refrescarTablaArriendos2(1)
}

///////////////////////////////////////////////////////////////////////////////////////////////

function agregarArriendoControlFinal(idUsuario){
	
	var div = document.getElementById('idArriendo');
	var div2 = document.getElementById('start_date');
	var div3 = document.getElementById('end_date');
	var div4 = document.getElementById('presupuestopartida_id');
	
	if(div.value == ''){ ventanaDialogos("Seleccione Arriendo"); return; }
	if(div2.value == ''){ ventanaDialogos("Ingrese Fecha Desde"); return; }
	if(div3.value == ''){ ventanaDialogos("Ingrese Fecha Hasta"); return; }
	if(div4.value == ''){ ventanaDialogos("Seleccione Partida"); return; }	
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarArriendoControlFinal&arriendo='+div.value+'&start_date='+div2.value
	+'&end_date='+div3.value+'&idPartida='+div4.value+'&idUsuario='+idUsuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_agregarArriendoControlFinal
		}
			);	
}

function res_agregarArriendoControlFinal(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	if(respuesta[2] == 0){
			var div2 = document.getElementById('start_date');
			var div3 = document.getElementById('end_date');
			var div4 = document.getElementById('presupuestopartida_id');
			
			div2.value = '';
			div3.value = '';
			div4.value = '';
			
			refrescarTablaCargarArriendo(respuesta[0]);
	}
	else{
		ventanaDialogos(respuesta[3]); return;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();

function refrescarTablaExaminadorArriendos(pagina)
	{
		var div = document.getElementById('arriendo_id');
		var div2 = document.getElementById('start_date');
		var div6 = document.getElementById('end_date');
		var div3 = document.getElementById('estado');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorArriendos.php?arriendo_id='+div.value+'&start_date='+div2.value+'&pagina='+pagina+'&end_date='+div6.value+'&estado='+div3.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExaminadorArriendos;
		request.send(null);
	}

function llenarTablaExaminadorArriendos()
	{
		var div = document.getElementById('detalle');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablasExaminadorArriendos(pagina){  
	refrescarTablaExaminadorArriendos(pagina);
}

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function modificarComentarioSolicitud(idSolicitud) {

var comentario = document.getElementById('comentario');	
var url='lib/consulta_json.php';
var pars = 'id_funcion=modificarComentarioSolicitud&idSolicitud='+idSolicitud+'&comentario='+comentario.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificarComentarioSolicitud
 
	}
		);

}

function res_modificarComentarioSolicitud(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  	
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendosTermino(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosTermino.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaArriendosTermino;
		request.send(null);
	}

function llenarTablaArriendosTermino()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaArriendosTermino(pagina){
	     refrescarTablaArriendosTermino(pagina);
}

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function arriendoTermino(idArriendo,idUsuario) {

var guia = document.getElementById('numeroGuia');	
var coment = document.getElementById('comentario');
var fecha = document.getElementById('start_date');

if(guia.value == ''){ ventanaDialogos("Ingrese Numero Guia Retiro"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=arriendoTermino&idArriendo='+idArriendo+'&idUsuario='+idUsuario+'&numeroGuia='+guia.value+'&comentario='+coment.value+'&start_date='+fecha.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_arriendoTermino
 
	}
		);

}

function res_arriendoTermino(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaArriendosTermino2(1);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendosTermino2(pagina)
	{
	    var div = window.parent.document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosTermino.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaArriendosTermino2;
		request.send(null);
	}

function llenarTablaArriendosTermino2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendosExtension(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosTerminoExtension.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaArriendosExtension;
		request.send(null);
	}

function llenarTablaArriendosExtension()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}
	

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function arriendoSolicitud(idArriendo,idUsuario) {

var cant = document.getElementById('cantidad');	
var coment = document.getElementById('comentario');

if(cant.value == ''){ ventanaDialogos("Ingrese Cantidad"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=arriendoSolicitud&idArriendo='+idArriendo+'&idUsuario='+idUsuario+'&cantidad='+cant.value+'&comentario='+coment.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_arriendoSolicitud
 
	}
		);

}

function res_arriendoSolicitud(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaArriendosExtension2(1);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaArriendosSolicitud(pagina){
	     refrescarTablaArriendosExtension(pagina);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendosExtension2(pagina)
	{
	    var div = window.parent.document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosTerminoExtension.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaArriendosExtension2;
		request.send(null);
	}

function llenarTablaArriendosExtension2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}
	}
	
////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablasInformeSubContratos(pagina){
	refrescarTablaInformeSubContrato(pagina);
	
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaIngresoSubContrato()
	{
	    var div = document.getElementById('nombreSubContrato');
		var div2 = document.getElementById('proveedor_id');
		
		if(div.value == ''){ ventanaDialogos("Ingrese Nombre Arriendo"); return; }
		if(div2.value == ''){ ventanaDialogos("Seleccione Proveedor"); return; }
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxIngresoSubContrato.php?nombreArriendo='+div.value+'&proveedor_id='+div2.value+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaIngresoSubContrato;
		request.send(null);
	}

function llenarTablaIngresoSubContrato()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			// parent.win.close();
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function generarTemporalIngresoDetalle(nombreUsuario,idProyecto) {

var div = document.getElementById('idPartida');	
var div2  = document.getElementById('subcontrato_nombre');
var div3  = document.getElementById('idUMedida');
var div4  = document.getElementById('cantidad');
var div5  = document.getElementById('punitario');

if(div.value == ''){ ventanaDialogos("Ingrese Partida"); return; }
if(div2.value == ''){ ventanaDialogos("Ingrese Nombre SubContrato"); return; }
if(div3.value == ''){ ventanaDialogos("Seleccione Unidad de Medida"); return; }
if(div4.value == ''){ ventanaDialogos("Ingrese Cantidad"); return; }
if(div5.value == ''){ ventanaDialogos("Ingrese Precio Unitario"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=generarTemporalIngresoDetalle&idUsuario='+nombreUsuario+'&idProyecto='+idProyecto
+'&idPartida='+div.value+'&subcontrato_nombre='+div2.value+'&idUMedida='+div3.value+'&cantidad='+div4.value+'&punitario='+div5.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_generarTemporalIngresoDetalle
 
	}
		);

}

function res_generarTemporalIngresoDetalle(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaIngresoSubContrato2(0);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaIngresoSubContrato2(opcion)
	{
	    var div = window.parent.document.getElementById('nombreSubContrato');
		var div2 = window.parent.document.getElementById('proveedor_id');
		
		if(div.value == ''){ ventanaDialogos("Ingrese Nombre Arriendo"); return; }
		if(div2.value == ''){ ventanaDialogos("Seleccione Proveedor"); return; }
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxIngresoSubContrato.php?nombreArriendo='+div.value+'&proveedor_id='+div2.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaIngresoSubContrato2;
		request.send(null);
	}

function llenarTablaIngresoSubContrato2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}
	}

	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function eliminarTemporalIngresoDetalle(idSubContratoDetalle) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=eliminarTemporalIngresoDetalle&idSubContratoDetalle='+idSubContratoDetalle;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_eliminarTemporalIngresoDetalle
	}
		);

}

function res_eliminarTemporalIngresoDetalle(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaIngresoSubContrato2();

}


//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function guardarSubContrato(nombreUsuario,idProyecto) {

var div = document.getElementById('nombreSubContrato');
var div2 = document.getElementById('proveedor_id');
var div3 = document.getElementById('tipo');
var div4 = document.getElementById('start_date');
var div5 = document.getElementById('end_date');
var div6 = document.getElementById('tiposDocumentos');
var div7 = document.getElementById('documentosAnexos');
var div8 = document.getElementById('retencion');
		
if(div.value == ''){ ventanaDialogos("Ingrese Nombre Arriendo"); return; }
if(div2.value == ''){ ventanaDialogos("Seleccione Proveedor"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=guardarSubContrato&idUsuario='+nombreUsuario+'&idProyecto='+idProyecto
+'&nombreSubContrato='+div.value+'&idProveedor='+div2.value+'&tipo='+div3.value+'&start_date='+div4.value+'&end_date='+div5.value+'&tiposDocumentos='+div6.value+'&documentosAnexos='+div7.value+'&retencion='+div8.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_guardarSubContrato
	}
		);

}

function res_guardarSubContrato(originalRequest){
	//alert(originalRequest.responseText);
	var div = document.getElementById('nombreSubContrato');
	var div2 = document.getElementById('proveedor_id');
	
	eval("var respuesta=" + originalRequest.responseText);  
	
	refrescarTablaIngresoSubContrato2(respuesta[0]);
    div.value="";
	div2.value="";
	
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorSubContrato(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorSubContrato.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorSubContrato;
		request.send(null);
	}

function llenarTablaMantenedorSubContrato()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}
/////////////////////////////////////////////////////////

	
function refrescarTablaAnexoSubContrato(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxAnexoSubContrato.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaAnexoSubContrato;
		request.send(null);
	}	
	function llenarTablaAnexoSubContrato()
	{
		var div = document.getElementById('detalle_anexo');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}
	
function refrescarTablaAnexoSubContrato2()
	{
	    //var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxAnexoSubContrato.php?&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaAnexoSubContrato2;
		request.send(null);
	}		
	
	function llenarTablaAnexoSubContrato2()
	{
		var div = window.parent.document.getElementById('detalle_anexo');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 //div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
			 parent.win.close();
		}
	}
	
	
	
	
	
	
	
	function paginarTablaAnexoSubContrato(pagina){
	
	   refrescarTablaAnexoSubContrato(pagina);
	}
	
	
	
	
	
	
/////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaMantenedorSubContrato(pagina){
	
	   refrescarTablaMantenedorSubContrato(pagina);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function visarSubContrato(idSubContrato,idUsuario,estado,visacion,pagina){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=visarSubContrato&idSubContrato='+idSubContrato+'&idUsuario='+idUsuario+'&estado='+estado+'&visacion='+visacion+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_visarSubContrato
	}
		);

}

function res_visarSubContrato(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaMantenedorSubContratoVisar(respuesta[0]);

}


//////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaMantenedorAnexoSubContratoVisar(pagina){	
	     refrescarTablaMantenedorAnexoSubContratoVisar(pagina);	
}



//////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaMantenedorSubContratoVisar(pagina){	
	     refrescarTablaMantenedorSubContratoVisar(pagina);	
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorSubContratoVisar(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorSubContratoVisar.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorSubContratoVisar;


		request.send(null);
	}

function llenarTablaMantenedorSubContratoVisar()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}
	
	function refrescarTablaMantenedorAnexoSubContratoVisar(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorAnexoSubContratoVisar.php?busqueda='+div.value+'&pagina='+pagina+    					    	'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorAnexoSubContratoVisar;
		request.send(null);
	}
	
	function llenarTablaMantenedorAnexoSubContratoVisar()
	{
		var div = document.getElementById('detalle_visacion');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}
	
	
	
	
//////////////////////////////////////////////////////////////////////////////////////////////////////


var request = createAjax();

function refrescarTablaMantenedorSubContratoVisar(pagina)
	{
	    var div = window.parent.document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorSubContratoVisar.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorSubContratoVisar2;
		request.send(null);
	}

function llenarTablaMantenedorSubContratoVisar2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////

function visarSubContratoG(idSubContrato,idUsuario,estado,visacion,pagina){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=visarSubContratoG&idSubContrato='+idSubContrato+'&idUsuario='+idUsuario+'&estado='+estado+'&visacion='+visacion+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_visarSubContratoG
	}
		);

}

function res_visarSubContratoG(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaMantenedorSubContratoVisar(respuesta[0]);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function rechazarSubContrato(idSubContrato,idUsuario,estado,visacion,pagina){
	
var div = document.getElementById('comentario');	

if(div.value == ''){ ventanaDialogos("Debe ingresar un Comentario !!"); return; }
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=rechazarSubContrato&idSubContrato='+idSubContrato+'&idUsuario='+idUsuario+'&estado='+estado+'&visacion='+visacion+'&pagina='+pagina+'&comentario='+div.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_rechazarSubContrato
	}
		);

}

function res_rechazarSubContrato(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaMantenedorSubContratoVisar2(respuesta[0]);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorEstadosDePago(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorEstadoDePago.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorEstadosDePago;
		request.send(null);
	}

function llenarTablaMantenedorEstadosDePago()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}
	
	function refrescarTablaMantenedorEstadosDePago2()
	{
	    //var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorEstadoDePago.php?&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorEstadosDePago2;
		request.send(null);
	}
	function llenarTablaMantenedorEstadosDePago2()
	{
		var div = parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
			 parent.win.close();
			 
		}
	}
	
	
	
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaMantenedorEstadoPago(pagina){
	     refrescarTablaMantenedorEstadosDePago(pagina);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarEstadoPagoTemp(cantidad,idPartida,idUsuario,fila,total,porcentaje,valor,idSubContratoDetalle){

if(cantidad == ''){ ventanaDialogos("Debe ingresar un Numero !!"); return; }
if(parseFloat(cantidad) <= 0) { ventanaDialogos("Valor debe ser Mayor a 0"); return; }
if(parseFloat(cantidad) > 100) {
	                            var nombreFinal = fila+"porcentaje";	
								var div = document.getElementById(nombreFinal);
								div.value = '';
								ventanaDialogos("Valor NO debe ser Mayor a 100%"); return; 
								}
if(parseFloat(cantidad) <= parseFloat(porcentaje)) { 
								var nombreFinal = fila+"porcentaje";	
								var div = document.getElementById(nombreFinal);
								div.value = '';
								ventanaDialogos("Valor debe ser Mayor a Porcentaje Actual de Avance"); return; 
								}
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarEstadoPagoTemp&cantidad='+cantidad+'&idPartida='+idPartida+'&idUsuario='+idUsuario+'&fila='+fila+'&total='+total+'&porcentaje='+porcentaje+'&valor='+valor+'&idSubContratoDetalle='+idSubContratoDetalle;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_cambiarEstadoPagoTemp
	}
		);

}

function res_cambiarEstadoPagoTemp(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	//refrescarTablaMantenedorSubContratoVisar2(respuesta[0]);
	
	var nombreFinal = respuesta[0]+"total";	
	var div = document.getElementById(nombreFinal);
	
	div.value = dar_formato(respuesta[1]);
	
	var nombreFinal = respuesta[0]+"porcentaje2";	
	var div = document.getElementById(nombreFinal);
	
	div.value = respuesta[2];
	
	var nombreFinal = respuesta[0]+"total2";	
	var div = document.getElementById(nombreFinal);
	
	div.value = dar_formato(respuesta[3]);
	
	var div = document.getElementById('retenciones');
	div.value = dar_formato(Math.round(respuesta[4]));
	
	cambiarEstadoPagoTempSum();
	cambiarEstadoPagoTempSum2();

}

///////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarEstadoPagoTempSum(){
	
	var div = document.getElementById('filasR');
	var div3 = document.getElementById('totales');
	var div6 = document.getElementById('totalR');
	var div7 = document.getElementById('totalesDif');
	var sumaFinal, num, x, sumaFinal2;
    sumanFinal = 0;
	sumanFinal2 = 0;
	
	for(x = 1; x <= div.value; x++) {
		
		var nombreFinal = x+"total";	
		var div2 = document.getElementById(nombreFinal);
		if(div2.value == ''){ num = 0; }
		else{ num = div2.value; }
		
		sumanFinal = parseFloat(sumanFinal) + parseFloat(quitar_formato(num));
		
	}
   //alert('sss');
	div3.value = dar_formato(sumanFinal);
	//div7.value = parseInt(div6.value) - parseInt(sumanFinal);
	
	///////////////////////////////////////////////////////////////////////////
	
	var div4 = document.getElementById('porcentajes');
	
	div4.value = (parseFloat(sumanFinal) * 100) / parseFloat(div6.value);

}

///////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarEstadoPagoTempSum2(){
	
	var div = document.getElementById('filasR');
	var div3 = document.getElementById('totales2');
	var div6 = document.getElementById('totalR');
	var div7 = document.getElementById('totalesDif');
	var div4 = document.getElementById('retenciones');
	var div5 = document.getElementById('apago');
	var sumaFinal, num, x, sumaFinal2;
    sumanFinal = 0;
	sumanFinal2 = 0;
	
	for(x = 1; x <= div.value; x++) {
		
		var nombreFinal = x+"total2";	
		var div2 = document.getElementById(nombreFinal);
		if(div2.value == ''){ num = 0; }
		else{ num = div2.value; }
		
		sumanFinal = parseFloat(sumanFinal) + parseFloat(quitar_formato(num));
		
	}
   // alert(sumanFinal);
	 div3.value = dar_formato(sumanFinal);
	
	 var sumaF = parseFloat(sumanFinal) - parseFloat(quitar_formato(div4.value));
	// alert(div4.value);
	 div5.value = dar_formato(sumaF);
	
	///////////////////////////////////////////////////////////////////////////
	
	var div4 = document.getElementById('porcentajes2');
	
	div4.value = (parseFloat(sumanFinal) * 100) / parseFloat(div6.value);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function guardarEstadoPago(idSubContrato,idUsuario){
	
var div = document.getElementById('aceptar');
div.disabled="disabled";


var fechas = document.getElementById('start_date');
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=guardarEstadoPago&idSubContrato='+idSubContrato+'&idUsuario='+idUsuario+'&fecha='+fechas.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_guardarEstadoPago
	}
		);

}

function res_guardarEstadoPago(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
    refrescarTablaMantenedorEstadosDePago2();
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaVisarEstadosDePago(pagina)
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxVisarEstadosDePago.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaVisarEstadosDePago;
		request.send(null);
	}

function llenarTablaVisarEstadosDePago()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function visarEstadoPago(idEstadoPago,idUsuario,estado,visacion,pagina){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=visarEstadoPago&idEstadoPago='+idEstadoPago+'&idUsuario='+idUsuario+'&estado='+estado+'&visacion='+visacion+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_visarEstadoPago
	}
		);

}

function res_visarEstadoPago(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaVisarEstadosDePago(respuesta[0]);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function rechazarEstadoPago(idEstadoPago,idUsuario,estado,visacion,pagina){
	
var div = document.getElementById('comentario');	

if(div.value == ''){ ventanaDialogos("Debe ingresar un Comentario !!"); return; }
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=rechazarEstadoPago&idEstadoPago='+idEstadoPago+'&idUsuario='+idUsuario+'&estado='+estado+'&visacion='+visacion+'&pagina='+pagina+'&comentario='+div.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_rechazarEstadoPago
	}
		);

}

function res_rechazarEstadoPago(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaVisarEstadosDePago2(respuesta[0]);

}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaVisarEstadosDePago2(pagina)
	{
	    var div = window.parent.document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxVisarEstadosDePago.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaVisarEstadosDePago2;
		request.send(null);
	}

function llenarTablaVisarEstadosDePago2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////

function visarEstadoPagoProf(idEstadoPago,idUsuario,estado,visacion,pagina){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=visarEstadoPagoProf&idEstadoPago='+idEstadoPago+'&idUsuario='+idUsuario+'&estado='+estado+'&visacion='+visacion+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_visarEstadoPagoProf
	}
		);

}

function res_visarEstadoPagoProf(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	parent.win.close();

}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarEstadoPagoTempMod(cantidad,idPartida,idUsuario,fila,total,porcentaje,valor,idSubContratoDetalle,estadoPagoF_id){

if(cantidad == ''){ ventanaDialogos("Debe ingresar un Numero !!"); return; }
if(parseFloat(cantidad) <= 0) { ventanaDialogos("Valor debe ser Mayor a 0"); return; }
if(parseFloat(cantidad) > 100) {
	                            var nombreFinal = fila+"porcentaje";	
								var div = document.getElementById(nombreFinal);
								div.value = '';
								ventanaDialogos("Valor NO debe ser Mayor a 100%"); return; 
								}
if(parseFloat(cantidad) <= parseFloat(porcentaje)) { 
								var nombreFinal = fila+"porcentaje";	
								var div = document.getElementById(nombreFinal);
								div.value = '';
								ventanaDialogos("Valor debe ser Mayor a Porcentaje Actual de Avance"); return; 
								}
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarEstadoPagoTempMod&cantidad='+cantidad+'&idPartida='+idPartida+'&idUsuario='+idUsuario+'&fila='+fila+'&total='+total+'&porcentaje='+porcentaje+'&valor='+valor+'&idSubContratoDetalle='+idSubContratoDetalle+'&estadoPagoF_id='+estadoPagoF_id;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_cambiarEstadoPagoTempMod
	}
		);

}

function res_cambiarEstadoPagoTempMod(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	//refrescarTablaMantenedorSubContratoVisar2(respuesta[0]);
	
var nombreFinal = respuesta[0]+"total";	
	var div = document.getElementById(nombreFinal);
	
	div.value = dar_formato(respuesta[1]);
	
	var nombreFinal = respuesta[0]+"porcentaje2";	
	var div = document.getElementById(nombreFinal);
	
	div.value = respuesta[2];
	
	var nombreFinal = respuesta[0]+"total2";	
	var div = document.getElementById(nombreFinal);
	
	div.value = dar_formato(respuesta[3]);
	
	var div = document.getElementById('retenciones');
	div.value = dar_formato(respuesta[4]);
	
	cambiarEstadoPagoTempSum();
	cambiarEstadoPagoTempSum2();

}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function guardarEstadoPagoMod(idEstadoPago,idUsuario){
	
var div = document.getElementById('aceptar');
//div.disabled="disabled";

var fechas = document.getElementById('start_date');
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=guardarEstadoPagoMod&idEstadoPago='+idEstadoPago+'&idUsuario='+idUsuario+'&fecha='+fechas.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_guardarEstadoPagoMod
	}
		);

}

function res_guardarEstadoPagoMod(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
    parent.win.close();
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorSubcontratos(pagina)
	{
		var div = document.getElementById('busqueda');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('end_date');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorSubcontratos.php?busqueda='+div.value+'&start_date='+div2.value+'&pagina='+pagina+'&end_date='+div3.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExaminadorSubcontratos;
		request.send(null);
	}

function llenarTablaExaminadorSubcontratos()
	{
		var div = document.getElementById('detalle');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaExaminadorSubcontratos(pagina){  
	refrescarTablaExaminadorSubcontratos(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function refrescarTablaCopreFinal(){
	//refrescarTablaCopre1();
	//refrescarTablaCopre2();
	//refrescarTablaCopre3();
	//refrescarTablaCopre4();
	div = document.getElementById('up');
	div.style.display = '';
	popup2(550,1020);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarInformeCopreFinal2(copreqperiodo_id,copreqperiodo_id2)
	{
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxInformeCopreFinal.php?copreqperiodo_id='+copreqperiodo_id+
		'&copreqperiodo_id2='+copreqperiodo_id2+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);
		requestz.onreadystatechange = llenarInformeCopreFinal2;
		requestz.send(null);
	}

function llenarInformeCopreFinal2()
	{
		var div = document.getElementById('detalle');	
		if (requestz.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestz.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestz.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaReprocesarManoObra(pagina)
	{
		var div = document.getElementById('copreqperiodo_id');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxReprocesarManoObra.php?periodo='+div.value+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaReprocesarManoObra;
		request.send(null);
	}

function llenarTablaReprocesarManoObra()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////

function eliminarSubcontratoF(idSubContrato,pagina){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=eliminarSubcontratoF&idSubContrato='+idSubContrato+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_eliminarSubcontratoF
	}
		);

}

function res_eliminarSubcontratoF(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaMantenedorSubContrato($respuesta[0]);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorPartidas()
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorPartidas.php?accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);
		request.onreadystatechange = llenarTablaExaminadorPartidas;
		request.send(null);
	}

function llenarTablaExaminadorPartidas()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaIngresoAnexoSubContrato(opcion)
	{
		var div = document.getElementById('subcontrato_id');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxIngresoAnexoSubContrato.php?subcontrato_id='+div.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);
		request.onreadystatechange = llenarTablaIngresoAnexoSubContrato;
		request.send(null);
	}

function llenarTablaIngresoAnexoSubContrato()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = request.responseText;
			// parent.win.close();
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaIngresoAnexoSubContrato2(opcion)
	{
		var div = window.parent.document.getElementById('subcontrato_id');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxIngresoAnexoSubContrato.php?subcontrato_id='+div.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);
		request.onreadystatechange = llenarTablaIngresoAnexoSubContrato2;
		request.send(null);
	}

function llenarTablaIngresoAnexoSubContrato2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = request.responseText;
			 parent.win.close();
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function generarTemporalIngresoDetalleAnexo(nombreUsuario,idProyecto,idAnexoDetalle,subcontrato_id) {
	
	var div = document.getElementById('idPartida');	
	var div2 = document.getElementById('subcontrato_nombre');
	var div3 = document.getElementById('idUMedida');
	
	if(idAnexoDetalle > 0){			
		var idPartida = 0;				
		var subcontrato_nombre = 0;		
		var idUMedida = 0;	
	}
	else{
		var idPartida = div.value;
		var subcontrato_nombre = div2.value;
		var idUMedida = div3.value;		
	}
	
	var div4 = document.getElementById('cantidad');
	var cantidad = div4.value;
	var div5 = document.getElementById('punitario');
	var punitario = div5.value;
	
	if(idAnexoDetalle > 0){
		
		if(div.value == ''){ ventanaDialogos("Ingrese Partida"); return; }
		if(div2.value == ''){ ventanaDialogos("Ingrese Nombre SubContrato"); return; }
		if(div3.value == ''){ ventanaDialogos("Seleccione Unidad de Medida"); return; }
	}
	if(div4.value == ''){ ventanaDialogos("Ingrese Cantidad"); return; }
	if(div5.value == ''){ ventanaDialogos("Ingrese Precio Unitario"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarTemporalIngresoDetalleAnexo&idUsuario='+nombreUsuario+'&idProyecto='+idProyecto
	+'&idPartida='+idPartida+'&subcontrato_nombre='+subcontrato_nombre+'&idUMedida='+idUMedida+'&cantidad='+cantidad
	+'&punitario='+punitario+'&idAnexoDetalle='+idAnexoDetalle+'&subcontrato_id='+subcontrato_id;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters: pars,
			onComplete: res_generarTemporalIngresoDetalleAnexo
		}
			);
	
	}
	
	function res_generarTemporalIngresoDetalleAnexo(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaIngresoAnexoSubContrato2(2);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function guardarAnexoSubContrato(idUsuario){
	
var div1 = document.getElementById('aceptar');
div1.disabled="disabled";

var div = document.getElementById('subcontrato_id');
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=guardarAnexoSubContrato&idSubContrato='+div.value+'&idUsuario='+idUsuario;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_guardarAnexoSubContrato
	}
		);

}

function res_guardarAnexoSubContrato(originalRequest){
	//alert(originalRequest.responseText);	
	eval("var respuesta=" + originalRequest.responseText);  	
   // parent.win.close();
   refrescarTablaIngresoAnexoSubContrato(3);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaReprocesarManoObraPersonalSup(pagina)
	{
		var div = document.getElementById('copreqperiodo_id');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxReprocesarManoObraPersonalSup.php?periodo='+div.value+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaReprocesarManoObraPersonalSup;
		request.send(null);
	}

function llenarTablaReprocesarManoObraPersonalSup()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}
	
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorManoObraPersonalSup(pagina)
	{
		var div = document.getElementById('copreqperiodo_id');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminarManoObraPersonalSup.php?periodo='+div.value+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaExaminadorManoObraPersonalSup;
		request.send(null);
	}

function llenarTablaExaminadorManoObraPersonalSup()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{	
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarInformeCopreDetalleManoObra(idPartida,fechaActual)
	{		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminarManoObraCopre.php?idPartida='+idPartida+'&fechaActual='+fechaActual+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);
		request.onreadystatechange = llenarInformeCopreDetalleManoObra;
		request.send(null);
	}

function llenarInformeCopreDetalleManoObra()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = request.responseText;
			// parent.win.close();
		}
	}
	
function paginarTablaVisarEstadosDePago(pagina)
    {
		refrescarTablaVisarEstadosDePago(pagina);		
		
	}
	
////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorEstadosDePago(pagina)
	{
		var div = document.getElementById('busqueda');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('end_date');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorEstadosPagos.php?busqueda='+div.value+'&start_date='+div2.value+'&pagina='+pagina+'&end_date='+div3.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExaminadorEstadosDePago;
		request.send(null);
	}

function llenarTablaExaminadorEstadosDePago()
	{
		var div = document.getElementById('detalle');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaExaminadorEstadosDePago(pagina){  
	refrescarTablaExaminadorEstadosDePago(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorProveedores(pagina)
	{
	    var div = document.getElementById('nombre');
	    var div2 = document.getElementById('partida_codigo');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorProveedores.php?nombre='+div.value+'&partida_codigo='+div2.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		




		request.onreadystatechange = llenarTablaExaminadorProveedores;
		request.send(null);
	}

function llenarTablaExaminadorProveedores()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			//parent.win.close();
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaExaminadorProveedores(pagina){

		 refrescarTablaExaminadorProveedores(pagina);

}


///////////////////////////////////////////////////////////////////////////////////////////////////

function cargarDatosSubcontratista(){

var div = document.getElementById('proveedor_id');

var url='lib/consulta_json.php';
var pars = 'id_funcion=cargarDatosSubcontratista&proveedor_id='+div.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_cargarDatosSubcontratista
	}
		);

}

function res_cargarDatosSubcontratista(originalRequest){
	//alert(originalRequest.responseText);
    
	eval("var respuesta=" + originalRequest.responseText); 
	//refrescarTablaMantenedorSubContrato($respuesta[0]);
	var div1 = document.getElementById('proveedor_replegal');
	var div2 = document.getElementById('proveedor_repleg_rut');
	var div3 = document.getElementById('proveedor_repleg_rut_dv');
    
	div1.value=respuesta['proveedor'][0];
	div2.value=respuesta['proveedor'][1];
	div3.value=respuesta['proveedor'][2];
    
}

function paginarTablaMantenedorMaterPart(pagina){
	refrescarTablaMantenedorMaterPartidas(pagina);	
	
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaValesImprimir(pagina)
	{
		var div = document.getElementById('var2temp');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('end_date');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxValesImprimir.php?var2temp='+div.value+'&start_date='+div2.value+'&pagina='+pagina+'&end_date='+div3.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaValesImprimir;
		request.send(null);
	}
var idTemp;	
function guardarArchivo(id, estado){

	if(estado==0){
		idTemp = id;
		$j('#fondo').attr('class','modal-backdrop  in');
		$j('#formArchivo').attr('class','modal hide overlay in');
		$j('#formArchivo').show();
		$j('#idHidden').val(id);		
	}else{
		if(idTemp!=null){
			window.location.href="contenido/logobr/adjuntarArchivo.php?id="+idTemp;
		}
	}
	$j('#archivo').fileinput({
        language: 'es',
        allowedFileExtensions: ['jpg', 'png', 'pdf'],
        showUpload: false,
        textEncoding : 'UTF-8'
    });
 }
 
 function ocultarFormArchivo(){
 	$j('#formArchivo').attr('class','');
	$j('#fondo').attr('class','');
 }

function llenarrefrescarTablaValesImprimir()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaValesImprimir(pagina){  
		 refrescarTablaValesImprimir(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaValesCajaChica(pagina)
	{
		var div = document.getElementById('var2temp');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxValesCajaChica.php?var2temp='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaValesCajaChica;
		request.send(null);
	}

function llenarrefrescarTablaValesCajaChica()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaValesCajaChica(pagina){  
		 refrescarTablaValesCajaChica(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDetalleManoObra(pagina)
	{
		var div = document.getElementById('recurso');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('end_date');
		var div4 = document.getElementById('partida');
		var div5 = document.getElementById('cargo');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxDetalleManoObras.php?recurso='+div.value+'&start_date='+div2.value+'&end_date='+div3.value+'&partida='+div4.value+'&cargo='+div5.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaDetalleManoObra;
		request.send(null);
	}

function llenarrefrescarTablaDetalleManoObra()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = request.responseText;
		}	
	}

function paginarTablaDetalleManoObra(pagina){  
		 refrescarTablaDetalleManoObra(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCopreCerrado(pagina)
	{
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorCopreCerrado.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaCopreCerrado;
		request.send(null);
	}

function llenarrefrescarTablaCopreCerrado()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaCopreCerrado(pagina){  
		 refrescarTablaCopreCerrado(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

function xlsConciliacionManoObra(){
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('tipo');
		//alert(div3.value);
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
        window.location.href='../logistica/contenido/logobr/exportaciones/excelConciliacionManoObra.php?start_date='+div.value+'&end_date='+div2.value+'&tipo='+div3.value;

	}
	
	
////////////////////////////////////////////////////////////////////////////////////////////////

function xlsConciliacionManoObraTest(){
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('tipo');
		//alert(div3.value);
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
        window.location.href='../logistica/contenido/logobr/exportaciones/testExcelConciliacionManoObra.php?start_date='+div.value+'&end_date='+div2.value+'&tipo='+div3.value;

	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaConciliacionManoObra(pagina)
	{
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('tipo');
		
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxConciliacionManoObra.php?start_date='+div.value+'&end_date='+div2.value+'&tipo='+div3.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaConciliacionManoObra;
		request.send(null);
	}

function llenarTablaConciliacionManoObra()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaConciliacionManoObra(pagina){
	refrescarTablaConciliacionManoObra(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

function xlsConciliacionManoObraSup(){
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('tipo');
		//alert(div3.value);
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
        window.location.href='../logistica/contenido/logobr/exportaciones/excelConciliacionManoObraSup.php?start_date='+div.value+'&end_date='+div2.value+'&tipo='+div3.value;

	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaConciliacionManoObraSup(pagina)
	{
	    var div = document.getElementById('start_date');
		var div2 = document.getElementById('end_date');
		var div3 = document.getElementById('tipo');
		
		
		if(div.value == ''){ ventanaDialogos("Favor Seleccione Periodo DESDE !!"); return; }
	    if(div2.value == ''){ ventanaDialogos("Favor Seleccione Periodo HASTA !!"); return; }
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxConciliacionManoObraSup.php?start_date='+div.value+'&end_date='+div2.value+'&tipo='+div3.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaConciliacionManoObraSup;
		request.send(null);
	}

function llenarTablaConciliacionManoObraSup()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaConciliacionManoObraSup(pagina){
	refrescarTablaConciliacionManoObraSup(pagina);
}



////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaListarInventario(opcion)
	{
		
		var div = document.getElementById('start_date');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxListadoInventario.php?start_date='+div.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaListarInventario;
		request.send(null);
	}

function llenarrefrescarTablaListarInventario()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaEditarInventario()
	{
		
		var div = document.getElementById('idInventario');
		
		if(div.value == ''){ ventanaDialogos("Ingrese Folio"); return; }		
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxEditarInventario.php?idInventario='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaEditarInventario;
		request.send(null);
	}

function llenarrefrescarTablaEditarInventario()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function llenarTemporalCantidadInventario(recurso_codigo,cantidad,nombreUsuario){
	
	
var proyecto_codigo = document.getElementById('proyecto');
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=llenarTemporalCantidadInventario&recurso_codigo='+recurso_codigo+
'&cantidad='+cantidad+
'&nombreUsuario='+nombreUsuario+'&idObra='+proyecto_codigo.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_llenarTemporalCantidadInventario
	}
		);

}

function res_llenarTemporalCantidadInventario(originalRequest){
	//alert(originalRequest.responseText);	
	eval("var respuesta=" + originalRequest.responseText);  	
   // parent.win.close();
   //refrescarTablaIngresoAnexoSubContrato(3);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaEditarInventario2(idInventario)
	{	
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxEditarInventario2.php?idInventario='+idInventario+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaEditarInventario2;
		request.send(null);
	}

function llenarrefrescarTablaEditarInventario2()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	
////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaInventarioRegularizar(recurso_codigo,idInventario)
	{	
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxRegularizarInventario.php?recurso_codigo='+recurso_codigo+'&idInventario='+idInventario+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaInventarioRegularizar;
		request.send(null);
	}

function llenarrefrescarTablaInventarioRegularizar()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	
	
////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaInventarioRegularizar2(recurso_codigo,idInventario)
	{	
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxRegularizarInventario2.php?recurso_codigo='+recurso_codigo+'&idInventario='+idInventario+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarrefrescarTablaInventarioRegularizar2;
		requestz.send(null);
	}

function llenarrefrescarTablaInventarioRegularizar2()
	{
		var div = document.getElementById('examinador2');
		if (requestz.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestz.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestz.responseText;	
		}	
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////

function guardarTempRegularizarInventario(recurso_codigo,idInventario,nombreUsuario){
	
	var div = document.getElementById('tiporegularizacion_codigo');
	var div2 = document.getElementById('cantidad');
	var div3 = document.getElementById('comentario');
	var div4 = document.getElementById('folio');
	var proyecto_codigo = document.getElementById('proyecto');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=guardarTempRegularizarInventario&recurso_codigo='+recurso_codigo+'&idInventario='+idInventario+'&nombreUsuario='+nombreUsuario+	 '&tiporegularizacion_codigo='+div.value+'&cantidad='+div2.value+'&comentario='+div3.value+'&folio='+div4.value+'&idObra='+proyecto_codigo.value;

  // alert (pars);

var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_guardarTempRegularizarInventario
	}
		);

}

function res_guardarTempRegularizarInventario(originalRequest){
	//alert(originalRequest.responseText);	
	eval("var respuesta=" + originalRequest.responseText);  	
   // parent.win.close();
   refrescarTablaInventarioRegularizar(respuesta[0],respuesta[1]);
   refrescarTablaInventarioRegularizar2(respuesta[0],respuesta[1]);
}	

//////////////////////////////////////////////////////////////////////////////////////////////////////////

function eliminarTempRegularizarInventario(recurso_codigo,idInventario,nombreUsuario,idTemp){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=eliminarTempRegularizarInventario&recurso_codigo='+recurso_codigo+'&idInventario='+idInventario+'&nombreUsuario='+nombreUsuario+'&idTemp='+idTemp;

var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_eliminarTempRegularizarInventario
	}
		);

}

function res_eliminarTempRegularizarInventario(originalRequest){
	//alert(originalRequest.responseText);	
	eval("var respuesta=" + originalRequest.responseText);  	
   // parent.win.close();
   refrescarTablaInventarioRegularizar(respuesta[0],respuesta[1]);
   refrescarTablaInventarioRegularizar2(respuesta[0],respuesta[1]);
}	



//////////////////////////////////////////////////////////////////////////////////////////////////////////

function terminoRegularInventario(idInventario,nombreUsuario){
	
	var div = document.getElementById('buscar');
     div.disabled=true;	
	var proyecto_codigo = document.getElementById('proyecto'); 
	 
	 
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=terminoRegularInventario&idInventario='+idInventario+'&nombreUsuario='+nombreUsuario+'&idObra='+proyecto_codigo.value;
//alert(pars);

var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_terminoRegularInventario
	}
		);

}

function res_terminoRegularInventario(originalRequest){
	//alert(originalRequest.responseText);	
	eval("var respuesta=" + originalRequest.responseText);  	
   // parent.win.close();
  // refrescarTablaInventarioRegularizar(respuesta[0],respuesta[1]);
  refrescarTablaEditarInventario();
}	


////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaControlInventarioVisar()
	{
		var div = document.getElementById('busqueda');
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxControlInventarioVisar.php?busqueda='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaControlInventarioVisar;
		request.send(null);
	}

function llenarrefrescarTablaControlInventarioVisar()
	{
		var div = document.getElementById('detalle');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	
////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaControlInventarioVisar2()
	{
		var div = window.parent.document.getElementById('busqueda');
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxControlInventarioVisar.php?busqueda='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaControlInventarioVisar2;
		request.send(null);
	}

function llenarrefrescarTablaControlInventarioVisar2()
	{
		var div = window.parent.document.getElementById('detalle');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}	
	}


//////////////////////////////////////////////////////////////////////////////////////////////////////////

function visarControlInventario(idInventario,idUsuario,visacion)
{
	
	var proyecto_codigo = document.getElementById('proyecto_codigo');
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=visarControlInventario&idInventario='+idInventario+'&idUsuario='+idUsuario+'&visacion='+visacion+'&idObra='+proyecto_codigo.value;
	 
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters: pars,
			onComplete: res_visarControlInventario
		}
			);

}

function res_visarControlInventario(originalRequest){
	//alert(originalRequest.responseText);	
	eval("var respuesta=" + originalRequest.responseText);  	
   // parent.win.close();
   refrescarTablaControlInventarioVisar();
}	



//////////////////////////////////////////////////////////////////////////////////////////////////////////

function rechazarControlInventario(idInventario,idUsuario,visacion){
	
var div = document.getElementById('comentario');	
if(div.value == ''){ ventanaDialogos("Debe ingresar un Comentario !!"); return; }


var proyecto_codigo = document.getElementById('proyecto_codigo');
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=rechazarControlInventario&idInventario='+idInventario+'&idUsuario='+idUsuario+'&visacion='+visacion+'&idObra='+proyecto_codigo.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters: pars,
	    onComplete: res_rechazarControlInventario
	}
		);

}

function res_rechazarControlInventario(originalRequest){
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);  	
	refrescarTablaControlInventarioVisar2(respuesta[0]);

}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorControlInventario(pagina)
	{
		var div = document.getElementById('busqueda');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('end_date');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorControlInventario.php?busqueda='+div.value+'&start_date='+div2.value+'&pagina='+pagina+'&end_date='+div3.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaExaminadorControlInventario;
		request.send(null);
	}

function llenarrefrescarTablaExaminadorControlInventario()
	{
		var div = document.getElementById('detalle');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaExaminadorControlInventario(pagina){  
	refrescarTablaExaminadorControlInventario(pagina);
}


//funcion que envia los valores a consulta_json.php
function editarFechaArriendoControl(valor,arriendo)
{
	var txtDesde = document.getElementById('start_date');
	var txtHasta = document.getElementById('end_date');
	var partida = document.getElementById('partida');
	
	if(txtDesde.value == "")
	{ 
		ventanaDialogos("Por Favor Ingrese Una Fecha Nueva en el campo 'Desde'"); 
		return; 
		
	}
	if(txtHasta.value == "")
	{ 
		ventanaDialogos("Por Favor Ingrese Una Fecha Nueva en el campo 'Hasta'"); 
		return; 
		
	}
	if(valor<0)
	{
		ventanaDialogos("No Hay valor'"); 
		return; 
	}
	if(arriendo<0)
	{
		ventanaDialogos("No Hay arriendo'"); 
		return; 
	}
		var url= 'lib/consulta_json.php';
		var pars= 'id_funcion=editarFechaArriendoControl&arriendo='+arriendo
		+'&valor='+valor+'&fecha_hasta='+txtHasta.value+'&fecha_desde='+txtDesde.value+'&idPartida='+partida.value;
		//alert(pars);
		 var objAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_editarFechaArriendoControl
		}
			);		
}


function res_editarFechaArriendoControl(originalRequest){
	
	//alert(originalRequest.responseText);
	
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaCargarArriendo2(respuesta);
	
	
}


//////////////////////////////////////////////////////////////////////////////////////////////////////

var requestg = createAjax();

function refrescarTablaCargarArriendo2(idArriendo)
	{
	    var div = window.parent.document.getElementById('idArriendo');
	    div.value=idArriendo;
	
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxArriendosDetalle.php?idArriendo='+idArriendo+'&accion=dameLaTabla';
		//alert(url); 
		requestg.open(method,url);		
		requestg.onreadystatechange = llenarTablaCargarArriendo2;
		requestg.send(null);
	}

function llenarTablaCargarArriendo2()
	{
		var div = window.parent.document.getElementById('detalleArriendo');	
		if (requestg.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestg.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestg.responseText;	
			 parent.win.close();
		}
	}



//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaManoObraCosto(pagina)
	{
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxManoObraCosto.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaManoObraCosto;
		request.send(null);
	}

function llenarTablaManoObraCosto()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center>" +
					"<img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}

function paginarTablaManoObraCosto(pagina){
	refrescarTablaManoObraCosto(pagina);
}



///////////////////////////////////////////////////////////////////////////////////////////////

function agregarManoObraCosto(obra){
	
	var div2 = document.getElementById('start_date');
	var div5 = document.getElementById('monto');
	var div6 = document.getElementById('presupuestopartida_id');

	if(div5.value == ''){ ventanaDialogos("Ingrese Monto"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarManoObraCosto&obra='+obra+'&start_date='+div2.value+'&valor='+div5.value+'&idPartida='+div6.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post', 
			parameters : pars,
		    onComplete: res_agregarManoObraCosto
		}
			);	
}

function res_agregarManoObraCosto(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	var div5 = document.getElementById('monto');
	
	div5.value = '';
	refrescarTablaManoObraCosto(1);
}


///////////////////////////////////////////////////////////////////////////////////////////////

function eliminarManoObraCosto(valor,pagina){
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarManoObraCosto&valor='+valor+'&pagina='+pagina;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_eliminarManoObraCosto
		}
			);	
}

function res_eliminarManoObraCosto(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	refrescarTablaManoObraCosto(respuesta[0]);
}

///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorManoObraCosto(pagina)
	{
		var div6 = document.getElementById('presupuestopartida_id');
	    

		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorManoObraCosto.php?idPartida='+div6.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExaminadorManoObraCosto;
		request.send(null);
	}

function llenarTablaExaminadorManoObraCosto()
	{
		var div = document.getElementById('examinador');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			// parent.win.close();
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorCajaChica(pagina)
	{
		var div = document.getElementById('var2temp');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorCajaChica.php?var2temp='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaMantenedorCajaChica;
		request.send(null);
	}

function llenarTablaMantenedorCajaChica()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaMantenedorCajaChica(pagina){  
		 refrescarTablaMantenedorCajaChica(pagina);
}


///////////////////////////////////////////////////////////////////////////////////////////////

function actualizarFacturaEstadoPago(idOperacion,nombreUsuario,numero){
	
	var num = 'numero_fac'+numero;
	var div = document.getElementById(num)
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=actualizarFacturaEstadoPago&idOperacion='+idOperacion+'&nombreUsuario='+nombreUsuario+'&numero='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_actualizarFacturaEstadoPago
		}
			);	
}

function res_actualizarFacturaEstadoPago(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	
	parent.win.close();
//	ventanaDialogos("Factura Actualizada");
	//if(respuesta[0] == 1){ ventanaDialogos("No Se Pudo Eliminar Arriendo, Existen Controles Asociados a El"); }
	//refrescarTablaManoObraCosto(respuesta[0]);
}


function visarAnexoSubContrato(idSubContrato,idUsuario,estado,pagina)
{		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=visarAnexoSubcontrato&idSubcontrato='+idSubContrato
	+'&idUsuario='+idUsuario
	+'&estadoSiguiente='+estado
	+'&pagina='+pagina;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_visarAnexoSubContrato
		}
			);
}

function res_visarAnexoSubContrato(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		refrescarTablaMantenedorAnexoSubContratoVisar2();
	} 
}

function rechazarVisarAnexoSubContrato(idSubContrato,idUsuario,pagina)
{		
	
	
	var comentariox = document.getElementById('comentario');
	if(comentariox.value=="")
	{
		ventanaDialogos('Debe Escribir un Comentario');
	}
	else
	{
	
			var url='lib/consulta_json.php';
			var pars = 'id_funcion=rechazarVisarAnexoSubContrato&idSubcontrato='+idSubContrato+'&idUsuario='+idUsuario			
			+'&comentario='+comentariox.value+
			'&pagina='+pagina;
			//alert(pars)
			var myAjax = new Ajax.Request(
				url,
				{
					method: 'post',
					parameters : pars,
					onComplete: res_rechazarVisarAnexoSubContrato
				}
					);
	}
	
}

function res_rechazarVisarAnexoSubContrato(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		refrescarTablaMantenedorAnexoSubContratoVisar2();
		
	} 
}


function refrescarTablaMantenedorAnexoSubContratoVisar2()
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorAnexoSubContratoVisar.php?&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorAnexoSubContratoVisar2;
		request.send(null);
	}
	
	function llenarTablaMantenedorAnexoSubContratoVisar2()
	{
		var div =parent.document.getElementById('detalle_visacion');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear'); 
			 parent.win.close();
		}
	}


function eliminarAnexoSubContrato2(idSubcontrato)
{
	var usuariox =  document.getElementById('usuario');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarAnexoSubContrato&idSubcontrato='+idSubcontrato
	+'&usuario_codigo='+usuariox.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarAnexoSubContrato2
	}
		);
}

function  res_eliminarAnexoSubContrato2(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText); 
	if(respuesta==1)
	{
		//parent.win.close();
		refrescarTablaMantenedorAnexoSubContratoVisar2();
    }
}







function refrescarTablaMantenedorAnexoSubContratoVisar3()
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorAnexoSubContratoVisar.php?&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorAnexoSubContratoVisar3;
		request.send(null);
	}
	
	function llenarTablaMantenedorAnexoSubContratoVisar3()
	{
		var div =document.getElementById('detalle_visacion');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear'); 
		}
	}





function validarDetalleIngresoBodega2(idUsuario,valor){
	
	var div = document.getElementById('cantidad');
	//var div2 = document.getElementById('idUMedida');
	//var div3 = document.getElementById('precio');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=validarDetalleIngresoBodega2&idUsuario='+idUsuario+'&valor='+valor+'&cantidad='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_validarDetalleIngresoBodega2
		}
			);	
}

function res_validarDetalleIngresoBodega2(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	var div = document.getElementById('cantidad');
	
	cant='cantidad'+respuesta[2];
	//prec='precio'+respuesta[4];
	tot='total'+respuesta[2];
	var div4 = window.parent.document.getElementById(cant);
	//var div5 = window.parent.document.getElementById(prec);
	var div6 = window.parent.document.getElementById(tot);
	//var div6 = window.parent.document.getElementById('cantidad');
	
	//if(respuesta[0] == '1'){ ventanaDialogos("Supera Cantidad Maxima Permitida!! "); div.value = respuesta[1];  }
	//else{
		//part='presupuestopartida_id'+respuesta[4];
	//	var proveedors_id = window.parent.document.getElementById(part);
	//	var num = proveedors_id.options.length;

	//	for (i=0;i<num;i++){
	//	    if(respuesta[3] == proveedors_id[i].value){
	//	    	proveedors_id[i].selected="selected";
	//	    }
	//	} 
	
	if(parseFloat(respuesta[1]) > parseFloat(respuesta[6])) { ventanaDialogos("Supera Cantidad Maxima Permitida!! "); div.value = respuesta[6];  }
	else{
		div4.value=respuesta[1];
		//div5.value=respuesta[2];
		div6.value = respuesta[1] * respuesta[3];

	}
	
	
	
	//div3.value = respuesta[2];
	
	
	
}






function refrescarTablaMantenedorAnexoSubContratoVisar3()
	{
	    var div = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorAnexoSubContratoVisar.php?&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaMantenedorAnexoSubContratoVisar3;
		request.send(null);
	}
	
	function llenarTablaMantenedorAnexoSubContratoVisar3()
	{
		var div =document.getElementById('detalle_visacion');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear'); 
		}
	}

function refrescarTablaExaminadorAnexoSubContratoVisar(pagina)
{
	
		var busquedax = document.getElementById('busqueda');
		var start_datex = document.getElementById('start_date');
		var end_datex = document.getElementById('end_date');
	
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorAnexoSubcontrato.php?&accion=dameLaTabla&busqueda='
		+busquedax.value+'&desde='+start_datex.value+'&hasta='+end_datex.value;
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaExaminadorAnexoSubContrato;
		request.send(null);
	
	
}

function llenarTablaExaminadorAnexoSubContrato(pagina)
{
		var div =document.getElementById('detalle_examinadorAnexoSubcontrato');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear'); 
		}
}
function refrescarTablaVisarMovimientoBodega(pagina)
{
	
	var folioMovimiento = document.getElementById('folio');
	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxVisarMovimientoBodega.php?&accion=dameLaTabla&folioMovimiento='
	+folioMovimiento.value+'&pagina='+pagina;
	//alert(url); 
	request.open(method,url);	
	request.onreadystatechange = llenarTablaVisarMoviimentoBodega;
	request.send(null);
	
	
}

function llenarTablaVisarMoviimentoBodega()
{
		var div = document.getElementById('tabla_visar');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 //div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear'); 
		}
}

function paginarVisacionMovimientoBodega(pagina)
{
	refrescarTablaVisarMovimientoBodega(pagina);	
}


function aprobarMovientoBodega(tipoVisacion,idMovimientoBodega)
{
	var usuario = document.getElementById('user');
	var obra = document.getElementById('idObra');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=aprobarMovientoBodega&idMovimientoBodega='+idMovimientoBodega+
	'&idUsuario='+usuario.value+'&tipoVisacion='+tipoVisacion+'&idObra='+obra.value;
	//alert(pars)
	var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
		onComplete: res_aprobarMovientoBodega
	}
	);
}
function res_aprobarMovientoBodega(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);
	//alert(respuesta);
	if(respuesta==1)
	{
		refrescarTablaVisarMovimientoBodega(1);	
	} 
}

function refrescarTablaVisarMovimientoBodega2()
{
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxVisarMovimientoBodega.php?&accion=dameLaTabla';
	//alert(url); 
	request.open(method,url);	
	request.onreadystatechange = llenarTablaVisarMoviimentoBodega2;
	request.send(null);
	
	
}

function llenarTablaVisarMoviimentoBodega2()
{
		var div = window.parent.document.getElementById('tabla_visar');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 //div.style.background = '';	
			 div.innerHTML = request.responseText;
			 parent.win.close();	
			 //Effect.SlideDown(div, 'appear'); 
		}
}



function cancelarMovimientoBodega()
{
	var usuario = document.getElementById('user');
	var obra = document.getElementById('idObra'); 
	var tipoVisacion = document.getElementById('tipoVisacionxx');
	var idMovimientoBodega = document.getElementById('idMovimientoBodegaxx');   
	var texto = document.getElementById('comentario');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cancelarMovimientoBodega&idMovimientoBodega='+idMovimientoBodega.value+
	'&idUsuario='+usuario.value+
	'&tipoVisacion='+tipoVisacion.value+
	'&idObra='+obra.value+
	'&comentario='+texto.value;
	//alert(pars);
	
	if(texto.value=='')
	{
		ventanaDialogos("Debe Ingresar un Comentario"); 
	}
	else
	{
		var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars
			//onComplete: res_cancelarMovimientoBodega
		}
		);
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxVisarMovimientoBodega.php?&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaVisarMoviimentoBodega2;
		request.send(null);
		
	}
	
}


function res_cancelarMovimientoBodega(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);
	//alert(respuesta);
	if(respuesta==1)
	{
		 refrescarTablaVisarMovimientoBodega2();
	} 
	
}


function refrescarTablaMantenedorSolicitudes_2(pagina)
{
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxMantenedorSolicitudes.php?&accion=dameLaTabla&pagina='+pagina;
	//alert(url); 
	request.open(method,url);	
	request.onreadystatechange = llenarTablaMantenedorSolicitudes_2;
	request.send(null);
	
	
}

function llenarTablaMantenedorSolicitudes_2()
{
		var div = document.getElementById('mantenedor');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 //div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear'); 
		}
}

function refrescarTablaEliminarRecursos(idSolicitud)
{
	var method = 'post';
	var txtEstado =document.getElementById('estado');
	
			 //Effect.SlideDown(div, 'appear'); 
	
	
	var url = 'contenido/logobr/tablaAjaxEliminarRecurso.php?&accion=dameLaTabla&idSolicitud='+idSolicitud+'&estado='+txtEstado.value;
	//alert(url); 
	request.open(method,url);	
	request.onreadystatechange = llenarTablaEliminarRecursos;
	request.send(null);	
}

function llenarTablaEliminarRecursos()
{
		var div = document.getElementById('mantenedor');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 //div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
}

function refrescarTablaEliminarRecursos2(idSolicitud)
{
	var method = 'post';
		
	var url = 'contenido/logobr/tablaAjaxEliminarRecurso.php?&accion=dameLaTabla&idSolicitud='+idSolicitud;
	//alert(url); 
	request.open(method,url);	
	request.onreadystatechange = llenarTablaEliminarRecursos2;
	request.send(null);	
}

function llenarTablaEliminarRecursos2()
{
		var div = parent.document.getElementById('mantenedor');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 //div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
}




function eliminarRecursoSolicitudMaterial()
{	
	var solicitudmaterial_id =document.getElementById('solicitudmaterial_id');
	var detallesolicitudmaterial_id =document.getElementById('detallesolicitudmaterial_id');
	var recurso_nombre = document.getElementById('recurso_nombre');
	var detallesolicitudmaterial_cantidad = document.getElementById('detallesolicitudmaterial_cantidad');
	var comentario = document.getElementById('comentario');
	var usuario = document.getElementById('usuario');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarRecursoSolicitudMaterial&solicitudmaterial_id='+solicitudmaterial_id.value+
	'&detallesolicitudmaterial_id='+detallesolicitudmaterial_id.value+
	'&recurso_nombre='+recurso_nombre.value+
	'&detallesolicitudmaterial_cantidad='+detallesolicitudmaterial_cantidad.value+
	'&comentario='+comentario.value+   
	'&usuario='+usuario.value;
	
	if(comentario.value!='')
	{
	
		var myAjax = new Ajax.Request(
			url,
			{
				method: 'post',
				parameters : pars,
				onComplete: res_eliminarRecursoSolicitudMaterial
			}
			);
	}
	else
	{
		ventanaDialogos("Por Favor Ingrese Un Comentario");
		return; 
	}
}
function res_eliminarRecursoSolicitudMaterial(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	//alert(respuesta);
	parent.win.close();
	refrescarTablaEliminarRecursos2(respuesta)
	
}
//MANTENEDOR ESTADO PAGO REGULARIZACION
function cargarMantenedorEstadosPagoRegularizacion(pagina)
{
	
 	   var buscar = document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorEstadoPagoRegularizacion.php?&pagina='+pagina+'&accion=dameLaTabla&buscar='+buscar.value;
		//alert(url); 
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaMantenedorEstadosPagoRegularizacion;
		requestx.send(null);
}

function llenarTablaMantenedorEstadosPagoRegularizacion()
{
		var div = document.getElementById('detalle');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
}

function refrescarCargarMantenedorEstadosPagoRegularizacion(pagina)
{
	
 	   var buscar = parent.document.getElementById('busqueda');
	    
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorEstadoPagoRegularizacion.php?&pagina='+pagina+'&accion=dameLaTabla&buscar='+buscar.value;
		//alert(url); 
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablarefrescarCargarMantenedorEstadosPagoRegularizacion;
		requestx.send(null);
}

function llenarTablarefrescarCargarMantenedorEstadosPagoRegularizacion()
{
		var div = parent.document.getElementById('detalle');	
		if (requestx.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
		}
}


function modificarEstadoPagoRegularizacion(subcontrato_id)
{
	xxpartida = document.getElementById('partida');
	xxmonto = document.getElementById('monto');
	xxfactura = document.getElementById('factura');
	xxdescripcion = document.getElementById('descripcion');
	
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarEstadoPagoRegularizacion&idPartida='
	+xxpartida.value+'&monto='
	+xxmonto.value+'&subcontrato_id='
	+subcontrato_id+'&factura='
	+xxfactura.value+'&subcontrato_descripcion='+xxdescripcion.value;
	//alert(pars);
	
    if(xxpartida.value!='' ||xxmonto.value!=''||xxfactura.value!='' || xxdescripcion.value!='')
	{
	
		var myAjax = new Ajax.Request(
			url,
			{
				method: 'post',
				parameters : pars,
				onComplete: res_modificarEstadoPagoRegularizacion
			}
			);
	}
	else
	{
		ventanaDialogos("Debe Ingresar Partida, Monto y Descripcion");
		return; 
	}
}

function res_modificarEstadoPagoRegularizacion(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		refrescarCargarMantenedorEstadosPagoRegularizacion(1);
		parent.win.close();
	
	}
}


//MANTENEDOR ARRIENDOS

function refrescarTablaMantenedorArriendos(pagina)
	{
	    var div = document.getElementById('busqueda'); 
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorArriendos.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaArriendos;
		request.send(null);
	}

function llenarTablaMantenedorArriendos()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}


function refrescarTablaMantenedorArriendosDos(pagina)
	{
	    var div = parent.document.getElementById('busqueda'); 
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorArriendos.php?busqueda='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = llenarTablaMantenedorArriendosDos;
		request.send(null);
	}

function llenarTablaMantenedorArriendosDos()
	{
		var div = parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
	}

function modificarDetalleArriendo(arriendo_id)
{
	var xxrecurso = document.getElementById('recurso');
	var xxarriendo_nombre = document.getElementById('arriendo');
	var xxgdespacho = document.getElementById('gdespacho');
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarDetalleArriendo&idRecurso='+xxrecurso.value+'&gdespacho='+xxgdespacho.value+'&idArriendo='+arriendo_id+'&arriendo_nombre='+xxarriendo_nombre.value;
	//alert(pars);
	if(xxrecurso.value!='' ||xxgdespacho.value!=''||xxarriendo_nombre.value!='')
	{
	
		var myAjax = new Ajax.Request(
			url,
			{
				method: 'post',
				parameters : pars,
				onComplete: res_modificarDetalleArriendo
			}
			);
	}
	else
	{
		ventanaDialogos("Debe Ingresar Partida Y Guia Despacho");
		return; 
	}
}

function res_modificarDetalleArriendo(originalRequest)
{
		//alert(originalRequest.responseText);
		eval("var respuesta=" + originalRequest.responseText);
		if(respuesta==1)
		{
			refrescarTablaMantenedorArriendosDos(1);
			parent.win.close();
			
		}
		
		
}



function cargarExaminadorOrdenCompra(pagina)
{
		var div = document.getElementById('proveedor'); 
		var divx = document.getElementById('orden'); 

		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxExaminadorOrdenCompra.php?proveedor='+div.value+'&orden='+divx.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = res_cargarExaminadorOrdenCompra;
		request.send(null);



}
function  res_cargarExaminadorOrdenCompra()
{
		var div = parent.document.getElementById('mantenedor');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
}

function paginarExaminadorOrdenCompra(pagina)
{
	cargarExaminadorOrdenCompra(pagina);
}




////////////////////////////////////////////////////////////////////////////////////////////////

function generarAvancePartida2(idPartida,obra,pagina){
	
	var fechas = document.getElementById('start_date');
	var avances = document.getElementById('avance');
	var cantidads = document.getElementById('cantidad');
	var observacions = document.getElementById('observacion');
	var comentarios = document.getElementById('comentario');
	//alert(valorT.value);
	if(avances.value == ""){ ventanaDialogos("Ingrese Avance"); return; }
	if(avances.value >100){ventanaDialogos("Avance no puede ser mayor al 100%");  avances.value =""; return; }
	if(cantidads.value == ""){ ventanaDialogos("Ingrese Cantidad"); return; }
	if(comentarios.value == ""){ ventanaDialogos("Ingrese Comentario"); return; }
		
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarAvancePartida2&idPartida='+idPartida+'&obra='+obra+'&fecha='+fechas.value+'&avance='+avances.value+'&cantidad='+cantidads.value+'&observacion='+observacions.value+'&pagina='+pagina+'&comentario='+comentarios.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_generarAvancePartida2
		}
			);	
}

function res_generarAvancePartida2(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);  
	
	refrescarTablaAvancePartida2(respuesta[0]);
	//refrescarTablaVisacionSolicitudObra();
}




////////////////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function refrescarTablaInformeEstadosPagoRegularizacion(pagina){

	var div2 = document.getElementById('idPartida');
	var div3 = document.getElementById('ordenCompra');
	var div4 = document.getElementById('start_date');
	var div5 = document.getElementById('end_date');
	
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxInformeEstadoPagoRegularizacion.php?pagina='+pagina+
	'&idPartida='+div2.value+'&ordenCompra='+div3.value
	+'&start_date='+div4.value+'&end_date='+div5.value+'&accion=dameLaTabla';
	//alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarrefrescarTablaInformeEstadosPagoRegularizacion
	request.send(null);
}

function llenarrefrescarTablaInformeEstadosPagoRegularizacion()
{
	var div = document.getElementById('examinador');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
}

function refrescarTablaPlanificacionDePartidas(pagina)
{
	var method = 'post';
	var url = 'contenido/logobr/tablaAjaxPlanificacionDePartidas.php?accion=dameLaTabla&pagina='+pagina;
    //alert(url);
	request.open(method,url);
	request.onreadystatechange = llenarRefrescarTablaPlanificacionDePartidas
	request.send(null);
}

function llenarRefrescarTablaPlanificacionDePartidas()
{
	var div = document.getElementById('mantenedor');	
	if (request.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (request.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = request.responseText;	
	}
}
function paginarRefrescarTablaPlanificacionDePartidas(pagina)
{
	refrescarTablaPlanificacionDePartidas(pagina);	
}
function buscarcheckboxvalues(){
	
	jQuery.fn.getCheckboxValues = function(){
	    var values = [];	
	    var i = 0;
	    this.each(function(){
	       values[i++] = $j(this).val();
	    });	
	    return values;
	} 	
	 
	var arr = $j("input:checked").getCheckboxValues();

}
var requestxsxx = createAjax();

function cargarPlanificacionDetalle()
{
	
	buscarcheckboxvalues();	 
	var arr = $j("input:checked").getCheckboxValues();
	if(arr=='')
	{
		ventanaDialogos('Debe seleccionar al menos una partida')
	}
	else
	{
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxPlanificacionDePartidasDos.php?accion=dameLaTabla&presupuestoPartida='+arr;
		//alert(url);
		requestxsxx.open(method,url);
		requestxsxx.onreadystatechange = llenarcargarPlanificacionDetalle
		requestxsxx.send(null);
	}		
}
function llenarcargarPlanificacionDetalle()
{
	var div = document.getElementById('mantenedor');	
	if (requestxsxx.readyState == 1)
	{					
		div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
	}
	if (requestxsxx.readyState == 4)
	{			
		 div.style.background = '';	
		 div.innerHTML = requestxsxx.responseText;	
	}
}


////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorCargos(pagina)
	{
		var div = document.getElementById('var2temp');
		$j("#mantenedor").css("display", "blobk");
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorCargos.php?var2temp='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaMantenedorCargos;
		request.send(null);
	}

function llenarrefrescarTablaMantenedorCargos()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaMantenedorCargos(pagina){  
		 refrescarTablaMantenedorCargos(pagina);
}

var request = createAjax();

function mantenerCargo(codigoCargo,pagina,opcion)
	{		
		$j("#mantenedor").css("display", "none");
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorCargosMod.php?codigoCargo='+codigoCargo+'&pagina='+pagina+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarmantenerCargo;
		request.send(null);
	}

function llenarmantenerCargo()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	
	
function modificarDetalleCargo(codigoCargo,pagina,opcion)
{
	var div = document.getElementById('cargoNombre');
	var div2 = document.getElementById('cargoSueldo');
	
	if(div.value == ''){ ventanaDialogos("Debe Ingresar Cargo!!"); return; }
	if(div2.value == ''){ ventanaDialogos("Debe Ingresar Sueldo Base!!"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarDetalleCargo&codigoCargo='+codigoCargo+'&pagina='+pagina+'&opcion='+opcion
	+'&cargoNombre='+div.value+'&cargoSueldo='+div2.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificarDetalleCargo
	}
		);	
}
function res_modificarDetalleCargo(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta);
		refrescarTablaMantenedorCargos(respuesta);	
	
}


////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorPersonal(pagina)
	{
		var div = document.getElementById('var2temp');
		$j("#mantenedor").css("display", "blobk");
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorPersonal.php?var2temp='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaMantenedorPersonal;
		request.send(null);
	}

function llenarrefrescarTablaMantenedorPersonal()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}

function paginarTablaMantenedorPersonal(pagina){  
		 refrescarTablaMantenedorPersonal(pagina);
}

var request = createAjax();

function mantenerPersonal(codigoPersonal,pagina,opcion)
	{		
		$j("#mantenedor").css("display", "none");
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorPersonalMod.php?codigoPersonal='+codigoPersonal+'&pagina='+pagina+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarmantenerPersonal;
		request.send(null);
	}

function llenarmantenerPersonal()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	

function buscarPersonal(codigoPersonal)
{
	
	if(codigoPersonal == ''){ ventanaDialogos("Debe Ingresar Rut!!"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=buscarPersonal&codigoPersonal='+codigoPersonal;
//	alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_buscarPersonal
	}
		);	
}
function res_buscarPersonal(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta);
	    var div = document.getElementById('rut');
	    if(respuesta == 1){ div.value='';  ventanaDialogos("Personal ya Existe!!"); return; }
		//refrescarTablaMantenedorCargos(respuesta);	
	
}



function modificarDetallePersonal(codigoPersonal,pagina,opcion)
{
	var div = document.getElementById('rut');
	var div2 = document.getElementById('rutdv');
	var div3 = document.getElementById('nombres');
	var div4 = document.getElementById('apaterno');
	var div5 = document.getElementById('amaterno');
	var div6 = document.getElementById('fnacimiento');
	var div7 = document.getElementById('direccion');
	var div8 = document.getElementById('comuna');
	var div9 = document.getElementById('nacionalidad');
	
	if(div.value == ''){ ventanaDialogos("Debe Ingresar rut!!"); return; }
	if(div2.value == ''){ ventanaDialogos("Debe Ingresar Digito Rut!!"); return; }
	if(div3.value == ''){ ventanaDialogos("Debe Ingresar Nombres!!"); return; }
	if(div4.value == ''){ ventanaDialogos("Debe Ingresar Apellido Paterno!!"); return; }
	if(div5.value == ''){ ventanaDialogos("Debe Ingresar Apellido Materno!!"); return; }
	if(div6.value == ''){ ventanaDialogos("Debe Ingresar Fecha de Nacimiento!!"); return; }
	if(div7.value == ''){ ventanaDialogos("Debe Ingresar Direccion!!"); return; }
	if(div8.value == ''){ ventanaDialogos("Debe Seleccionar Comuna!!"); return; }
	if(div9.value == ''){ ventanaDialogos("Debe Seleccionar Nacionalidad!!"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarDetallePersonal&codigoPersonal='+codigoPersonal+'&pagina='+pagina+'&opcion='+opcion
	+'&rut='+div.value+'&rutdv='+div2.value+'&nombres='+div3.value+'&apaterno='+div4.value+'&amaterno='+div5.value
	+'&fnacimiento='+div6.value+'&direccion='+div7.value+'&comuna='+div8.value+'&nacionalidad='+div9.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificarDetallePersonal
	}
		);	
}
function res_modificarDetallePersonal(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta);
		refrescarTablaMantenedorPersonal(respuesta);	
	
}


var request = createAjax();

function mantenerPersonal2(codigoPersonal,pagina,opcion,ingresoCodigo)
	{		
		$j("#mantenedor").css("display", "none");
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxMantenedorPersonalMod2.php?codigoPersonal='+codigoPersonal+'&pagina='+pagina+'&opcion='+opcion+'&ingresoCodigo='+ingresoCodigo+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarmantenerPersonal2;
		request.send(null);
	}

function llenarmantenerPersonal2()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
	}
	
	
	
function modificarDetallePersonal2(codigoPersonal,pagina,opcion,idProyecto,ingresoCodigo)
{
	var div = document.getElementById('numcontrato');
	var div2 = document.getElementById('fingreso');
	var div3 = document.getElementById('fsalida');
	var div4 = document.getElementById('cargo');
	
	if(div.value == ''){ ventanaDialogos("Debe Ingresar Numero de Contrato!!"); return; }
	if(div2.value == ''){ ventanaDialogos("Debe Ingresar Fecha de Ingreso!!"); return; }
	if(div3.value == ''){ ventanaDialogos("Debe Ingresar Fecha de Salida!!"); return; }
	if(div4.value == ''){ ventanaDialogos("Debe Seleccionar Cargo!!"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarDetallePersonal2&codigoPersonal='+codigoPersonal+'&pagina='+pagina+'&opcion='+opcion
	+'&idProyecto='+idProyecto+'&ingresoCodigo='+ingresoCodigo+'&numcontrato='+div.value+'&fingreso='+div2.value
	+'&fsalida='+div3.value+'&cargo='+div4.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificarDetallePersonal2
	}
		);	
}
function res_modificarDetallePersonal2(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta);
		refrescarTablaMantenedorPersonal(respuesta);	
	
}






function cargarConsolidadoOrdenCompra(pagina)
{
		var div = document.getElementById('proveedor'); 
		var divx = document.getElementById('orden'); 

		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxReporteConsolidadoCompras.php?proveedor='+div.value+'&orden='+divx.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);		
		request.onreadystatechange = res_cargarConsolidadoOrdenCompra;
		request.send(null);



}
function  res_cargarConsolidadoOrdenCompra()
{
		var div = parent.document.getElementById('mantenedor');	
		if (request.readyState == 1)
		{					
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 //Effect.SlideDown(div, 'appear');
		}
}

function paginarcargarConsolidadoOrdenCompra(pagina)
{
	cargarConsolidadoOrdenCompra(pagina);
}



function cargarPartidaBusqueda(codigoPartida,numero)
{
	
	if(codigoPartida == ''){ ventanaDialogos("Debe Ingresar Codigo!!"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cargarPartidaBusqueda&codigoPartida='+codigoPartida+'&numero='+numero;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,  
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargarPartidaBusqueda
	}
		);	
}

function res_cargarPartidaBusqueda(originalRequest)
{
	//alert(originalRequest.responseText); 
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta[0]);
	       var div = 'partida'+respuesta[1];
	       var div2 = 'idPartida'+respuesta[1];
	       
	       //div.value = respuesta[0];
           //$j("#partida1 option[value='80']").attr("selected",true);
           if(respuesta[0] <= 0){ $j("#"+div2+"" ).val(''); ventanaDialogos("Codigo Partida Erroneo!!"); return; }
	       $j("#"+div+" option[value="+respuesta[0]+"]").attr("selected",true);
	       //$("#partida1 option[text=" + myText +"]").attr("selected","selected") ;
	  //  if(respuesta == 1){ div.value='';  ventanaDialogos("Partida ya Existe!!"); return; }
		//refrescarTablaMantenedorCargos(respuesta);	
	 
}


function cargarManoObraDiario()
{
	
	buscarcheckboxvalues();	 
	var arr = $j("input:checked").getCheckboxValues();
	if(arr=='')
	{
		ventanaDialogos('Debe seleccionar al menos un Trabajador');
	}
	else
	{
		var fecha = $j("#start_date").val();
		
		//alert(arr.length);		
		var arrayPartida = new Array(); 
		var arrayTurno = new Array(); 
		var arrayPersonal = new Array(); 
		var arraySueldo = new Array();
						
		for (var i=0;i < arr.length;i++) {
		    //alert(arr[i]);
		    
		    var div = 'partida'+arr[i];
		    var codigoPart = $j("#"+div+"").val();
		    //alert(codigoPart);
		    arrayPartida[i] = codigoPart;
		    
		    var div2 = 'turno'+arr[i];
		    var codigoTurno = $j("#"+div2+"").val();
		    //alert(codigoTurno);
		    arrayTurno[i] = codigoTurno;
		    
		    var div3 = 'personal'+arr[i];
		    var codigoPersonal = $j("#"+div3+"").val();
		    //alert(codigoPersonal);
		    arrayPersonal[i] = codigoPersonal;
		    
		    var div4 = 'sueldo'+arr[i];
		    var sueldo = $j("#"+div4+"").val();
		    //alert(codigoPersonal);
		    arraySueldo[i] = sueldo;		    
		    
		} 
		
		var url='lib/consulta_json.php';
		var pars = 'id_funcion=cargarManoObraDiario&arrayPartida='+arrayPartida+'&arrayTurno='+arrayTurno+'&arrayPersonal='+arrayPersonal+'&arr='+arr+'&fecha='+fecha+'&arraySueldo='+arraySueldo+'&numeroReg='+arr.length;
		//alert (pars);
		var myAjax = new Ajax.Request(
		url,  
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cargarManoObraDiario
		}
			);	
		
				
		
	}	
	

		
}


function res_cargarManoObraDiario(originalRequest)
{
	//alert(originalRequest.responseText); 
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta[0]);
	
	history.go(0);
	ventanaDialogos('Registros guardados exitosamente');       
	 
}


function validarCodigoBarra(codigo){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=validarCodigoBarra&codigo='+codigo;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_validarCodigoBarra
	 
		}
			);
}

function res_validarCodigoBarra(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	
	if(respuesta[0] > 0){
		
		ventanaDialogos('Codigo Ya Existe');
	
		var recurso_codbarras = document.getElementById('recurso_codbarra');
		var recurso_codbarras2 = document.getElementById('recurso_codbarra2');
		recurso_codbarras.value = '';
		recurso_codbarras2.value = '';
	
	}

	
}	



request = new createAjax();
function listarManoObraFecha()
{
	 var method = 'POST';
     var url='contenido/logobr/cargarManoObraFechaAjax.php?accion=mostrarTabla';
     //alert(url);
	 request.open(method,url);		
	 request.onreadystatechange = res_listarManoObraFecha;
	 request.send(null);
	
}

function res_listarManoObraFecha()
{
		var tabla = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			tabla.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			tabla.innerHTML = request.responseText;
			fechaCargar();	
		}	
}



function actualizarCargaManoObra(rut,dato,opcion,x){
	
	var fecha = document.getElementById('start_date');
	var nombre = 'turno'+x;  
	      
	var turnox = document.getElementById(nombre);
    //alert(turnox.value); 
    
    if(turnox.value < 1 || turnox.value > 3 ) { 
			alert("El turno debe ser completado con numero, 1, 2 o 3"); return;
	}
    
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=actualizarCargaManoObra&rut='+rut+'&dato='+dato+'&opcion='+opcion+'&fecha='+fecha.value+'&turno='+turnox.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_actualizarCargaManoObra
		}
			);
			
}

function res_actualizarCargaManoObra(originalRequest)
{
	
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 

	
}	





request = new createAjax();
function listarManoObraFecha2()
{
	 var buscar = document.getElementById('busqueda');
	 var method = 'POST';
     var url='contenido/logobr/cargarManoObraFechaAjax.php?accion=mostrarTabla&buscar='+buscar.value;
     //alert(url);
	 request.open(method,url);		
	 request.onreadystatechange = res_listarManoObraFecha2;
	 request.send(null);
	
}

function res_listarManoObraFecha2()
{
		var tabla = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			tabla.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			tabla.innerHTML = request.responseText;
			fechaCargar();	
		}	
}

function paginarTablaSeguimientoFactura(pagina)
	{
		var div = document.getElementById('var2temp');
		var div2 = document.getElementById('start_date');
		var div3 = document.getElementById('end_date');
		
		var method = 'post';
		var url = 'contenido/logobr/tablaAjaxValesImprimir.php?var2temp='+div.value+'&start_date='+div2.value+'&pagina='+pagina+'&end_date='+div3.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarPaginacionTablaSeguimientoFactura;
		request.send(null);
}
	
function llenarPaginacionTablaSeguimientoFactura()
	{
		var div = document.getElementById('examinador');
		if (request.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}	
}

function activarBotonManoObra(){
	$j('#subirArchivo').removeAttr('disabled');
}

function cargarDivContenidoManoObra(procesoExcel, error){
	if(procesoExcel){
		$j("#contenidoManoObraDetalle").html("<br><br><center><img src='imagenes/ajax.gif' height='50px'/></center>");
		if(!error){
			alert('El archivo fue procesado exitosamente.');
		}
		$j.post('administrador_ventanas.php?go=tablaAjaxManoObraExcel',{			
		}, function(data){
			data = data.split(',');
			dataSuccess = data[0].split('-');
			
			$j('#contenidoManoObraDetalle').hide();
			if(dataSuccess[0] == 'success'){
				$j('#contenidoManoObraDetalle').html('<div class="alert alert-block alert-'+dataSuccess[0]+' fade in"><button data-dismiss="alert" class="close" type="button">×</button><h4 class="alert-heading">Proceso Exitoso</h4><p>'+dataSuccess[1]+'</p></div>');
		      	$j('#contenidoManoObraDetalle').show();
			}else{
				$j('#contenidoManoObraDetalle').html('<h4 class="alert alert-info">Errores en archivo adjunto</h4>'+data[0]);
				$j('#contenidoManoObraDetalle').slideDown(3600);
			}
			
		});
	}
}

function aprobacionArriendo(arriendoControlId,arriendoId,perfilCodigo){
		
	$j.post('administrador_ventanas.php?go=ventanaVisarArriendo',{
		arriendoControlId : arriendoControlId,
		arriendoId : arriendoId,
		perfilCodigo: perfilCodigo		
	}, function(data){
		data = data.split('*');
		data = data[0];
		$j('#contenidoVisacionArriendo').html(data);
	});
	$j('#fondoPrincipal').attr('class','modal-backdrop  in');
	//$j('#window_principal').attr('class','modal hide overlay in');
	$j('#window_principal').show();
	//$j('#window_principal').fadeIn();
}

function visarArriendo(arriendoControlId, arriendoId, perfilId){
	var nombreUsuario = $j('#usuario').val();
	var contenidoAlerta = $j('#alerta').html();
		if(contenidoAlerta == ""){
			$j('#alerta').hide();
		}else{
			$j('#alerta').fadeOut();
		}	
	$j.post('administrador_ventanas.php?go=visarArriendoControl',{
		arriendoControlId : arriendoControlId,
		arriendoId : arriendoId,
		perfilId: perfilId,
		nombreUsuario : nombreUsuario			
	}, function(data){
		data = data.split('*');
		var error = data[0];
		var mensaje = data[1];
		$j('#window_principal').fadeOut();
		$j('#fondoPrincipal').removeAttr('class');
		$j('#alerta').html('<div style="text-align: center; margin: 0"><button data-dismiss="alert" class="close" style="margin-right: 7px" type="button">×</button><h4 id="tituloAlerta" class="alert-heading" style="margin: 0"></h4><div id="mensajeAlerta" style="margin-top: 10px"></div></div>');
		//$j('#alerta div').removeAttr('class');
		if(error == 1){
			$j('#tituloAlerta').html('Error Interno');
			$j('#mensajeAlerta').html(mensaje);
			$j('#alerta div').attr('class','alert-block alert-danger fade in');
		}else{
			$j('#tituloAlerta').html('Proceso Exitoso');
			$j('#mensajeAlerta').html(mensaje);
			$j('#alerta div').attr('class','alert-block alert-success fade in');
		}
		
		
	//	setTimeout(function(){
			$j('#alerta').slideDown(1500, 'easeOutBounce');
			//$j('#alerta').animate({width: 'show'},'easeOutBounce');
		//},1500);		
		refrescarTablaCargarArriendo(arriendoId);
	});
	
}

function cancelarVisacion(){
	$j('#window_principal').fadeOut();
	$j('#fondoPrincipal').removeAttr('class');
}

function eliminaTablaMaterial(mensaje){
	alert('Entra');
	$j('#tablaResultado').html(mensaje)
}
