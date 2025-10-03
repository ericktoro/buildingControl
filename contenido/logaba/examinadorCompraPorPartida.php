<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');


$contenido.='
			 <div class="hero-unit">
			 <p>Examinador de Compras Por Partida</p>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td valign="top" width="50%" align="center" colspan="3"> Partida:<input type="hidden" id="idPartida"> <input type="text" id="partida" onkeypress="autocompletar(12,this.value)" onkeyup="autocompletar(12,this.value)" onclick="autocompletar(12,this.value)" /><p id="response"></p></td>
			 </tr>
			 <tr height="25">
				<td width="100%" align="center" colspan="3">
				          <button class="btn btn-primary" id="generar" type="button" onclick="refrescarTablaCompraPorPartida(1); refrescarTablaCompraPorPartida2(1)"><i class="icon-search icon-white"></i> Buscar</button></td>
			 </tr>	
			  <tr height="25">
				<td width="100%" align="center" colspan="3">
				</td>
			 </tr>			
			<tr height="25">
				<td width="60%" valign="top"><div id="detalle"></div></td>
				<td width="20%" valign="top"><div id="detalle_compras"></div></td>
				<td width="20%" valign="top"><div id="detalle_saldos"></td>
			</tr>
			<tr height="25">
				<td width="100%" valign="top" colspan="3"><div id="detallePaginador"></div></td>
			</tr>
			</table>';

$contenido.='</div>';

?>