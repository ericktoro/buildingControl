<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
     
	 if (isset($_REQUEST['copreqperiodo_id']))
     {
          $copreqperiodo_id = $_REQUEST['copreqperiodo_id'];
         // print $ordenCompra;
     }
	 if (isset($_REQUEST['copreqperiodo_id2']))
     {
          $copreqperiodo_id2 = $_REQUEST['copreqperiodo_id2'];
         // print $tipoDocumento;
     }
     
?>
<div class="caja_scroll3">
<table width=900px border="0" cellpadding="1" cellspacing="1" align="center">
  	<tr height="25">
	  		<td width="900px" colspan="13" align="left"></td>
	</tr>
	<tr height="25">
	  		<td width="900px" colspan="13" align="left"></td>
	</tr>
  <tr>
    <th colspan="8" width="600px" align="center">Real a la Fecha de Control</th>
    <th colspan="5" width="300px" align="center"></th>
  </tr>
  <tr>
    <th width="200px">Materiales</th>
    <th width="100px">Mano de Obra</th>
    <th width="100px">SubContrato</th>
    <th width="100px">Arriendos & Otros Gastos</th>
    <th width="100px">Costo Real Actual</th>
    <th width="100px">Cantidad</th>
    <th width="100px">Precio Unitario</th>
    <th width="100px">Avance Actual(%)</th>
    <th width="100px">Presupuesto Segun Avance</th>
    <th width="100px">Diferencia Actual</th>
    <th width="100px">Proyectado al <?=$vFEC['fecdmy'];?></th>
    <th width="100px">Proyectado al <?=$vFECx['fecdmy'];?></th>
    <th width="100px">Diferencia</th>
  </tr>
</table>
</div>
<?     

 

}
?>
