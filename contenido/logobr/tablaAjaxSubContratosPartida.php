<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idSubContrato']))
     {
          $idSubContrato = $_REQUEST['idSubContrato'];
     }
     $idProyecto=$_COOKIE['Obra'];
       
     
	 $sql= "SELECT ".$prefijo."LOGPRE.partida.partida_nombre, subcontratopartida.subcontratopartida_id
			FROM
			  ".$prefijo."LOGPRE.presupuestopartida
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN subcontratopartida ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = subcontratopartida.presupuestopartida_id)
			WHERE
			  subcontratopartida.subcontrato_id = $idSubContrato";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);

?>
<p>Detalle Partidas Asignadas</p>
    <center>
    <input type="text" id="idPartidas" placeholder="N de Partida" size="5" onBlur="traerPartidaPresup(this.value,<?=$idProyecto;?>)" >
    <input type="hidden" id="idPartida" size="10"> <input type="text" id="partida" placeholder="Nombre Partida" onkeypress="autocompletar(6,this.value)" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)" size="30"/><p id="response2"></p>
   <button class="btn btn-primary" type="button" onclick="agregarSubContratoPartida(<?= $idSubContrato; ?>)"><i class="icon-plus icon-white"></i> Agregar</button>
   </center>
    
<table class="table table-bordered table-striped">
    <tr height="20">
	  		<th width="80%" style="text-align: center">Partida</th>
			<th width="20%" style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     
?>
  <tr >
       <td style="text-align: left"><?= $result['partida_nombre']; ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="eliminarSubContratoPartida(<?= $result['subcontratopartida_id']; ?>,<?= $idSubContrato; ?>)"><i class="icon-minus icon-white"></i></button> </td>
 </tr>
<?	
     }
	
?>
</table>	
</fieldset>

<?
}
?>
