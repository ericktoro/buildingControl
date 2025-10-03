<?

$sql='SELECT * from manoobraexcel where manoobraexcel_estado != 0';
$resultado = $base8->GetArray($sql);

//print json_encode(print_r($resultado));

if(sizeof($resultado)>0){
	$tabla ='<center>
				<div style="width: 40%">
					<table class="table table-bordered table-striped">
						<tr>
							<th style="text-align: center">RUT</th>
							<th style="text-align: center">Costo Empresa</th>
							<th style="text-align: center">Período</th>
							<th style="text-align: center">Detalle del Error</th>
						</tr>';
						foreach ($resultado as $result){
							
							if($result['manoobraexcel_estado'] == 1){
								$mensaje = 'El personal no se encuentra registrado en el sistema.';
								$estiloTr = '';
							}else if($result['manoobraexcel_estado'] == 2){
								$mensaje = 'No se encontró al personal en el archivo adjunto.';
							}
	$tabla.='			<tr>
							<td style="text-align: center">'.$result['manoobraexcel_rut'].'</td>
							<td style="text-align: center">'.$result['manoobraexcel_costoempresa'].'</td>
							<td style="text-align: center">'.$result['manoobraexcel_periodo'].'</td>
							<td style="text-align: center">'.$mensaje.'</td>
						</tr>';
						}
	$tabla.='			<tr>
    						<th colspan="4" style="text-align: center">Errores presentados : '.sizeof($resultado).'</td>
    					</tr>
					</table>
				</div>
			 </center>,';
	print $tabla;
}else{
	$alert='success';
	$mensaje='Los datos fueron cargados en el sistema sin errores.';
	print json_encode(print $alert.'-'.$mensaje.',');
}

?>