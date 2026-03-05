<?php 
require_once "../modelos/Tienda.php";

$tienda = new Tienda();

$categoria = isset($_GET["categoria"]) ? limpiarCadena($_GET["categoria"]) : "";
$material = isset($_GET["material"]) ? limpiarCadena($_GET["material"]) : "";

$buscar = isset($_GET["buscar"]) ? limpiarCadena($_GET["buscar"]) : "";
$precio_rango = isset($_GET["precio"]) ? limpiarCadena($_GET["precio"]) : "";
$ordenar = isset($_GET["ordenar"]) ? limpiarCadena($_GET["ordenar"]) : "";
$pagina = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;
$idarticulo = isset($_GET["idarticulo"]) ? limpiarCadena($_GET["idarticulo"]) : "";

// Configuración de paginación
$productos_por_pagina = 4;
$offset = ($pagina - 1) * $productos_por_pagina;

// Procesar rango de precios
$precio_min = 1;
$precio_max = 999999999999;
if (!empty($precio_rango)) {
    
        $precios = explode("-", $precio_rango);
        $precio_min = (int) trim($precios[0]);
        $precio_max = (int) trim($precios[1]);
    }


switch ($_GET["op"]) {
    case 'listarProductos':
        $rspta = $tienda->listarProductos($categoria, $material, $buscar, $precio_min, $precio_max, $ordenar, $productos_por_pagina, $offset);
        $data = Array();

        while ($reg = $rspta->fetch_object()) {
            // Formatear precio
            $precio_formateado = number_format($reg->precio_venta, 2);
            
            // Imagen por defecto si no existe
            $imagen = !empty($reg->imagen) ? $reg->imagen : "default.jpg";
            
            $data[] = array(
                "idarticulo" => $reg->idarticulo,
                "nombre" => $reg->nombre,
                "categoria" => $reg->categoria,
                "material" => $reg->material,

                "descripcion" => $reg->descripcion,
                "precio_venta" => $reg->precio_venta,
                "precio_formateado" => "$" . $precio_formateado,
                "stock" => $reg->stock,
                "imagen" => $imagen
            );
        }

        // Obtener total de productos para paginación
        $total_productos = $tienda->contarProductos($categoria, $material, $buscar, $precio_min, $precio_max);

        $total_paginas = ceil($total_productos['total'] / $productos_por_pagina);
        

        $results = array(
            "productos" => $data,
            "total_productos" => $total_productos['total'],
            "total_paginas" => $total_paginas,
            "pagina_actual" => $pagina
        );

        echo json_encode($results);
        break;

    case 'listarCategorias':
        $rspta = $tienda->listarCategorias();
        $data = Array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "idcategoria" => $reg->idcategoria,
                "nombre" => $reg->nombre
            );
        }

        echo json_encode($data);
        break;

    case 'listarMaterial':
        $rspta = $tienda->listarMaterial();
        $data = Array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "idmaterial" => $reg->idmaterial,
                "nombre" => $reg->nombre
            );
        }

        echo json_encode($data);
        break;
    
    // Devolver el array como JSON
    echo json_encode($data);
    break; 

    case 'mostrarProducto':
        $rspta = $tienda->mostrarProducto($idarticulo);
    
    if ($rspta) {
        $precio_formateado = number_format($rspta['precio_venta'], 2);
        $imagen = !empty($rspta['imagen']) ? $rspta['imagen'] : "default.jpg";
        
        $producto = array(
            "idarticulo" => $rspta['idarticulo'],
            "nombre" => $rspta['nombre'],
            "categoria" => $rspta['categoria'],
            "material" => $rspta['material'],
            "descripcion" => $rspta['descripcion'],
            "precio_venta" => $rspta['precio_venta'],
            "precio_formateado" => "$" . $precio_formateado,
            "stock" => $rspta['stock'],
            "imagen" => $imagen,
            "codigo" => $rspta['codigo']
        );
        
        echo json_encode($producto);
        } else {
            echo json_encode(array("error" => "Producto no encontrado"));
        }
        break;

    case 'productosRelacionados':
         $producto = $tienda->mostrarProducto($idarticulo);
        if ($producto) {
        $rspta = $tienda->productosRelacionados($producto['idcategoria'], $idarticulo, 4); 
        $data = Array();

            while ($reg = $rspta->fetch_object()) {
                $precio_formateado = number_format($reg->precio_venta, 2);
                $imagen = !empty($reg->imagen) ? $reg->imagen : "default.jpg";
                
                $data[] = array(
                    "idarticulo" => $reg->idarticulo,
                    "nombre" => $reg->nombre,
                    "precio_venta" => $reg->precio_venta,
                    "precio_formateado" => "$" . $precio_formateado,
                    "imagen" => $imagen,
                    "material" => $reg->material, 
                );
            }

            echo json_encode($data);
        } else {
            echo json_encode(array());
        }
        break;

    default:
        echo json_encode(array("error" => "Operación no válida"));
        break;
}
?>