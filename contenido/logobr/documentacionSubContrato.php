<?php 
//$base8->debug=true;
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

if(isset($_GET["id_get"])){ $id_get=$_GET["id_get"]; }
else { $id_get=$_POST["id_get"]; }	
if(isset($_GET["opcion"])){ $opcion=$_GET["opcion"]; }
else { $opcion=$_POST["opcion"]; } 
$tipo=$_POST["tipo"];
	 
if ($tipo == "insertar")
{ 

$documentos_nombre=$_POST['documentos_nombre'];
$documentos_fechasistema=date("Y-m-d");
$documento=$_FILES['documento']['name']; 
//$idUsuario=$_SESSION["datos_user"]["usuario_id"]; 
	//print 'dddd'.$documento;
   $extension= explode(".",$_FILES['documento']['name']);
   $extension=$extension[(sizeof($extension)-1)];
   if ( $extension == "doc" || $extension == "DOC" 
     || $extension == "xls" || $extension == "XLS" 
     || $extension == "ppt" || $extension == "PPT" 
     || $extension == "docx" || $extension == "DOCX" 
     || $extension == "xlsx" || $extension == "XLSX" 
     || $extension == "pptx" || $extension == "PPTX" 
     || $extension == "pdf" || $extension == "PDF"
     || $extension == "jpg" || $extension == "JPG"
     || $extension == "jpeg" || $extension == "JPEG"
     || $extension == "png" || $extension == "PNG"
     || $extension == "gif" || $extension == "GIF"){

     	$str = "abcdefghijklmnopqrstuvwxyz1234567890";
		$cadena = "";
		for($i=0;$i<7;$i++) {
		$cadena .= substr($str,rand(0,36),1);
		}

		  $_FILES['documento']['tmp_name']; //temporal
		  $nombre_documento = $_FILES['documento']['name'];
		  $_FILES['documento']['type'];
		  $nombre_final = $cadena.$documentos_fechasistema.$nombre_documento;
		  move_uploaded_file($_FILES['documento']['tmp_name'], $_SERVER["DOCUMENT_ROOT"]."/logistica/documentos/subcontratos/".$nombre_final);
		  $ruta_final=$_SERVER["DOCUMENT_ROOT"]."/logistica/documentos/subcontratos/".$nombre_final;


          $sql="INSERT INTO subcontratodocumentos (subcontratodocumentos_fecha, subcontratodocumentos_ruta, subcontratodocumentos_nombresistema, subcontratodocumentos_nombre, subcontrato_id) 
		        VALUES ('$documentos_fechasistema', '$ruta_final', '$nombre_final', '$documentos_nombre', '$id_get')";
          $base8->Execute($sql);
          //print $sql;
} //cierre if extension
} //cierre if opcion	

if ($tipo == "eliminar")
{ 
    $sql="DELETE FROM subcontratodocumentos WHERE subcontratodocumentos_id = ".$_POST["id_doc"]."";
	$base8->Execute($sql);
     //print $sql;
}

$sql=" SELECT 
		  subcontratodocumentos_id,
		  DATE_FORMAT(subcontratodocumentos_fecha,'%d-%m-%Y') as subcontratodocumentos_fecha,
		  subcontratodocumentos_ruta,
		  subcontratodocumentos_nombresistema,
		  subcontratodocumentos_nombre,
		  subcontrato_id
		FROM
		  `subcontratodocumentos`
		WHERE
		  subcontrato_id = $id_get";
	
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql); 
	 
if ($opcion == 1){ $tipo="insertar"; }
else{ $tipo="eliminar"; }
	 
$contenido.='<center>
             
             <form id="validacion" name="form1" method="post" action="administrador_ventanas.php?go=documentacionSubContrato" enctype="multipart/form-data">
			<table width="70%" border="0" cellpadding="1" cellspacing="1" align="center">
	         <tr>
	            <td width="25%" align="left"></td>
	            <td width="75%" align="left">
				<input name="tipo" type="hidden" value="'.$tipo.'" />
				<input name="id_get" type="hidden" value="'.$id_get.'" />
			    </td>
	         </tr>
	         <tr>
	            <td width="25%" align="left">Nombre *</td>
	            <td width="75%" align="left"><input name="documentos_nombre" type="text" class="required"/></td>
	         </tr>
			 <tr>
	            <td width="25%" align="left">Archivo*</td>
	            <td width="75%" align="left"><input name="documento" type="file" class="required" onKeyDown="return false" /></td>
	         </tr>
			
			 <tr>
					<td colspan="2"  align="center">
						<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Aceptar</button>
					</td>
			  </tr>
			  <tr>
					<td colspan="2"  align="left">
						<br><br>Antes de Subir el Archivo al Mantenedor, revisar : <br>1-El Formato del Archivo sea Valido (.doc, .xls, .pdf, etc).<br>
						2- El nombre del Archivo no puede tener caracteres extranos o espacios Intermedios.
					</td>
				  </tr>
			</table>
			</form>
			';
	 

$contenido.='<center>
             
             <table class="table table-bordered table-striped">
	         <tr>
	            <th width="40%" style="text-align: center">Nombre documento</th>
	            <th width="20%" style="text-align: center">Tipo</th>
				<th width="20%" style="text-align: center">Fecha</th>
				<th width="20%" style="text-align: center"></th>
	         </tr>';

foreach($results as $result){

$extension= explode(".",$result['subcontratodocumentos_nombresistema']);
$extension=$extension[(sizeof($extension)-1)];

if ( $extension == "doc" || $extension == "DOC" ){ $icono=IMAGENES_DIR."doc.png"; }
if ( $extension == "xls" || $extension == "XLS" ){ $icono=IMAGENES_DIR."xls.png"; }
if ( $extension == "ppt" || $extension == "PPT" ){ $icono=IMAGENES_DIR."ppt.png"; }
if ( $extension == "docx" || $extension == "DOCX" ){ $icono=IMAGENES_DIR."doc.png"; }
if ( $extension == "xlsx" || $extension == "XLSX" ){ $icono=IMAGENES_DIR."xls.png"; } 
if ( $extension == "pptx" || $extension == "PPTX" ){ $icono=IMAGENES_DIR."ppt.png"; } 
if ( $extension == "pdf" || $extension == "PDF" ){ $icono=IMAGENES_DIR."pdf.png"; }
if ( $extension == "jpg" || $extension == "JPG" ){ $icono=IMAGENES_DIR."foto.png"; }
if ( $extension == "jpeg" || $extension == "JPEG" ){ $icono=IMAGENES_DIR."foto.png"; }
if ( $extension == "png" || $extension == "PNG" ){ $icono=IMAGENES_DIR."foto.png"; }
if ( $extension == "gif" || $extension == "GIF"){ $icono=IMAGENES_DIR."foto.png"; }

$contenido.='<tr >
	            <td style="text-align: left">'.$result['subcontratodocumentos_nombre'].'</td>
	            <td style="text-align: center"><a href="documentos/subcontratos/'.$result['subcontratodocumentos_nombresistema'].'" target="_blank"><img src="'.$icono.'" border="0" width="25px" height="25px" /></a></td>
				<td style="text-align: center">'.$result['subcontratodocumentos_fecha'].'</td>
	            <td style="text-align: center">
				
				<form id="form4" action="administrador_ventanas.php?go=documentacionSubContrato" method=post >
				<input name="tipo" type="hidden" value="'.$tipo.'" />
				<input name="id_doc" type="hidden" value="'.$result['subcontratodocumentos_id'].'" />
				<input name="id_get" type="hidden" value="'.$id_get.'" />
				<input type="image" src="'.IMAGENES_DIR.'delete.png" width="25" height="25" border="0">
				</form>
				
				</td>
	         </tr>';

}			 

$contenido.='<tr height="25">
	            <td width="100%" style="text-align: center" colspan="4">Numeros de registros encontrados: '.$cuenta_registros.'</td>
	         </tr>
			 </table>';


?>