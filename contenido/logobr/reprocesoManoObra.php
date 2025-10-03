<?php 

$idProyecto=$_COOKIE['Obra'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];	   

$alert = $_SESSION['alertManoObra'];
$mensaje = $_SESSION['mensajeManoObra'];
$procesoExcel = $_SESSION['procesoExcel'];

if($alert && $mensaje){
	$error = 1;
}else{
	$error = 0;
	$mensaje = 'Al cargar el archivo, este reemplazara todos los costos de mano de obra segun sea el periodo seleccionado.';
}

if(!$procesoExcel){
	$procesoExcel = 0;
}
$_SESSION['alertManoObra'] = null;
$_SESSION['mensajeManoObra'] = null; 
$_SESSION['procesoExcel'] = null;

$script_body='onload="cargarDivContenidoManoObra('.$procesoExcel.','.$error.')"';	

       
$contenido='   	   		
	   		<div style="text-align: center; background: #DCDCDC; border-radius: 6px; margin-bottom: 1%">
	       		<h3 style="text-align: center; font-size: 20px; margin-top: 1">Subir Sueldos</h3>
	       		<div class="row">
	       			<div class="span12" style="align: center;">
			       	   	<form action="administrador_ventanas.php?go=adjuntarManoObra" method="post" enctype="multipart/form-data" class="form-search">
				            <input type="file" name="archivo" id="archivo" onchange="activarBotonManoObra()"></input>
				            <br>		
				            <button type="submit" id="subirArchivo" class="btn btn-primary" style="margin-top: 1%" disabled><i class="icon-download-alt icon-white"></i> Cargar Archivo</button>		
				        </form>
				    </div>
		        </div>
	        </div> 
	        <center>
		        <div id="contenidoManoObraDetalle">
		        	<div class="alert alert-block alert-danger fade in">
		        		<button type="button" class="close" data-dismiss="alert">&times;</button>
		        		<h4 class="alert-heading">¡Atencion!</h4>
		        		<p>'.$mensaje.'</p>
		      		</div>
		    	</div>
	    	</center>';
$contenido = utf8_decode($contenido);
?>

