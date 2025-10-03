<?PHP
//$base2->debug= true;

//creacion de objeto para validacion

/*
		  //RECURSOS
		  if(isset($_POST['var2temp'])){
		  $sql = "UPDATE busquedatemporal SET temporalregistro = '".$_POST['var2temp']."'";
		  $base2->Execute($sql);
		  
		  }
		  $sql = "SELECT temporalregistro FROM busquedatemporal";
		  $varTemp=$base2->GetOne($sql);
		  $longitud = strlen($varTemp);
		  if($longitud < 2){ $varTemp=$varTemp.'a'; }
		  $var2 = "%$varTemp%";
		  
		  //REFERIDOS
		   if(isset($_POST['var2temp2'])){
		  $sql = "UPDATE busquedatemporal SET temporalreferidos = '".$_POST['var2temp2']."'";
		  $base2->Execute($sql);
		  }
		  $sql = "SELECT temporalreferidos FROM busquedatemporal";
		  $varTemp2=$base2->GetOne($sql);
		  $longitud = strlen($varTemp2);
		  if($longitud < 2){ $varTemp2=$varTemp2.'a'; }
		  $var22 = "%$varTemp2%"; 

*/
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


$script_body='onload="refrescarTablaCodigoBarra(1)"';	
		 	 
			 
$contenido.='<div class="hero-unit">
             <p>Recursos</p>
			<table width="100%"><tr><td align="center" width="100%">
			 Buscar :
			 <input type="text" class="required" name="var2temp" id="var2temp" size="20" value="'.$varTemp.'">
			 <button class="btn btn-primary" type="button" onclick="refrescarTablaCodigoBarra(1)"><i class="icon-search icon-white"></i> Buscar</button>
			</td >
			</tr></table>';			 		 
			 			 
$contenido.='<div id="examinador"></div>
             </div>';	


?>