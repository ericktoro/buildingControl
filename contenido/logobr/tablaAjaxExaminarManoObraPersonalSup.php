<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

$idProyecto=$_COOKIE['Obra'];

	 if (isset($_REQUEST['periodo']))
     {
          $periodo = $_REQUEST['periodo'];
     }
	// print 'dddd';
if($idProyecto > 0){	 

     list($per1,$per2) = explode("-",$periodo);
	 $fechaIngreso=$per2.'-'.$per1.'-01';

$sql=" SELECT
         DISTINCT
		  (manoobrasuperior.manoobrasuperior_id) AS FIELD_1,
		  DATE_FORMAT(manoobrasuperior.manoobrasuperior_fecha, '%d-%m-%Y') AS FIELD_2,
		  manoobrasuperior.proyecto_codigo,
		  manoobrasuperior.personal_nif,
		   COALESCE((SELECT ms.manoobrasuperior_valor
           FROM manoobrasuperior AS ms
           WHERE
             ms.proyecto_codigo = $idProyecto AND
             ms.manoobrasuperior_fecha = '$fechaIngreso' AND
             ms.personal_nif = manoobrasuperior.personal_nif),0) as manoobrasuperior_valor,
             
           COALESCE((SELECT ms.manoobrasuperior_prov1
           FROM manoobrasuperior AS ms
           WHERE
             ms.proyecto_codigo = $idProyecto AND
             ms.manoobrasuperior_fecha = '$fechaIngreso' AND
             ms.personal_nif = manoobrasuperior.personal_nif),0) as manoobrasuperior_prov1,
             
           COALESCE((SELECT ms.manoobrasuperior_prov2
           FROM manoobrasuperior AS ms
           WHERE
             ms.proyecto_codigo = $idProyecto AND
             ms.manoobrasuperior_fecha = '$fechaIngreso' AND
             ms.personal_nif = manoobrasuperior.personal_nif),0) as manoobrasuperior_prov2,

           COALESCE((SELECT ms.manoobrasuperior_prov3
           FROM manoobrasuperior AS ms
           WHERE
             ms.proyecto_codigo = $idProyecto AND
             ms.manoobrasuperior_fecha = '$fechaIngreso' AND
             ms.personal_nif = manoobrasuperior.personal_nif),0) as manoobrasuperior_prov3,
          manoobrasuperior.cargos_st,
		  CONCAT(remuneracion.personal.personal_apaterno, ' ', remuneracion.personal.personal_amaterno, ' ', remuneracion.personal.personal_nombre) AS nombre,
		  remuneracion.altabaja.personal_codigo
             
		FROM
		  manoobrasuperior
		  INNER JOIN remuneracion.altabajaproyecto ON (manoobrasuperior.proyecto_codigo = remuneracion.altabajaproyecto.proyecto_codigo)
		  INNER JOIN remuneracion.altabaja ON (remuneracion.altabajaproyecto.altabaja_folio = remuneracion.altabaja.altabaja_folio)
		  AND (manoobrasuperior.personal_nif = remuneracion.altabaja.personal_nif)
		  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
		WHERE
		  manoobrasuperior.proyecto_codigo = $idProyecto AND
		  manoobrasuperior.manoobrasuperior_fecha <= '$fechaIngreso'
		GROUP BY
		  manoobrasuperior.personal_nif
		ORDER BY nombre";
      $results= $base8->GetArray($sql);
	 //  print $sql;
	?><br />
	   <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
					<th width="10%" align="center">NIF</th>
					<th width="30%" align="center">Nombre</th>
					<th width="8%" align="center">Haberes</th>
					<th width="8%" align="center">Leyes Soc.</th>
					<th width="8%" align="center">Prov. Finiq.</th>
					<th width="8%" align="center">Acum. al Periodo Prov. Finiq.</th>
					<th width="8%" align="center">Acum. al Periodo</th>
					<th width="5%" align="center">Cargo T.</th>
					<th width="5%" align="center"></th>
			</tr>
     <?	   
	
	foreach ($results as $result){
	
	$sql="SELECT 
			  SUM(`manoobrasuperior`.manoobrasuperior_valor) AS haberes,
			  SUM(`manoobrasuperior`.manoobrasuperior_prov1) AS leyessoc,
			  SUM(`manoobrasuperior`.manoobrasuperior_prov2) AS provfiniq
			FROM
			  `manoobrasuperior`
			WHERE
			  `manoobrasuperior`.personal_nif = ".$result['personal_nif']." AND 
			  `manoobrasuperior`.proyecto_codigo = $idProyecto AND 
 			  manoobrasuperior.manoobrasuperior_fecha <= '$fechaIngreso'";
    $manoobra= $base8->GetRow($sql);
	
	$acumulado = $manoobra['haberes'] + $manoobra['leyessoc'];

	
			 ?>		     
			 <tr height="25">
					<td class="total" align="center"><?=$result['personal_nif']?></td>
					<td class="total" align="left"><?=$result['nombre']?></td>
					<td class="total" align="right">$ <?=formatoNumero($result['manoobrasuperior_valor'])?></td>
					<td class="total" align="right">$ <?=formatoNumero($result['manoobrasuperior_prov1'])?></td>
					<td class="total" align="right">$ <?=formatoNumero($result['manoobrasuperior_prov2'])?></td>
					<td class="total" align="right">$ <?=formatoNumero($manoobra['provfiniq'])?></td>
					<td class="total" align="right">$ <?=formatoNumero($acumulado)?></td>
					<td class="total" align="center"><?=$result['cargos_st']?></td>
					<td class="total" align="center"><input type="button" id="ver" value="Detalle" class="boton" onclick="ventana(83,<?=$result['personal_nif']?>,'<?=$fechaIngreso?>')"></td>
			 </tr>
			 
		     <?		
			 
			 $haberesTot = $haberesTot  + $result['manoobrasuperior_valor'];
			 $leysocTot = $leysocTot  + $result['manoobrasuperior_prov1'];
			 $provfinTot = $provfinTot  + $result['manoobrasuperior_prov2'];
			 $acumuladoTot = $acumuladoTot  + $acumulado;
			 $acumuladoTotProv = $acumuladoTotProv  + $manoobra['provfiniq'];

	}
?> 
			<tr height="25">
					<th align="right" colspan="2">Totales:</th>
					<th align="right">$ <?=formatoNumero($haberesTot)?></th>
					<th align="right">$ <?=formatoNumero($leysocTot)?></th>
					<th align="right">$ <?=formatoNumero($provfinTot)?></th>
					<th align="right">$ <?=formatoNumero($acumuladoTotProv)?></th>
					<th align="right">$ <?=formatoNumero($acumuladoTot)?></th>
					<th align="center"></th>
					<th align="center"></th>
			 </tr> 
	 </table><?
}
else{

print '<center>Favor Seleccionar Proyecto !!</center>';

}


}



?>