<?php 
//$base8->debug=true;
$nombreUsuario=$_GET['nombreUsuario'];
$obra=$_GET['obra'];
$opcion=$_GET['opcion'];
$opPrecio=$_GET['opPrecio'];
$idTipoMovimiento=$_GET['idTipoMovimiento'];

$fechaActual=date('Y-m-d');

//print $idTipoMovimiento;	
$sql="SELECT p.partida_nombre, pp.presupuestopartida_id,

		(SELECT 
			 ".$prefijo."LOGOBR.avance.avance_porcentaje
		 FROM
		     ".$prefijo."LOGOBR.avance
		 WHERE
		     ".$prefijo."LOGOBR.avance.presupuestopartida_id =  pp.presupuestopartida_id
		 ORDER BY
		     ".$prefijo."LOGOBR.avance.avance_id DESC
		 LIMIT 1) as avance,
			
		 DATEDIFF('$fechaActual',(SELECT 
		     ".$prefijo."LOGOBR.avance.avance_fecha
		 FROM
			 ".$prefijo."LOGOBR.avance
		 WHERE
		 	 ".$prefijo."LOGOBR.avance.presupuestopartida_id = pp.presupuestopartida_id
		 ORDER BY
			 ".$prefijo."LOGOBR.avance.avance_id DESC
		 LIMIT 1)) AS fecha

 
		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$obra' 
        AND presupuesto_version = (SELECT
		MAX(presupuesto_version) FROM presupuesto  WHERE
		proyecto_codigo = '$obra')
		
        HAVING (avance < 100) OR (avance IS NULL) OR (fecha <= 30)
		
        ORDER BY p.partida_nombre ";		
		$menu_partidas = $base4->Execute($sql);	
		
		
		/*************/
					
		
$sql="SELECT CONCAT(umedida_nombre,' - ',recursoumedida_factor) AS nom, umedida.umedida_id as id FROM recursoumedida JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recurso_id = '-1'" ;
		$menu_umedida = $base2->Execute($sql);	

$sql="SELECT moneda_nombre, moneda_id FROM moneda ORDER BY moneda_nombre";
		$menu_moneda = $base2->Execute($sql);	
//print $idTipoMovimiento;

$moneda_nombre='PESO';

$contenido='<table width="100%">';

if($idTipoMovimiento == 'SCON' || $idTipoMovimiento == 'SDPT' || $idTipoMovimiento == 'SDPV' || $idTipoMovimiento == 'SPTM' ){
$contenido.='	<tr height="25">
					<td valign="top"> Recurso: </td>
					<td valign="top"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(13,this.value)" onkeyup="autocompletar(13,this.value)" onclick="autocompletar(13,this.value)"  /><p id="response"></p></td>
				</tr>';
}	
else{
$contenido.='	<tr height="25">
					<td valign="top"> Recurso: </td>
					<td valign="top"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(3,this.value)" onkeyup="autocompletar(3,this.value)" onclick="autocompletar(3,this.value)"  /><p id="response"></p></td>
				</tr>';
}			
$contenido.='	<tr height="25">
					<td valign="top"> Unidad Medida: </td>
					<td valign="top">'.$menu_umedida->GetMenu('idUMedida',$umedida_nombre,true,'','','id="idUMedida"').'</td>
				</tr>';

if($opcion == 1 || $idTipoMovimiento == 'SPTM'){
$contenido.='	<tr height="25">
					<td valign="top"> Cantidad: </td>
					<td valign="top"><input type="text" id="cotizado" value="'.$cantidad.'" onBlur="traerCantidadBodega(this.value,'.$obra.',\''.$idUsuario.'\')" ></td>
				</tr>';
}

if($opcion == 2 && $idTipoMovimiento != 'SPTM'){
$contenido.='	<tr height="25">
					<td valign="top"> Cantidad: </td>
					<td valign="top"><input type="text" id="cotizado" value="'.$cantidad.'" ></td>
				</tr>';
}

if($opcion == 1 && ($idTipoMovimiento != 'SPTM' && $idTipoMovimiento != 'SDPV' )){
$contenido.='	<tr height="25">
					<td valign="top"> Partida: </td>
					<td valign="top">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,true,'','','id="presupuestopartida_id"').'</td>
				</tr>';
}
if($opcion == 2 || $idTipoMovimiento == 'SPTM' || $idTipoMovimiento == 'SDPV'  ){
$contenido.='	<input type="hidden" id="presupuestopartida_id" value="0">';	
}

if($opPrecio == 2){
$contenido.='	<tr height="25">
					<td valign="top"> Valor: </td>
					<td valign="top"><input type="text" id="valor" value="0"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Moneda: </td>
					<td valign="top">'.$menu_moneda->GetMenu('idMoneda',$moneda_nombre,false,'','','id="idMoneda"').'</td>
				</tr>';
}

$contenido.='	<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" type="button" id="aceptar" onclick="generarTemporalSalidaBodega(\''.$nombreUsuario.'\','.$obra.','.$opcion.','.$opPrecio.')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
  				</tr>
			</table>';




?>