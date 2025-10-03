// JavaScript Document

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

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlideElimina(num){
	Effect.toggle('toggle_appearEliminar'+num, 'slide');
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function validarDias(dias){
diasSolicitados = document.getElementById('recurso_dias_sol');
diasNegados = document.getElementById('recurso_dias_neg');
if (diasSolicitados.value > dias) { 
ventanaDialogos('Los Dias Solicitados deben ser Menores'); 
diasNegados.value=""; 
}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function validarDias2(dias){
diasSolicitados = document.getElementById('recurso_dias_sol');
diasNegados = document.getElementById('recurso_dias_neg');
if (diasNegados.value < dias) { 
ventanaDialogos('Los Dias Solicitados deben ser Menores'); 
diasSolicitados.value=""; 
}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function referido(){
Refer = document.getElementById('referidos');
if (Refer.value == 0) { 
Refer.value = 1; 
idFamilia = document.getElementById('familia_id');
idFamilia.disabled = "disabled";
recursos_dias_solicitados = document.getElementById('recurso_dias_sol');
recursos_dias_solicitados.disabled = "disabled";
recursos_dias_negados = document.getElementById('recurso_dias_neg');
recursos_dias_negados.disabled = "disabled";
unidadMedida = document.getElementById('umedida_idPre');
unidadMedida.disabled = "disabled";
recursoReferido = document.getElementById('recursoreferido_id');
recursoReferido.disabled = "disabled";
}
else { 
Refer.value = 0; 
idFamilia = document.getElementById('familia_id');
idFamilia.disabled = "";
recursos_dias_solicitados = document.getElementById('recurso_dias_sol');
recursos_dias_solicitados.disabled = "";
recursos_dias_negados = document.getElementById('recurso_dias_neg');
recursos_dias_negados.disabled = "";
unidadMedida = document.getElementById('umedida_idPre');
unidadMedida.disabled = "";
recursoReferido = document.getElementById('recursoreferido_id');
recursoReferido.disabled = "";
recursoReferido.value = "";
}	
}

/////////////////////////////////////////////// INGRESAR RECURSO ////////////////////////////////////////////////

function IngresoRecurso(){

recursoNombre = document.getElementById('recurso_nombre');	
recursoReferido = document.getElementById('referidos');	
idFamilia = document.getElementById('familia_id');	
recursos_dias_solic = document.getElementById('recurso_dias_sol');
recursos_dias_negag = document.getElementById('recurso_dias_neg');
unidad_medida = document.getElementById('umedida_idPre');
recursoReferidos = document.getElementById('recursoreferido_id');
recursoCodBarra = document.getElementById('recurso_codbarra');
recursoCodBarra2 = document.getElementById('recurso_codbarra');

if (recursoReferido.value == 0 ){
	if (recursoNombre.value == "") { ventanaDialogos("IngreseNombre"); return; }
	  if (recursoReferidos.value == ""){
		if (idFamilia.value == "") { ventanaDialogos("Seleccione Familia"); return; }
		if (unidad_medida.value == "") { ventanaDialogos("Seleccione Unidad de Medida"); return; }
	  }
	  if (recursoReferidos.value != "" && recursos_dias_solic.disabled == false){
		if (idFamilia.value == "") { ventanaDialogos("Seleccione Familia"); return; }
		if (unidad_medida.value == "") { ventanaDialogos("Seleccione Unidad de Medida"); return; }
	  }
}

if (recursoReferido.value == 1 || recursoReferidos.value != ""){
	if (recursoNombre.value == "") { ventanaDialogos("IngreseNombre"); return; }
}


var url='lib/consulta_json.php';
var pars = 'id_funcion=IngresoRecurso&recursoNombre='+recursoNombre.value+'&recursoReferido='+recursoReferido.value+'&idFamilia='+idFamilia.value+'&recursos_dias_solic='+recursos_dias_solic.value+'&recursos_dias_negag='+recursos_dias_negag.value+'&unidad_medida='+unidad_medida.value+'&recursoReferidos='+recursoReferidos.value+'&recursoCodBarra='+recursoCodBarra.value+'&recursoCodBarra2='+recursoCodBarra2.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_IngresoRecurso
 
	}
		);

}

function res_IngresoRecurso(originalRequest){
	
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  

recursoNombre = document.getElementById('recurso_nombre');		
idFamilia = document.getElementById('familia_id');	
recursos_dias_solic = document.getElementById('recurso_dias_sol');
recursos_dias_negag = document.getElementById('recurso_dias_neg');
unidad_medida = document.getElementById('umedida_idPre');
ingresar = document.getElementById('guarda');
opcionValidas = document.getElementById('opcionValidaRecurso');
recursoCodBarra = document.getElementById('recurso_codbarra');
recursoCodBarra2 = document.getElementById('recurso_codbarra');

recursoNombre.disabled="disabled";
idFamilia.disabled="disabled";
recursos_dias_solic.disabled="disabled";
recursos_dias_negag.disabled="disabled";
unidad_medida.disabled="disabled";
ingresar.disabled="disabled";
unidad_medida.disabled="disabled";
recursoCodBarra.disabled="disabled";
recursoCodBarra2.disabled="disabled";
if (respuesta[1]==0){ location.href="?go=recursos"; }
if (respuesta[1]==1){ refrescarTablaRecursos3(respuesta[0]); refrescarTablaRecursosAgregados(respuesta[0]); }
parent.win.close();
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaRecursos3(idRecurso,parametro)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxRecursos.php?idRecurso='+idRecurso+'&parametro='+parametro+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaRecursos3;
		request.send(null);
	}

function llenarTablaRecursos3()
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
	
/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function paginarTablaRecursos3(pagina,parametro,idRecurso){
refrescarTablaRecursos4(parametro,idRecurso,pagina);
}	
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaRecursos4(parametro,idRecurso,pagina)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxRecursos.php?parametro='+parametro+'&pagina='+pagina+'&idRecurso='+idRecurso+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaRecursos4;
		request.send(null);
	}

function llenarTablaRecursos4()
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
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function enviarBusquedaRecurso(parametro,idRecurso){
refrescarTablaRecursos4(parametro,idRecurso);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requeste = createAjax();

function refrescarTablaRecursosAgregados(idRecurso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxRecursosAgregados.php?idRecurso='+idRecurso+'&accion=dameLaTabla';
		//alert(url);
		requeste.open(method,url);		
		requeste.onreadystatechange = llenarTablaRecursosAgregados;
		requeste.send(null);
	}

function llenarTablaRecursosAgregados()
	{
		var div = window.parent.document.getElementById('tablaRecursosAgregados');	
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
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////INGRESAR RECURSO REFERIDO //////////////////////////////////////////////

function agregarRecursoReferido(idRecurso,idRecursoPadre) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=agregarRecursoReferido&idRecurso='+idRecurso+'&idRecursoPadre='+idRecursoPadre;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_agregarRecursoReferido
 
	}
		);
}

function res_agregarRecursoReferido(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos3(respuesta[0]); 
refrescarTablaRecursosAgregados(respuesta[0]);
}	

//////////////////////////////////////////////INGRESAR RECURSO REFERIDO //////////////////////////////////////////////

function borrarRecursoReferido(idRecurso,idRecursoPadre) {

var url='lib/consulta_json.php';
var pars = 'id_funcion=borrarRecursoReferido&idRecurso='+idRecurso+'&idRecursoPadre='+idRecursoPadre;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarRecursoReferido
 
	}
		);
}

function res_borrarRecursoReferido(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
refrescarTablaRecursos3(respuesta[0]); 
refrescarTablaRecursosAgregados(respuesta[0]);
}	

/////////////////////////////////////////////////ENVIAR PARAMETRO BUSQUEDA ////////////////////////////////////////////

function paginarTablaRecursosReferidos2(pagina,idRecurso){
refrescarTablaRecursosAgregados2(idRecurso,pagina);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requeste = createAjax();

function refrescarTablaRecursosAgregados2(idRecurso,pagina)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxRecursosAgregados.php?idRecurso='+idRecurso+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requeste.open(method,url);		
		requeste.onreadystatechange = llenarTablaRecursosAgregados2;
		requeste.send(null);
	}

function llenarTablaRecursosAgregados2()
	{
		var div = window.parent.document.getElementById('tablaRecursosAgregados');	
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
	
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarEstadoReferidos(idReferencia){

var url='lib/consulta_json.php';
var pars = 'id_funcion=cambiarEstadoReferidos&idReferencia='+idReferencia;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiarEstadoReferidos
 
	}
		);
}

function res_cambiarEstadoReferidos(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
idFamilia = document.getElementById('familia_id');	
recursos_dias_solic = document.getElementById('recurso_dias_sol');
recursos_dias_negag = document.getElementById('recurso_dias_neg');
unidad_medida = document.getElementById('umedida_idPre');
recursoReferidos = document.getElementById('recursoreferido_id');
if (respuesta['recurso'] > 0) {
	if (recursoReferidos.value != "") {
	idFamilia.disabled="disabled";	
	recursos_dias_solic.disabled="disabled";	
	recursos_dias_negag.disabled="disabled";	
	unidad_medida.disabled="disabled";		
	}
}
else {
	//recursoReferidos.selectedIndex = 0;	
	
	if (recursoReferidos.value == "" || respuesta['recurso'] == 0) {	
	idFamilia.disabled="";	
	recursos_dias_solic.disabled="";	
	recursos_dias_negag.disabled="";	
	unidad_medida.disabled="";	
	alert ('Debe Ingresar Todos los Campos, no hay Recursos Asignados a Este Referido');
	}
}	
}

function IngresoUnidadMedidaSec(IDRecurso){
	//idRecurso = document.getElementById('recurso_id');
	unidadMedidaSecundaria = document.getElementById('umedida_idSec');
	factorSec = document.getElementById('factorSecundario');
	if (unidadMedidaSecundaria.value == "") { ventanaDialogos("Seleccione U.M"); return; }
	if (factorSec.value == "") { ventanaDialogos("Ingrese Factor"); return; }
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=IngresoUnidadMedidaSec&idRecurso='+IDRecurso+'&unidadMedidaSecundaria='+unidadMedidaSecundaria.value+'&factorSec='+factorSec.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_IngresoUnidadMedidaSec 
	}
		);	
}

function res_IngresoUnidadMedidaSec(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
//alert(respuesta[0]);
//idRecurso = document.getElementById('recurso_id');
unidadMedidaSecundaria = document.getElementById('umedida_idSec');
factorSec = document.getElementById('factorSecundario');
unidadMedidaSecundaria.selectedIndex=0;
factorSec.value="";
refrescarTablaUnidadMedidaSecundaria(respuesta[0]);
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesti = createAjax();

function refrescarTablaUnidadMedidaSecundaria(idRecurso,pagina)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxUnidadMedidaSecund.php?idRecurso='+idRecurso+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requesti.open(method,url);		
		requesti.onreadystatechange = llenarTablaUnidadMedidaSecundaria;
		requesti.send(null);
	}

function llenarTablaUnidadMedidaSecundaria()
	{
		var div = document.getElementById('tablaUnidadMedidaSecundaria');	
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

function paginarTablaUnidadMedidaSecund(pagina,idRecurso){
refrescarTablaUnidadMedidaSecundaria(idRecurso,pagina);
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function borrarUnidadMedidaSecundaria(recursoumedidId,idRecurso){
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=borrarUnidadMedidaSecundaria&recursoumedidId='+recursoumedidId+'&idRecurso='+idRecurso;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarUnidadMedidaSecundaria
	}
		);
}

function res_borrarUnidadMedidaSecundaria(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
refrescarTablaUnidadMedidaSecundaria(respuesta[0]);
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function borrarUnidadMedidaSec(idRecurso){
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=borrarUnidadMedidaSec&idRecurso='+idRecurso;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_borrarUnidadMedidaSec 
	}
		);
}

function res_borrarUnidadMedidaSec(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function enviarNumeroFactor(recursoumedidId,idRecurso,valor){
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=enviarNumeroFactor&recursoumedidId='+recursoumedidId+'&idRecurso='+idRecurso+'&valor='+valor;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_enviarNumeroFactor
	}
		);
}

function res_enviarNumeroFactor(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
refrescarTablaUnidadMedidaSecundaria(respuesta[0]);
}	

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

/////////////////////////////////////////////// INGRESAR RECURSO ////////////////////////////////////////////////

function modificarRecurso(idRecurso){

recursoNombre = document.getElementById('recurso_nombre');	
idFamilia = document.getElementById('familia_id');	
recursos_dias_solic = document.getElementById('recurso_dias_sol');
recursos_dias_negag = document.getElementById('recurso_dias_neg');
unidad_medida = document.getElementById('umedida_idPre');
recurso_codbarras = document.getElementById('recurso_codbarra');
recurso_codbarras2 = document.getElementById('recurso_codbarra2');

if (recursoNombre.value == "") { ventanaDialogos("IngreseNombre"); return; }
if (idFamilia.value == "") { ventanaDialogos("Seleccione Familia"); return; }
if (unidad_medida.value == "") { ventanaDialogos("Seleccione Unidad de Medida"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=modificarRecurso&recursoNombre='+recursoNombre.value+'&idFamilia='+idFamilia.value+'&recursos_dias_solic='+recursos_dias_solic.value+'&recursos_dias_negag='+recursos_dias_negag.value+'&unidad_medida='+unidad_medida.value+'&idRecurso='+idRecurso+'&recurso_codbarras='+recurso_codbarras.value+'&recurso_codbarras2='+recurso_codbarras2.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificarRecurso
	}
		);
}

function res_modificarRecurso(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
location.href="?go=recursos";
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requesti = createAjax();

function refrescarTablaUnidadMedidaSecundaria2(idRecurso,pagina)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxUnidadMedidaSecund2.php?idRecurso='+idRecurso+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requesti.open(method,url);		
		requesti.onreadystatechange = llenarTablaUnidadMedidaSecundaria2;
		requesti.send(null);
	}

function llenarTablaUnidadMedidaSecundaria2()
	{
		var div = document.getElementById('tablaUnidadMedidaSecundaria2');	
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

function paginarTablaUnidadMedidaSecund2(pagina,idRecurso){
refrescarTablaUnidadMedidaSecundaria2(idRecurso,pagina);
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function eliminarRecurso(idRecurso){
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=eliminarRecurso&idRecurso='+idRecurso;
	//alert (pars);
	var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarRecurso
	}
		);
}

function res_eliminarRecurso(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
location.href="?go=recursos";
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requeste = createAjax();

function refrescarTablaRecursosAgregados3(idRecurso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxRecursosAgregados2.php?idRecurso='+idRecurso+'&accion=dameLaTabla';
		//alert(url);
		requeste.open(method,url);		
		requeste.onreadystatechange = llenarTablaRecursosAgregados3;
		requeste.send(null);
	}

function llenarTablaRecursosAgregados3()
	{
		var div = document.getElementById('tablaRecursosAgregados3');	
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

function paginarTablaRecursosReferidos3(pagina,idRecurso){
refrescarTablaRecursosAgregados3(idRecurso,pagina);
}	

/////////////////////////////////////////////// INGRESAR RECURSO ////////////////////////////////////////////////

function modificarRecursoRequerido(idRecurso){
	
recursoNombre = document.getElementById('recurso_nombre');	
if (recursoNombre.value == "") { ventanaDialogos("IngreseNombre"); return; }

var url='lib/consulta_json.php';
var pars = 'id_funcion=modificarRecursoRequerido&idRecurso='+idRecurso+'&recursoNombre='+recursoNombre.value;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_modificarRecursoRequerido
 
	}
		);

}

function res_modificarRecursoRequerido(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
location.href="?go=recursos";
}	

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function eliminarRecursoRequerido(idRecurso){
	
var url='lib/consulta_json.php';
var pars = 'id_funcion=eliminarRecursoRequerido&idRecurso='+idRecurso;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_eliminarRecursoRequerido
 
	}
		);

}

function res_eliminarRecursoRequerido(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);  
location.href="?go=recursos";
}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function validarComilla(valor){
caracteres = new Array ('"');
recursoNombre = document.getElementById('recurso_nombre');
var largo = valor.length;
var largoArray = caracteres.length;
var y=0;
for(x=0;x<=largoArray;x++){
for(i=1;i<=largo;i++){
var valor = valor.replace(caracteres[y],'');
}
y++;
}
recursoNombre.value = valor;
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaProcesoCompra()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProcesoCompra.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaProcesoCompra;
		request.send(null);
	}

function llenarTablaProcesoCompra()
	{
		var div = document.getElementById('procesoCompra');	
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

function refrescarTablaProcesoCompra2()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProcesoCompra.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaProcesoCompra2;
		request.send(null);
	}

function llenarTablaProcesoCompra2()
	{
		var div = window.parent.document.getElementById('procesoCompra');	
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

function efectoObra(){
	Effect.toggle('div_obras', 'slide');
}

////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaObras()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObras.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaObras;
		requestx.send(null);
	}

function llenarTablaObras()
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

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function asignarSolicitud(idSolicitud,numero,idUsuario){
	
	var docum = "documento"+numero;	
	var documen = document.getElementById(docum);
	
	var cant = "cantidad"+numero;	
	var cantid = document.getElementById(cant);
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=asignarSolicitud&idSolicitud='+idSolicitud+'&idOpcion='+documen.value+'&cantidad='+cantid.value+'&idUsuario='+idUsuario+'&numero='+numero;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_asignarSolicitud
	 
		}
			);

}

function res_asignarSolicitud(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	
	var docum = "documento"+respuesta[1];	
	var documen = document.getElementById(docum);
	
	if(respuesta[0] == 0){
		documen.value=1;
	}	
	else{ documen.value=0; }

}	

//////////////////////////////////////////////////////////////////////////////////////////////

function vaciarTemporalProcesoCompra(idUsuario){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=vaciarTemporalProcesoCompra&idUsuario='+idUsuario;

	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_vaciarTemporalProcesoCompra
	 
		}
			);

}

function res_vaciarTemporalProcesoCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
}	

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function generarProcesoCompra(idUsuario){
		
	var usuarioAsigna = document.getElementById('usuario');
	var genera = document.getElementById('generar');
	var registro = document.getElementById('registros');
	genera.disabled = 'disabled';
	if(registro.value==0)
	{
		ventanaDialogos('Registros en 0');
	}
	else
	{
		var url='lib/consulta_json.php';
		var pars = 'id_funcion=generarProcesoCompra&idUsuario='+idUsuario+'&usuarioAsignar='+usuarioAsigna.value;
		var myAjax = new Ajax.Request(
			url,
			{
				method: 'post',
				parameters : pars,
				onComplete: res_generarProcesoCompra
		 
			}
				);	
	}	

}

function res_generarProcesoCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaProcesoCompra2(); 
	//refrescarTablaObras();
	refrescarTablaProcesosCompraGenerados();
}	

////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaProcesosCompraGenerados()
	{
		//var fechaOperac = window.parent.document.getElementById('procesoCompraGenerados');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProcesosCompraGenerados.php?accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarTablaProcesosCompraGenerados;
		requestz.send(null);
	}

function llenarTablaProcesosCompraGenerados()
	{
		var div = window.parent.document.getElementById('procesoCompraGenerados');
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

////////////////////////////////////////////////////////////////////////////////////////////////

var requestrx = createAjax();

function refrescarTablaMisProcesoCompra()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxMisProcesoCompra.php?accion=dameLaTabla';
		//alert(url);
		requestrx.open(method,url);		
		requestrx.onreadystatechange = llenarTablaMisProcesoCompra;
		requestrx.send(null);
	}

function llenarTablaMisProcesoCompra()
	{
		var div = document.getElementById('procesoCompra');	
		if (requestrx.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestrx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestrx.responseText;	
		}
	}
	
////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaMisProcesoCompra2()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxMisProcesoCompra.php?accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarTablaMisProcesoCompra2;
		requestz.send(null);
	}

function llenarTablaMisProcesoCompra2()
	{
		var div = window.parent.document.getElementById('procesoCompra');	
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
	
////////////////////////////////////////////////////////////////////////////////////////////////

var requestrx = createAjax();

function refrescarTablaMisProcesoCompraParent()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxMisProcesoCompra.php?accion=dameLaTabla';
		//alert(url);
		requestrx.open(method,url);		
		requestrx.onreadystatechange = llenarTablaMisProcesoCompraParent;
		requestrx.send(null);
	}

function llenarTablaMisProcesoCompraParent()
	{
		var div = window.parent.document.getElementById('procesoCompra');	
		if (requestrx.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestrx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestrx.responseText;	
			 parent.win.close();
		}
	}


////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaObrasTodas()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObrasTodas.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaObrasTodas;
		requestx.send(null);
	}

function llenarTablaObrasTodas()
	{
		var div = document.getElementById('obras');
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

var requestx = createAjax();

function refrescarTablaUnidadesMedidas(idRecurso,idProceso,idSolicitudMaterial,idUsuario,opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxUnidadesMedidas.php?idRecurso='+idRecurso+'&idProceso='+idProceso+'&idSolicitudMaterial='+idSolicitudMaterial+'&idUsuario='+idUsuario+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaUnidadesMedidas;
		requestx.send(null);
	}

function llenarTablaUnidadesMedidas()
	{
		var div = document.getElementById('uMedida');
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

var request = createAjax();

function refrescarTablaProcesosCompra(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCotizacionMaterial.php?idProceso='+idProceso+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaProcesosCompra;
		request.send(null);
	}

function llenarTablaProcesosCompra()
	{
		var div = document.getElementById('detalleProcesoCompra');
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

function refrescarTablaProcesosCompra2(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCotizacionMaterial.php?idProceso='+idProceso+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaProcesosCompra2;
		request.send(null);
	}

function llenarTablaProcesosCompra2()
	{
		var div = window.parent.document.getElementById('detalleProcesoCompra');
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


/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function agregarUnidadMedida(idRecurso,idProceso,idSolicitudMaterial,idUsuario,opcion){
		
	var idMedida = document.getElementById('medida_id');
	var factor = document.getElementById('numeroFactor');

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=agregarUnidadMedida&idRecurso='+idRecurso+'&idProceso='+idProceso+'&idMedida='+idMedida.value+'&factorSec='+factor.value+'&idSolicitudMaterial='+idSolicitudMaterial+'&idUsuario='+idUsuario+'&opcion='+opcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_agregarUnidadMedida
	 
		}
			);

}

function res_agregarUnidadMedida(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	if(respuesta[2]==0){
	refrescarTablaProcesosCompra2(respuesta[1]); 	
	refrescarTablaProveedores2(respuesta[1]);
	}
	refrescarTablaUnidadesMedidas(respuesta[0],respuesta[1]);
}	

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function uMedidaCotizacion(idMedida,idDetalleCompra,idUsuario,idProceso,idRecurso){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=uMedidaCotizacion&idMedida='+idMedida+'&idDetalleCompra='+idDetalleCompra+'&idUsuario='+idUsuario+'&idProceso='+idProceso+'&idRecurso='+idRecurso;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_uMedidaCotizacion
	 
		}
			);

}

function res_uMedidaCotizacion(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaProcesosCompra(respuesta[1]);
	refrescarTablaProveedores(respuesta[1]);
}	

//////////////////////////////////////////////////////////////////////////////////////////////

function vaciarTempCotizacion(idUsuario){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=vaciarTempCotizacion&idUsuario='+idUsuario;

	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_vaciarTempCotizacion
	 
		}
			);

}

function res_vaciarTempCotizacion(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
}	

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarCantidadCotizacionTemp(cantidad,idDetalleCompra,idUsuario,idProceso,idRecurso){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarCantidadCotizacionTemp&cantidad='+cantidad+'&idDetalleCompra='+idDetalleCompra+'&idUsuario='+idUsuario+'&idProceso='+idProceso+'&idRecurso='+idRecurso;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarCantidadCotizacionTemp
	 
		}
			);

}

function res_cambiarCantidadCotizacionTemp(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaProcesosCompra(respuesta[1]); 
	refrescarTablaProveedores(respuesta[1]);
}	

///////////////////////////////////////////////////////////////////////////////////////////////

function efectoCotizacion(){
	Effect.toggle('detalleProcesoCompra', 'slide');
	Effect.toggle('ocultar', 'slide');
	Effect.toggle('div_proveedores', 'slide');
}

////////////////////////////////////////////////////////////////////////////////////////////////

var requestv = createAjax();

function refrescarTablaProveedores(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCotizacionMaterialProveedor.php?idProceso='+idProceso+'&accion=dameLaTabla';
		//alert(url);
		requestv.open(method,url);		
		requestv.onreadystatechange = llenarTablaProveedores;
		requestv.send(null);
	}

function llenarTablaProveedores()
	{
		var div = document.getElementById('proveedores');
		if (requestv.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestv.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestv.responseText;	
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var requesty = createAjax();

function refrescarTablaProveedores2(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCotizacionMaterialProveedor.php?idProceso='+idProceso+'&accion=dameLaTabla';
		//alert(url);
		requesty.open(method,url);		
		requesty.onreadystatechange = llenarTablaProveedores2;
		requesty.send(null);
	}

function llenarTablaProveedores2()
	{
		var div = window.parent.document.getElementById('proveedores');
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

//////////////////////////////////////////////////////////////////////////////////////////////

function GeneraCotizacion(idProceso){
	
	var idProveedors = document.getElementById('idProveedor');
	var comentario = document.getElementById('comentarios');
	location.href="pdfCotizacionMaterial.php?idProceso="+idProceso+"&idProveedor="+idProveedors.value+"&comentario="+comentario.value;
    //window.location.href='pdfControlInventario.php?idProceso='+idProceso+'&idProveedor='+idProveedors.value;
	//parent.win.close();
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaObservaciones(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCotizacionMaterialObservacion.php?idProceso='+idProceso+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaObservaciones;
		request.send(null);
	}

function llenarTablaObservaciones()
	{
		var div = document.getElementById('observaciones');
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

function efectoObservacion(){
	//Effect.toggle('detalleProcesoCompra', 'slide');
	Effect.toggle('div_proveedores', 'slide');
	Effect.toggle('div_observaciones', 'slide');
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCorreosProveedores(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxAsignarMailProveedor.php?idProceso='+idProceso+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaCorreosProveedores;
		request.send(null);
	}

function llenarTablaCorreosProveedores()
	{
		var div = document.getElementById('correosProveedores');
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

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function generarCorreoProveedor(idDetalleCompra,estado,idProceso){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarCorreoProveedor&idDetalleCompra='+idDetalleCompra+'&estado='+estado+'&idProceso='+idProceso;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_generarCorreoProveedor
	 
		}
			);

}

function res_generarCorreoProveedor(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaCorreosProveedores(respuesta[0]); 
}	

////////////////////////////////////////////////////////////////////////////////////////////////

var requestw = createAjax();

function refrescarTablaCorreosProveedores2(idProceso)
	{
		Effect.toggle('div_observaciones', 'slide');
		Effect.toggle('div_enviarCorreos', 'slide');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxGenerarMailProveedor.php?idProceso='+idProceso+'&accion=dameLaTabla';
		requestw.open(method,url);		
		requestw.onreadystatechange = llenarTablaCorreosProveedores2;
		requestw.send(null);
	}

function llenarTablaCorreosProveedores2()
	{
		var div = document.getElementById('enviarCorreos');
		if (requestw.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestw.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestw.responseText;	
		}	
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDetalleCotizacion(idProceso)
{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDetalleCotizacion.php?idProceso='+idProceso+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaDetalleCotizacion;
		request.send(null);
}

function llenarTablaDetalleCotizacion()
{
		var div = document.getElementById('detalleCotizacion');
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
function refrescarTablaDetalleCotizacion2(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDetalleCotizacion.php?idProceso='+idProceso+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaDetalleCotizacion2;
		request.send(null);
	}

function llenarTablaDetalleCotizacion2()
	{
		var div = window.parent.document.getElementById('detalleCotizacion');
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
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function ingresarMarca(){
		
	var marcaNom = document.getElementById('marca');

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarMarca&marca='+marcaNom.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_ingresarMarca
	 
		}
			);

}

function res_ingresarMarca(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	var marcaNom = document.getElementById('marca');
	marcaNom.value = "";
}	

////////////////////////////////////////////////////////////////////////////////////////////////////
function calcularDescuento()
{
	
		var descuentoMonto = document.getElementById('descuentoMon');
		var descuentoPorcent = document.getElementById('descuentoPor');
		var precioUnit = document.getElementById('precioUnitario');
		var txtPrecioFlete = document.getElementById('precioFlete');
		var txtCantidad = document.getElementById('cantidad');
		var cotizados = document.getElementById('cotizado');
		var totals = document.getElementById('total');
		
		
		if(precioUnit.value == ""){ ventanaDialogos('Debe Ingresar Precio Unitario'); descuentoMonto.value=""; descuentoPorcent.value=""; return; }
		if(cotizados.value == ""){ ventanaDialogos('Debe Ingresar Valor Cotizado'); descuentoMonto.value=""; descuentoPorcent.value=""; return; }
	
		if(parseFloat(precioUnit.value>0))
		{
			precio = parseFloat(precioUnit.value);	
		}
		if(parseFloat(txtPrecioFlete.value)>0)
		{
			precio = parseFloat(precioUnit.value) + parseFloat(txtPrecioFlete.value);
		}
		else
		{
			precio = parseFloat(precioUnit.value);
		}
    //opcion 1  
	if(parseFloat(descuentoMonto.value)>=0 && (descuentoPorcent.value=='' || descuentoPorcent.value==0 ))
	{ 
		if(parseFloat(txtCantidad.value)>0)
		{
			precio = parseFloat(precioUnit.value) * parseFloat(txtCantidad.value);
		}
		else 
		{
			precio = parseFloat(precioUnit.value);
		}
		
			descuentoPorcent.value = ((parseFloat(descuentoMonto.value) * 100) / (parseFloat(precio))); 
			if(descuentoPorcent.value == 'NaN'){ descuentoPorcent.value = 0; }
	   		totalx = (( parseFloat(precio)) - parseFloat(descuentoMonto.value))*parseFloat(cotizados.value);
			totals.value = Math.round(totalx)+parseFloat(txtPrecioFlete.value);
	}
	
	
	//opcion 2
	if(parseFloat(descuentoPorcent.value)>0 && (descuentoMonto.value=='' || descuentoMonto.value==0 ))
	{
		if(parseFloat(txtCantidad.value)>0)
		{
			precio = parseFloat(precioUnit.value) * parseFloat(txtCantidad.value);
		}
		else
		{
			precio = parseFloat(precioUnit.value);
		}

			descuentoMonto.value = (parseFloat(descuentoPorcent.value) * (parseFloat(precio))/100);
			if(descuentoPorcent.value == 'NaN'){ descuentoPorcent.value = 0; }
			totalx = (( parseFloat(precio)) - parseFloat(descuentoMonto.value))*parseFloat(cotizados.value);
			totals.value = Math.round(totalx)+parseFloat(txtPrecioFlete.value);
	 } 
}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function generarDetalleCotizacion(idRecurso,idProceso,idSolicitudMaterial,idUsuario){
		
	var descuentoMonto = document.getElementById('descuentoMon');
	var precioUnit = document.getElementById('precioUnitario');	
	var cotizados = document.getElementById('cotizado');
	var idMarc = document.getElementById('idMarca');
	var idUMedidas = document.getElementById('idUMedida');
	var totals = document.getElementById('total');	
	var cant = document.getElementById('cantidad');
	var txtPrecioFlete = document.getElementById('precioFlete');
		
    
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarDetalleCotizacion&idRecurso='+idRecurso+'&idProceso='+idProceso+'&idSolicitudMaterial='+idSolicitudMaterial
	+'&idUsuario='+idUsuario+'&descuentoMonto='+descuentoMonto.value+'&precioUnitario='+precioUnit.value
	+'&cotizados='+cotizados.value+'&marca='+idMarc.value+'&idMedida='+idUMedidas.value+'&total='+totals.value+'&cantidad='+cant.value+'&precioFlete='+  	 			 	txtPrecioFlete.value;
	//alert (pars);
	
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_generarDetalleCotizacion
	 
		}
			);
		
}

function res_generarDetalleCotizacion(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//var win = this.getWindow(id);
	//alert('dddd');
	parent.win.close();
	refrescarTablaDetalleCotizacion2(respuesta[0]);
	//
}	

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cargarProveedor(idProveedor){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cargarProveedor&idProveedor='+idProveedor;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cargarProveedor
	 
		}
			);
}

function res_cargarProveedor(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	var nombreContactos = document.getElementById('nombreContacto');
	var fonoContactos = document.getElementById('fonoContacto');
	var mailContactos = document.getElementById('mailContacto');
	var idFormaPagos = document.getElementById('idFormaPago');
	var rutProveedorxx = document.getElementById('rutProveedor');
	var razonSocialxx = document.getElementById('razonSocial'); 
	 
	 
	nombreContactos.value = respuesta[0];
	fonoContactos.value = respuesta[1];
	mailContactos.value = respuesta[2];
	idFormaPagos.value = respuesta[3];
	rutProveedorxx.value = respuesta[4]+'-'+respuesta[5];
	razonSocialxx.value = respuesta[6];
}	

/////////////////////////////////////////////////////////////////////////////////////////////

function vaciarTempIngCotizacion(idUsuario){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=vaciarTempIngCotizacion&idUsuario='+idUsuario;

	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_vaciarTempIngCotizacion	 
		}
			);

}

function res_vaciarTempIngCotizacion(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
}	

////////////////////////////////////////////////////////////////////////////////////////////

function aplicarPorcentaje(opcion,valor,total){
	
	var desc1Numero = document.getElementById('desc1Num');
	var desc2Numero = document.getElementById('desc2Num');
	var desc3Numero = document.getElementById('desc3Num');
	
	var desc1s = document.getElementById('desc1');
	var desc2s = document.getElementById('desc2');
	var desc3s = document.getElementById('desc3');
	
	var totals = document.getElementById('total');
	var netos = document.getElementById('neto');
	
	if(total == ""){ ventanaDialogos("Debe Ingresar Detalle Cotizacion (Subtotal = 0)"); desc1s.value = 0; desc2s.value = 0; desc3s.value = 0; return; } 
	
	//var totals = document.getElementById('total');
	if(opcion == 1){ 
					desc1Numero.value = (parseFloat(total) * parseFloat(valor)) / 100; 
					netos.value = parseFloat(total) - (parseFloat(desc1Numero.value) + parseFloat(desc2Numero.value) + parseFloat(desc3Numero.value));
				   }
	if(opcion == 2){ 
					desc2Numero.value = (parseFloat(desc1Numero.value) * parseFloat(valor)) / 100; 
					netos.value = parseFloat(total) - (parseFloat(desc1Numero.value) + parseFloat(desc2Numero.value) + parseFloat(desc3Numero.value));
				   }
	if(opcion == 3){ 
				    desc3Numero.value = (parseFloat(desc2Numero.value) * parseFloat(valor)) / 100; 
				    netos.value = parseFloat(total) - (parseFloat(desc1Numero.value) + parseFloat(desc2Numero.value) + parseFloat(desc3Numero.value));
				   }
}

////////////////////////////////////////////////////////////////////////////////////////////////

function aplicarIva(){
	var netos = document.getElementById('neto');
	var ivas = document.getElementById('iva');
	var totalFinals = document.getElementById('totalFinal');
	
		if(ivas.value == 0){
		ivas.value = parseFloat(netos.value) * 0.19; totalFinals.value = parseFloat(netos.value) + parseFloat(ivas.value) }
		else { ivas.value = 0; totalFinals.value = parseFloat(netos.value); }

}

////////////////////////////////////////////////////////////////////////////////////////////////

function ingresarCotizacion(idProceso,idUsuario){
	
	var idProveedors = document.getElementById('idProveedor');
	var idCotizacions = document.getElementById('idCotizacion');
	var idFormaPagos = document.getElementById('idFormaPago');
	var observacioness = document.getElementById('observaciones');
	var validezDiass = document.getElementById('validezDias');
	var idMonedas = document.getElementById('idMoneda');
	var desc1Nums = document.getElementById('desc1Num');
	var desc2Nums = document.getElementById('desc2Num');
	var desc3Nums = document.getElementById('desc3Num');	
	var netos = document.getElementById('neto');
	var ivas = document.getElementById('iva');	
	
	if(idProveedors.value == "") { ventanaDialogos("Seleccione Proveedor"); return; }
	//if(observacioness.value == "") { ventanaDialogos("Ingrese Observacion"); return; }
	if(validezDiass.value == "") { ventanaDialogos("Ingrese Validez Dias"); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=ingresarCotizacion&idProceso='+idProceso
	+'&idUsuario='+idUsuario
	+'&idProveedor='+idProveedors.value
	+'&idCotizacion='+idCotizacions.value
	+'&idFormaPago='+idFormaPagos.value
	+'&observaciones=n&validezDias='+validezDiass.value
	+'&idMoneda='+idMonedas.value
	+'&desc1Num='+desc1Nums.value
	+'&desc2Num='+desc2Nums.value
	+'&desc3Num='+desc3Nums.value
	+'&neto='+netos.value
	+'&iva='+ivas.value;

	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_ingresarCotizacion 
		}
			);
}

function res_ingresarCotizacion(originalRequest){
	//alert(originalRequest.responseText);
	//parent.win.close(); 
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaMisProcesoCompraParent();
	var aceptars = document.getElementById('guardar');
	aceptars.disabled="disabled";
	
	
}	

////////////////////////////////////////////////////////////////////////////////////////////////

function ultimaCotizacion(){
	var ultimaCotizacions = document.getElementById('ultimaCotizacion');
	
		if(ultimaCotizacions.value == 0){
			ultimaCotizacions.value = 1; }
		else { ultimaCotizacions.value = 0; }

}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCotizacionesGeneradas(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCotizacionesGeneradas.php?idProceso='+idProceso+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaCotizacionesGeneradas;
		request.send(null);
	}

function llenarTablaCotizacionesGeneradas()
	{
		var div = document.getElementById('cotizacionesGeneradas');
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

var requestw = createAjax();

function refrescarTablaCotizacionesGeneradas2(idProceso)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCotizacionesGeneradas.php?idProceso='+idProceso+'&accion=dameLaTabla';
		requestw.open(method,url);		
		requestw.onreadystatechange = llenarTablaCotizacionesGeneradas2;
		requestw.send(null);
	}

function llenarTablaCotizacionesGeneradas2()
	{
		var div = window.parent.document.getElementById('cotizacionesGeneradas');
		if (requestw.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestw.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestw.responseText;	
			 parent.win.close();
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDetalleCotizacion3(idProceso,idCotizacion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDetalleCotizacion.php?idProceso='+idProceso+'&idCotizacion='+idCotizacion+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaDetalleCotizacion3;
		request.send(null);
	}

function llenarTablaDetalleCotizacion3()
	{
		var div = document.getElementById('detalleCotizacion');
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

function refrescarTablaDetalleCotizacion4(idProceso,idCotizacion,opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDetalleCotizacionMod.php?idProceso='+idProceso+'&idCotizacion='+idCotizacion+'&opcion='+opcion+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaDetalleCotizacion3;
		request.send(null);
	}

function llenarTablaDetalleCotizacion3()
	{
		var div = document.getElementById('detalleCotizacion');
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

function refrescarTablaDetalleCotizacion5(idProceso,idCotizacion,opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDetalleCotizacionMod.php?idProceso='+idProceso+'&idCotizacion='+idCotizacion+'&opcion='+opcion+'&accion=dameLaTabla';
		request.open(method,url);		
		request.onreadystatechange = llenarTablaDetalleCotizacion5;
		request.send(null);
	}

function llenarTablaDetalleCotizacion5()
	{
		var div = window.parent.document.getElementById('detalleCotizacion');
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

function operarCotizacion(idProceso,idUsuario,opcion,idCotizacion){
	
	var idProveedors = document.getElementById('idProveedor');
	//var idCotizacions = document.getElementById('idCotizacion');
	var idFormaPagos = document.getElementById('idFormaPago');
	var observacioness = document.getElementById('observaciones');
	var validezDiass = document.getElementById('validezDias');
	var idMonedas = document.getElementById('idMoneda');
	var desc1Nums = document.getElementById('desc1Num');
	var desc2Nums = document.getElementById('desc2Num');
	var desc3Nums = document.getElementById('desc3Num');	
	var netos = document.getElementById('neto');
	var ivas = document.getElementById('iva');	
	
	if(idProveedors.value == "") { ventanaDialogos("Seleccione Proveedor"); return; }
	if(observacioness.value == "") { ventanaDialogos("Ingrese Observacion"); return; }
	if(validezDiass.value == "") { ventanaDialogos("Ingrese Validez Dias"); return; }	
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=operarCotizacion&idProceso='+idProceso
	+'&idUsuario='+idUsuario
	+'&idProveedor='+idProveedors.value
	+'&idCotizacion='+idCotizacion
	+'&idFormaPago='+idFormaPagos.value
	+'&observaciones='+observacioness.value
	+'&validezDias='+validezDiass.value
	+'&idMoneda='+idMonedas.value
	+'&desc1Num='+desc1Nums.value
	+'&desc2Num='+desc2Nums.value
	+'&desc3Num='+desc3Nums.value
	+'&neto='+netos.value
	+'&iva='+ivas.value
	+'&opcion='+opcion;

	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_operarCotizacion 
		}
			);
}

function res_operarCotizacion(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	refrescarTablaCotizacionesGeneradas2(respuesta[0])
	var aceptars = document.getElementById('guardar');
	aceptars.disabled="disabled";
	
}	

////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaAnalisisPrecio(idProceso,opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxAnalisisDePrecio.php?idProceso='+idProceso+'&opcion='+opcion+'&accion=dameLaTabla';
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaAnalisisPrecio;
		requestx.send(null);
	}

function llenarTablaAnalisisPrecio()
	{
		var div = document.getElementById('analisisPrecio');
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

/////////////////////////////////////////////////////////////////////////////////////////////

function asignarTemporalAnalisis(detallecotizacion_id,idUsuario,idProceso,idRecurso,idDetalleSolicitud,idCotizacion){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=asignarTemporalAnalisis&detallecotizacion_id='+detallecotizacion_id+'&idUsuario='+idUsuario+'&idProceso='+idProceso+'&idRecurso='+idRecurso+'&idDetalleSolicitud='+idDetalleSolicitud+'&idCotizacion='+idCotizacion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_asignarTemporalAnalisis	 
		}
			);

}

function res_asignarTemporalAnalisis(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaAnalisisPrecio(respuesta[0]);
}	

/////////////////////////////////////////////////////////////////////////////////////////////

function vaciarTemporalAnalisis(idProceso){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=vaciarTemporalAnalisis&idProceso='+idProceso;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_vaciarTemporalAnalisis
		}
			);

}

function res_vaciarTemporalAnalisis(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	//refrescarTablaAnalisisPrecio(respuesta[0]);
}	

/////////////////////////////////////////////////////////////////////////////////////////////

function visacionProcesoCompra(opcion,idProceso,idUsuario){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=visacionProcesoCompra&opcion='+opcion+'&idProceso='+idProceso+'&idUsuario='+idUsuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_visacionProcesoCompra
		}
			);

}

function res_visacionProcesoCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta[1] == 2){	refrescarTablaAnalisisPrecio(respuesta[0],respuesta[1]); refrescarTablaMisProcesoCompra2(); }
	if(respuesta[1] == 1 || respuesta[1] == 3 || respuesta[1] == 4 || respuesta[1] == 5 || respuesta[1] == 6){ refrescarTablaAnalisisPrecioVer(respuesta[0],respuesta[1]); refrescarTablaAnalisisPrecioVisar(); }
	
}	

/////////////////////////////////////////////////////////////////////////////////////////////

function operacionRecursoAnalisis(opcion,idRecurso,idProceso,idSolicitudMaterial,idUsuario,id){
	
	var obs = 'observacion'+id;
	var div = document.getElementById(obs);
	
	if(opcion == 2 && div.value == "") { ventanaDialogos('Ingrese Observacion'); return;  }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=operacionRecursoAnalisis&opcion='+opcion+'&idRecurso='+idRecurso+'&idProceso='+idProceso+'&idSolicitudMaterial='+idSolicitudMaterial+'&idUsuario='+idUsuario+'&observacion='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_operacionRecursoAnalisis
		}
			);

}

function res_operacionRecursoAnalisis(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaAnalisisPrecio(respuesta[0]);
	refrescarTablaMisProcesoCompra();
}	

function deshabilitarRecurso(opcion)
{
	
	var idProceso = document.getElementById('procesocompra_id');
	var idSolicitudMaterial = document.getElementById('detalle_solicitud_id');
	var idUsuario = document.getElementById('usuario');
	var comentario = document.getElementById('comentario');
	
	if(comentario.value == "") { ventanaDialogos('Ingrese Observacion'); return; }
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=deshabilitarRecurso&opcion='+opcion+'&idProceso='+idProceso.value+'&idSolicitudMaterial='+idSolicitudMaterial.value+
	'&idUsuario='+idUsuario.value+'&observacion='+comentario.value;
	
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_desabilitarRecurso
		}
			);
}

function res_desabilitarRecurso(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	/*parent.win.close();
	window.location.reload();*/
	//location.href="?go=misProcesosCompras"; 
	history.go(0);
}


////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaAnalisisPrecioVisar()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxAnalisisPrecio.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaAnalisisPrecioVisar;
		request.send(null);
	}

function llenarTablaAnalisisPrecioVisar()
	{
		var div = window.parent.document.getElementById('analisisPrecio');	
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

function refrescarTablaAnalisisPrecioVer(idProceso,opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxAnalisisDePrecioVer.php?idProceso='+idProceso+'&opcion='+opcion+'&accion=dameLaTabla';
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaAnalisisPrecioVer;
		requestx.send(null);
	}

function llenarTablaAnalisisPrecioVer()
	{
		var div = document.getElementById('procesoCompra');
		if (requestx.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestx.responseText;	
			// parent.win.close();
		}
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaOrdenDeCompra(idProceso,opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxOrdenDeCompra.php?idProceso='+idProceso+'&opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaOrdenDeCompra;
		requestx.send(null);
	}

function llenarTablaOrdenDeCompra()
	{
		refrescarTablaMisProcesoCompra2();
		var div = document.getElementById('ordenDeCompra');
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

////////////////////////////////////////////////////////////////////////////////////////

function generarOrdenCompra(idProceso,opcion){
	var idProyecto = document.getElementById('proyecto_codigo');
	var idRetiro = document.getElementById('retiro_codigo');
	var div = document.getElementById('ordenCompra');
	var observaciones = document.getElementById('observacion');
	
	div.disabled = 'disabled';
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarOrdenCompra&idProceso='+idProceso+'&opcion='+opcion+'&idProyecto='+idProyecto.value+'&idRetiro='+idRetiro.value+'&observaciones='+observaciones.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_generarOrdenCompra
		}
			);

}

function res_generarOrdenCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	
	refrescarTablaOrdenDeCompra(respuesta[0],respuesta[1]);
	
}	




////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaObras2()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObras2.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaObras;
		requestx.send(null);
	}

function llenarTablaObras()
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

////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaObrasTodas2()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObrasTodas2.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaObrasTodas2;
		requestx.send(null);
	}

function llenarTablaObrasTodas2()
	{
		var div = document.getElementById('obras');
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

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function modgenerarDetalleCotizacion(idRecurso,idProceso,idSolicitudMaterial,idUsuario,idDetalleCotizacion,idCotizacion)
{
		
	var descuentoMonto = document.getElementById('descuentoMon');
	var precioUnit = document.getElementById('precioUnitario');	
	var cotizados = document.getElementById('cotizado');
	var idMarc = document.getElementById('idMarca');
	var idUMedidas = document.getElementById('idUMedida');
	var txtFlete = document.getElementById('precioFlete');
	var totals = document.getElementById('total');	
	
	
	var cant = document.getElementById('cantidad');

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modgenerarDetalleCotizacion&idRecurso='+idRecurso+'&idProceso='+idProceso+'&idSolicitudMaterial='+idSolicitudMaterial
	+'&idUsuario='+idUsuario+'&descuentoMonto='+descuentoMonto.value+'&precioUnitario='+precioUnit.value
	+'&cotizados='+cotizados.value+'&marca='+idMarc.value+'&idMedida='+idUMedidas.value+'&total='+totals.value+'&idDetalleCotizacion='+idDetalleCotizacion+'&idCotizacion='+idCotizacion+'&cantidad='+cant.value+'&precioFlete='+txtFlete.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_modgenerarDetalleCotizacion
	 
		}
			);

}

function res_modgenerarDetalleCotizacion(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//var win = this.getWindow(id);
	//alert('dddd');
	refrescarTablaDetalleCotizacion5(respuesta[0],respuesta[1],respuesta[2]);
	parent.win.close();	
}	



////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaAnalisisCompraMod1(opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxAnalisisCompraMod1.php?opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaAnalisisCompraMod1;
		request.send(null);
	}

function llenarTablaAnalisisCompraMod1()
	{
		var div = document.getElementById('analisis');	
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

function refrescarTablaAnalisisCompraMod2(opcion)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxAnalisisCompraMod2.php?opcion='+opcion+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaAnalisisCompraMod2;
		requestx.send(null);
	}

function llenarTablaAnalisisCompraMod2()
	{
		var div = document.getElementById('analisis2');	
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


////////////////////////////////////////////////////////////////////////////////////////

function activarCambioProveedorOC(idProveedor,idUsuario,opcion){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=activarCambioProveedorOC&idProveedor='+idProveedor+'&idUsuario='+idUsuario+'&opcion='+opcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_activarCambioProveedorOC
		}
			);

}

function res_activarCambioProveedorOC(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaAnalisisCompraMod1(respuesta[0]);
	refrescarTablaAnalisisCompraMod2(respuesta[0]);
}	

////////////////////////////////////////////////////////////////////////////////////////

function activarCambioColorProveedorOC(idProveedor,idUsuario,opcion){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=activarCambioColorProveedorOC&idProveedor='+idProveedor+'&idUsuario='+idUsuario+'&opcion='+opcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_activarCambioProveedorOC
		}
			);

}


////////////////////////////////////////////////////////////////////////////////////////

function cambiarProveedorOC(idUsuario,opcion){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarProveedorOC&idUsuario='+idUsuario+'&opcion='+opcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarProveedorOC
		}
			);

}

function res_cambiarProveedorOC(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	refrescarTablaAnalisisCompraMod1(respuesta[0]);
	refrescarTablaAnalisisCompraMod2(respuesta[0]);
	
	ventanaDialogos(respuesta[1]);
}	

////////////////////////////////////////////////////////////////////////////////////////

function cancelarOCompra(opcion,idUsuario,idOpcion){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cancelarOCompra&opcion='+opcion+'&idUsuario='+idUsuario+'&idOpcion='+idOpcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cancelarOCompra
		}
			);

}

function res_cancelarOCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	
	ventanaDialogos('Orden de Compra Cancelada');
}	



////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExamProcCompIzq1()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminProcCompraIzq1.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaExamProcCompIzq1;
		request.send(null);
	}

function llenarTablaExamProcCompIzq1()
	{
		var div = document.getElementById('izq1');	
		if (request.readyState == 1)
		{	
			div.style.height='100px';
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.style.height='100%';
			 div.innerHTML = request.responseText;	
		}
	}


////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaExamProcCompIzq2()
	{
		var opcion = document.getElementById('usuario');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminProcCompraIzq2.php?opcion='+opcion.value+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaExamProcCompIzq2;
		requestx.send(null);
	}

function llenarTablaExamProcCompIzq2()
	{
		var div = document.getElementById('izq2');	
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

var requestt = createAjax();

function refrescarTablaExamProcCompIzq3()
	{
	    var opcion = document.getElementById('usuario');
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'graficoExam.php?opcion='+opcion.value+'&accion=dameLaTabla';
		//alert(url);
		requestt.open(method,url);		
		requestt.onreadystatechange = llenarTablaGrafico;
		requestt.send(null);
	}

function llenarTablaGrafico()
	{
		var div = document.getElementById('izq3');	
		if (requestt.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestt.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = requestt.responseText;	
		}	
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var requesty = createAjax();

function refrescarTablaExamProcCompDer1(query,pagina)
	{
		var opcion = document.getElementById('usuario');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminProcCompraDer1.php?opcion='+opcion.value+'&query='+query+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requesty.open(method,url);		
		requesty.onreadystatechange = llenarTablaExamProcCompDer1;
		requesty.send(null);
	}

function llenarTablaExamProcCompDer1()
	{
		var div = document.getElementById('der1');	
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

var requestz = createAjax();

function refrescarTablaExamProcCompDer2(query,pagina,id)
	{
		var opcion = document.getElementById('usuario');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminProcCompraDer2.php?opcion='+opcion.value+'&query='+query+'&pagina='+pagina+'&id='+id+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarTablaExamProcCompDer2;
		requestz.send(null);
	}

function llenarTablaExamProcCompDer2()
	{
		var div = document.getElementById('der2');	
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

//////////////////////////////////////////////////////////////////////////////////////////////

function refrescaTablas(op,opcion2,opcion3,opcion4){
	if(op==1){
		refrescarTablaExamProcCompIzq2();
		//refrescarTablaExamProcCompIzq3();
	}
	if(op==2){
		refrescarTablaExamProcCompDer1(opcion2,opcion3);
	}
	if(op==3){
		refrescarTablaExamProcCompDer2(opcion2,opcion3,opcion4);
	}
}

////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaExamProCompraDer1(pagina,query){
	refrescaTablas(2,query,pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////

function paginarTablaExamProCompraDer2(pagina,query,id){
	refrescaTablas(3,query,pagina,id);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaLiberarSolicitudMaterial()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxLiberarSolicitudMaterial.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaLiberarSolicitudMaterial;
		requestx.send(null);
	}

function llenarTablaLiberarSolicitudMaterial()
	{
		var div = window.parent.document.getElementById('detalle');	
		//var div = document.getElementById('detalle');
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

var request = createAjax();

function refrescarTablaObrasLiberarSM()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObrasLibSolMat.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaObrasLiberarSM;
		request.send(null);
	}

function llenarTablaObrasLiberarSM()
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



////////////////////////////////////////////////////////////////////////////////////////

function liberarSolicitudMaterial(idSolicitud,idUsuario){

	var enviarS = document.getElementById('enviar');
	enviarS.disabled="disabled";

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=liberarSolicitudMaterial&idSolicitud='+idSolicitud+'&idUsuario='+idUsuario;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_liberarSolicitudMaterial
		}
			);

}

function res_liberarSolicitudMaterial(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaLiberarSolicitudMaterial();
}	



////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaObrasExamCompraPartida()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObrasExamCompraPartida.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaObrasExamCompraPartida;
		request.send(null);
	}

function llenarTablaObrasExamCompraPartida()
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

////////////////////////////////////////////////////////////////////////////////////////////////" +


////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCompraPorPartida(pagina)
	{
	var div = document.getElementById('idPartida');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminadorCompraPorPartida.php?idPartida='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaCompraPorPartida;
		request.send(null);
	}

function llenarTablaCompraPorPartida()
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

/////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaCompraPorPartida2(pagina)
	{
	var div = document.getElementById('idPartida');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminadorCompraPorPartida2.php?idPartida='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaCompraPorPartida2;
		requestx.send(null);
	}

function llenarTablaCompraPorPartida2()
	{
		var div = document.getElementById('detalle_compras');
		if (requestx.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestx.readyState == 4)
		{			
			div.style.background = '';	
			div.innerHTML = requestx.responseText;	
			refrescarTablaCompraPorPartida4(1);
		}	
	}

////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaCompraPorPartida3(pagina)
	{
	var div = document.getElementById('idPartida');
		var method = 'post';
		var url = 'contenido/logaba/paginacionTablaAjaxExaminadorCompraPorPartida.php?idPartida='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarTablaCompraPorPartida3;
		requestz.send(null);
	}

function llenarTablaCompraPorPartida3()
	{
		var div = document.getElementById('detallePaginador');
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

/////////////////////////////////////////////////////////////////////////////////////////////////////

var requestt = createAjax();

function refrescarTablaCompraPorPartida4(pagina)
	{
	var div = document.getElementById('idPartida');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminadorCompraPorPartida3.php?idPartida='+div.value+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requestt.open(method,url);		
		requestt.onreadystatechange = llenarTablaCompraPorPartida4;
		requestt.send(null);
	}

function llenarTablaCompraPorPartida4()
	{ 
		var div = document.getElementById('detalle_saldos');
		if (requestt.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestt.readyState == 4)
		{			
			div.style.background = '';	
			div.innerHTML = requestt.responseText;	
		}	
	}

function paginarTablaExaminadorCompraPartida(pagina){
	
	refrescarTablaCompraPorPartida(pagina);
	refrescarTablaCompraPorPartida2(pagina);
	refrescarTablaCompraPorPartida3(pagina);
	refrescarTablaCompraPorPartida4(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarModificacionOrdenDeCompra(id_get)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxModificarOrdenDeCompra.php?id_get='+id_get+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarModificacionOrdenDeCompra;
		request.send(null);
	}

function llenarModificacionOrdenDeCompra()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{	
			div.style.height='100px';
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.style.height='100%';
			 div.innerHTML = request.responseText;	
		}
	}


////////////////////////////////////////////////////////////////////////////////////////

function cambiarValoresModificarOrderCompra(fila,idUsuario,idDetalleCotizacion,idDetalleOrdenCompra,ocompra){

    var div2 = 'cantidadDefecto'+fila;
    var div = document.getElementById(div2);
	var div3 = 'cantidad'+fila;
    var div4 = document.getElementById(div3);

    if(parseFloat(div.value) < parseFloat(div4.value)){ 
	                        div4.value = div.value;
							ventanaDialogos("Cantidad Mayor a la Permitida !!"); return; 
	}


	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarValoresModificarOrderCompra&cantidad='+div4.value+'&cantidadDefecto='+div.value+'&fila='+fila+'&idUsuario='+idUsuario+'&idDetalleCotizacion='+idDetalleCotizacion+'&idDetalleOrdenCompra='+idDetalleOrdenCompra+'&ocompra='+ocompra;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarValoresModificarOrderCompra
		}
			);

}

function res_cambiarValoresModificarOrderCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarModificacionOrdenDeCompra(respuesta[0]);
}	

////////////////////////////////////////////////////////////////////////////////////////

function modificarEstadoOrdenCompra(fila,idUsuario,idDetalleCotizacion,idDetalleOrdenCompra,ocompra,opcion){
	
	var div2 = 'cantidadDefecto'+fila;
    var div = document.getElementById(div2);
	var div3 = 'cantidad'+fila;
    var div4 = document.getElementById(div3);

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarEstadoOrdenCompra&fila='+fila+'&idUsuario='+idUsuario+'&idDetalleCotizacion='+idDetalleCotizacion+'&idDetalleOrdenCompra='+idDetalleOrdenCompra+'&ocompra='+ocompra+'&opcion='+opcion+'&cantidad='+div4.value+'&cantidadDefecto='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters: pars,
		    onComplete: res_modificarEstadoOrdenCompra
		}
			);
	
}

function res_modificarEstadoOrdenCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarModificacionOrdenDeCompra(respuesta[0]);
}	


////////////////////////////////////////////////////////////////////////////////////////////////

var requestrx = createAjax();

function refrescarTablaProcesosCompras()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProcesosCompras.php?accion=dameLaTabla';
		//alert(url);
		requestrx.open(method,url);		
		requestrx.onreadystatechange = llenarTablaProcesosCompras;
		requestrx.send(null);
	}

function llenarTablaProcesosCompras()
	{
		var div = document.getElementById('procesoCompra');	
		if (requestrx.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestrx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestrx.responseText;	
		}
	}
	
////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaObrasTodasMPC()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObrasTodasMPC.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaObrasTodasMPC;
		requestx.send(null);
	}

function llenarTablaObrasTodasMPC()
	{
		var div = document.getElementById('obras');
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
	
////////////////////////////////////////////////////////////////////////////////////////

function modificarProcesoCompra(ocompra){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarProcesoCompra&ocompra='+ocompra;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters: pars,
		    onComplete: res_modificarProcesoCompra
		}
	);
	
}

function res_modificarProcesoCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaProcesosCompras();
}	

////////////////////////////////////////////////////////////////////////////////////////

function reasignarProcesoCompra(ocompra){
	
	var div = document.getElementById('usuario');

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=reasignarProcesoCompra&ocompra='+ocompra+'&idUsuario='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters: pars,
		    onComplete: res_reasignarProcesoCompra
		}
	);
	
}

function res_reasignarProcesoCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaProcesosCompras2();
}	

////////////////////////////////////////////////////////////////////////////////////////////////

var requestrx = createAjax();

function refrescarTablaProcesosCompras2()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProcesosCompras.php?accion=dameLaTabla';
		//alert(url);
		requestrx.open(method,url);		
		requestrx.onreadystatechange = llenarTablaProcesosCompras2;
		requestrx.send(null);
	}

function llenarTablaProcesosCompras2()
	{
		var div = window.parent.document.getElementById('procesoCompra');	
		if (requestrx.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestrx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestrx.responseText;	
		}
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendosExtensionSolicitud()
	{
	    
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxArriendosTerminoExtension.php?accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaArriendosExtensionSolicitud;
		request.send(null);
	}

function llenarTablaArriendosExtensionSolicitud()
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
	
////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function refrescarTablaObrasArriendo()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxObrasSolArriendo.php?accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarTablaObrasArriendo;
		requestx.send(null);
	}

function llenarTablaObrasArriendo()
	{
		var div = document.getElementById('obras');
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
	
////////////////////////////////////////////////////////////////////////////////////////

function generarExtensionArriendo(idArriendoSolicitud){

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=generarExtensionArriendo&idArriendoSolicitud='+idArriendoSolicitud;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_generarExtensionArriendo
		}
			);

}

function res_generarExtensionArriendo(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaLiberarSolicitudMaterial();
}	

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function modgenerarDetalleCotizacionArr(idRecurso,idProceso,idSolicitudMaterial,idUsuario,idDetalleCotizacion,idCotizacion,idSolicitudArriendo){
		
	var descuentoMonto = document.getElementById('descuentoMon');
	var precioUnit = document.getElementById('precioUnitario');	
	var cotizados = document.getElementById('cotizado');
	var idMarc = document.getElementById('idMarca');
	var idUMedidas = document.getElementById('idUMedida');
	var totals = document.getElementById('total');	
	
	var cant = document.getElementById('cantidad');

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modgenerarDetalleCotizacionArr&idRecurso='+idRecurso+'&idProceso='+idProceso+'&idSolicitudMaterial='+idSolicitudMaterial
	+'&idUsuario='+idUsuario+'&descuentoMonto='+descuentoMonto.value+'&precioUnitario='+precioUnit.value
	+'&cotizados='+cotizados.value+'&marca='+idMarc.value+'&idMedida='+idUMedidas.value+'&total='+totals.value+'&idDetalleCotizacion='+idDetalleCotizacion+'&idCotizacion='+idCotizacion+'&cantidad='+cant.value+'&idSolicitudArriendo='+idSolicitudArriendo;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_modgenerarDetalleCotizacionArr
	 
		}
			);

}

function res_modgenerarDetalleCotizacionArr(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText); 
	//var win = this.getWindow(id);
	//alert('dddd');
	//refrescarTablaDetalleCotizacion5(respuesta[0],respuesta[1],respuesta[2]);
		refrescarTablaArriendosExtensionSolicitud2(); 
		
}	

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaArriendosExtensionSolicitud2()
	{
	    
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxArriendosTerminoExtension.php?accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);	
		request.onreadystatechange = llenarTablaArriendosExtensionSolicitud2;
		request.send(null);
	}

function llenarTablaArriendosExtensionSolicitud2()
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
	
//********************************************************************************************************************************************
//valida rut
    function EsRut(texto)
    {   
       var tmpstr = "";   
       for ( i=0; i < texto.length ; i++ )      
          if ( texto.charAt(i) != ' ' && texto.charAt(i) != '.' && texto.charAt(i) != '-' )
             tmpstr = tmpstr + texto.charAt(i);   
       texto = tmpstr;   
       largo = texto.length;   

       if ( largo < 2 )   
       {      
          return false;   
       }   

       for (i=0; i < largo ; i++ )   
       {         
          if ( texto.charAt(i) !="0" && texto.charAt(i) != "1" && texto.charAt(i) !="2" && texto.charAt(i) != "3" && texto.charAt(i) != "4" && texto.charAt(i) !="5" && texto.charAt(i) != "6" && texto.charAt(i) != "7" && texto.charAt(i) !="8" && texto.charAt(i) != "9" && texto.charAt(i) !="k" && texto.charAt(i) != "K" )
          {         
             return false;      
          }   
       }   

       var invertido = "";   
       for ( i=(largo-1),j=0; i>=0; i--,j++ )      
          invertido = invertido + texto.charAt(i);   
       var dtexto = "";   
       dtexto = dtexto + invertido.charAt(0);   
       dtexto = dtexto + '-';   
       cnt = 0;   

       for ( i=1,j=2; i<largo; i++,j++ )   
       {      
          if ( cnt == 3 )      
          {         
             dtexto = dtexto + '.';         
             j++;         
             dtexto = dtexto + invertido.charAt(i);         
             cnt = 1;      
          }      
          else      
          {            
             dtexto = dtexto + invertido.charAt(i);         
             cnt++;      
          }   
       }   

       invertido = "";   
       for ( i=(dtexto.length-1),j=0; i>=0; i--,j++ )      
          invertido = invertido + dtexto.charAt(i);   

       if ( revisarDigito(texto) )      
          return true;   

       return false;
    }

    function revisarDigito(componente)
    {   
       var crut =  componente
       largo = crut.length;   
       if ( largo < 2 )   
       {      
          return false;   
       }   
       if ( largo > 2 )      
          rut = crut.substring(0, largo - 1);   
       else      
       rut = crut.charAt(0);   
       dv = crut.charAt(largo-1);   
       
       if ( dv != '0' && dv != '1' && dv != '2' && dv != '3' && dv != '4' && dv != '5' && dv != '6' && dv != '7' && dv != '8' && dv != '9' && dv != 'k'  && dv != 'K')   
       {      
          return false;   
       }      
       
       if ( rut == null || dv == null )
          return 0   

       var dvr = '0'   
       suma = 0   
       mul  = 2   

       for (i= rut.length -1 ; i >= 0; i--)   
       {   
          suma = suma + rut.charAt(i) * mul      
          if (mul == 7)         
             mul = 2      
          else             
             mul++   
       }   
       res = suma % 11   
       if (res==1)      
          dvr = 'k'   
       else if (res==0)      
          dvr = '0'   
       else   
       {      
          dvi = 11-res      
          dvr = dvi + ""   
       }
       if ( dvr != dv)   
       {      
          return false   
       }

       return true
    }

function esrut(rutx){
	    var div = document.getElementById('rut');
		var rut = div.value+'-'+rutx;
		if (rut==0){
				alert("Debe ingresar un RUT");
				document.form.rut.focus();//me posiciono en el campo nuevamente
			}else{
					if (EsRut(rut)==false){
							ventanaDialogos("El RUT "+rut+" no es V�lido");
							var div = document.getElementById('rut');
							var div2 = document.getElementById('rut_dv');
							div.value=" ";//limpio el valor del campo rut
							div2.value=" ";
							div.focus();//me posiciono en el campo nuevamente
						}else{
								if (rut.length==9){
						var la=rut.substring(0,8);
						var digito=rut.charAt(8);
						//document.form.rut.value=la+"-"+digito;
						//ventanaDialogos("RUT "+la+"-"+digito+" V�lido");
						var div2 = document.getElementById('rut_dv');
						validarRutExiste(div2.value);
					}else{
						var la=rut.substring(0,8);
						var digito=rut.charAt(9);
						//document.form.rut.value=la+"-"+digito;
						//ventanaDialogos("RUT "+la+"-"+digito+" V�lido");
						var div2 = document.getElementById('rut_dv');
						validarRutExiste(div2.value);
						
					}
							}
				}
}

////////////////////////////////////////////////////////////////////////////////////////

function validarRutExiste(opcion){
	
    var div = document.getElementById('rut');
	var rut = div.value;
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=validarRutExiste&rut='+rut+'&digito='+opcion;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_validarRutExiste
		}
			);

}

function res_validarRutExiste(originalRequest){
	//alert(originalRequest.responseText);
	//alert(respuesta[0]);
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta[0] > 0){ 
	   						ventanaDialogos("El RUT "+rut+" ya Existe");
							var div = document.getElementById('rut');
							var div2 = document.getElementById('rut_dv');
							div.value=" ";//limpio el valor del campo rut
							div2.value=" ";
							div.focus();//me posiciono en el campo nuevamente
	}
}	


////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDeshabilitarProcesoCompra()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDeshabilitarProcesoCompra.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaDeshabilitarProcesoCompra;
		request.send(null);
	}

function llenarTablaDeshabilitarProcesoCompra()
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
	
////////////////////////////////////////////////////////////////////////////////////////
function refrescarTablaAnularProcesoCompra()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProcesosCompras.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaAnularProcesoCompra;
		request.send(null);
	}

function llenarTablaAnularProcesoCompra()
{
		var div = parent.document.getElementById('procesoCompra');	
		if (request.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{		
			 div.innerHTML = request.responseText;	
		}
}
	
function deshabilitarProcesoCompra(procesocompra_id)
{
	
	var div = document.getElementById('comentario');

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=deshabilitarProcesoCompra&procesocompra_id='+procesocompra_id+'&comentario='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_deshabilitarProcesoCompra
		}
			);

}

function res_deshabilitarProcesoCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	refrescarTablaDeshabilitarProcesoCompra2();
}	


//----------
function anularProcesoCompra(procesocompra_id){
	
	var div = document.getElementById('comentario');

	var url='lib/consulta_json.php';
	var pars = 'id_funcion=deshabilitarProcesoCompra&procesocompra_id='+procesocompra_id+'&comentario='+div.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_anularProcesoCompra
		}
			);

}

function res_anularProcesoCompra(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	//alert(respuesta[0]);
	refrescarTablaAnularProcesoCompra();
	parent.win.close(); 
	
	
	
	
	
	
	
	
	
	
	
}	


















////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaDeshabilitarProcesoCompra2()
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDeshabilitarProcesoCompra.php?accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaDeshabilitarProcesoCompra2;
		request.send(null);
	}

function llenarTablaDeshabilitarProcesoCompra2()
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

var request = createAjax();

function refrescarTablaProcesoCompraPendientes(pagina)
	{
		
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProcesoCompraPendientes.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaProcesoCompraPendientes;
		request.send(null);
	}

function llenarrefrescarTablaProcesoCompraPendientes()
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

function paginarTablaProcesoCompraPendientes(pagina){  
		 refrescarTablaProcesoCompraPendientes(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaFamilias(pagina)
	{
		
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxFamilias.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaFamilias;
		request.send(null);
	}

function llenarrefrescarTablaFamilias()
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

function paginarTablaFamilias(pagina){  
		 refrescarTablaFamilias(pagina);
}

////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaOrdenesDeCompra(pagina)
	{
		var div = document.getElementById('var2temp');
		
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxOrdenesDeCompra.php?pagina='+pagina+'&buscar='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaOrdenesDeCompra;
		request.send(null);
	}

function llenarrefrescarTablaOrdenesDeCompra()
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

function paginarTablaOrdenesDeCompra(pagina){  
		 refrescarTablaOrdenesDeCompra(pagina);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function promediar(inicio,termino,division,id,itemes){
	
	// var div = document.getElementByName('promedio1');
	// var div = document.getElementByName('ponderado1');
	 
	   var sumar = 0;
	    
	   for(z=inicio;z<=termino;z++){			
			
			
			var nom2 = 'input'+z;
			var div2x = document.getElementById(nom2);
			//alert(div2x.value);
			//if(parseInt(div2x.value) > 0){
				sumar = parseInt(sumar) + parseInt(div2x.value);
				//real++;
			//}
			
			result = parseInt(sumar) / parseInt(division);
			
			var nom = 'promedio'+itemes;
			var div = document.getElementById(nom);
			
			div.value = result;
			
		}
		
			var nom3 = 'porcentaje'+itemes;
			var div3 = document.getElementById(nom3);
			
			var nom4 = 'ponderado'+itemes;
			var div4 = document.getElementById(nom4);
			
			var result2 = parseFloat(result) * parseFloat(div3.value);
			
			div4.value = result2;
		
       resultadoPromedio();
	
	
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function resultadoPromedio(){
	
	var inicio = 1;
	var termino = 5;
	var sumar = 0;
	
	var div2 = document.getElementById('resultado');
	
	for(z=inicio;z<=termino;z++){
		
		  var nom = 'ponderado'+z;
		  var div = document.getElementById(nom);
		  
		  sumar = parseFloat(sumar) + parseFloat(div.value);
		
	}
	
	div2.value = sumar;	
	
}


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaMantenedorRecursos(pagina)
	{
		div = document.getElementById('var2temp');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxMantenedorRecursos.php?pagina='+pagina+'&var2temp='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaMantenedorRecursos;
		request.send(null);
	}

function llenarrefrescarTablaMantenedorRecursos()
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
	
function paginarTablaMantenedorRecursos(pagina){  
		 refrescarTablaMantenedorRecursos(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaMantenedorRecursosReferidos(pagina)
	{
		div = document.getElementById('var2temp2');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxMantenedorRecursosReferidos.php?pagina='+pagina+'&var2temp='+div.value+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarrefrescarTablaMantenedorRecursosReferidos;
		requestz.send(null);
	}

function llenarrefrescarTablaMantenedorRecursosReferidos()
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
	
function paginarTablaMantenedorRecursosReferidos(pagina){  
		 refrescarTablaMantenedorRecursosReferidos(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaUnidadesDeMedidas(pagina)
	{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxMantenedorUnidadesMedidas.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaUnidadesDeMedidas;
		request.send(null);
	}

function llenarrefrescarTablaUnidadesDeMedidas()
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
	
function paginarTablaUnidadesDeMedidas(pagina){  
		 refrescarTablaUnidadesDeMedidas(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaProveedores(pagina)
	{
		div = document.getElementById('var2temp2');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxProveedores.php?pagina='+pagina+'&var2temp='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaProveedores;
		request.send(null);
	}
	

function llenarrefrescarTablaProveedores()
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
	
function paginarTablaProveedores(pagina){  
		 refrescarTablaProveedores(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaRubros(pagina)
	{
		div = document.getElementById('var2temp2');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxRubros.php?pagina='+pagina+'&var2temp='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaRubros;
		request.send(null);
	}
	

function llenarrefrescarTablaRubros()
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
	
function paginarTablaProveedores(pagina){  
		 refrescarTablaRubros(pagina);
}


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorEvaluacionProveedor(pagina)
	{
		//div = document.getElementById('var2temp2');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminadorEvaluacionProveedor.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaExaminadorEvaluacionProveedor;
		request.send(null);
	}
	

function llenarrefrescarTablaExaminadorEvaluacionProveedor()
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
	
function paginarTablaExaminadorEvaluacionProveedor(pagina){  
		 refrescarTablaExaminadorEvaluacionProveedor(pagina);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaExaminadorEvaluacionProveedorPromedio(pagina)
	{
		//div = document.getElementById('var2temp2');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxExaminadorEvaluacionProveedorPromedio.php?pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);	
		request.onreadystatechange = llenarrefrescarTablaExaminadorEvaluacionProveedorPromedio;
		request.send(null);
	}
	

function llenarrefrescarTablaExaminadorEvaluacionProveedorPromedio()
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
	
function paginarTablaExaminadorEvaluacionProveedorPromedio(pagina){  
		 refrescarTablaExaminadorEvaluacionProveedorPromedio(pagina);
}


////////////////////////////////////////////////////////////////////////////////////////

function envioCartaProveedor(idProveedor){
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=envioCartaProveedor&idProveedor='+idProveedor;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_envioCartaProveedor
		}
			);

}

function res_envioCartaProveedor(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	//refrescarTablaDeshabilitarProcesoCompra2();
}	

///////////////////////////////////////////////////////////////////////////////////////////////

function cargarObrasUsuario(usuario)
{
	var url='contenido/logaba/tablaAjaxAsignarObras.php?accion=cargarObrasUsuario&idUsuario='+usuario;
	var method = 'post';
	request.open(method,url);	
	request.onreadystatechange = llenarTablaAsignarObras;
	request.send(null);
}
function llenarTablaAsignarObras()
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


function refrescarCargarObrasUsuario()
{
	var url='contenido/logaba/tablaAjaxAsignarObras.php?accion=cargarObrasUsuario';
	var method = 'post';
	request.open(method,url);	
	request.onreadystatechange = llenarTablaAsignarObras2;
	request.send(null);
}

function llenarTablaAsignarObras2()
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



function asignarObraUsuario(proyectox,accionx)
{
	//var proyectox  =  document.getElementById('proyecto');
	var usuariox  =  document.getElementById('usuario');
	//var accionx  =  document.getElementById('accion');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=asignarObraUsuario&idProyecto='+proyectox+'&usuarioAsignar='+usuariox.value+'&idProceso='+accionx;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_asignarObraUsuario
		}
			);
}
	
function res_asignarObraUsuario(originalRequest)
{
	
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		refrescarCargarObrasUsuario();
	}
	
	
}



var requestxx = createAjax();

function refrescarTablaCambiarRecurso(pagina)
{
		var method = 'post';
		var txtBuscar = document.getElementById('buscar');
		var txtdetalle_solicitud_id = document.getElementById('detalle_solicitud_id');
		var txtProceso =  document.getElementById('idProceso');
		
		
		var url = 'contenido/logaba/tablaAjaxCambiarRecurso.php?accion=dameLaTabla&pagina='+pagina+
		'&buscar='+txtBuscar.value+'&detalle_solicitud_id='+txtdetalle_solicitud_id.value+'&idProceso='+txtProceso.value;
		//alert(url);
		requestxx.open(method,url);		
		requestxx.onreadystatechange = llenarrefrescarTablaCambiarRecurso;
		requestxx.send(null);
}

function llenarrefrescarTablaCambiarRecurso()
{
		var div = document.getElementById('div_ajax');
		
		if (requestxx.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestxx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestxx.responseText;	
		}	
}
function paginarTablaCambioRecurso(pagina)
{
	refrescarTablaCambiarRecurso(pagina);
	
}


function refrescarTablaOrdenesDeCompra2()
{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxOrdenesDeCompra.php?accion=dameLaTabla&pagina=1';
		//alert(url);
		requestxx.open(method,url);		
		requestxx.onreadystatechange = llenarrefrescarTablaOrdenesDeCompra2;
		requestxx.send(null);
}

function llenarrefrescarTablaOrdenesDeCompra2()
{
		var div = parent.document.getElementById('examinador');
		
		if (requestxx.readyState == 1)
		{				
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (requestxx.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = requestxx.responseText;	
		}	
}


function modificarComentarioOrdenCompra()
{
	var txtComentario = document.getElementById('observacion');
	var txtOrdenCompraId = document.getElementById('ordenCompra');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarComentarioOrdenCompra&comentario='+txtComentario.value+'&ocompra='+txtOrdenCompraId.value;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_modificarComentarioOrdenCompra
		}
			);	
}
function res_modificarComentarioOrdenCompra(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		parent.win.close();
		refrescarTablaOrdenesDeCompra2();
	}
}
////////////////////////////////////////////////////////////////////////////////////////////////

var ajaxObj = createAjax();

function refrescarTablaDetalleCotizacion2(idProceso)
{
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxDetalleCotizacion.php?idProceso='+idProceso+'&accion=dameLaTabla';
		//alert(url);
		ajaxObj.open(method,url);		
		ajaxObj.onreadystatechange = llenarTablaDetalleCotizacion2;
		ajaxObj.send(null);
}

function llenarTablaDetalleCotizacion2()
{
		var div = parent.document.getElementById('detalleCotizacion');
		if (ajaxObj.readyState == 1)
		{	
			
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (ajaxObj.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = ajaxObj.responseText;	
		}
}

////////////////////////////////////////////////////////////////////////////////////////////////

function cambiarRecursoProcesoCompra(detalleSolicitudId,recursoId,proceso)
{
	//alert(detalleSolicitudId+' '+recursoId);	
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=cambiarRecursoProcesoCompra&detalleSolicitudId='+detalleSolicitudId+'&recursoId='+recursoId+'&idProceso='+proceso;
	//alert(pars);
	var myAjax = new Ajax.Request(
	url,
	{
			method: 'post',
			parameters : pars,
		    onComplete: res_cambiarRecursoProcesoCompra
	}
	);	
}


function res_cambiarRecursoProcesoCompra(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);
	//alert(respuesta);
	if(respuesta>0)
	{
		parent.win.close();
		refrescarTablaDetalleCotizacion2(respuesta)
	
	}
}

function modificarDetalleCotizacion()
{
	var cotizado = document.getElementById('cotizado');
	var cantidad= document.getElementById('cantidad');
	var precioUnitario = document.getElementById('precioUnitario');
	var precioFlete = document.getElementById('precioFlete');
	var descuentoMon = document.getElementById('descuentoMon');
	var total = document.getElementById('total');
	var recurso_id = document.getElementById('recurso_id');
	var idProceso  = document.getElementById('idProceso');
	
	var url='lib/consulta_json.php';
	var pars = 'id_funcion=modificarDetalleCotizacion&cotizados='+cotizado.value+
	'&cantidad='+cantidad.value+
	'&precioUnitario='+precioUnitario.value+
	'&precioFlete='+precioFlete.value+
	'&descuentoMonto='+descuentoMon.value+
	'&total='+total.value+
	'&idRecurso='+recurso_id.value+
	'&idProceso='+idProceso.value;
	
	var myAjax = new Ajax.Request(
	url,
	{
				method: 'post',
				parameters : pars,
				onComplete: res_modificarDetalleCotizacion
	}
	);	
}

function res_modificarDetalleCotizacion(originalRequest)
{
	
	eval("var respuesta=" + originalRequest.responseText);

	parent.win.close();
	refrescarTablaDetalleCotizacion2(respuesta);
	
	
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaCodigoBarra(pagina)
	{
		div = document.getElementById('var2temp');
		var method = 'post';
		var url = 'contenido/logaba/tablaAjaxCodigosBarra.php?pagina='+pagina+'&var2temp='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarrefrescarTablaCodigoBarra;
		request.send(null);
	}

function llenarrefrescarTablaCodigoBarra()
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
	
function paginarTablaCodigoBarra(pagina){  
		 refrescarTablaCodigoBarra(pagina);
}


