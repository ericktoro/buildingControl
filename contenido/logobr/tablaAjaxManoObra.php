<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 $idProyecto=$_COOKIE['Obra'];
if($idProyecto!=""){
?>
<fieldset>
<legend>Datos</legend>
<form name=radios> 
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
	<tr  height="20">
	  		<th width="40%" align="center"></th>
	  		<th width="15%" align="center" colspan="3">Turno</th>
			<th width="45%" align="center" colspan="2"></th>
	</tr>
    <tr height="20">
	  		<th width="40%" align="center">Personal</th>
	  		<th width="5%" align="center">AM</th>
			<th width="5%" align="center">PM</th>
			<th width="5%" align="center">DIA</th>
			<th width="40%" align="center">Partida</th>
		    <th width="5%" align="center"></th>
	</tr>

	  <tr height="20">
		   <td class="total" align="center" valign="top"><input type="hidden" id="idObra"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(5,this.value)" onkeyup="autocompletar(5,this.value)" onclick="autocompletar(5,this.value)" onblur="autocompletar(5,'#')" size="30"/><p id="response"></p></td>
		   <td class="total"  align="center" valign="top"><input name="horario" id="horario" type="radio" value="1"> </td>
		   <td class="total" align="center" valign="top"><input name="horario" id="horario" type="radio" value="2"></td>
		   <td class="total" align="center" valign="top"><input name="horario" id="horario" type="radio" value="3" checked="checked"></td>
		   <td class="total" align="center" valign="top"><input type="text" id="idPartidas" size="5" onBlur="traerPartidaPresup(this.value,<?=$idProyecto;?>)" ><input type="hidden" id="idPartida" size="10"> <input type="text" id="partida" onkeypress="autocompletar(6,this.value)" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)" onblur="autocompletar(6,'#')" size="30"/><p id="response2"></p></td>
		   <td class="total" align="center" valign="top"><a href="javascript:agregarControlManoObra('<?= $nombreUsuario;?>')"><img src="<?=IMAGENES_DIR; ?>add.png" width="17px" height="17px" border="0" /></a></td>
	  </tr>

</table>	
</form>
</fieldset>
<?
}
else{
?>
<center><br><br><br>SELECCIONE PROYECTO!!</center>
<?php 
}	
}
?>
