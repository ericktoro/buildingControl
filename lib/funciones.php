<?
//cuenta los dias entre dos fechas
function diferencia_fecha($date1, $date2)
{  $date1=substr($date1,0,10);
	$date2=substr($date2,0,10);
    if (!is_integer($date1)) $date1 = strtotime($date1);
    if (!is_integer($date2)) $date2 = strtotime($date2);
     
	 if (($date1 - $date2)<0){
	 $dif=0;
	 }else{
	 $dif=($date1 - $date2);
	 }
	 
	return floor(abs($dif) / 60 / 60 / 24);
} 


function diferenciaDias($inicio, $fin)
{
   $inicio = strtotime($inicio);
   $fin = strtotime($fin);
   $dif = $fin - $inicio;
   $diasFalt = (( ( $dif / 60 ) / 60 ) / 24);
   return ceil($diasFalt+1);
}

function fechaNumero($tipo,$fecha)
{
   $fecha= strtotime($fecha);
   if($tipo == 1){ return number_format(date("d",$fecha),0); }
   if($tipo == 2){ return number_format(date("m",$fecha),0); }
   if($tipo == 3){ return number_format(date("Y",$fecha),0); }
}

function sumarFecha($tipo,$fecha,$cantidad)
{
if($tipo == 1){ return date('Y-m-d', strtotime($fecha." + ".$cantidad." DAY")); }
if($tipo == 2){ return date('Y-m-d', strtotime($fecha." + ".$cantidad." MONTH")); }
if($tipo == 3){ return date('Y-m-d', strtotime($fecha." + ".$cantidad." YEAR")); }
}


///Quita decimales
function redondearNumero($numero){
return floor($numero);
}

function formatoNumero($numero){
return number_format(floor($numero) ,0, "," ,".");
}
function formatoNumero2($numero,$num){
return number_format($numero ,$num, "," ,".");
}


function costodiario_cargo($cargo)
{

//$link = conecta(3);

// TRAE ULTIMO PERIODO CERRADO
$sql="SELECT periodoproyecto.periodo_codigo, periodo.periodo_orden FROM periodoproyecto 
  	  INNER JOIN periodo ON (periodoproyecto.periodo_codigo = periodo.periodo_codigo) 
	  WHERE periodoproyecto.periodoproyecto_estado = 'C' ORDER BY periodo.periodo_orden DESC LIMIT 1";
$personal=$base3->GetRow($sql);

// COMIENZO DE RECOLECCION DE DATOS

$sql="SELECT
(

 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'H022' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )-
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'H017' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )-
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'H018' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )-
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'F100' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )-
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'D003' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )-
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'D008' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )-
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'D010' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )

)
/
(
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'P004' AND variableperiodo.periodo_codigo = '".$personal[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
)";

$personal=$base3->GetRow($sql);

return $personal[0];

}

function leysocialdiario_cargo($cargo)
{
$link = conecta(3);

// TRAE ULTIMO PERIODO CERRADO
$sql="SELECT 
  `periodoproyecto`.periodo_codigo,
  `periodo`.periodo_orden
FROM
  `periodoproyecto`
  INNER JOIN `periodo` ON (`periodoproyecto`.periodo_codigo = `periodo`.periodo_codigo)
WHERE
  `periodoproyecto`.periodoproyecto_estado = 'C'
ORDER BY
  `periodo`.periodo_orden DESC
  LIMIT 1";
$per_q = mysql_query($sql);
$per_d = mysql_fetch_row($per_q);

// COMIENZO DE RECOLECCION DE DATOS

$sql="SELECT
(
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'D003' AND variableperiodo.periodo_codigo = '".$per_d[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )+
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'D008' AND variableperiodo.periodo_codigo = '".$per_d[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )+
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'D010' AND variableperiodo.periodo_codigo = '".$per_d[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )+
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'P021' AND variableperiodo.periodo_codigo = '".$per_d[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 )+
 (
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0)*0.0231 FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'H013' AND variableperiodo.periodo_codigo = '".$per_d[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
 ) 
 

)
/
(
  SELECT COALESCE(SUM(variableperiodo.variableperiodo_valor),0) FROM variableperiodo
  INNER JOIN altabaja ON (variableperiodo.personal_codigo = altabaja.personal_nif) AND (variableperiodo.proyecto_codigo = altabaja.proyecto_codigo)
  WHERE variableperiodo.variable_codigo = 'P004' AND variableperiodo.periodo_codigo = '".$per_d[0]."' AND altabaja.cargos_codigo = ".$cargo." AND variableperiodo.variableperiodo_valor > 0
)";
  
$dat_q = mysql_query($sql);
$dat_d = mysql_fetch_row($dat_q);

return $dat_d[0];
}
/*
function obtienecargo($usuario)
{
 $sql="SELECT altabaja.cargos_codigo FROM altabaja, personal WHERE personal.personal_usuariosistema = '".$usuario."' and 
 personal.personal_codigo = altabaja.personal_codigo and 
 altabaja.personal_ingreso <= DATE_FORMAT(NOW(),'%Y-%m-%d') and altabaja.personal_egreso>=DATE_FORMAT(NOW(),'%Y-%m-%d')";
 $personal=$base3->GetOne($sql);  
  return $personal;  
}
*/

 function salFis($recurso,$proyecto,$fecha){
   $sql="SELECT

SUM(  if(tipomovimiento.tipomovimiento_es='S',movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1,movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS suma
FROM
  movimientobodega
  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
WHERE
  movimientobodegadetalle.recurso_id = $recurso AND
  movimientobodega.movimientobodega_fecha<='$fecha' AND
  movimientobodega.proyecto_id=$proyecto";
$dat_q = mysql_query($sql);
$dat_d = mysql_fetch_row($dat_q);

return $dat_d[0];
 
}

 function salMon($recurso,$proyecto,$fecha){
  $sql="SELECT

SUM(  if(tipomovimiento.tipomovimiento_es='S',(movimientobodegadetalle.movimientobodegadetalle_cantidadbase*movimientobodegadetalle.movimientobodegadetalle_punitario )*-1,movimientobodegadetalle.movimientobodegadetalle_cantidadbase*movimientobodegadetalle.movimientobodegadetalle_punitario)) AS suma
FROM
  movimientobodega
  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
WHERE
  movimientobodegadetalle.recurso_id = $recurso AND
  movimientobodega.movimientobodega_fecha<=$fecha AND
  movimientobodega.proyecto_id=$proyecto";
$dat_q = mysql_query($sql);
$dat_d = mysql_fetch_row($dat_q);

return $dat_d[0];
}
?>
