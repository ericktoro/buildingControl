<?php 
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
     
	 if (isset($_REQUEST['idCoprePeriodo']))
     {
          $idCoprePeriodo = $_REQUEST['idCoprePeriodo'];
         // print $ordenCompra;
     }		

?>	        <form id="validacion" name="form1" method="post" action="?go=operacionDocumentos" enctype="multipart/form-data">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">		     
              <tr height="25">
	            	<td width="25%" align="left">Archivo Pdf </td>
	            	<td width="75%" align="left"><input name="documento" type="file" class="required" onKeyDown="return false" value="'. $DocumentoR->documentos_version .'"/></td>
			  </tr>
			  <tr height="25">
	            	<td width="25%" align="left">Observacion </td>
	            	<td width="75%" align="left"><textarea cols="38" rows="5" name="observacion">
                      						     </textarea></td>
			  </tr>
			</table>

<?php 	
}
	
?>