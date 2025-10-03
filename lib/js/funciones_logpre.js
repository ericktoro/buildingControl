// JavaScript Document
// funciones logpre

function capitulos_activos(opcion){

if(opcion == 1){	
	capitulo_Act = document.getElementById('capitulo_activo');	
	capituloacti = document.getElementById('capitoActivo');	
	if (capitulo_Act.value == 'A') { capitulo_Act.value = 'N';  }
	else {  capitulo_Act.value = 'A';  }
}
else{
	capitulo_Cop = document.getElementById('capitulo_copreq');	
	capitulocopreq = document.getElementById('capituloCopreq');
	if (capitulo_Cop.value == 0) { capitulo_Cop.value = 1;  }
	else {  capitulo_Cop.value = 0;  }
}
	
}

function cambiaTipoRecurso(){
tipo_recurso = document.getElementById('tipoRecurso');
if(tipo_recurso.value == 0){ tipo_recurso.value = 1; }
else { tipo_recurso.value = 0; }
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarFiltro(){
filtr = document.getElementById('filtro');	
filtr2 = document.getElementById('filtro2');	
if (filtr2.value == '0') { filtr2.value = '1';  }
else {  filtr2.value = '0';  }	
}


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

var request = createAjax();

function refrescarTablaRecursos(idPartida,parametro,consulta)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxRecursos.php?idPartida='+idPartida+'&parametro='+parametro+'&consulta='+consulta+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaRecursos;
		request.send(null);
	}

function llenarTablaRecursos()
	{
		var div = window.parent.document.getElementById('tablaRecursos');	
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
	
//////////////////////////////////////////////INGRESAR RECURSO PARTIDA //////////////////////////////////////////////

function agregarRecursoPartida(idRecurso,idPartida,consulta) {
	
opcionValidas = document.getElementById('opcionValidaRecurso');	
if (opcionValidas.value != 1) { ventanaDialogos("Presione Guardar Partida"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=agregarRecursoPartida&idRecurso='+idRecurso+'&idPartida='+idPartida+'&consulta='+consulta;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_agregarRecursoPartida 
	}
		);

}

function res_agregarRecursoPartida(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos(respuesta[1]);
refrescarTablaPartidaRecursos(respuesta[1]);
refrescarTablaPartidaCargos(respuesta[1]);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requeste = createAjax();

function refrescarTablaPartidaRecursos(idPartida)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidaRecursos.php?idPartida='+idPartida+'&accion=dameLaTabla';
		//alert(url);
		requeste.open(method,url);		
		requeste.onreadystatechange = llenarTablaPartidaRecursos;
		requeste.send(null);
	}

function llenarTablaPartidaRecursos()
	{
		var div = window.parent.document.getElementById('tablaPartidaRecursos');	
		if (requeste.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requeste.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requeste.responseText;	
		}	
	}
	
//////////////////////////////////////////////INGRESAR RECURSO PARTIDA //////////////////////////////////////////////

function borrarRecursoPartida(idRecurso,idPartida) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarRecursoPartida&idRecurso='+idRecurso+'&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarRecursoPartida 
	}
		);
}

function res_borrarRecursoPartida(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos(respuesta[1]);
refrescarTablaPartidaRecursos(respuesta[1]);
refrescarTablaPartidaCargos(respuesta[1]);
}		

//////////////////////////////////////////////INGRESAR RECURSO PARTIDA //////////////////////////////////////////////

function borrarRecursoCargo(idRecurso,idPartida) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarRecursoCargo&idRecurso='+idRecurso+'&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarRecursoCargo 
	}
		);
}

function res_borrarRecursoCargo(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos(respuesta[1]);
refrescarTablaPartidaRecursos(respuesta[1]);
refrescarTablaPartidaCargos(respuesta[1]);
}		

/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function enviarBusqueda(idPartida,parametro){
filtr2 = document.getElementById('filtro2');	
refrescarTablaRecursos(idPartida,parametro,filtr2.value);
refrescarTablaPartidaRecursos(idPartida);
}

//////////////////////////////////////////////INGRESAR RENDIMIENTO //////////////////////////////////////////////

function enviarRendimiento(idRecurso,idPartida,rendimiento) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=enviarRendimiento&idRecurso='+idRecurso+'&idPartida='+idPartida+'&rendimiento='+rendimiento;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_enviarRendimiento 
	}
		);
}

function res_enviarRendimiento(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos(respuesta[1]);
refrescarTablaPartidaRecursos(respuesta[1]);
refrescarTablaPartidaCargos(respuesta[1]);
}		

///////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////INGRESAR RENDIMIENTO //////////////////////////////////////////////

function enviarRendimientoPerd(idRecurso,idPartida,rendimiento) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=enviarRendimientoPerd&idRecurso='+idRecurso+'&idPartida='+idPartida+'&rendimiento='+rendimiento;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_enviarRendimiento 
	}
		);
}
/*
function res_enviarRendimiento(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos(respuesta[1]);
refrescarTablaPartidaRecursos(respuesta[1]);
refrescarTablaPartidaCargos(respuesta[1]);
}		
	*/
//////////////////////////////////////////////RENDIMIENTO //////////////////////////////////////////////

function enviarRendimiento2(idRecurso,idPartida,rendimiento) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=enviarRendimiento2&idRecurso='+idRecurso+'&idPartida='+idPartida+'&rendimiento='+rendimiento;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_enviarRendimiento2 
	}
		);
}

function res_enviarRendimiento2(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos(respuesta[1]);
refrescarTablaPartidaRecursos(respuesta[1]);
refrescarTablaPartidaCargos(respuesta[1]);
}		
/////////////////////////////////////////////// INGRESAR PARTIDAS ////////////////////////////////////////////////

function modificaPartida(){
	
partidaCodigo = document.getElementById('partida_codigo');
partidaNombre = document.getElementById('partida_nombre');	
capituloCodigo = document.getElementById('capitulo_codigo');	
unidadMedida = document.getElementById('umedida_codigo');	
partidaDescripcion = document.getElementById('partida_descripcion');
if (partidaNombre.value == "") { ventanaDialogos("IngreseNombre"); return; }
if (capituloCodigo.value == "") { ventanaDialogos("Seleccione Capitulo"); return; }
if (unidadMedida.value == "") { ventanaDialogos("Seleccione Unidad de Medida"); return; }
var url='lib/consulta_json.php';
var pars = 'id_funcion=modificaPartida&partidaNombre='+partidaNombre.value+'&capituloCodigo='+capituloCodigo.value+'&unidadMedida='+unidadMedida.value+'&partidaDescripcion='+partidaDescripcion.value+'&partidaCodigo='+partidaCodigo.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificaPartida
 
	}
		);

}

function res_modificaPartida(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  

partidaNombres = document.getElementById('partida_nombre');	
capituloCodigos = document.getElementById('capitulo_codigo');	
unidadMedidas = document.getElementById('umedida_codigo');	
partidaDescripcions = document.getElementById('partida_descripcion');
ingresars = document.getElementById('guarda');

partidaNombres.disabled="disabled";
capituloCodigos.disabled="disabled";
unidadMedidas.disabled="disabled";
partidaDescripcions.disabled="disabled";
ingresars.disabled="disabled";

refrescarTablaRecursos(respuesta[0]);
refrescarTablaPartidaRecursos(respuesta[0]);
}	

//////////////////////////////////////////////ELIMINAR PARTIDA //////////////////////////////////////////////

function eliminarPartida(idPartida) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=eliminarPartida&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarPartida
 
	}
		);

}

function res_eliminarPartida(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
location.href="?go=partidas";
//alert(respuesta[0]);
}		

/////////////////////////////////////////////// INGRESAR PRESUPUESTOS ////////////////////////////////////////////////

function IngresoPresupuesto(){

presupuestoNombre = document.getElementById('presupuestobase_nombre');	
presupuestoDescripcion = document.getElementById('presupuestobase_descripcion');	
if (presupuestoNombre.value == "") { ventanaDialogos("Ingrese Nombre"); return; }
var url='lib/consulta_json.php';
var pars = 'id_funcion=IngresoPresupuesto&presupuestoNombre='+presupuestoNombre.value+'&presupuestoDescripcion='+presupuestoDescripcion.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_IngresoPresupuesto
 
	}
		);

}

function res_IngresoPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  

presupuestoNombre = document.getElementById('presupuestobase_nombre');	
presupuestoDescripcion = document.getElementById('presupuestobase_descripcion');
ingresar = document.getElementById('guarda');
opcionValidas = document.getElementById('opcionValidaRecurso');
presupuestoNombre.disabled="disabled";
presupuestoDescripcion.disabled="disabled";
ingresar.disabled="disabled";
opcionValidas.value=1;
refrescarTablaPartidas(respuesta["presupuesto"]);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesti = createAjax();

function refrescarTablaPartidas(idPresupuesto,parametro)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidas.php?idPresupuesto='+idPresupuesto+'&parametro='+parametro+'&accion=dameLaTabla';
		//alert(url);
		requesti.open(method,url);		
		requesti.onreadystatechange = llenarTablaPartidas;
		requesti.send(null);
	}

function llenarTablaPartidas()
	{
		var div = window.parent.document.getElementById('tablaPartidas');	
		if (requesti.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesti.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesti.responseText;	
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
function enviarBusquedaPartida(idPresupuesto,parametro){
refrescarTablaPartidas(idPresupuesto,parametro);
refrescarTablaPartidasPresupuesto(idPresupuesto);
}	

//////////////////////////////////////////////INGRESAR PARTIDA A PRESUPUESTO //////////////////////////////////////////////

function agregarPartidaPresupuesto(idPartida,idPresupuesto) {
	
opcionValidas = document.getElementById('opcionValidaRecurso');	
if (opcionValidas.value != 1) { ventanaDialogos("Presione Guardar Partida"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=agregarPartidaPresupuesto&idPartida='+idPartida+'&idPresupuesto='+idPresupuesto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_agregarPartidaPresupuesto
 
	}
		);

}

function res_agregarPartidaPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaPartidas(respuesta[0]);
refrescarTablaPartidasPresupuesto(respuesta[0]);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesto = createAjax();

function refrescarTablaPartidasPresupuesto(idPresupuesto)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidasPresupuesto.php?idPresupuesto='+idPresupuesto+'&accion=dameLaTabla';
		//alert(url);
		requesto.open(method,url);		
		requesto.onreadystatechange = llenarTablaPartidasPresupuesto;
		requesto.send(null);
	}

function llenarTablaPartidasPresupuesto()
	{
		var div = window.parent.document.getElementById('tablaPartidasPresupuesto');	
		if (requesto.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesto.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesto.responseText;	
		}
	}

//////////////////////////////////////////////INGRESAR PARTIDA A PRESUPUESTO //////////////////////////////////////////////

function borrarPartidaPresupuesto(idPartida,idPresupuesto) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarPartidaPresupuesto&idPartida='+idPartida+'&idPresupuesto='+idPresupuesto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarPartidaPresupuesto 
	}
		);
}

function res_borrarPartidaPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaPartidas(respuesta[0]);
refrescarTablaPartidasPresupuesto(respuesta[0]);
}	

/////////////////////////////////////////////// MODIFICA PRESUPUESTO ////////////////////////////////////////////////

function modificaPresupuesto(){

idPresupuesto = document.getElementById('presupuestobase_id');
presupuestoNombre = document.getElementById('presupuestobase_nombre');	
presupuestoDescripcion = document.getElementById('presupuestobase_descripcion');
presupuestoEstado = document.getElementById('capitulo_activo');
if (presupuestoNombre.value == "") { ventanaDialogos("Ingrese Nombre"); return; }
var url='lib/consulta_json.php';
var pars = 'id_funcion=modificaPresupuesto&idPresupuesto='+idPresupuesto.value+'&presupuestoNombre='+presupuestoNombre.value+'&presupuestoDescripcion='+presupuestoDescripcion.value+'&presupuestoEstado='+presupuestoEstado.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificaPresupuesto
 
	}
		);

}

function res_modificaPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  

presupuestoNombre = document.getElementById('presupuestobase_nombre');	
presupuestoDescripcion = document.getElementById('presupuestobase_descripcion');
presupuestoEstado = document.getElementById('capitoActivo');
ingresars = document.getElementById('guarda');

presupuestoNombre.disabled="disabled";
presupuestoDescripcion.disabled="disabled";
presupuestoEstado.disabled="disabled";
ingresars.disabled="disabled";

}	

//////////////////////////////////////////////ELIMINAR PRESUPUESTO //////////////////////////////////////////////

function eliminarPresupuesto(idPresupuesto) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=eliminarPresupuesto&idPresupuesto='+idPresupuesto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarPresupuesto
 
	}
		);

}

function res_eliminarPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
location.href="?go=presupuestos";
//alert(respuesta[0]);
}		

/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function paginarTablaRecursos(pagina,idPartida,parametro,consulta){
refrescarTablaRecursos2(idPartida,parametro,pagina,consulta);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestas = createAjax();

function refrescarTablaRecursos2(idPartida,parametro,pagina,consulta)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxRecursos.php?idPartida='+idPartida+'&parametro='+parametro+'&pagina='+pagina+'&consulta='+consulta+'&accion=dameLaTabla';
		//alert(url);
		requestas.open(method,url);		
		requestas.onreadystatechange = llenarTablaRecursos2;
		requestas.send(null);
	}

function llenarTablaRecursos2()
	{
		var div = window.parent.document.getElementById('tablaRecursos');	
		if (requestas.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestas.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestas.responseText;	
		}
	}

/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function paginarTablaPartidaRecursos(pagina,idPartida){
refrescarTablaPartidaRecursos2(idPartida,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requeste = createAjax();

function refrescarTablaPartidaRecursos2(idPartida,pagina)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidaRecursos.php?idPartida='+idPartida+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requeste.open(method,url);		
		requeste.onreadystatechange = llenarTablaPartidaRecursos2;
		requeste.send(null);
	}

function llenarTablaPartidaRecursos2()
	{
		var div = window.parent.document.getElementById('tablaPartidaRecursos');	
		if (requeste.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requeste.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requeste.responseText;	
		}
	}
	
/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function paginarTablaPartidas(pagina,idPresupuesto,parametro){
refrescarTablaPartidas2(idPresupuesto,parametro,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestes = createAjax();

function refrescarTablaPartidas2(idPresupuesto,parametro,pagina)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidas.php?idPresupuesto='+idPresupuesto+'&parametro='+parametro+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requestes.open(method,url);		
		requestes.onreadystatechange = llenarTablaPartidas2;
		requestes.send(null);
	}

function llenarTablaPartidas2()
	{
		var div = window.parent.document.getElementById('tablaPartidas');	
		if (requestes.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestes.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestes.responseText;	
		}
	}
	
/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function paginarTablaPartidasPresupuesto(pagina,idPresupuesto){
refrescarTablaPartidasPresupuesto2(idPresupuesto,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesto = createAjax();

function refrescarTablaPartidasPresupuesto2(idPresupuesto,pagina)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidasPresupuesto.php?idPresupuesto='+idPresupuesto+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requesto.open(method,url);		
		requesto.onreadystatechange = llenarTablaPartidasPresupuesto2;
		requesto.send(null);
	}

function llenarTablaPartidasPresupuesto2()
	{
		var div = window.parent.document.getElementById('tablaPartidasPresupuesto');	
		if (requesto.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesto.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesto.responseText;	
		}	
	}	
		
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestu = createAjax();

function refrescarTablaPartidaCargos(idPartida)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidaCargos.php?idPartida='+idPartida+'&accion=dameLaTabla';
		//alert(url);
		requestu.open(method,url);		
		requestu.onreadystatechange = llenarTablaPartidaCargos;
		requestu.send(null);
	}

function llenarTablaPartidaCargos()
	{
		var div = document.getElementById('tablaPartidaCargos');	
		if (requestu.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestu.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestu.responseText;	
		}	
	}
	
/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function paginarTablaPartidaCargos(pagina,idPartida){
refrescarTablaPartidaCargos2(idPartida,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestas = createAjax();

function refrescarTablaPartidaCargos2(idPartida,pagina)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxPartidaCargos.php?idPartida='+idPartida+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requestas.open(method,url);		
		requestas.onreadystatechange = llenarTablaPartidaCargos2;
		requestas.send(null);
	}

function llenarTablaPartidaCargos2()
	{
		var div = document.getElementById('tablaPartidaCargos');	
		if (requestas.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestas.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestas.responseText;	
		}	
	}
		
/////////////////////////////////////////////// INGRESAR PRESUPUESTOS ////////////////////////////////////////////////

function IngresoPresupuestoCompleto(){

proyectoCodigo = document.getElementById('proyecto_codigo');	
presupuestobaseId = document.getElementById('presupuestobase_ids');
presupuestoUf= document.getElementById('presupuesto_uf');
presupuestoFecha = document.getElementById('presupuesto_fecha');
nombrePresupuesto = document.getElementById('presupuesto_nombre');
if (proyectoCodigo.value == "") { ventanaDialogos("Seleccione Proyecto"); return; }
if (nombrePresupuesto.value == "") { ventanaDialogos("Ingrese Nombre"); return; }
//if (presupuestoVersion.value == "") { alert("Ingrese Version"); return; }
if (presupuestoUf.value == "") { ventanaDialogos("Ingrese UF"); return; }
var url='lib/consulta_json.php';
var pars = 'id_funcion=IngresoPresupuestoCompleto&proyectoCodigo='+proyectoCodigo.value+'&presupuestobaseId='+presupuestobaseId.value+'&presupuestoUf='+presupuestoUf.value+'&presupuestoFecha='+presupuestoFecha.value+'&nombrePresupuesto='+nombrePresupuesto.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_IngresoPresupuestoCompleto 
	}
		);
}

function res_IngresoPresupuestoCompleto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  

proyectoCodigo = document.getElementById('proyecto_codigo');
presupuestoId = document.getElementById('presupuesto_id');
presupuestobaseId = document.getElementById('presupuestobase_ids');
presupuestoUf= document.getElementById('presupuesto_uf');
presupuestoFecha = document.getElementById('presupuesto_fecha');
proyectoNombre = document.getElementById('presupuesto_nombre');

ingresar = document.getElementById('guarda');
opcionValidas = document.getElementById('opcionValidaRecurso');

proyectoCodigo.disabled="disabled";
presupuestobaseId.disabled="disabled";
//presupuestoVersion.disabled="disabled";
presupuestoUf.disabled="disabled";
presupuestoFecha.disabled="disabled";
proyectoNombre.disabled="disabled";

ingresar.disabled="disabled";
opcionValidas.value=1;
presupuestoId.value=respuesta["presupuesto"];

refrescarTablaCapitulos(respuesta["presupuesto"]);
}	

/////////////////////////////////////////////// MODIFICAR PRESUPUESTOS ////////////////////////////////////////////////

function ModificaPresupuestoCompleto(idPresupuesto){

proyectoCodigo = document.getElementById('proyecto_codigo');	
presupuestoVersion = document.getElementById('presupuesto_version');
presupuestoUf= document.getElementById('presupuesto_uf');
if (proyectoCodigo.value == "") { ventanaDialogos("Seleccione Proyecto"); return; }
if (presupuestoVersion.value == "") { ventanaDialogos("Ingrese Version"); return; }
if (presupuestoUf.value == "") { ventanaDialogos("Ingrese UF"); return; }
var url='lib/consulta_json.php';
var pars = 'id_funcion=ModificaPresupuestoCompleto&proyectoCodigo='+proyectoCodigo.value+'&idPresupuesto='+idPresupuesto+'&presupuestoVersion='+presupuestoVersion.value+'&presupuestoUf='+presupuestoUf.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ModificaPresupuestoCompleto 
	}
		);
}

function res_ModificaPresupuestoCompleto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  

proyectoCodigo = document.getElementById('proyecto_codigo');
//presupuestoId = document.getElementById('presupuesto_id');
presupuestoVersion = document.getElementById('presupuesto_version');
presupuestoUf= document.getElementById('presupuesto_uf');
ingresar = document.getElementById('guarda');
opcionValidas = document.getElementById('opcionValidaRecurso');
proyectoCodigo.disabled="disabled";
presupuestoVersion.disabled="disabled";
presupuestoUf.disabled="disabled";
ingresar.disabled="disabled";
opcionValidas.value=1;

}	

/////////////////////////////////////////////// ELIMINA PRESUPUESTOS ////////////////////////////////////////////////

function EliminaPresupuestoCompleto(idPresupuesto){

var url='lib/consulta_json.php';
var pars = 'id_funcion=EliminaPresupuestoCompleto&idPresupuesto='+idPresupuesto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_EliminaPresupuestoCompleto 
	}
		);
}

function res_EliminaPresupuestoCompleto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
location.href="?go=presupuestosCompletos";

}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCapitulos(idPresupuesto,pagina,opcion)
	{
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxCapitulos.php?idPresupuesto='+idPresupuesto+'&pagina='+pagina+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaCapitulos;
		request.send(null);
	}

function llenarTablaCapitulos()
	{
		var div = window.parent.document.getElementById('tablaCapitulos');	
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
	
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaCapitulos(pagina,idPresupuesto,opcion){
refrescarTablaCapitulos(idPresupuesto,pagina,opcion);
}	
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestees = createAjax();

function refrescarTablaPartidasPresu(idCapitulo,pagina,opcion)
	{
		var idPresupuesto = window.parent.document.getElementById('presupuesto_id');
		var idCap = window.parent.document.getElementById('capitulo_id');
		idCap.value = idCapitulo;
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxPartidasPresu.php?idCapitulo='+idCapitulo+'&pagina='+pagina+'&idPresupuesto='+idPresupuesto.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		requestees.open(method,url);		
		requestees.onreadystatechange = llenarTablaPartidasPresu;
		requestees.send(null);
	}

function llenarTablaPartidasPresu()
	{
		var div = window.parent.document.getElementById('tablaPartidasPresu');	
		if (requestees.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestees.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestees.responseText;	
		}
	}
		
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaPartidasPresu(pagina,idCapitulo,opcion){
refrescarTablaPartidasPresu(idCapitulo,pagina,opcion);
}			

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaRecursosPresu(idPartida,pagina,raiz,idRecurso){
refrescarTablaRecursosPresu(idPartida,0,pagina,raiz,idRecurso);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesti = createAjax();

function refrescarTablaRecursosPresu(idPartida,valor,pagina,raiz,idRecurso)
	{
		var method = 'post';
		var idPresupuesto = window.parent.document.getElementById('presupuesto_id');
		var url = 'contenido/logpre/tablaAjaxRecursosPresu.php?idPartida='+idPartida+'&valor='+valor+'&pagina='+pagina+'&raiz='+raiz+'&idPresupuesto='+idPresupuesto.value+'&idRecurso='+idRecurso+'&accion=dameLaTabla';
		//alert(url);
		requesti.open(method,url);		
		requesti.onreadystatechange = llenarTablaRecursosPresu;
		requesti.send(null);
	}

function llenarTablaRecursosPresu()
	{
		var div = window.parent.document.getElementById('tablaRecursosPresu');	
		if (requesti.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesti.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesti.responseText;	
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function IngresarCantidad(valor,i){
	//alert(valor);
	var precioUnidad = document.getElementById('precio'+i);
	var totalValor =parseInt(valor) * parseInt(precioUnidad.value);
	var precioTotal = document.getElementById('totalPrecio'+i);
	var totals = document.getElementById('totalSuma');
	
	var result=Math.round(totalValor*100)/100;
		precioTotal.value = result;
	
	var cantidadRegistros = document.getElementById('cantidadColumnas');	
		precios=new Array(cantidadRegistros.value);
		for(x=0;x<cantidadRegistros.value;x++){
			var precioTotales = document.getElementById('totalPrecio'+x);
				precios[x]= parseInt(precioTotales.value);		
		}	
	var resultado=eval(precios.join("+"));
	var results=Math.round(resultado*100)/100;
	totals.value = results;
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarFactorRecMedida(valorFactor,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorRecMedida&valorFactor='+valorFactor+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorRecMedida 
	}
		);
}

function res_cambiarFactorRecMedida(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresu(respuesta[0],respuesta[1]);
//alert(respuesta[0]);
}		

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarPrecioRecurso(valorPrecio,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarPrecioRecurso&valorPrecio='+valorPrecio+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarPrecioRecurso
	}
		);
}

function res_cambiarPrecioRecurso(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresu(respuesta[0],respuesta[1]);
//alert(respuesta[0]);
}		

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function guardarPresupuestoRecurso(idPartida,idCapitulo,opcion,cantidads,pagina) {
var nombreFinal = "cantidadPartida"+cantidads;	
var cantidad = document.getElementById(nombreFinal);
var idPresupuesto = document.getElementById('presupuesto_id');

var url='lib/consulta_json.php';
var pars = 'id_funcion=guardarPresupuestoRecurso&idPartida='+idPartida+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto.value+'&opcion='+opcion+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_guardarPresupuestoRecurso 
	}
		);
}

function res_guardarPresupuestoRecurso(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//alert(respuesta[0]);
refrescarTablaPartidasPresu(respuesta[0],respuesta[5],respuesta[2]);
refrescarTablaCapitulos(respuesta[1],'',respuesta[2]);
refrescarTablaRecursosPresu(respuesta[3],respuesta[4]); 
//refrescarTablaManoObraPresu(respuesta[3],respuesta[4]);
//refrescarTablaRecursosSubPresu();
}		

//////////////////////////////////////////////CAMBIAR RENDIMIENTO PRESUPUESTO //////////////////////////////////////////////

function cambiarFactorPresupuesto(cantidad,idRecurso,idPartida,valor,pagina,raiz) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorPresupuesto&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor+'&pagina='+pagina+'&raiz='+raiz;
//alert(pars); 
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorPresupuesto 
	}
		);
}

function res_cambiarFactorPresupuesto(originalRequest){
//alert(originalRequest.responseText); 
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresu(respuesta[0],respuesta[1],respuesta[2],respuesta[3],respuesta[4]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulos(presupuestoId.value);
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value);
}		

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////CAMBIAR RENDIMIENTO PRESUPUESTO //////////////////////////////////////////////

function cambiarFactorPresupuestoPerd(cantidad,idRecurso,idPartida,valor,pagina,raiz,i) {

	var nombreFinal = "factorRecurso"+i;	
	var cantidadRend = document.getElementById(nombreFinal);	
	cantidad2 = (parseFloat(cantidadRend.value) * parseFloat(cantidad)) / parseInt(100);
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorPresupuestoPerd&idPartida='+idPartida+'&cantidad='+cantidad2+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor+'&pagina='+pagina+'&raiz='+raiz;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorPresupuesto 
	}
		);
}
/*
function res_cambiarFactorPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresu(respuesta[0],respuesta[1]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulos(presupuestoId.value);
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value);
}		
*/
//////////////////////////////////////////////CAMBIAR PRECIO PRESUPUESTO //////////////////////////////////////////////

function cambiarValorPresupuesto(cantidad,idRecurso,idPartida,valor,pagina,raiz) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarValorPresupuesto&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor+'&pagina='+pagina+'&raiz='+raiz;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarValorPresupuesto 
	}
		);
}

function res_cambiarValorPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresu(respuesta[0],respuesta[1],respuesta[2],respuesta[3],respuesta[4]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulos(presupuestoId.value);
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value);
}		

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaManoObraPresu(pagina,idPartida,valor){
refrescarTablaManoObraPresu(idPartida,valor,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestus = createAjax();

function refrescarTablaManoObraPresu(idPartida,valor,pagina)
	{
		var method = 'post';
		var idPresupuesto = window.parent.document.getElementById('presupuesto_id');
		var url = 'contenido/logpre/tablaAjaxManoObraPresu.php?idPartida='+idPartida+'&valor='+valor+'&pagina='+pagina+'&idPresupuesto='+idPresupuesto.value+'&accion=dameLaTabla';
		//alert(url);
		requestus.open(method,url);		
		requestus.onreadystatechange = llenarTablaManoObraPresu;
		requestus.send(null);
	}

function llenarTablaManoObraPresu()
	{
		var div = window.parent.document.getElementById('tablaManoObraPresu');	
		if (requestus.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestus.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestus.responseText;	
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarFactorObraManoMedida(valorFactor,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorObraManoMedida&valorFactor='+valorFactor+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorObraManoMedida 
	}
		);
}

function res_cambiarFactorObraManoMedida(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//refrescarTablaManoObraPresu(respuesta[0],respuesta[1]);
//alert(respuesta[0]);
}			

//////////////////////////////////////////////CAMBIAR RENDIMIENTO 2 PRESUPUESTO //////////////////////////////////////////////

function cambiarFactorPresupuesto2(cantidad,idRecurso,idPartida,valor) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorPresupuesto2&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorPresupuesto2
 
	}
		);
}

function res_cambiarFactorPresupuesto2(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//refrescarTablaManoObraPresu(respuesta[0],respuesta[1]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulos(presupuestoId.value);
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value);
//alert(respuesta[0]);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarPrecioManoObra(valorPrecio,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarPrecioManoObra&valorPrecio='+valorPrecio+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarPrecioManoObra
	}
		);
}

function res_cambiarPrecioManoObra(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//refrescarTablaManoObraPresu(respuesta[0],respuesta[1]);
//alert(respuesta[0]);
}		

//////////////////////////////////////////////CAMBIAR PRECIO PRESUPUESTO //////////////////////////////////////////////

function cambiarValorPresupuesto2(cantidad,idRecurso,idPartida,valor) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarValorPresupuesto2&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarValorPresupuesto2 
	}
		);
}

function res_cambiarValorPresupuesto2(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//refrescarTablaManoObraPresu(respuesta[0],respuesta[1]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulos(presupuestoId.value);
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value);
}		

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCapitulosMod(idPresupuesto,pagina,opcion)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxCapitulosMod.php?idPresupuesto='+idPresupuesto+'&pagina='+pagina+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaCapitulosMod;
		request.send(null);
	}

function llenarTablaCapitulosMod()
	{
		var div = document.getElementById('tablaCapitulosMod');	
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
	
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaCapitulosMod(pagina,idPresupuesto,opcion){
refrescarTablaCapitulosMod(idPresupuesto,pagina,opcion);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestees = createAjax();

function refrescarTablaPartidasPresuMod(idCapitulo,pagina,opcion)
	{
		var idPresupuesto = document.getElementById('presupuesto_id');
		var idCap = document.getElementById('capitulo_id');
		idCap.value = idCapitulo;
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxPartidasPresuMod.php?idCapitulo='+idCapitulo+'&pagina='+pagina+'&idPresupuesto='+idPresupuesto.value+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		requestees.open(method,url);		
		requestees.onreadystatechange = llenarTablaPartidasPresuMod;
		requestees.send(null);
	}

function llenarTablaPartidasPresuMod()
	{
		var div = document.getElementById('tablaPartidasPresuMod');	
		if (requestees.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestees.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestees.responseText;	
		}
	}	
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesti = createAjax();

function refrescarTablaRecursosPresuMod(idPartida,valor,pagina)
	{
		var method = 'post';
		var idPresupuesto = document.getElementById('presupuesto_id');
		var url = 'contenido/logpre/tablaAjaxRecursosPresuMod.php?idPartida='+idPartida+'&valor='+valor+'&pagina='+pagina+'&idPresupuesto='+idPresupuesto.value+'&accion=dameLaTabla';
		//alert(url);
		requesti.open(method,url);		
		requesti.onreadystatechange = llenarTablaRecursosPresuMod;
		requesti.send(null);
	}

function llenarTablaRecursosPresuMod()
	{
		var div = document.getElementById('tablaRecursosPresuMod');	
		if (requesti.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requesti.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requesti.responseText;	
		}
	}	
	
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaPartidasPresuMod(pagina,idCapitulo,opcion){
refrescarTablaPartidasPresuMod(idCapitulo,pagina,opcion);
}	

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaManoObraPresuMod(pagina,idPartida,valor){
//refrescarTablaManoObraPresuMod(idPartida,valor,pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestus = createAjax();

function refrescarTablaManoObraPresuMod(idPartida,valor,pagina)
	{
		var method = 'post';
		var idPresupuesto = document.getElementById('presupuesto_id');
		var url = 'contenido/logpre/tablaAjaxManoObraPresuMod.php?idPartida='+idPartida+'&valor='+valor+'&pagina='+pagina+'&idPresupuesto='+idPresupuesto.value+'&accion=dameLaTabla';
		//alert(url);
		requestus.open(method,url);		
		requestus.onreadystatechange = llenarTablaManoObraPresuMod;
		requestus.send(null);
	}

function llenarTablaManoObraPresuMod()
	{
		var div = document.getElementById('tablaManoObraPresuMod');	
		if (requestus.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestus.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestus.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaRecursosPresuMod(pagina,idPartida,valor){
refrescarTablaRecursosPresuMod(idPartida,valor,pagina);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarFactorRecMedidaMod(valorFactor,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorRecMedida&valorFactor='+valorFactor+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorRecMedidaMod
	}
		);
}

function res_cambiarFactorRecMedidaMod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresuMod(respuesta[0],respuesta[1]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulosMod(presupuestoId.value,'','modificar');
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresuMod(idCap.value,'','modificar');
}		

//////////////////////////////////////////////CAMBIAR RENDIMIENTO PRESUPUESTO //////////////////////////////////////////////

function cambiarFactorPresupuestoMod(cantidad,idRecurso,idPartida,valor) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorPresupuesto&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorPresupuestoMod
 
	}
		);
}

function res_cambiarFactorPresupuestoMod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//alert(respuesta[0]);
}		

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarPrecioRecursoMod(valorPrecio,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarPrecioRecurso&valorPrecio='+valorPrecio+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarPrecioRecursoMod
	}
		);
}

function res_cambiarPrecioRecursoMod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresuMod(respuesta[0],respuesta[1]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulosMod(presupuestoId.value,'','modificar');
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresuMod(idCap.value,'','modificar');
}	

//////////////////////////////////////////////CAMBIAR PRECIO PRESUPUESTO //////////////////////////////////////////////

function cambiarValorPresupuestoMod(cantidad,idRecurso,idPartida,valor) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarValorPresupuesto&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarValorPresupuestoMod 
	}
		);
}

function res_cambiarValorPresupuestoMod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
}		

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarFactorObraManoMedidaMod(valorFactor,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorObraManoMedida&valorFactor='+valorFactor+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorObraManoMedidaMod
	}
		);
}

function res_cambiarFactorObraManoMedidaMod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//refrescarTablaManoObraPresuMod(respuesta[0],respuesta[1]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulosMod(presupuestoId.value,'','modificar');
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresuMod(idCap.value,'','modificar');
}			

//////////////////////////////////////////////CAMBIAR RENDIMIENTO 2 PRESUPUESTO //////////////////////////////////////////////

function cambiarFactorPresupuesto2Mod(cantidad,idRecurso,idPartida,valor) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorPresupuesto2&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorPresupuesto2Mod 
	}
		);
}

function res_cambiarFactorPresupuesto2Mod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarPrecioManoObraMod(valorPrecio,idRecurso,idPartida,valor){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarPrecioManoObra&valorPrecio='+valorPrecio+'&idRecurso='+idRecurso+'&idPartida='+idPartida+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarPrecioManoObraMod
	}
		);
}

function res_cambiarPrecioManoObraMod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//refrescarTablaManoObraPresuMod(respuesta[0],respuesta[1]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulosMod(presupuestoId.value,'','modificar');
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresuMod(idCap.value,'','modificar');
}		


//////////////////////////////////////////////CAMBIAR PRECIO PRESUPUESTO //////////////////////////////////////////////

function cambiarValorPresupuesto2Mod(cantidad,idRecurso,idPartida,valor) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarValorPresupuesto2&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&valor='+valor;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarValorPresupuesto2Mod 
	}
		);
}

function res_cambiarValorPresupuesto2Mod(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
}		

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////


//guardarPresupuestoRecurso
function ingresarCapituloPresu(idCapitulo,idPresupuesto) {
//alert(idCantidad.value);

var url='lib/consulta_json.php';
var pars = 'id_funcion=ingresarCapituloPresu&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ingresarCapituloPresu 
	}
		);
}

function res_ingresarCapituloPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//alert(respuesta[0]);
//function refrescarTablaPartidasPresu(idCapitulo,pagina,opcion)
//refrescarTablaPartidasPresu(respuesta[0]);
refrescarTablaCapitulos(respuesta[0]);
//refrescarTablaRecursosPresu(respuesta[2],respuesta[3]); 
//refrescarTablaManoObraPresu(respuesta[2],respuesta[3]);
}	




//guardarPresupuestoRecurso
function ingresarPartidaPresu(idPartida,cantidadName,idCapitulo,idPresupuesto) {
var nombreFinal = "cantidadPartidad"+cantidadName;	
var cantidad = document.getElementById(nombreFinal);
//alert(idCantidad.value);

var url='lib/consulta_json.php';
var pars = 'id_funcion=ingresarPartidaPresu&idPartida='+idPartida+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ingresarPartidaPresu 
	}
		);
}

function res_ingresarPartidaPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
//alert(respuesta[0]);
//function refrescarTablaPartidasPresu(idCapitulo,pagina,opcion)
refrescarTablaPartidasPresu(respuesta[0]);
refrescarTablaCapitulos(respuesta[1]);
//refrescarTablaRecursosPresu(respuesta[2],respuesta[3]); 
//refrescarTablaManoObraPresu(respuesta[2],respuesta[3]);
}	

//////////////////////////////////////////////BORRAR PRESUPUESTO PARTIDA //////////////////////////////////////////////

function borrarPartidaPresu(idPartida,idPresupuesto,pagina) {
var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarPartidaPresu&idPartida='+idPartida+'&idPresupuesto='+idPresupuesto+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarPartidaPresu 
	}
		);
}

function res_borrarPartidaPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 

if(respuesta[3] == '0'){ ventanaDialogos('Partida Eliminada Correctamente !!'); }
if(respuesta[3] == '1'){ ventanaDialogos('No se Puede Eliminar la Partida Contiene Recursos en Solicitudes de Obra Creadas !!'); }

var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value,respuesta[2]);
refrescarTablaCapitulos(respuesta[0]);
refrescarTablaRecursosPresu(); 
//refrescarTablaManoObraPresu();
}	

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function ingresarRecursoPresu(idRecurso,cantidadName,idCapitulo,idPresupuesto,idPartida,tipo) {
var nombreFinal = "cantidadRendimiento"+cantidadName;	
var cantidad = document.getElementById(nombreFinal);
var url='lib/consulta_json.php';
var pars = 'id_funcion=ingresarRecursoPresu&idRecurso='+idRecurso+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&idPartida='+idPartida+'&tipo='+tipo;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ingresarRecursoPresu 
	}
		);
}

function res_ingresarRecursoPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaPartidasPresu(respuesta[2]);
refrescarTablaCapitulos(respuesta[0]);
refrescarTablaRecursosPresu(respuesta[1]); 
//refrescarTablaManoObraPresu(respuesta[1]);
}	

//////////////////////////////////////////////BORRAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function borrarRecursoPresu(idRecurso,idPartida,pagina,raiz) {
var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarRecursoPresu&idRecurso='+idRecurso+'&idPartida='+idPartida+'&pagina='+pagina+'&raiz='+raiz;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarRecursoPresu 
	}
		);
}

function res_borrarRecursoPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
if(respuesta[5] == '0'){ ventanaDialogos("Recurso Eliminado Correctamente !!"); }
if(respuesta[5] == '1'){ ventanaDialogos("No esta Permitido Eliminado este Recurso !!"); }
var idCap = document.getElementById('capitulo_id');
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaPartidasPresu(idCap.value);
refrescarTablaCapitulos(presupuestoId.value);
refrescarTablaRecursosPresu(respuesta[0],respuesta[1],respuesta[2],respuesta[3],respuesta[4]); 
//refrescarTablaManoObraPresu(respuesta[0]);
//refrescarTablaRecursosSubPresu(respuesta[0],respuesta[1],respuesta[2],respuesta[3]);
}	

//////////////////////////////////////////////GUARDAR PRESUPUESTO MANO OBRA //////////////////////////////////////////////

function ingresarManoObraPresu(idRecurso,cantidadName,idCapitulo,idPresupuesto,idPartida) {
var nombreFinal = "cantidadRendimiento"+cantidadName;	
var cantidad = document.getElementById(nombreFinal);
var url='lib/consulta_json.php';
var pars = 'id_funcion=ingresarManoObraPresu&idRecurso='+idRecurso+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ingresarManoObraPresu 
	}
		);
}

function res_ingresarManoObraPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaPartidasPresu(respuesta[2]);
refrescarTablaCapitulos(respuesta[0]);
refrescarTablaRecursosPresu(respuesta[1]); 
//refrescarTablaManoObraPresu(respuesta[1]);
}	

//////////////////////////////////////////////BORRAR PRESUPUESTO RECURSO //////////////////////////////////////////////

function borrarManoObraPresu(idPresupuestoRecursos,idPartida) {
var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarManoObraPresu&idPresupuestoRecursos='+idPresupuestoRecursos+'&idPartida='+idPartida;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarManoObraPresu 
	}
		);
}

function res_borrarManoObraPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
var idCap = document.getElementById('capitulo_id');
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaPartidasPresu(idCap.value);
refrescarTablaCapitulos(presupuestoId.value);
refrescarTablaRecursosPresu(respuesta[0]); 
//refrescarTablaManoObraPresu(respuesta[0]);
}	

//////////////////////////////////////////////GUARDAR PRESUPUESTO RECURSO //////////////////////////////////////////////
//ingresarRecursoPresu
function ingresarRecursoSubPresu(idRecurso,cantidadName,idCapitulo,idPresupuesto,idPartida,idRecursoPadreUnica,raiz,tipo) {
var nombreFinal = "cantidadRendimiento"+cantidadName;	
var cantidad = document.getElementById(nombreFinal);
var url='lib/consulta_json.php';
var pars = 'id_funcion=ingresarRecursoSubPresu&idRecurso='+idRecurso+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&idPartida='+idPartida+'&idRecursoPadreUnica='+idRecursoPadreUnica+'&raiz='+raiz+'&tipo='+tipo;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_ingresarRecursoSubPresu 
	}
		);
}

function res_ingresarRecursoSubPresu(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaPartidasPresu(respuesta[2]);
refrescarTablaCapitulos(respuesta[0]);
refrescarTablaRecursosPresu(respuesta[1],'','',respuesta[5],respuesta[4]); 
//refrescarTablaManoObraPresu(respuesta[1]);
//refrescarTablaRecursosSubPresu(respuesta[1],respuesta[3],respuesta[5],respuesta[4]);
}	

function ingresarManoObraSubPresu(idRecurso,cantidadName,idCapitulo,idPresupuesto,idPartida,idRecursoPadreUnica,raiz) {
	var nombreFinal = "cantidadRendimiento"+cantidadName;	
	var cantidad = document.getElementById(nombreFinal);
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarManoObraSubPresu&idRecurso='+idRecurso+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&idPartida='+idPartida+'&idRecursoPadreUnica='+idRecursoPadreUnica+'&raiz='+raiz;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_ingresarRecursoSubPresu	 
		}
			);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestiz = createAjax();

function refrescarTablaRecursosSubPresu(idPartida,idRecurso,raiz,idRecursoUnico,pagina)
	{
		if(idRecurso==0) { return; }
		var method = 'post';
		var idPresupuesto = window.parent.document.getElementById('presupuesto_id');
		var url = 'contenido/logpre/tablaAjaxRecursosSubPresu.php?idPartida='+idPartida+'&pagina='+pagina+'&idPresupuesto='+idPresupuesto.value+'&idRecurso='+idRecurso+'&idRecursoUnico='+idRecursoUnico+'&raiz='+raiz+'&accion=dameLaTabla';
		//alert(url);
		requestiz.open(method,url);		
		requestiz.onreadystatechange = llenarTablaRecursosSubPresu;
		requestiz.send(null);
	}

function llenarTablaRecursosSubPresu()
	{
		var div = window.parent.document.getElementById('tablaRecursosSubPresu');	
		if (requestiz.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestiz.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestiz.responseText;	
		}
	}
	
//////////////////////////////////////////////CAMBIAR RENDIMIENTO PRESUPUESTO //////////////////////////////////////////////

function cambiarFactorPresupuesto3(cantidad,idRecurso,idPartida,idRecursoPadre,idRecursoUnico,raiz) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorPresupuesto3&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&idRecursoPadre='+idRecursoPadre+'&idRecursoUnico='+idRecursoUnico+'&raiz='+raiz;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorPresupuesto3 
	}
		);
}

function res_cambiarFactorPresupuesto3(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresu(respuesta[0]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulos(presupuestoId.value);
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value);
refrescarTablaRecursosSubPresu(respuesta[0],respuesta[1],respuesta[2],respuesta[3]);
}		

function cambiarFactorPresupuesto3Perd(cantidad,idRecurso,idPartida,idRecursoPadre,idRecursoUnico,raiz) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarFactorPresupuesto3Perd&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&idRecursoPadre='+idRecursoPadre+'&idRecursoUnico='+idRecursoUnico+'&raiz='+raiz;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarFactorPresupuesto3 
	}
		);
}

//////////////////////////////////////////////CAMBIAR PRECIO PRESUPUESTO //////////////////////////////////////////////

function cambiarValorPresupuesto3(cantidad,idRecurso,idPartida,idRecursoPadre,idRecursoUnico,raiz) {
var presupuestoId = document.getElementById('presupuesto_id');
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarValorPresupuesto3&idPartida='+idPartida+'&cantidad='+cantidad+'&idRecurso='+idRecurso+'&presupuestoId='+presupuestoId.value+'&idRecursoPadre='+idRecursoPadre+'&idRecursoUnico='+idRecursoUnico+'&raiz='+raiz;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarValorPresupuesto3 
	}
		);
}

function res_cambiarValorPresupuesto3(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaRecursosPresu(respuesta[0]);
var presupuestoId = document.getElementById('presupuesto_id');
refrescarTablaCapitulos(presupuestoId.value);
var idCap = document.getElementById('capitulo_id');
refrescarTablaPartidasPresu(idCap.value);
refrescarTablaRecursosSubPresu(respuesta[0],respuesta[1],respuesta[2],respuesta[3]);
}		

function borrarCapituloPresupuesto(idCapitulo,idPresupuesto,pagina) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarCapituloPresupuesto&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&pagina='+pagina;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarCapituloPresupuesto 
	}
		);
}

function res_borrarCapituloPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);

if(respuesta[2] == '0'){ ventanaDialogos('Capitulo Eliminado Correctamente !!'); }
if(respuesta[2] == '1'){ ventanaDialogos('No se Puede Eliminar el Capitulo Contiene Recursos en Solicitudes de Obra Creadas !!'); }

refrescarTablaCapitulos(respuesta[0],respuesta[1]);
refrescarTablaRecursosPresu();
refrescarTablaPartidasPresu();
//refrescarTablaPartidaCargos(respuesta[1]);
}		

/////////////////////////////////////////////////////////////////////////////////////////

function ingresarCapituloPresuExis(idCapitulo,idPresupuesto,idPresupuestoUn) {
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarCapituloPresuExis&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&idPresupuestoUn='+idPresupuestoUn;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_ingresarCapituloPresuExis	 
		}
			);
	}

function res_ingresarCapituloPresuExis(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta[0]);
	//function refrescarTablaPartidasPresu(idCapitulo,pagina,opcion)
	//refrescarTablaPartidasPresu(respuesta[0]);
	refrescarTablaCapitulos(respuesta[0]);
	//refrescarTablaRecursosPresu(respuesta[2],respuesta[3]); 
	//refrescarTablaManoObraPresu(respuesta[2],respuesta[3]);
}	
	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesta = createAjax();

	function refrescarTablaOrdenarCapitulos(idPresupuesto)
		{
			var method = 'post';
			var url = 'contenido/logpre/tablaAjaxOrdenarCapitulo.php?idPresupuesto='+idPresupuesto+'&accion=dameLaTabla';
			//alert(url);
			requesta.open(method,url);		
			requesta.onreadystatechange = llenarTablaOrdenarCapitulos;
			requesta.send(null);
		}

	function llenarTablaOrdenarCapitulos()
		{
			var div = document.getElementById('tablaOrdenarCapitulos');	
			if (requesta.readyState == 1)
			{	
				div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
			}
			if (requesta.readyState == 4)
			{			
				 div.style.background = '';	
				 div.innerHTML = requesta.responseText;	
			}
	}	
	
/////////////////////////////////////////////////////////////////////////////////////////

function subirOrdenCapituloPresupuesto(idCapitulo,idPresupuesto) {
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=subirOrdenCapituloPresupuesto&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
			onComplete: res_subirOrdenCapituloPresupuesto		 
		}
		);

}

function res_subirOrdenCapituloPresupuesto(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta[0]);
	refrescarTablaOrdenarCapitulos(respuesta[0]);
	//function refrescarTablaPartidasPresu(idCapitulo,pagina,opcion)
	//refrescarTablaPartidasPresu(respuesta[0]);
	refrescarTablaCapitulos(respuesta[0]);
	//refrescarTablaRecursosPresu(respuesta[2],respuesta[3]); 
	//refrescarTablaManoObraPresu(respuesta[2],respuesta[3]);
}		
	
/////////////////////////////////////////////////////////////////////////////////////////

function bajarOrdenCapituloPresupuesto(idCapitulo,idPresupuesto) {
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=bajarOrdenCapituloPresupuesto&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
			onComplete: res_bajarOrdenCapituloPresupuesto			 
		}
		);
}

function res_bajarOrdenCapituloPresupuesto(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//alert(respuesta[0]);
	refrescarTablaOrdenarCapitulos(respuesta[0]);
	//function refrescarTablaPartidasPresu(idCapitulo,pagina,opcion)
	//refrescarTablaPartidasPresu(respuesta[0]);
	refrescarTablaCapitulos(respuesta[0]);
	//refrescarTablaRecursosPresu(respuesta[2],respuesta[3]); 
	//refrescarTablaManoObraPresu(respuesta[2],respuesta[3]);
}		
			
//////////////////////////////////////////////////////////////////////////////////////////
			
//guardarPresupuestoRecurso
function ingresarPartidaPresuExis(idPartida,cantidadName,idCapitulo,idPresupuesto,idPartidaPresu,nivel) {
	var nombreFinal = "cantidadPartidad"+cantidadName;	
	var cantidad = document.getElementById(nombreFinal);
	//alert(idCantidad.value);
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarPartidaPresuExis&idPartida='+idPartida+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&idPartidaPresu='+idPartidaPresu+'&nivel='+nivel;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
			onComplete: res_ingresarPartidaPresuExis			 
		}
		);
}

function res_ingresarPartidaPresuExis(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaPartidasPresu(respuesta[0]);
	refrescarTablaCapitulos(respuesta[1]);
	//refrescarTablaRecursosPresu(respuesta[2],respuesta[3]); 
}				
				
//////////////////////////////////////////////////////////////////////////////////////////

//guardarPresupuestoRecurso
function ingresarSubPartidaPresuExis(idPartida,cantidadName,idCapitulo,idPresupuesto,idRecursoR,nivel,idPartidaRaiz,raiz,idRecursoPadre) {
	var nombreFinal = "cantidadPartidad"+cantidadName;	
	var cantidad = document.getElementById(nombreFinal);
	//alert(idCantidad.value);
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarSubPartidaPresuExis&idPartida='+idPartida+'&cantidad='+cantidad.value+'&idCapitulo='+idCapitulo+'&idPresupuesto='+idPresupuesto+'&idRecursoR='+idRecursoR+'&nivel='+nivel+'&idPartidaRaiz='+idPartidaRaiz+'&raiz='+raiz+'&idRecursoPadre='+idRecursoPadre;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
			onComplete: res_ingresarSubPartidaPresuExis			 
		}
		);
}

function res_ingresarSubPartidaPresuExis(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaPartidasPresu(respuesta[0]);
	refrescarTablaCapitulos(respuesta[1]);
	refrescarTablaRecursosPresu(respuesta[2],1,1,respuesta[3],respuesta[4]); 
}				

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarMantenedor(idPresupuesto)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/logpre/tablaAjaxMantencionPresu.php?idPresupuesto='+idPresupuesto+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaMantenedor;
		request.send(null);
	}

function llenarTablaMantenedor()
	{
		var div = document.getElementById('tablaMantenedor');	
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

/////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////CAMBIAR PRECIO PRESUPUESTO //////////////////////////////////////////////

function cambiarValorPresupuestos(cantidad,idRecurso,idPresupuesto,opcion) {
var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarValorPresupuestos&cantidad='+cantidad+'&idRecurso='+idRecurso+'&idPresupuesto='+idPresupuesto+'&opcion='+opcion;
//alert (opcion);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarValorPresupuestos 
	}
		);
}

function res_cambiarValorPresupuestos(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarMantenedor(respuesta[0]);
}		

//////////////////////////////////////////////////////////////////////////////////////////

function cargar_versiones(idProyecto) {
var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_versiones&idProyecto='+idProyecto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_versiones 
	}
		);
}

function res_cargar_versiones(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
var idversion = document.getElementsByName("version")[0];
	if (idversion.hasChildNodes()==true) while (idversion.firstChild) idversion.removeChild(idversion.firstChild);
      
	  for (x=0;x<=(respuesta["versions"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["versions"][x][1]));
		 op.setAttribute("value",respuesta["versions"][x][0]);
		 if(respuesta["versions"][x][0]==respuesta["versions"])op.setAttribute("selected","selected");						
		 idversion.appendChild(op);						
		 }	  
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaReportes(tipoReporte)
	{
		var method = 'post';
		var idProyecto = document.getElementById('proyecto_codigo');	
		var vers = document.getElementById('version');	
		switch(tipoReporte)
		{
		case 1:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoInforme.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break 
		case 2:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoDesglosado.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break
		case 3:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoDetallado.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break
		case 4:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoListadoInsumo.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break
		case 5:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoInsumosPartida.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break
		case 6:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoIncidenciaPartida.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break
		case 7:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoIncidenciaMateriales.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break
		case 8:
			var url = 'contenido/logpre/tablaAjaxReportePresupuestoPreciosUnitarios.php?idProyecto='+idProyecto.value+'&vers='+vers.value+'&accion=dameLaTabla';
		  break  
		}  
				
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaReportes;
		request.send(null);
	}

function llenarTablaReportes()
	{
		var div = document.getElementById('tablaReportes');	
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

function refrescarTablaMantenedorCapitulos(pagina)
	{
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxMantenedorCapitulos.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaMantenedorCapitulos;
		request.send(null);
	}

function llenarrefrescarTablaMantenedorCapitulos()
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
	
function paginarTablaMantenedorCapitulos(pagina){  
		 refrescarTablaMantenedorCapitulos(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorPartidas(pagina)
	{
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxMantenedorPartidas.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaMantenedorPartidas;
		request.send(null);
	}

function llenarrefrescarTablaMantenedorPartidas()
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
	
function paginarTablaMantenedorPartidas(pagina){  
		 refrescarTablaMantenedorPartidas(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaPresupuestosCompletos(pagina)
	{
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxMantenedorPartidas.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaPresupuestosCompletos;
		request.send(null);
	}

function llenarrefrescarTablaPresupuestosCompletos()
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
	
function paginarTablaMantenedorPartidas(pagina){  
		 refrescarTablaMantenedorPartidas(pagina);
}




///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaPresupuestoVisar()
	{
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxVisarPresupuesto.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaPresupuestoVisar;
		request.send(null);
	}

function llenarTablaPresupuestoVisar()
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

function refrescarTablaPresupuestoVisar2()
	{
		var method = 'post';
		var url = 'contenido/logpre/tablaAjaxVisarPresupuesto.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaPresupuestoVisar2;
		request.send(null);
	}

function llenarTablaPresupuestoVisar2()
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



///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function aprobarPresupuesto(idPresupuesto,estado){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=aprobarPresupuesto&idPresupuesto='+idPresupuesto+'&estado='+estado;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_aprobarPresupuesto
	}
		);
}

function res_aprobarPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText); 
refrescarTablaPresupuestoVisar2();
//alert(respuesta[0]);
}		



////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function aprobarVisacionPresupuesto(idProyecto,idUsuario,idPresupuesto,perfilCodigo){
	
	var obs = document.getElementById('observacion');

		if(obs.value == "") { 
			ventanaDialogos("Ingrese Observacion"); return; 			 
		}



var url='lib/consulta_json.php';
var pars = 'id_funcion=aprobarVisacionPresupuesto&idProyecto='+idProyecto+'&idUsuario='+idUsuario+'&idPresupuesto='+idPresupuesto+'&observacion='+obs.value+'&perfilCodigo='+perfilCodigo;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_aprobarVisacionPresupuesto
	}
		);

}

function res_aprobarVisacionPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[1]);
refrescarTablaPresupuestoVisar2();
parent.win.close();
}	


////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function rechazarVisacionPresupuesto(idProyecto,idUsuario,idPresupuesto,perfilCodigo){
	
	var obs = document.getElementById('observacion');

		if(obs.value == "") { 
			ventanaDialogos("Ingrese Observacion"); return; 			 
		}



var url='lib/consulta_json.php';
var pars = 'id_funcion=rechazarVisacionPresupuesto&idProyecto='+idProyecto+'&idUsuario='+idUsuario+'&idPresupuesto='+idPresupuesto+'&observacion='+obs.value+'&perfilCodigo='+perfilCodigo;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_rechazarVisacionPresupuesto
	}
		);

}

function res_rechazarVisacionPresupuesto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[1]);
refrescarTablaPresupuestoVisar2();
parent.win.close();
}	






