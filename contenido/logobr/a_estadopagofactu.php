<?PHP
//$base8->debug=true;
include("../../lib/config.php");



//////////////////////////////////////CARGAR PLANILLA ///////////////////////////////////////////
$target_path = "../../tmp/";
$target_path = $target_path . basename( $_FILES['planilla']['name']);  

if( $_FILES['planilla']['tmp_name'] ){ 
		if(move_uploaded_file($_FILES['planilla']['tmp_name'], $target_path)) {
		     		//$archivoCSV=basename( $_FILES['planilla']['name']);
		     		$archivoCSV=$target_path;
					$numeroFila=1;	
					$handle = fopen($archivoCSV, "r");
					while (!feof($handle)) {
				    	$line = stream_get_line($handle, 1000000, "\n");
						$lineas[$numeroFila++]=$line;
					}	
					    for ($i=1;$i<=(sizeof($lineas));$i++){
							
								  list($factura,$eepp) = explode(";",$lineas[$i]);

								  
								  $movimientosRemunera[$i]["factura"] = $factura;
								  $movimientosRemunera[$i]["eepp"] = $eepp;
								 				  
								  							  		

										$sql=" UPDATE
												  estadopagoF
												SET
												  estadopagoF.estadopago_factura = ".$movimientosRemunera[$i]["factura"]."
												WHERE
												  estadopagoF.estadopago_transaccion = ".$movimientosRemunera[$i]["eepp"]."";
                                    
                                       $base8->Execute($sql);
									   print '<br>'.$sql.';';

								 
																
								
					    }		
										    		   	
		} 									
												
												
										
		
	
		
		unlink($archivoCSV);
}


$contenido='
			<div class="well well-small">
			            	<b>Importacion de Variables</b>
			       		 </div><br>
			<center><form action="" method="post" name="form" enctype="multipart/form-data">
						Archivo: <input type="file" name="planilla"><br /><br>
			<button type="button" class="btn btn-primary" name="operacion" value="" onclick="javascript:document.form.submit()"/><i class="icon-ok icon-white"></i>&nbsp;Subir Archivo</button>
			</form></center>';

print $contenido;
		
	
	
	
			
			
			
?>