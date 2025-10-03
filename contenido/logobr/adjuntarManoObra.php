<?

$nombreArchivo = basename($_FILES["archivo"]['name']);
$idProyecto = $_COOKIE['Obra'];

$extension = explode('.',$nombreArchivo);
$extension = $extension[1];
//$idProyecto = 70; //Para pruebas
if($nombreArchivo!=""){
	$rutaArchivo ="TMP-".basename($_FILES['archivo']['name']);
	if($extension == 'xls' || $extension == 'xlsx'){
		if(move_uploaded_file($_FILES['archivo']['tmp_name'],RUTA_REPOSITORIO.$rutaArchivo)) {					
			//print "El archivo se guardó <br>";
			$archivoExcel = RUTA_REPOSITORIO.$rutaArchivo;
			if(is_readable($archivoExcel)){
					
				$inputFileName = $archivoExcel;
				try{
					$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
					
					$sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
					$contador = "1";
					$fecha = $sheetData[2]['C'];
					$sql='SELECT * FROM manoobra WHERE manoobra.proyecto_codigo = '.$idProyecto.' AND Date_format(manoobra.manoobra_fecha,"%m-%Y") = "'.$fecha.'" GROUP BY personal_codigo';
					$result = $base8->GetArray($sql);
					//print_r($result);
					$sql='TRUNCATE TABLE manoobraexcel';
					if($base8->Execute($sql)){
						foreach ($sheetData as $celda) {
							if($contador == 1){
								if($celda['A']!="RUT" || $celda['B']!="COSTO EMPRESA" || $celda['C']!="PERIODO"){
									$mensaje= "No se logró procesar el archivo $nombreArchivo debido a que no posee la estructura correcta.
									 <br> Verifique que el archivo posea los títulos 'RUT', 'COSTO EMPRESA' y 'PERIODO'.";
									 $alert = 'danger';
									 break;
								}
							}else{
								// Valida que el RUT y MONTO sena numéricos, que la fecha contenga un guión (-) y que sea de 7 caracteres
								if(is_numeric($celda['A']) && is_numeric($celda['B']) && strpos($celda['C'], '-') && strlen($celda['C']) == 7){
									$sql='SELECT manoobra.manoobra_id
										FROM manoobra
										WHERE manoobra.proyecto_codigo = '.$idProyecto.' AND
										manoobra.personal_codigo = '.$celda['A'].' AND
										Date_format(manoobra.manoobra_fecha,"%m-%Y") = "'.$fecha.'"';
									$resultCelda = $base8->GetArray($sql);
									$monto = $celda['B'] / sizeof($resultCelda);
									$monto = round($monto);
									if(sizeof($resultCelda) > 0){
										foreach ($resultCelda as $celda) {
											$sql='UPDATE manoobra SET manoobra.manoobra_valor = "'.$monto.'" WHERE manoobra.manoobra_id = "'.$celda['manoobra_id'].'"';
											if($base8->Execute($sql)!==FALSE){
												$sql='INSERT INTO manoobraexcel
													 (manoobraexcel_rut, manoobraexcel_costoempresa, manoobraexcel_periodo, manoobraexcel_estado) 
													values
													 ("'.$celda['A'].'","'.$monto.'","'.$celda['C'].'","0")';	
												$arrayArchivo[] = $celda['manoobra_id'];
											}else{
												$mensaje = 'Ocurrió un error interno al momento de realizar la actualización en la tabla "manoobra". <br> Error: '.$base8->ErrorMsg();
												$alert = 'danger';
											}
										}
									}else{
										$sql='INSERT INTO manoobraexcel
											 (manoobraexcel_rut, manoobraexcel_costoempresa, manoobraexcel_periodo, manoobraexcel_estado) 
											values
											 ("'.$celda['A'].'","'.$monto.'","'.$celda['C'].'","1")';
									}
								}else{
									$sql='INSERT INTO manoobraexcel
											 (manoobraexcel_rut, manoobraexcel_costoempresa, manoobraexcel_periodo, manoobraexcel_estado) 
											values
											 ("'.$celda['A'].'","'.$monto.'","'.$celda['C'].'","3")';
								}	
								$procesoExitoso = 1;											
							}
							$contador++;
							if($base8->Execute($sql)===FALSE){
								$mensaje = 'Ocurrió un error interno al momento de realizar la actualización en la tabla "manoobraexcel". <br> Error: '.$base8->ErrorMsg();
								$alert = 'danger';
							}	
						}
						//print_r($result); print "<br><br>";
					//	print_r($arrayArchivo);	
						$cont = 0;	
						foreach ($result as $arrayTabla) {
							foreach ($arrayArchivo as $idArchivo) {
								if($arrayTabla['manoobra_id'] == $idArchivo){
									unset($result[$cont]);
									//print $arrayTabla['manoobra_id']."-".$idArchivo."<br>";
								}
							}
							$cont++;
						}
						//print_r($result);
						foreach ($result as $campo) {
							$sql='INSERT INTO manoobraexcel
								 (manoobraexcel_rut, manoobraexcel_costoempresa, manoobraexcel_periodo, manoobraexcel_estado) 
								values
								 ("'.$campo['personal_codigo'].'","'.round($campo['manoobra_valor']).'","'.$campo['manoobra_fecha'].'","2")';
						 	if($base8->Execute($sql)===FALSE){
								$mensaje = 'Ocurrió un error interno al momento de realizar la actualización en la tabla "manoobraexcel". <br> Error: '.$base8->ErrorMsg();
								$alert = 'danger';
							}
						}
					}else{
						$mensaje = 'Ocurrió un error interno al momento de vacial la tabla de "manoobraexcel". <br> Error: '.$base8->ErrorMsg();
						$alert = 'danger';
					}
				}catch(Exception $e) {
					$mensaje = 'Error al cargar el archivo "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage();
					$alert = 'danger';
				}
			}else{
				$mensaje = "El archivo no pudo ser leido por el sistema.";
				$alert = 'danger';
			}
		}else{
			$mensaje = "El archivo no logró ser tomado por el sistema.";
			$alert = 'danger';
		}
	}else{
		$mensaje = "El archivo ingresado no es el permitido, solo se permiten archivos Excel.";
		$alert = 'warning';
	}
	unlink($archivoExcel);	
}else{
	$mensaje = "El archivo no logró ser adjuntado debido a un error interno en el servidor.";
	$alert = 'danger';
}
$_SESSION['alertManoObra'] = $alert;
$_SESSION['mensajeManoObra'] = $mensaje;	
$_SESSION['procesoExcel'] = $procesoExitoso;
header('Location:administrador.php?go=reprocesoManoObra');
?>