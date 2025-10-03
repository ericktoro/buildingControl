<?php 
$id_get=$_GET["id_get"];

$script_body='onload="refrescarMantenedor('.$id_get.')"';

$contenido.='<center>
             <div STYLE="width:100%">
	         <table >
             <tr>
                <td width="100%" valign="top"><div id="tablaMantenedor"></div></td>
             </tr>
             </table>
             </fieldset>
             </div>';



?>