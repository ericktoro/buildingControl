<?
//$base8->debug=true;
include("lib/funciones_BD.php");

	//$idProyecto=$_COOKIE['Obra'];

    $nif=$_GET['nif'];
	$periodoInicial=$_GET['periodoInicial'];
	$periodoActual=$_GET['periodoActual'];
	$idProyecto=$_GET['obra'];
	
	$sql="SELECT 
			  `".$prefijo."remuneracion`.`periodo`.periodo_codigo 
		  FROM
			  `".$prefijo."remuneracion`.`periodo`
		  WHERE
			  CONCAT(SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 1, 2), '', SUBSTRING(".$prefijo."remuneracion.periodo.periodo_codigo, 4, 4)) = '$periodoActual'";
	 $periodos= $base8->GetOne($sql);

    $sql= " SELECT 
			  manoobra.manoobra_valor AS haberes,
			  manoobra.manoobra_prov1 AS leyessoc,
			  manoobra.manoobra_prov2 AS provfiniq,
			  manoobra.manoobra_valor + manoobra.manoobra_prov1 AS costoempresa,
			  DATE_FORMAT(manoobra.manoobra_fecha,'%d-%m-%Y')as manoobra_fecha,
			  `turno`.turno_nombre,
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre
			FROM
			  `turno`
			  INNER JOIN manoobra ON (`turno`.turno_id = manoobra.turno_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (manoobra.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			      `manoobra`.proyecto_codigo = $idProyecto AND
				  `manoobra`.personal_nif = '$nif' AND
				   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) >= '".periodo_desde($periodos)."' AND
                   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) <= '".periodo_hasta($periodos)."' 
			ORDER BY
			  manoobra.manoobra_fecha";
    $results= $base8->GetArray($sql);	
    //print $sql;
$contenido.='<fieldset> 
			<legend>Detalle</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr height="25">
					<th width="10%" align="center">NIF</th>
					<th width="40%" align="center">PARTIDA</th>
					<th width="15%" align="center">TURNO</th>
					<th width="15%" align="center">FECHA</th>
					<th width="20%" align="center">COSTO EMPRESA</th>
				</tr>';
				
			foreach($results AS $result){	
			     
$contenido.=' <tr height="25">
				    <td class="total" align="center">'.$nif.'</td>
				    <td class="total" align="left">'.$result['partida_nombre'].'</td>
					<td class="total" align="left">'.$result['turno_nombre'].'</td>
					<td class="total" align="center">'.$result['manoobra_fecha'].'</td>
					<td class="total" align="right">$ '.formatoNumero2($result['costoempresa'],0).'</td>
			   </tr>';
			  $total = $total + $result['costoempresa'];
			}
			
$contenido.=' <tr height="25">
					<td class="total" align="right" colspan="5">$ '.formatoNumero2($total,0).'</td>
			   </tr>';
			
$contenido.='</table>
			 </fieldset>';			 

?>