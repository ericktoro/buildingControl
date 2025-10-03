<?PHP

//recuperacion de variables
$usuario_codigo = $_SESSION["datos_user"]["personal_usuariosistema"];


$personal_codigo = $_POST['personal_codigo'];
$proyecto_codigo = $_POST['proyecto_codigo'];

$evaluacion_fecha = date('Y-m-d');
$evaluacion_periodo = $_POST['evaluacion_periodo'];
$proveedor_id = $_POST['proveedor_id'];

////////////1/////////////

$input1 = $_POST["input1"];
$input2 = $_POST["input2"];
$input3 = $_POST["input3"];
$input4 = $_POST["input4"];
$input5 = $_POST["input5"];
$promedio1 = $_POST["promedio1"];
$ponderado1 = $_POST["ponderado1"];

////////////2/////////////

$input6 = $_POST["input6"];
$input7 = $_POST["input7"];
$input8 = $_POST["input8"];
$promedio2 = $_POST["promedio2"];
$ponderado2 = $_POST["ponderado2"];

////////////3/////////////

$input9 = $_POST["input9"];
$promedio3 = $_POST["promedio3"];
$ponderado3 = $_POST["ponderado3"];

////////////4/////////////

$input10 = $_POST["input10"];
$input11 = $_POST["input11"];

$promedio4 = $_POST["promedio4"];
$ponderado4 = $_POST["ponderado4"];

$ponderado11 = $_POST["ponderado11"];
$comentario11 = $_POST["comentario11"];

$ponderado12 = $_POST["ponderado12"];
$comentario12 = $_POST["comentario12"];

$ponderado13 = $_POST["ponderado13"];
$comentario13 = $_POST["comentario13"];

$ponderado14 = $_POST["ponderado14"];
$comentario14 = $_POST["comentario14"];

$ponderado15 = $_POST["ponderado15"];
$comentario15 = $_POST["comentario15"];

$ponderado16 = $_POST["ponderado16"];
$comentario16 = $_POST["comentario16"];

$ponderado17 = $_POST["ponderado17"];
$comentario17 = $_POST["comentario17"];

$ponderado18 = $_POST["ponderado18"];
$comentario18 = $_POST["comentario18"];

$ponderado19 = $_POST["ponderado19"];
$comentario19 = $_POST["comentario19"];

$ponderado20 = $_POST["ponderado20"];
$comentario20 = $_POST["comentario20"];

$ponderado21 = $_POST["ponderado21"];
$comentario21 = $_POST["comentario21"];

$ponderado22 = $_POST["ponderado22"];
$comentario22 = $_POST["comentario22"];

$ponderado23 = $_POST["ponderado23"];
$comentario23 = $_POST["comentario23"];

$ponderado24 = $_POST["ponderado24"];
$comentario24 = $_POST["comentario24"];

$ponderado25 = $_POST["ponderado25"];
$comentario25 = $_POST["comentario25"];

$ponderado26 = $_POST["ponderado26"];
$comentario26 = $_POST["comentario26"];

$ponderado27 = $_POST["ponderado27"];
$comentario27 = $_POST["comentario27"];

$ponderado28 = $_POST["ponderado28"];
$comentario28 = $_POST["comentario28"];

$ponderado29 = $_POST["ponderado29"];
$comentario29 = $_POST["comentario29"];

$ponderado30 = $_POST["ponderado30"];
$comentario30 = $_POST["comentario30"];

$ponderado31 = $_POST["ponderado31"];
$comentario31 = $_POST["comentario31"];

$ponderado32 = $_POST["ponderado32"];
$comentario32 = $_POST["comentario32"];

$ponderado33 = $_POST["ponderado33"];
$comentario33 = $_POST["comentario33"];

$ponderado34 = $_POST["ponderado34"];
$comentario34 = $_POST["comentario34"];

$ponderado35 = $_POST["ponderado35"];
$comentario35 = $_POST["comentario35"];

$ponderado36 = $_POST["ponderado36"];
$comentario36 = $_POST["comentario36"];

$ponderados1 = $_POST["ponderados1"];
$ponderados2 = $_POST["ponderados2"];
$ponderados3 = $_POST["ponderados3"];
$ponderados4 = $_POST["ponderados4"];
$ponderados5 = $_POST["ponderados5"];
$ponderados6 = $_POST["ponderados6"];
$ponderados7 = $_POST["ponderados7"];

$promedio1 = $_POST["promedio1"];
$promedio2 = $_POST["promedio2"];
$promedio3 = $_POST["promedio3"];
$promedio4 = $_POST["promedio4"];
$promedio5 = $_POST["promedio5"];
$promedio6 = $_POST["promedio6"];
$promedio7 = $_POST["promedio7"];

$comentario = $_POST["comentario"];

 $sql="INSERT INTO evaluacion (usuario_codigo, proyecto_codigo, proveedor_codigo, evaluacionproveedor_fecha, evaluacionproveedor_perido
							   nota1, nota2, nota3, nota4, nota5, nota6, 
							   nota7, nota8, nota9, nota10, nota11, nota12,
							   promedio1, promedio2, promedio3, promedio4, promedio5, 
							   ponderado1, ponderado2, ponderado3, ponderado4, ponderado5, 
							   notafinal, comentario )   
  
        VALUES 				  ('$usuario_codigo', $personal_codigo, $proyecto_codigo, $area_codigo, '$evaluacion_fecha', 
							   '$evaluacion_periodo', $cargos_codigo, $motivo_codigo, '$ponderado1', '$comentario1', '$ponderado2', '$comentario2', 
							   '$ponderado3', '$comentario3', '$ponderado4', '$comentario4', '$ponderado5', '$comentario5',
							   '$ponderado6', '$comentario6', '$ponderado7', '$comentario7', '$ponderado8', '$comentario8',
							   '$ponderado9', '$comentario9', '$ponderado10', '$comentario10', '$ponderado11', '$comentario11',
							   '$ponderado12', '$comentario12', '$ponderado13', '$comentario13', '$ponderado14', '$comentario14',
							   '$ponderado15', '$comentario15', '$ponderado16', '$comentario16', '$ponderado17', '$comentario17',
							   '$ponderado18', '$comentario18', '$ponderado19', '$comentario19', '$ponderado20', '$comentario20',
							   '$ponderado21', '$comentario21', '$ponderado22', '$comentario22', '$ponderado23', '$comentario23',
							   '$ponderado24', '$comentario24', '$ponderado25', '$comentario25', '$ponderado26', '$comentario26',
							   '$ponderado27', '$comentario27', '$ponderado28', '$comentario28', '$ponderado29', '$comentario29',
							   '$ponderado30', '$comentario30', '$ponderado31', '$comentario31', '$ponderado32', '$comentario32',
							   '$ponderado33', '$comentario33', '$ponderado34', '$comentario34', '$ponderado35', '$comentario35',
							   '$ponderado36', '$comentario36', '$ponderados1', '$ponderados2', '$ponderados3', '$ponderados4', '$ponderados5', 
							   '$ponderados6', '$ponderados7', '$promedio1', '$promedio2', '$promedio3', '$promedio4', '$promedio5', '$promedio6', '$promedio7', '$comentario')";
  $base12->Execute($sql);
  //  header("Location: ?go=proveedores");

  $sql="SELECT MAX(evaluacion_codigo) FROM evaluacion";
  $evaluacion_codigo=$base12->GetOne($sql);

  $script_body='onload="ventana(1,'.$evaluacion_codigo.')"';	

?>