<?php
include('lib/config.php');
//include_once('lib/html2fpdf/html2fpdf.php');

$sql="SELECT recurso.*, familia.familia_nombre, umedida.umedida_nombre 
      FROM recurso JOIN familia ON recurso.familia_id = familia.familia_id 
      JOIN recursoumedida ON recurso.recurso_id = recursoumedida.recurso_id 
      JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id 
      WHERE recursoumedida.recursoumedida_tipo = 'P' ";
if ($familia_id != "") $sql.=" AND familia.familia_id = '$familia_id' ";
$resultado= $base2->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base2->GetArray($sql);		 	
			 
$sql = "SELECT familia_nombre, familia_id FROM familia ORDER BY familia_nombre";
		$menu_familia = $base2->Execute($sql);			 		 		 

$html.='<table width="95%" cellpadding="0" cellspacing="0" >
        <tr height="25">
			<td align="center" ><strong>Listado de Recursos</strong></td>
		</tr>
		</table>';
			 			 
$html.='<table width="95%" cellpadding="0" cellspacing="0" >
               <thead>
               <tr>
				  <th class="sortable-text" width="10%" align="center">Codigo</th>
                  <th class="sortable-text" width="50%" align="center">Nombre</th>
				  <th class="sortable-text" width="20%" align="center">Familia</th>
				  <th class="sortable-text" width="20%" align="center">Unidad Medida</th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
$html.=' <tr bgcolor="'.$color.'" height="25">
                   <td class="sized1" align="center">'.$result['recurso_id'].' </td>
                   <td class="sized1" align="left">'.$result['recurso_nombre'] .' </td>
				   <td class="sized1" align="left">'.$result['familia_nombre'] .' </td>
				   <td class="sized1" align="center">'.$result['umedida_nombre'] .' </td>
				   </tr>';
			if ($color == $color1) $color = $color2; 
   			else $color = $color1;  		   
}
$html .='</tbody>';

$html .='<tr><td colspan="5" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	


///////////////////////////////////////////////////////////////////////////////////////////////////////


$html.='</body>
        </html>';

// ���� Texto Html ������

$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
$pdf -> AddPage(); // Creamos una p�gina
$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('operacion.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  

?>
