<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');

//$script_body='onload="refrescarTablaProcesoCompra(); refrescarTablaObras2(); vaciarTemporalProcesoCompra(\''.$nombreUsuario.'\')"';
$script_body='onload="refrescarTablaProcesoCompra(); vaciarTemporalProcesoCompra(\''.$nombreUsuario.'\')"';


$contenido.='<div class="hero-unit">
			 <p>Solicitudes de Material</p>
             <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">';
/*
$contenido.='<tr height="25">
				<td width="33%"></td>
				<td align="center" width="33%">
				<a href="#" onclick="efectoObra(); return false;">Mostrar Obras</a>
				<div id="div_obras" style="background:'.$color10.'; display:none;">
 				 	<div id="obras"></div>
 				</div>	
				</td>
				<td width="33%"></td>
			</tr>';
		*/	
$contenido.='<tr height="25">
				<td colspan="3" width="100%"><div id="procesoCompra"></div></td>
			</tr>
			<tr height="25">
				<td colspan="3" width="100%"><div id="procesoCompraGenerados" ></div></td>
				<input id="fechaOperacion" type="hidden" size="15" value="'.$fechaOperacionProceso.'">
			</tr>
			</table>';

?>