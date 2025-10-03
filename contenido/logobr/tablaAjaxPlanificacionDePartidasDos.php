<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	$presupuestoPartida = $_REQUEST['presupuestoPartida'];
	$presupuestoPartidaId = explode(',', $presupuestoPartida);
	$largoArray = count($presupuestoPartidaId);
?>
<script type="text/javascript">
    var $j = jQuery.noConflict();
        $j(document).ready(function(){
            $j.datepicker.regional['es'] = {
        		closeText: 'Cerrar',
        		prevText: '&#x3c;Ant',
        		nextText: 'Sig&#x3e;',
        		currentText: 'Hoy',
        		monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
        		'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
        		monthNamesShort: ['Ene','Feb','Mar','Abr','May','Jun',
        		'Jul','Ago','Sep','Oct','Nov','Dic'],
        		dayNames: ['Domingo','Lunes','Martes','Mi&eacute;rcoles','Jueves','Viernes','S&aacute;bado'],
        		dayNamesShort: ['Dom','Lun','Mar','Mi&eacute;','Juv','Vie','S&aacute;b'],
        		dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','S&aacute;'],
        		weekHeader: 'Sm',
        		dateFormat: 'yy-mm-dd',
        		firstDay: 1,
        		isRTL: false,
        		showMonthAfterYear: false,
        		yearSuffix: ''
        	};
        	$j.datepicker.setDefaults($j.datepicker.regional['es']);
        	//$j(document).pngFix();
        	
        	//Datepicker
        	$j("input.start_date, input.txtDate, input.end_date").datepicker();
        });
</script>
<table width="50%" border="0" cellpadding="1" cellspacing="1" align="center">
	<tr height="20">
	  		<th colspan="2" align="center">
	  			Detalle Planificacion
	  		</th>
	</tr>
    <tr height="20">
	  		<td width="25%">
	  			Numero Viviendas :
	  		</td>
	  		<td width="75%" align="center">
	  			<input type="text" id="numViviendas">
	  		</td>
	</tr>
	 <tr height="20">
	  		<td width="25%">
	  			Desde :
	  		</td>
	  		<td width="75%" align="center">
	  			<input type="text"  id=" id="start_date"" onkeydown="return false">
	  		</td>
	</tr>
	<tr height="20">
	  		<td width="25%">
	  			Hasta :
	  		</td>
	  		<td width="75%" align="center">
	  			<input type="text"  id="end_date" onkeydown="return false">
	  		</td>
	</tr>
	<tr height="20">
	  		<td colspan="2" align="center">
	  			<input type="button" value="Guardar"/>
	  		</td>
	</tr>
</table>
<?
}

?>
