// JavaScript Document

// JavaScript Document
//Sistemas
//globales

function periodosDate(){
    
    var $j = jQuery.noConflict();
    
    $j(document).ready(function(){ 
        
        var cbxPeriodo = $j("#txtPeriodo").val();
        var Periodo = cbxPeriodo.split('-');
        
        if(Periodo[0]=='01'){
            var mes = Periodo[0];
        }else{
            var mes = (Periodo[0])-1;
            //alert(Periodo[1]+' '+mes);
        }
        
        //alert(cbxPeriodo);
        $j('#start_date').datepicker("destroy");
        $j('#end_date').datepicker("destroy");
        $j.datepicker.regional['es'] = {
    		closeText: 'Cerrar',
    		prevText: '&#x3c;Ant',
    		nextText: 'Sig&#x3e;',
    		currentText: 'Hoy',
    		monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
    		'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
    		monthNamesShort: ['Ene','Feb','Mar','Abr','May','Jun',
    		'Jul','Ago','Sep','Oct','Nov','Dic'],
    		dayNames: ['Domingo','Lunes','Martes','Mi&eacute;rcoles','Jueves','Viernes','S&aacute;bado'],
    		dayNamesShort: ['Dom','Lun','Mar','Mi&eacute;','Juv','Vie','S&aacute;b'],
    		dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','S&aacute;'],
    		weekHeader: 'Sm',
    		dateFormat: 'yy-mm-dd',
            minDate: new Date(Periodo[1], mes, 1),
    		firstDay: 1,
    		isRTL: false,
    		showMonthAfterYear: false,
    		yearSuffix: ''
       };
       $j.datepicker.setDefaults($j.datepicker.regional['es']);
       $j("#start_date").datepicker();
       $j("#end_date").datepicker();
    }); 
  
  
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlideChat(){
	Effect.toggle('toggle_appearChat', 'slide');
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlide2(){
	Effect.toggle('toggle_appear2', 'slide');
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectObs(){
	Effect.toggle('toggle_appearObs', 'slide');
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlide(){
	Effect.toggle('toggle_appear', 'slide');
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlideObras(){
	Effect.toggle('toggle_appearObras', 'slide');
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlideObrasDetalles(numero){
	
	var div2 = 'toggle_appearObrasDetalle'+numero;
	
	Effect.toggle(div2, 'slide');
}


///////////////////////////////////////////ACEPTA SOLO NUMEROS //////////////////////////////////////////////////
function num(e) {
    evt = e ? e : event;
    tcl = (window.Event) ? evt.which : evt.keyCode;
    if ((tcl < 48 || tcl > 57) && (tcl != 8 && tcl != 0 && tcl != 46))
    {
        return false;
    }
    return true;
}


/////////////////////////////////////////////////CARGA UF ///////////////////////////////////////////////////////

function cargarUf()
{
	//55 dolar
	if(typeof(arrValores) != "undefined")
	if(typeof(arrValores[4])=="object")
	var uf = (formatear_numero(arrValores[4].valor2));
	var uf_2 = uf.replace('.','');
	var uf_fin = uf_2.replace(',','.');
	//valoru=document.getElementById('valorUf');	
	//valoru.value = uf_fin;
	//alert(uf_fin);
}

/////////////////////////////////////////////////CARGA UF ///////////////////////////////////////////////////////

function cargarIndicadorUf()
{
	if(typeof(arrValores) != "undefined")
	if(typeof(arrValores[4])=="object")
	var uf = (formatear_numero(arrValores[4].valor2));
	var uf_2 = uf.replace('.','');
	var uf_fin = uf_2.replace(',','.');
	return uf_fin;
	//div=document.getElementById('valorUf');	
	//div.value = uf_fin;
	//alert(uf_fin);
}

/////////////////////////////////////////////////CARGA UF ///////////////////////////////////////////////////////

function cargarIndicadorDolar()
{
	if(typeof(arrValores) != "undefined")
	if(typeof(arrValores[55])=="object")
	var dolar = (formatear_numero(arrValores[55].valor2));
	var dolar_2 = dolar.replace('.','');
	var dolar_fin = dolar_2.replace(',','.');
	return dolar_fin;
	//div=document.getElementById('valorUf');	
	//div.value = uf_fin;
	//alert(uf_fin);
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

/////////////////////////////////////////AUTOCOMPLETAR//////////////////////////////////////////

var requestr = createAjax();


function autocompletar(opcion,buscar,varExtra)
	{
	if(opcion==4){ var idRec = document.getElementById('idRecurso');
				   var varExtra = idRec.value;
				 }
		var method = 'post';
		var url = 'contenido/response.php?opcion='+opcion+'&buscar='+buscar+'&varExtra='+varExtra+'&accion=dameLaTabla';
		//alert(url);
		requestr.open(method,url);	
		if(opcion==1){	requestr.onreadystatechange = llenarautocompletar; }
		if(opcion==2){	requestr.onreadystatechange = llenarautocompletar2; }
		if(opcion==3){	requestr.onreadystatechange = llenarautocompletar; }
		if(opcion==4){	requestr.onreadystatechange = llenarautocompletar2; }
		if(opcion==5){	requestr.onreadystatechange = llenarautocompletar; }
		if(opcion==6){	requestr.onreadystatechange = llenarautocompletar2; }
		if(opcion==7){	requestr.onreadystatechange = llenarautocompletar; }
		if(opcion==8){	requestr.onreadystatechange = llenarautocompletar2; }
		if(opcion==9){	requestr.onreadystatechange = llenarautocompletar3; }
		if(opcion==10){	requestr.onreadystatechange = llenarautocompletar4; }
		if(opcion==11){	requestr.onreadystatechange = llenarautocompletar2; }
		if(opcion==12){	requestr.onreadystatechange = llenarautocompletar; }
		if(opcion==13){	requestr.onreadystatechange = llenarautocompletar; }
		if(opcion==14){	requestr.onreadystatechange = llenarautocompletar; }
		if(opcion==15){	requestr.onreadystatechange = llenarautocompletar3; }
		if(opcion==16){	requestr.onreadystatechange = llenarautocompletar2; }
		if(opcion==17){	requestr.onreadystatechange = llenarautocompletar3; }
		if(opcion==18){	requestr.onreadystatechange = llenarautocompletar4; }
		if(opcion==19){	requestr.onreadystatechange = llenarautocompletar4; }
		if(opcion==20){	requestr.onreadystatechange = llenarautocompletar2; }
		requestr.send(null);
	}

function llenarautocompletar()
	{
		var div = document.getElementById('response');
		if (requestr.readyState == 4)
		{			
			 div.innerHTML = requestr.responseText;	
		}	
	}
	
function llenarautocompletar2()
	{
		var div = document.getElementById('response2');
		if (requestr.readyState == 4)
		{			
			 div.innerHTML = requestr.responseText;	
		}	
	}
	
function llenarautocompletar3()
	{
		var div = document.getElementById('response3');
		if (requestr.readyState == 4)
		{			
			 div.innerHTML = requestr.responseText;	
		}	
	}
	
function llenarautocompletar4()
{
	var div = document.getElementById('response4');
	if (requestr.readyState == 4)
	{			
		 div.innerHTML = requestr.responseText;	
	}	
}

//////////////////////////////////////////////////////////////////////////////////////////
var request = createAjax();
function responses(id,nom,opcion,obra){
	
		if(opcion == 1){ var ids='idMarca'; var noms='marca'; }
		if(opcion == 2){ var ids='idUMedida'; var noms='umedida'; }
		if(opcion == 3){ var ids='idRecurso'; var noms='recurso'; cargar_umedida(id); }
		if(opcion == 4){ var ids='idUMedida'; var noms='umedida'; }
		if(opcion == 5){ var ids='idRecurso'; var noms='recurso'; var obrs='idObra'; }
		if(opcion == 6){ var ids='idPartida'; var noms='partida'; }
		if(opcion == 7){ var ids='idRecurso'; var noms='recurso'; }
		if(opcion == 8){ var ids='idProveedor'; var noms='proveedor'; }
		if(opcion == 9){ var ids='idPartida'; var noms='partida'; }
		if(opcion == 10){ var ids='idRecurso'; var noms='recurso'; }
		if(opcion == 11){ var ids='idProveedor'; var noms='proveedor'; }
		if(opcion == 12){ var ids='idPartida'; var noms='partida'; }
		if(opcion == 13){ var ids='idRecurso'; var noms='recurso'; cargar_umedida(id); }
		if(opcion == 14){ var ids='idRecurso'; var noms='recurso'; }
		if(opcion == 15){ var ids='idCargo'; var noms='cargo'; }
		if(opcion == 16){ var ids='idProveedor'; var noms='proveedor'; }
		if(opcion == 17){ var ids='idPartida'; var noms='partida'; }
		if(opcion == 18){ var ids='idRecurso'; var noms='recurso'; }
		if(opcion == 19){ var ids='idRecurso'; var noms='recurso'; }
		if(opcion == 20){ var ids='idProveedor'; var noms='proveedor'; }
		document.getElementById(ids).value = id;
		document.getElementById(noms).value=nom;
	   if(opcion == 5){ document.getElementById(obrs).value=obra; }
	   
	   autocompletar(1,'#');
}

////////////////////////////////////CARGA FECHAS INICIO Y FINAL/////////////////////////////////////////

function cargarFechas(){
	$j(function(){
		$j('.date-pick').datePicker()		
		$j('#start_date').dpSetStartDate('2008-03-01');
		$j('#start_date').dpSetEndDate(new Date().asString());
		$j('#end_date').dpSetEndDate(new Date().asString());
		
		$j('#start_date').bind('dpClosed', function(e, selectedDates){
			var d = selectedDates[0];
			if (d) {
				d = new Date(d);
				$j('#end_date').dpSetStartDate(d.addDays(1).asString());
			}
		});
		$j('#end_date').bind('dpClosed', function(e, selectedDates){
			var d = selectedDates[0];
			if (d) {
				d = new Date(d);
				$j('#start_date').dpSetEndDate(d.addDays(-1).asString());
			}
		});
	});
}


///////////////////////////////////////////CARGAR PERMISOS Y PERFILES/////////////////////////////////////////

var request = createAjax();

function cargarIndicadores()
	{  
		var method = 'post';
		var url = 'contenido/tablaAjaxCargarIndicadores.php?uf='+cargarIndicadorUf()+'&dolar='+cargarIndicadorDolar()+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarcargarIndicadores;
		request.send(null);
	}

function llenarcargarIndicadores()
	{
		var div = document.getElementById('div');	
		if (request.readyState == 4)
		{			
			 div.innerHTML = request.responseText;	
		}	
	}

////////////////////////////////////// //// valida cambio de password entrada al sistema ///////////////////////

function valida_cambio_pass(){

	if (document.form1.contrasena.value.length == 0) {
		alert("Ingrese contrasena");
		document.form1.contrasena.focus()
		return false;
		}
		
		if (document.form1.contrasena_2.value.length == 0) {
				alert("Repita contrasena")
				document.form1.contrasena_2.focus()
				return false;
			}
			
			if (document.form1.contrasena.value != document.form1.contrasena_2.value) {
					alert("Las Contrasenas deben ser Iguales")
					document.form1.contrasena_2.focus()
					return false;
				}
			 
			 //alert("Datos Enviados");
	          else document.form1.submit();	
}

//////////////////////////////////////////////// valida checked password//////////////////////////////////////////////////

function cambia_password() {
	
if (document.form1.contrase_reset.checked == true){
	document.form1.contraseReset.value = 1;
}	
else {document.form1.contraseReset.value = 0;}	
}


///////////////////////////////////////////CARGAR PERMISOS Y PERFILES/////////////////////////////////////////

var request = createAjax();

function refrescarPerfilesPermisos(idMenu2)
	{  
		var method = 'post';
		var url = 'contenido/tablaAjaxPerfilesPermisos.php?idMenu2='+idMenu2+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarPerfilesPermisos;
		request.send(null);
	}

function llenarPerfilesPermisos()
	{
		var div = document.getElementById('divPerfilesPagos');	
		if (request.readyState == 4)
		{			
			 div.innerHTML = request.responseText;	
		}	
	}
	
//////////////////////////////////////////CARGAR COMBOS MENUS 2///////////////////////////////////////////////

function cargar_menus2(idMenu) {
var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_menus2&idMenu='+idMenu;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_menus2
 
	}
		);
}

function res_cargar_menus2(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
var idMenu2 = document.getElementsByName("idmenu2")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
	     var op=document.createElement("option");
		 op.appendChild(document.createTextNode(""));
		 op.setAttribute("value","");
		 idMenu2.appendChild(op);
      for (x=0;x<=(respuesta["menu"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["menu"][x][1]));
		 op.setAttribute("value",respuesta["menu"][x][0]);
		 if(respuesta["menu"][x][0]==respuesta["menu"])op.setAttribute("selected","selected");						
		 idMenu2.appendChild(op);						
		 }
   
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiaPerfil(idCodigoPerfil,idMenu,operacion) {
//alert(idCodigoPerfil+ " - "+ idMenu+ " - "+ operacion);

var url='lib/consulta_json.php';
var pars	= 'id_funcion=cambiaPerfil&idCodigoPerfil='+idCodigoPerfil+'&idMenu='+idMenu+'&idOperacion='+operacion;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiaPerfil
 
	}
		);

}

function res_cambiaPerfil(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
Menu2 = document.getElementById('codigoMenu2');
refrescarPerfilesPermisos(Menu2.value);   
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaChat(destino)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'administrador_ventanas.php?go=tablaAjaxChat&destino='+destino+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaChat;
		request.send(null);
	}

function llenarTablaChat()
	{
		var div = document.getElementById('tablaChat');	
		if (request.readyState == 4)
		{			
			 div.innerHTML = request.responseText;	
		}	
	}
	
function refrescarDiv ()
{
	window.setInterval("refrescarTablaChatPrivado()",3000);
}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function crearTempChat(idUsuario,fecha,hora) { 
var url='lib/consulta_json.php';
var pars	= 'id_funcion=crearTempChat&idUsuario='+idUsuario+'&fecha='+fecha+'&hora='+hora;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_crearTempChat
 
	}
		);

}

function res_crearTempChat(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////	

function enviarMsg(fecha,hora,idUsuario,destino) { 
	var div = document.getElementById('msg');	
	var url='lib/consulta_json.php';
	var pars	= 'id_funcion=enviarMsg&mensaje='+div.value+'&fecha='+fecha+'&hora='+hora+'&idUsuario='+idUsuario+'&destino='+destino;
	//alert (pars);
	var myAjax = new Ajax.Request(
		url,
		{
			method: 'post',
			parameters : pars,
		    onComplete: res_enviarMsg
	 
		}
			);

}

function res_enviarMsg(originalRequest){
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	div = document.getElementById('msg');
	div.value="";
	refrescarTablaChatPrivado();
}	

function refrescarDiv ()
{
	window.setInterval("refrescarTablaChatPrivado()",3000);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function refrescarTablaUsuarios()
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'administrador_ventanas.php?go=tablaAjaxUsuarios&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarTablaUsuarios;
		requestz.send(null);
	}

function llenarTablaUsuarios()
	{
		var div = document.getElementById('tablaUsuarios');	
		if (requestz.readyState == 4)
		{			
			 div.innerHTML = requestz.responseText;	
		}	
	}


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaChatPrivado()
	{
		var div = document.getElementById('usuario');		
		var method = 'post'; 
		var url = 'administrador_ventanas.php?go=tablaAjaxChat&destino='+div.value+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaChatPrivado;
		request.send(null);
	}

function llenarTablaChatPrivado()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 4)
		{			
			 div.innerHTML = request.responseText;	
		}	
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////

 function GuardarCookie (nombre, valor, caducidad) {  
     if(!caducidad)  
         caducidad = Caduca(0);  
   
     //crea la cookie: incluye el nombre, la caducidad y la ruta donde esta guardada  
     //cada valor esta separado por ; y un espacio  
     document.cookie = nombre + "=" + escape(valor) + "; expires=" + caducidad + "; path=/";  
 }  
	
 function Caduca(dias) {  
     var hoy = new Date();                                        //coge la fecha actual  
     var msEnXDias = eval(dias) * 24 * 60 * 60 * 1000;   //pasa los dias a mseg.  
     hoy.setTime(hoy.getTime() + msEnXDias);          //fecha de caducidad: actual + caducidad  
     return (hoy.toGMTString());  
 }  
   
 function BorrarCookie(nombre) {  
     //para borrar la cookie, se le pone una fecha del pasado mediante Caduca(-1)  
     document.cookie = nombre + "=; expires=" + Caduca(-1) + "; path=/";
 }  
   
 function IntroducirCookie(nombre) {  
     //establece la cookie: la caducidad es de 31 dias  
     var _dias = Caduca(365);          //crea la fecha de caducidad si 31 dias   
         GuardarCookie("Obra", nombre, _dias); 
 }
 
 function soloLetras(e){
     var key;
     var keychar;
     var validChars ='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz .,:;-1234567890'; 

     if(window.event || !e.which){
             key = e.keyCode; // for IE, same as window.event.keyCode
     }else if(e){
             key = e.which;
     }else{
             return true;
     }

     keychar = String.fromCharCode(key);
     keychar = keychar.toLowerCase();

     for (var j = 0; j < validChars.length; j++)
     if (validChars.indexOf(keychar) == -1 && key!=13){
             return false;
     }else{
             return true;
     }
}

////////////////////////////////////////////////////////////////////////////////////////////////

 function soloNumeros(e){
     var key;
     var keychar;
     var validChars ='1234567890'; 

     if(window.event || !e.which){
             key = e.keyCode; // for IE, same as window.event.keyCode
     }else if(e){
             key = e.which;
     }else{
             return true;
     }

     keychar = String.fromCharCode(key);
     keychar = keychar.toLowerCase();

     for (var j = 0; j < validChars.length; j++)
     if (validChars.indexOf(keychar) == -1 && key!=13){
             return false;
     }else{
             return true;
     }
}
 
 ///////////////////////////////////////////////////////////////////////////////////////////////
 function Cargar_Fechas_Reportes(){
	 $j(function()
	 {
	 	$j('.date-pick').datePicker()
	 	$j('#start_date').bind(
	 		'dpClosed',
	 		function(e, selectedDates)
	 		{
	 			var d = selectedDates[0];
	 			if (d) {
	 				d = new Date(d);
	 				$j('#end_date').dpSetStartDate(d.addDays(1).asString());
	 			}
	 		}
	 	);
	 	$j('#end_date').bind(
	 		'dpClosed',
	 		function(e, selectedDates)
	 		{
	 			var d = selectedDates[0];
	 			if (d) {
	 				d = new Date(d);
	 				$j('#start_date').dpSetEndDate(d.addDays(-1).asString());
	 			}
	 		}
	 	);
	 });      
	 	

	 }
 
 //////////////////////////////////////////////////////////////////////////////////////////////
 
 function fechas_arriendo(){
	 
	    $j('.date-pick').datePicker();
		$j('#start_date').dpSetStartDate('2008-01-01');
		$j('#start_date').dpSetEndDate();
		$j('#fechaVencimiento').dpSetStartDate('2008-01-01');
		$j('#fechaVencimiento').dpSetEndDate();
	 
	 
 }
 
 
function fechasValida(){
	 $j(document).ready(function()
			    {       
			      
			      $j('#start_date').datepicker(
			      { beforeShow:customRange,
			        dateFormat: 'yy-mm-dd',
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
			      
			      $j('#end_date').datepicker(
			      { beforeShow:  customRange,
			        dateFormat: 'yy-mm-dd',
			        minDate: '-2Y',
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
			      
			      function customRange(input) {
					    return {
								maxDate: (input.id == "start_date" ?
					$j("#end_date").datepicker("getDate") : null),
								minDate: (input.id == "end_date" ?
					$j("#start_date").datepicker("getDate") : null)
								};
								
			      }		      
			      
			      });                    
	
}
 
//////////////////////////////////////////////////////////////////////////////////////////////////////

function abrirChatPrivado(usuario){

	effectSlideChat();
	ventana(57,usuario);
}
 
/////////////////////////////////////////////////////////////////////////////////////////////////////

function solo_numeros(){
var key=window.event.keyCode;
if (key < 48 || key > 57){
window.event.keyCode=0;
}}

/////////////////////////////////////////////////////////////////////////////////////////////////////////

function dar_formato(num){  
  
var cadena = ""; var aux;    
var cont = 1,m,k;  

if(num<0) aux=1; else aux=0;    
num=num.toString();    
  
for(m=num.length-1; m>=0; m--){  
  
 cadena = num.charAt(m) + cadena;   
 if(cont%3 == 0 && m >aux)  cadena = "." + cadena; else cadena = cadena;    
 if(cont== 3) cont = 1; else cont++;  
  
}  
  
cadena = cadena.replace(/.,/,","); 
return cadena;  
  
}  

/////////////////////////////////////////////////////////////////////////////////////////////////////////

function quitar_formato(num){  
	if(num != 0){
		num = num.replace(".",""); 
		num = num.replace(".",""); 
		num = num.replace(".",""); 
		num = num.replace(".",""); 
		num = num.replace(".",""); 
		num = num.replace(".",""); 
		num = num.replace(".",""); 
		num = num.replace(".",""); 
	}
	else{
	    num = 0;	
	}

return num;  
  
}  

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cargar_misPendientes(idProyecto){
	cargar_misPendientes1(idProyecto);
	cargar_misPendientes2(idProyecto);
	cargar_misPendientes3(idProyecto);
	cargar_misPendientes4(idProyecto);
	cargar_misPendientes5(idProyecto);
	cargar_misPendientes6(idProyecto,0);
}


var request = createAjax();

function cargar_misPendientes1(idProyecto)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/tablaAjaxMisPendientes1.php?idProyecto='+idProyecto+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarcargar_misPendientes1;
		request.send(null);
	}

function llenarcargar_misPendientes1()
	{
		var div = document.getElementById('detalle1');	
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

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestz = createAjax();

function cargar_misPendientes2(idProyecto)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/tablaAjaxMisPendientes2.php?idProyecto='+idProyecto+'&accion=dameLaTabla';
		//alert(url);
		requestz.open(method,url);		
		requestz.onreadystatechange = llenarcargar_misPendientes2;
		requestz.send(null);
	}

function llenarcargar_misPendientes2()
	{
		var div = document.getElementById('detalle2');	
		if (requestz.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (requestz.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = requestz.responseText;
			// parent.win.close();
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestx = createAjax();

function cargar_misPendientes3(idProyecto)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/tablaAjaxMisPendientes3.php?idProyecto='+idProyecto+'&accion=dameLaTabla';
		//alert(url);
		requestx.open(method,url);		
		requestx.onreadystatechange = llenarcargar_misPendientes3;
		requestx.send(null);
	}

function llenarcargar_misPendientes3()
	{
		var div = document.getElementById('detalle3');	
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
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestc = createAjax();

function cargar_misPendientes4(idProyecto)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/tablaAjaxMisPendientes4.php?idProyecto='+idProyecto+'&accion=dameLaTabla';
		//alert(url);
		requestc.open(method,url);		
		requestc.onreadystatechange = llenarcargar_misPendientes4;
		requestc.send(null);
	}

function llenarcargar_misPendientes4()
	{
		var div = document.getElementById('detalle4');	
		if (requestc.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (requestc.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = requestc.responseText;
			// parent.win.close();
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestv = createAjax();

function cargar_misPendientes5(idProyecto)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/tablaAjaxMisPendientes5.php?idProyecto='+idProyecto+'&accion=dameLaTabla';
		//alert(url);
		requestv.open(method,url);		
		requestv.onreadystatechange = llenarcargar_misPendientes5;
		requestv.send(null);
	}

function llenarcargar_misPendientes5()
	{
		var div = document.getElementById('detalle5');	
		if (requestv.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (requestv.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = requestv.responseText;
			// parent.win.close();
		}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var requestb = createAjax();

function cargar_misPendientes6(idProyecto,pagina)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'contenido/tablaAjaxMisPendientes6.php?idProyecto='+idProyecto+'&pagina='+pagina+'&accion=dameLaTabla';
		//alert(url);
		requestb.open(method,url);		
		requestb.onreadystatechange = llenarcargar_misPendientes6;
		requestb.send(null);
	}

function llenarcargar_misPendientes6()
	{
		var div = document.getElementById('detalle6');	
		if (requestb.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (requestb.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = requestb.responseText;
			// parent.win.close();
		}
	}
	
function paginarcargar_misPendientes6(pagina,idProyecto){
		 cargar_misPendientes6(idProyecto,pagina);
}

function AbrirPeriodo(periodo){
    //alert(periodo);
    $j("#action").val('AbrirPeriodo');
    $j("#txtLinkAbrir").val(periodo)
    $j("#frm").submit();
}


function AbrirObra(){
    $j("#modalObra").modal();
}