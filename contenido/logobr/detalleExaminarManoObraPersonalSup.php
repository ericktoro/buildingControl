<?php 
//$base8->debug=true;
$idProyecto=$_COOKIE['Obra'];
$personal_nif=$_GET['personal_nif'];
$fechaIngreso=$_GET['fechaIngreso'];

//print $idTipoMovimiento;	
$sql=" SELECT 
		  manoobrasuperior.manoobrasuperior_valor,
		  manoobrasuperior.manoobrasuperior_prov1,
		  manoobrasuperior.manoobrasuperior_prov2,
		  DATE_FORMAT(manoobrasuperior.manoobrasuperior_fecha,'%m-%Y') AS manoobrasuperior_fecha
		FROM
		  manoobrasuperior
		WHERE
		  manoobrasuperior.personal_nif = $personal_nif AND 
		  manoobrasuperior.proyecto_codigo = $idProyecto AND 
		  manoobrasuperior.manoobrasuperior_fecha <= '$fechaIngreso' 
		ORDER BY 
		  manoobrasuperior.manoobrasuperior_fecha";		
$results = $base8->GetArray($sql);				
		

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">					
					<th width="10%" align="center">Leyes Soc.</th>
					<th width="10%" align="center">Prov. Finiq.</th>
					<th width="10%" align="center">Acum. al Periodo</th>
					<th width="10%" align="center">Total</th>
					<th width="10%" align="center">Periodo</th>
			</tr>';

foreach ($results as $result){

$acumulado = $result['manoobrasuperior_valor'] + $result['manoobrasuperior_prov1'] + $result['manoobrasuperior_prov2'];

$contenido.=' <tr height="25">					
					<td class="total" align="right">$ '.formatoNumero($result['manoobrasuperior_valor']).'</td>
					<td class="total" align="right">$ '.formatoNumero($result['manoobrasuperior_prov1']).'</td>
					<td class="total" align="right">$ '.formatoNumero($result['manoobrasuperior_prov2']).'</td>
					<td class="total" align="right">$ '.formatoNumero($acumulado).'</td>
					<td class="total" align="center">'.$result['manoobrasuperior_fecha'].'</td>
			 </tr>';
			 
			 $haberesTot = $haberesTot  + $result['manoobrasuperior_valor'];
			 $leysocTot = $leysocTot  + $result['manoobrasuperior_prov1'];
			 $provfinTot = $provfinTot  + $result['manoobrasuperior_prov2'];
			 $acumuladoTot = $acumuladoTot  + $acumulado;

}

$contenido.=' <tr height="25">					
					<th class="total" align="right">$ '.formatoNumero($haberesTot).'</th>
					<th class="total" align="right">$ '.formatoNumero($leysocTot).'</th>
					<th class="total" align="right">$ '.formatoNumero($provfinTot).'</th>
					<th class="total" align="right">$ '.formatoNumero($acumuladoTot).'</th>
					<th class="total" align="center"></th>
			 </tr>';

$contenido.='</table>';



?>