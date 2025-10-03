<?

function buscarBase($baseNum)
{

	//clase base de datos
	require_once($_SERVER["DOCUMENT_ROOT"].'/logistica/lib/adodb/adodb.inc.php');
	require_once($_SERVER["DOCUMENT_ROOT"].'/logistica/lib/adodb/adodb-active-record.inc.php');
	$server= 'localhost'; 
	$user = 'persever_php'; 
	$password = '33223322'; 
	
	if($baseNum == 1) $database = $prefijo.'innet';  
	if($baseNum == 2) $database = $prefijo.'LOGABA';
	if($baseNum == 3) $database = $prefijo.'remuneracion';  
	if($baseNum == 4) $database = $prefijo.'LOGPRE';
	if($baseNum == 5) $database = $prefijo.'chat';
	if($baseNum == 6) $database = $prefijo.'GESPRO';
	if($baseNum == 7) $database = $prefijo.'LOGOBR';
	if($baseNum == 8) $database = $prefijo.'logistica';
	if($baseNum == 9) $database = $prefijo.'finanzas';
	if($baseNum == 10) $database = $prefijo.'lambda';
	
	$dbdriver='mysqlt';
	//creacion de objeto adodb para conectarme a mysql
	$base = ADONewConnection($dbdriver); 	
	$base->Connect($server, $user, $password, $database);
	return $base;
}


function periodo_tramo(){

    $conector = buscarBase(6);

	$sql ="SELECT tramo_id
		   FROM proyecto
		   WHERE proyecto_codigo = ".$_COOKIE['Obra'];
	$tramo= $conector->GetOne($sql);
	return $tramo;
} 

function periodo_desde($periodo)
{
	$tramo_id=periodo_tramo();
	$conector = buscarBase(3);

	$sql="SELECT * FROM tramo WHERE tramo_id = '$tramo_id'";
	$results= $conector->GetRow($sql);

	$tramo_mesini=$results['tramo_mesini'];
	$tramo_diaini=$results['tramo_diaini'];
	$tramo_mester=$results['tramo_mester'];
	$tramo_diater=$results['tramo_diater'];
	
	$ano=substr($periodo,3,4);
	$mes=intval(substr($periodo,0,2));
	if (intval($mes+($tramo_mesini))<=0){
		$mes=12+$mes;
		$ano=$ano-1;
	}
	
	$mes=str_pad(intval($mes+($tramo_mesini)),2,'0',STR_PAD_LEFT );	
	$dato=$ano.$mes.str_pad(intval($tramo_diaini),2,'0',STR_PAD_LEFT );;
	return $dato;
}

function periodo_hasta($periodo)
{
	$tramo_id=periodo_tramo();
	$conector = buscarBase(3);

	$sql="SELECT * FROM tramo WHERE tramo_id = '$tramo_id'";
	$results= $conector->GetRow($sql);

	$tramo_mesini=$results['tramo_mesini'];
	$tramo_diaini=$results['tramo_diaini'];
	$tramo_mester=$results['tramo_mester'];
	$tramo_diater=$results['tramo_diater'];	

	$ano=substr($periodo,3,4);
	$mes=intval(substr($periodo,0,2));
	if (intval($mes+($tramo_mester))<=0){
		$mes=12+$mes;
		$ano=$ano-1;
	}
	
	$mes=str_pad(intval($mes+($tramo_mester)),2,'0',STR_PAD_LEFT );
    $dato=$ano.$mes.str_pad(intval($tramo_diater),2,'0',STR_PAD_LEFT );
    return $dato;
}

function nombrePersonal($nif,$proyecto){

     $conector = buscarBase(3);

     $sql=" SELECT 
			  CONCAT(".$prefijo."remuneracion.personal.personal_apaterno, ' ', ".$prefijo."remuneracion.personal.personal_amaterno, ' ', ".$prefijo."remuneracion.personal.personal_nombre) AS nombre
			FROM
			  `".$prefijo."remuneracion`.`personal`
			  INNER JOIN `".$prefijo."remuneracion`.`altabaja` ON (`".$prefijo."remuneracion`.`personal`.personal_codigo = `".$prefijo."remuneracion`.`altabaja`.personal_codigo)
			WHERE
			  `".$prefijo."remuneracion`.`altabaja`.personal_nif = $nif AND 
			  `".$prefijo."remuneracion`.`altabaja`.proyecto_codigo = $proyecto";
     $nombre= $conector->GetOne($sql);
	 return $nombre;
}

function nombrePersonalSup($nif,$proyecto){

     $conector = buscarBase(3);

     $sql=" SELECT 
  CONCAT(".$prefijo."remuneracion.personal.personal_apaterno, ' ', ".$prefijo."remuneracion.personal.personal_amaterno, ' ', ".$prefijo."remuneracion.personal.personal_nombre) AS nombre
FROM
  ".$prefijo."remuneracion.personal
  INNER JOIN ".$prefijo."remuneracion.altabaja ON (".$prefijo."remuneracion.personal.personal_codigo = ".$prefijo."remuneracion.altabaja.personal_codigo)
  INNER JOIN altabajaproyecto ON (".$prefijo."remuneracion.altabaja.altabaja_folio = altabajaproyecto.altabaja_folio)
WHERE
  ".$prefijo."remuneracion.altabaja.personal_nif = $nif AND 
  altabajaproyecto.proyecto_codigo = $proyecto
GROUP BY 
  CONCAT(".$prefijo."remuneracion.personal.personal_apaterno, ' ', ".$prefijo."remuneracion.personal.personal_amaterno, ' ', ".$prefijo."remuneracion.personal.personal_nombre)";
     $nombre= $conector->GetOne($sql);
	 return $nombre;
}

function nombreCargo($nif,$proyecto){

     $conector = buscarBase(3);

     $sql=" SELECT 
			  `".$prefijo."remuneracion`.`cargos`.cargos_nombre
			FROM
			  `".$prefijo."remuneracion`.`cargos`
			  INNER JOIN `".$prefijo."remuneracion`.`altabaja` ON (`".$prefijo."remuneracion`.`cargos`.cargos_codigo = `".$prefijo."remuneracion`.`altabaja`.cargos_codigo)
			WHERE
			  `".$prefijo."remuneracion`.`altabaja`.personal_nif = $nif AND 
			  `".$prefijo."remuneracion`.`altabaja`.proyecto_codigo = $proyecto";
     $nombre= $conector->GetOne($sql);
	 return $nombre;
}

function nombreCargoSup($nif,$proyecto){

     $conector = buscarBase(3);

     $sql=" SELECT 
			  ".$prefijo."remuneracion.cargos.cargos_nombre
			FROM
			  ".$prefijo."remuneracion.cargos
			  INNER JOIN ".$prefijo."remuneracion.altabaja ON (".$prefijo."remuneracion.cargos.cargos_codigo = ".$prefijo."remuneracion.altabaja.cargos_codigo)
			  INNER JOIN altabajaproyecto ON (".$prefijo."remuneracion.altabaja.altabaja_folio = altabajaproyecto.altabaja_folio)
			WHERE
			  ".$prefijo."remuneracion.altabaja.personal_nif = $nif AND 
			  altabajaproyecto.proyecto_codigo = $proyecto 
			GROUP BY 
			  ".$prefijo."remuneracion.cargos.cargos_nombre";
     $nombre= $conector->GetOne($sql);
	 return $nombre;
}


?>
