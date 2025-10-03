<?php
//$base8->debug=true;

$idProyecto=$_COOKIE['Obra'];
$fechaActual=date("Y-m-d");
//<form id="form" action="administrador.php?go=tomaRecursoInventario" method="post">

$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="disabled=disabled"; }
else{ $accion=""; } 

$script_body='onload="periodosDate();"';

$contenido.='<div class="hero-unit">
			<p>Control de Inventario</p>
            <center>
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			    Control de Stock al:  
				<input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'"/>
				<button class="btn btn-primary" type="button" onclick="refrescarTablaListarInventario(1)"><i class="icon-search icon-white"></i> Listar Inventario</button>
				';
if($cuenta_registros > 0){				
$contenido.='		<a href="#" onClick="javascript:obtenerControlInventario('.$idProyecto.',1)" ><img border="0" src="imagenes/pdf.png" alt="Exportar a PDF" width="45px" height="45px" /></a> 
					<a href="#" onClick="javascript:obtenerControlInventario('.$idProyecto.',2)" ><img border="0" src="imagenes/xls.png" alt="Exportar a XLS" width="45px" height="45px" /></a>';
}
$contenido.='  <div id="examinador"></div>
			
			</center>			
	  		</div>';
//

?>