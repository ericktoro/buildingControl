<?php 

$idCoprePeriodo=$_GET['idCoprePeriodo'];
$idCoprePeriodo2=$_GET['idCoprePeriodo2'];

$fechaActual=date('Y-m-d');
$idProyecto=$_COOKIE['Obra'];

     $sql="SELECT MAX(copreqperiodo_id) FROM copreqcerrado WHERE proyecto_id = $idProyecto ";
	 $idMaxPeriodo = $base8->GetOne($sql);

if ($_POST['opcion']=="upload")
{ 
	
$idProyecto=$_COOKIE['Obra'];	
$copreqperiodo_id=$_POST['idCoprePeriodo'];
$copreqperiodo_id2=$_POST['idCoprePeriodo2'];
$observacion=$_POST['observacion'];
$documento=$_FILES['documento']['name'];
$fechaCierre=date('Y-m-d H:m:i');
$periodoAbrir=$_POST['periodoAbrir'];

   $extension= explode(".",$_FILES['documento']['name']);
   $extension=$extension[(sizeof($extension)-1)];
  // print 'dddd'.$periodoAbrir;
   
     if ( $extension == "pdf" || $extension == "PDF"){
          
		  $_FILES['documento']['tmp_name']; //temporal
		  $nombre_documento = $_FILES['documento']['name'];
		  
		  
		    list($string1,$string2) = explode(".",$_FILES['documento']['name']);
		  
		    $str = "123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
			//$nombre_documento = "";
			for($i=0;$i<10;$i++) {
			$nombre_documentoTemp.= substr($str,rand(0,34),1);
			}
		    $nombre_documento =$nombre_documentoTemp.'.'.$extension;		  
		  
		  
		  $_FILES['documento']['type'];
		 // $nombre_final = $fechaActual.$idProyecto.$nombre_documento;
		  $nombre_final = $nombre_documento;
		  
		  copy ($_FILES['documento']['tmp_name'], $_SERVER["DOCUMENT_ROOT"]."/logistica/informesCopre/".$nombre_final);
		  $ruta_final=$_SERVER["DOCUMENT_ROOT"]."/logistica/informesCopre/".$nombre_final;
         // print $ruta_final;
		  $sql="INSERT INTO copreqcerrado (copreqperiodo_id, proyecto_id, copreqcerrado_observacion, copreqcerrado_fecha, copreqcerrado_pdf, copreqcerrado_nombresistema, copreqcerrado_ruta) 
		        VALUES ($copreqperiodo_id, $idProyecto, '$observacion', '$fechaCierre', '$documento', '$nombre_final', '$ruta_final')";
		  $base8->Execute($sql);
		  //print $sql;
		  $sql="SELECT MAX(copreqcerrado_id) FROM copreqcerrado";
		  $idCopreCierre = $base8->GetOne($sql);
		  
		  
		  $sql= "SELECT pe.periodo_codigo 
		  		 FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) 
				 WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
		  $periodoActivo =$base8->GetRow($sql);

		  $sql= "UPDATE
				  `periodoproyecto`
				SET `periodoproyecto`.periodoproyecto_estado = 'C'
				WHERE
				  `periodoproyecto`.periodo_codigo = '".$periodoActivo['periodo_codigo']."' AND 
				  `periodoproyecto`.obra_codigo = $idProyecto AND 
				  `periodoproyecto`.periodoproyecto_estado = 'A'";
		  $base8->Execute($sql);
		  
		  if($periodoAbrir == 1){
			  
			  $sql= "INSERT INTO `periodoproyecto`(periodo_codigo, periodoproyecto_estado, obra_codigo)
					 VALUES('".date('m-Y')."', 'A', $idProyecto)";
		      $base8->Execute($sql);
			 // print $sql;
			  }
		  
		  include('copreCierreIncluido.php');		  
		  		  
     }
     
     $contenido='<fieldset> 
			<legend>Cerrar Copre</legend>
			<form id="validacion" name="form1" method="post" action="administrador_ventanas.php?go=copreCierre" enctype="multipart/form-data">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">		     
              <tr height="25">
	            	<td width="100%" align="center">Copre Cerrado</td>
			  </tr>
			</table>
			</form>
			</fieldset>';

}

if($idCoprePeriodo > $idMaxPeriodo){

if($_POST['opcion']!="upload" ){
//$script_body='onload="refrescarTablaCierreCopre('.$idCoprePeriodo.')"';	

$contenido='<fieldset> 
			<legend>Cerrar Copre</legend>
			<form id="validacion" name="form1" method="post" action="administrador_ventanas.php?go=copreCierre" enctype="multipart/form-data">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">		     
              <tr height="25">
                    <input name="idCoprePeriodo" type="hidden" value="'.$idCoprePeriodo.'"/>
                    <input name="idCoprePeriodo2" type="hidden" value="'.$idCoprePeriodo2.'"/>
                    <input name="opcion" type="hidden" value="upload" />
	            	<td width="25%" align="left">Archivo Pdf </td>
	            	<td width="75%" align="left"><input name="documento" type="file" class="required" onKeyDown="return false" value="'. $DocumentoR->documentos_version .'"/></td>
			  </tr>
			  <tr height="25">
	            	<td width="25%" align="left">Observacion </td>
	            	<td width="75%" align="left"><textarea cols="38" rows="5" name="observacion">
                      						     </textarea></td>
			  </tr>
			  <tr height="25">
	            	<td width="25%" align="left">Abrir Siguiente Periodo ? </td>
	            	<td width="75%" align="left"><select name"periodoAbrir">
													<option value="1">SI</option>
													<option value="2" selected="selected">NO</option>
												 </select>
					
					</td>
			  </tr>
			   <tr height="25">
	            	<td width="100%" align="center" colspan="2"><input name="enviar" type="submit" class="boton" value="Enviar"/>
	            	</td>
			  </tr>
			</table>
			</form>
			</fieldset>';
}
}

else{
	
	 $contenido='<fieldset> 
			<legend>Cerrar Copre</legend>
			<form id="validacion" name="form1" method="post" action="administrador_ventanas.php?go=copreCierre" enctype="multipart/form-data">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">		     
              <tr height="25">
	            	<td width="100%" align="center">Copre Cerrado</td>
			  </tr>
			</table>
			</form>
			</fieldset>';
	
}

?>