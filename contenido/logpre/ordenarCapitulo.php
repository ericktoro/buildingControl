<?php 
$idPresupuesto=$_GET["idPresupuesto"];

$script_body='onload="refrescarTablaOrdenarCapitulos('.$idPresupuesto.')"';

$contenido.='<center>
             <div STYLE="width:100%">
             
	         <table class="table table-bordered table-striped">
             <tr>
                <td align="center" ><div id="tablaOrdenarCapitulos"></div></td>
             </tr>
             </table>
             </div>';
?>