<?php 
//////////GRAFICO FACTORING

include ("lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	 if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
	 }
	$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 7 ";
	
	$resultas= $base2->Execute($sql);
	$cantidadAsignados=$resultas->RecordCount();	
	$results=$base2->GetArray($sql);
	
	$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 8 OR 
			  MAX(procesocompravisacion.tipovisacion_id) = 12 OR 
			  MAX(procesocompravisacion.tipovisacion_id) = 14"; 
	
	$resultas= $base2->Execute($sql);
	$cantidadCotizacion=$resultas->RecordCount();
	
$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 9 ";
	$resultas= $base2->Execute($sql);
	$cantidadAnalicisPrecio=$resultas->RecordCount();
	
$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 10 ";
	$resultas= $base2->Execute($sql);
	$cantidadAnalicisPrecioGC=$resultas->RecordCount();
	
	$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)
			WHERE procesocompra.procesocompra_id NOT IN (SELECT procesocompra_id FROM ordencompra) ";
	if($opcion != '0'){ $sql.=" AND procesocompra.usuario_id = '$opcion' "; }			
	$sql.="	GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 11
			UNION
			SELECT
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)
			WHERE procesocompra.procesocompra_id NOT IN (SELECT procesocompra_id FROM ordencompra) ";
	if($opcion != '0'){ $sql.=" AND procesocompra.usuario_id = '$opcion' "; }			
	$sql.="	GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 13";
	
	$resultas= $base2->Execute($sql);
	$cantidadPendientes=$resultas->RecordCount();
	

//$pagadosTemp = $vencidos + $vencenHoy + $porVencer;
 $totalDoc = $cantidadAsignados + $cantidadCotizacion + $cantidadAnalicisPrecio + $cantidadAnalicisPrecioGC + $cantidadPendientes;
	
$data = array($cantidadAsignados,$cantidadCotizacion,$cantidadAnalicisPrecio,$cantidadAnalicisPrecioGC,$cantidadPendientes);

// Create the Pie Graph. 
$graph = new PieGraph(350,250,'auto');
$graph->SetShadow();
//$graph->SetAngle(20); 

// Set A title for the plot
$graph->title->Set("Procesos de Compra - Total :".$totalDoc);
$graph->title->SetFont(FF_FONT1,FS_BOLD);

// Create
$p1 = new PiePlot3D($data);
$p1->SetCenter(0.45,0.5);
$p1->SetSliceColors(array('#164a64','#938e3b','#b5755f','#54827a','#212a30')); 
$p1->ExplodeSlice(1);
$p1->SetLegends(array("Asignados","Cotizados","V.B. Abast","V.B. G.C","O.C. Pendientes"));

$alts=array($cantidadAsignados,$cantidadCotizacion,$cantidadAnalicisPrecio,$cantidadAnalicisPrecioGC,$cantidadPendientes);
$p1->SetCSIMTargets($targ,$alts);

$graph->Add($p1);


// Send back the HTML page which will call this script again
// to retrieve the image.
$graph->StrokeCSIM();
}
?>