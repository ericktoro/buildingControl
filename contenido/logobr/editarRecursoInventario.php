<?php
//$base8->debug=true;
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$idProyecto=$_COOKIE['Obra'];
	$fechaActual=date('Y-m-d');
	$idInventario=$_POST['idInventario'];



$contenido.='
			 <div class="hero-unit">
			 <p>Regularizar Inventario</p>';

$contenido.='<center>
                Ingresar Folio: 
                <input type="text" id="idInventario"> 
                <button class="btn btn-primary" type="button" id="buscarInventario" onclick="refrescarTablaEditarInventario()"><i class="icon-search icon-white"></i> Buscar Inventario</button>
                <br>
				
				<div id="examinador" ></div>
				</center>
			 </div>';

?>