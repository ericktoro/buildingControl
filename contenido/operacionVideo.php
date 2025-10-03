<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

$video_nombre=$_POST["video_nombre"];
$start_date=$_POST["start_date"];
$documento=$_FILES['documento']['name']; 

//creacion objeto active record
//$base10->debug=true;

if($operacion=="Guardar"){
	
		
	        $extension= explode(".",$_FILES['documento']['name']);
		    $extension=$extension[(sizeof($extension)-1)];
			
			$str = "123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
			//$nombre_documento = "";
			for($i=0;$i<15;$i++) {
			$nombre_documentoTemp.= substr($str,rand(0,34),1);
			}
			
			$nombre_documento =$nombre_documentoTemp.'.'.$extension;
			
			
		    $_FILES['documento']['type'];
		  $nombre_final = $nombre_documento;
		   copy ($_FILES['documento']['tmp_name'], $_SERVER["DOCUMENT_ROOT"].DIR."videotutoriales/".$nombre_final);
		   $ruta_final=$_SERVER["DOCUMENT_ROOT"].DIR."videotutoriales/".$nombre_final;	
		  
		   
		  

			$sql="INSERT INTO videos (video_nombre, video_fecha, video_ruta, video_nombrefinal, usuario_codigo)
				  VALUES ('$video_nombre', '$start_date', '$ruta_final', '$nombre_final', '$nombreUsuario')";	
			$sql=$base2->Execute($sql);
			
			
			
		 
		    
		 


}

$fechaActual=date("Y-m-d");


 /*    

      if(isset($_FILES[video])){ 
//$pumit  = rand(1,50);md5($pumit); 
$to = $_POST["arts"]; 
$video = $_FILES['video']['tmp_name']. $_FILES['archivito']['name'] ; 
$imagenes=(exec("ffmpeg -i ".$video."  ".$to.".flv  2>&1",$output)); 
echo $imagenes."<br>"; 
 
foreach($output as $item){ 
   echo $item; 
}} else {echo "Selecciona tu video";} 

*/

///////////////////////////////////// Opciones ////////////////////////////////////
//if ($opcion=="nuevo"){
    $titulo="Ingreso de ";
//}	

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<center>
             <div STYLE="width:500px">
			 <form id="validacion" name="form1" method="post" action="?go=operacionVideo" enctype="multipart/form-data" >
             <fieldset>
             <legend>'.$titulo.' Video</legend>
	         <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	        
			 <tr>
	            <td width="50%" align="left">Nombre *</td>
	            <td width="50%" align="left">
			    <input name="video_nombre" id="video_nombre" type="text" class="required"/></td>
	         </tr>
	         <tr>
	            <td  align="left">Video *</td>
	            <td  align="left">
			    <input type="file" name="documento" onKeyDown="return false" class="required"/></td>
	         </tr>
			  <tr>
	            <td align="left">Fecha *</td>
	            <td align="left">
			    <input name="start_date" id="start_date"  onkeydown="return false" value="'.$fechaActual.'" class="required"/></td>
	         </tr>
		     <tr>
	            <td  >&nbsp;</td>
	            <td >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">Los Campos con (*) son Obligatorios</td>
	         </tr>
	         <tr>
	            <td >&nbsp;</td>
	            <td  >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">

    					<input type="submit" value="Guardar"  />
			    	    <input name="operacion" type="hidden"  value="Guardar" />
	            		<input type="button" name="Submit2" value="Salir" onClick="javascript:history.go(-1);" />
		
				</td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	         </fieldset>
			 </form>
	         </div>';
  
/////////////////////////////////////////////////////////////////////////////////////////////




?>