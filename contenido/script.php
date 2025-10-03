<?php

$sql="SELECT DISTINCT(material), precio_interno FROM detalle_movimientos_bodega ";
$results= $base7->GetArray($sql);

foreach($results as $result){

$sql="UPDATE recurso SET recurso_precio = '".$result['precio_interno']."' WHERE recurso_id = ".$result['material'];
$base2->Execute($sql);
}


?>
