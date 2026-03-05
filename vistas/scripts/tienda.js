// Variables globales
var productos = [];
var paginaActual = 1;
var totalPaginas = 1;
var carrito = JSON.parse(localStorage.getItem('carrito')) || [];

// Función que se ejecuta al inicio
function init() {
    cargarCategorias();
    cargarMaterial();
    cargarProductos();
    actualizarContadorCarrito();
}

// Funciones de compatibilidad con el HTML existente
function loadProducts(pagina) {
    cargarProductos(pagina);
}

function searchProducts() {
    buscarProductos();
}

function clearFilters() {
    limpiarFiltros();
}

function viewProduct(idarticulo) {
    verProducto(idarticulo);
}

function addToCart(event, idarticulo, nombre, precio) {
    agregarAlCarrito(event, idarticulo, nombre, precio);
}

function viewCart() {
    verCarrito();
}

/******************/

// Función para cargar categorías dinámicamente
function cargarCategorias() {
    $.ajax({
        url: '../ajax/tienda.php?op=listarCategorias',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            var select = $('#categoryFilter');
            select.html('<option value="">Categorías</option>');
            
            $.each(data, function(index, categoria) {
                select.append('<option value="' + categoria.idcategoria + '">' + categoria.nombre + '</option>');
            });
        },
        error: function(xhr, status, error) {
            console.log('Error al cargar categorías:', error);
            mostrarError('Error al cargar las categorías');
        }
    });
}

// Función para cargar materials dinámicamente
function cargarMaterial() {
    $.ajax({
        url: '../ajax/tienda.php?op=listarMaterial',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            var select = $('#materialFilter');
            select.html('<option value="">Material</option>');
            
            $.each(data, function(index, material) {
                select.append('<option value="' + material.idmaterial + '">' + material.nombre + '</option>');
            });
        },
        error: function(xhr, status, error) {
            console.log('Error al cargar materials:', error);
            mostrarError('Error al cargar las materials');
        }
    });
}




// Función principal para cargar articulos
function cargarProductos(pagina = 1) {
    mostrarCargando(true);
    ocultarMensajes();
    
    var categoria = $('#categoryFilter').val();
    var material = $('#materialFilter').val();

    var buscar = $('#searchInput').val();
    var precio = $('#priceFilter').val();
    var ordenar = $('#sortFilter').val();
    
    $.ajax({
        url: '../ajax/tienda.php?op=listarProductos',
        type: 'GET',
        data: {
            categoria: categoria,
            material: material,
            buscar: buscar,
            precio: precio,
            ordenar: ordenar,
            pagina: pagina
        },
        dataType: 'json',
        success: function(response) {
            productos = response.productos;
            paginaActual = response.pagina_actual;
            totalPaginas = response.total_paginas;
            
            mostrarProductos();
            crearPaginacion();
            mostrarCargando(false);
            
            if (productos.length === 0) {
                mostrarError('No se encontraron articulos con los filtros seleccionados');
            }
        },
        error: function(xhr, status, error) {
            console.log('Error al cargar articulos:', error);
            mostrarError('Error al cargar los articulos. Intente nuevamente.');
            mostrarCargando(false);
        }
    });
}

// Función para mostrar articulos en el DOM
function mostrarProductos() {
    var container = $('#productsContainer');
    container.empty();
    
    if (productos.length === 0) {
        container.html('<div class="no-products">No se encontraron articulos</div>');
        return;
    }
    
    $.each(productos, function(index, articulo) {
        var imagePath = articulo.imagen !== 'default.jpg' 
            ? '../files/articulos/' + articulo.imagen 
            : '../public/img/img-default.jpg';
        
        var productCard = `
            <div class="product-card" onclick="verProducto(${articulo.idarticulo})">
                <div class="product-image">
                    <img src="${imagePath}" alt="${articulo.nombre}" onerror="this.src='../public/img/img-default.jpg'">
                </div>
                <div class="product-info">
                    <div class="product-name">${articulo.nombre}</div>
                    <div class="product-description">${articulo.descripcion}</div>
                    <div class="product-price">${articulo.precio_formateado}</div>
                    <div class="product-stock">Stock: ${articulo.stock} unidades</div>
                    <button class="add-to-cart" onclick="agregarAlCarrito(event, ${articulo.idarticulo}, '${articulo.nombre}', ${articulo.precio_venta})">
                        Agregar al carrito
                    </button>
                </div>
            </div>
        `;
        
        container.append(productCard);
    });
}

// Función para crear paginación
function crearPaginacion() {

    var paginationContainer = $('#pagination');
    paginationContainer.empty();
    
    if (totalPaginas < 1) {
        return;
    }
    
    // Botón anterior
    if (paginaActual > 1) {
        paginationContainer.append(`<button class="page-btn" onclick="cargarProductos(${paginaActual - 1})">‹ Anterior</button>`);
    }
    
    // Números de página
    var inicio = Math.max(1, paginaActual - 2);
    var fin = Math.min(totalPaginas, paginaActual + 2);
    
    
    for (var i = inicio; i <= fin; i++) {
        var activeClass = i === paginaActual ? 'active' : '';
        paginationContainer.append(`<button class="page-btn ${activeClass}" onclick="cargarProductos(${i})">${i}</button>`);
    }
    
    // Botón siguiente
    if (paginaActual < totalPaginas) {
        paginationContainer.append(`<button class="page-btn" onclick="cargarProductos(${paginaActual + 1})">Siguiente ›</button>`);
    }
}

// Función de búsqueda
function buscarProductos() {
    cargarProductos(1);
}

// Función para limpiar filtros
function limpiarFiltros() {
    $('#categoryFilter').val('');
    $('#materialFilter').val('');

    $('#priceFilter').val('');
    $('#sortFilter').val('');
    $('#searchInput').val('');
    cargarProductos(1);
}

// Función para ver detalles del articulo
function verProducto(idarticulo) {
    $.ajax({
        url: '../ajax/tienda.php?op=mostrarProducto',
        type: 'GET',
        data: { idarticulo: idarticulo },
        dataType: 'json',
        success: function(articulo) {
            if (articulo.error) {
                mostrarError('Artículo no encontrado');
                return;
            }
            
            mostrarDetalleProducto(articulo);
        },
        error: function() {
            mostrarError('Error al cargar el artículo');
        }
    });
}

// Función para mostrar modal con detalles del artículo (versión Bootstrap 5 mejorada)
function mostrarDetalleProducto(articulo) {
    var imagePath = articulo.imagen !== 'default.jpg'
        ? '../files/articulos/' + articulo.imagen
        : '../public/img/img-default.jpg';

    // Elimina modal anterior si existe
    $('#productModal').remove();

    var modal = `
        <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg border-0 rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" id="productModalLabel">${articulo.nombre}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-5 text-center">
                                <img src="${imagePath}" alt="${articulo.nombre}" 
                                    class="img-fluid rounded shadow-sm" 
                                    onerror="this.src='../public/img/img-default.jpg'">
                            </div>
                            <div class="col-md-7">
                                <p class="text-muted mb-1"><strong>Categoría:</strong> ${articulo.categoria}</p>
                                <p class="text-secondary small">${articulo.descripcion}</p>
                                <h4 class="text-primary fw-bold mt-3 mb-2">${articulo.precio_formateado}</h4>
                                <p class="text-success mb-3">Stock disponible: ${articulo.stock} unidades</p>
                                <button 
                                    class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center gap-2" 
                                    onclick="agregarAlCarrito(event, ${articulo.idarticulo}, '${articulo.nombre}', ${articulo.precio_venta})"
                                    data-bs-dismiss="modal">
                                    <i class="bi bi-cart-plus"></i> Agregar al Carrito
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    $('body').append(modal);

    // Inicializa y muestra el modal con Bootstrap
    var modalInstance = new bootstrap.Modal(document.getElementById('productModal'));
    modalInstance.show();
}


// Función para cerrar modal
function cerrarModal() {
    $('#productModal').remove();
}

// Función para agregar articulos al carrito
function agregarAlCarrito(event, idarticulo, nombre, precio) {
    event.stopPropagation();
    
    var itemExistente = carrito.find(item => item.idarticulo === idarticulo);
    
    if (itemExistente) {
        itemExistente.cantidad++;
    } else {
        carrito.push({
            idarticulo: idarticulo,
            nombre: nombre,
            precio: precio,
            cantidad: 1
        });
    }
    
    localStorage.setItem('carrito', JSON.stringify(carrito));
    actualizarContadorCarrito();
    mostrarExito(`${nombre} agregado al carrito`);
}

// Función para actualizar contador del carrito
function actualizarContadorCarrito() {
    var totalItems = carrito.reduce((total, item) => total + item.cantidad, 0);
    $('#cartCount').text(totalItems);
}



//modificar la cantidad
function cambiarCantidad(idarticulo, cambio) {
    var item = carrito.find(item => item.idarticulo === idarticulo);
    if (item) {
        item.cantidad += cambio;
        if (item.cantidad <= 0) {
            eliminarDelCarrito(idarticulo);
        } else {
            localStorage.setItem('carrito', JSON.stringify(carrito));
            actualizarCarritoDOM(); // solo actualizar el contenido, no cierra modal
        }
    }
}

//solo actualiza los valores del dom para no recargar el modal del carrito
function actualizarCarritoDOM() {
    var total = 0;
    $('.cart-items').empty(); // vacía los items para regenerarlos
    carrito.forEach(function(item) {
        var subtotal = item.precio * item.cantidad;
        total += subtotal;
        $('.cart-items').append(`
            <div class="cart-item">
                <div class="cart-item-info">
                    <h4>${item.nombre}</h4>
                    <p>Precio: $${item.precio.toFixed(2)}</p>
                    <div class="quantity-controls">
                        <button type="button" class="btn btn-info" onclick="cambiarCantidad(${item.idarticulo}, -1)">-</button>
                        <span>${item.cantidad}</span>
                        <button type="button" class="btn btn-info" onclick="cambiarCantidad(${item.idarticulo}, 1)">+</button>
                    </div>
                </div>
                <div class="cart-item-total">
                    <p>Subtotal: $${subtotal.toFixed(2)}</p>
                    <button type="button" class="btn btn-danger remove-item" onclick="eliminarDelCarrito(${item.idarticulo})">Eliminar</button>
                </div>
            </div>
        `);
    });
    $('.cart-total h3').text(`Total: $${total.toFixed(2)}`);
}


// Función para eliminar item del carrito
function eliminarDelCarrito(idarticulo) {
    carrito = carrito.filter(item => item.idarticulo !== idarticulo);
    localStorage.setItem('carrito', JSON.stringify(carrito));
    actualizarContadorCarrito();
    cerrarCarrito();
    if (carrito.length > 0) {
        verCarrito();
    } else {
        mostrarExito('Carrito vacío');
    }
}

// Función para vaciar carrito
function vaciarCarrito() {
    carrito = [];
    localStorage.removeItem('carrito');
    actualizarContadorCarrito();
    cerrarCarrito();
    mostrarExito('Carrito vaciado');
}

// Función para cerrar carrito
function cerrarCarrito() {
    $('#cartModal').remove();
}

// Función para proceder al pago (placeholder)
function procederAlPago() {
    mostrarExito('Función de pago en desarrollo');
}

// Funciones de utilidad para mostrar mensajes
function mostrarCargando(mostrar) {
    if (mostrar) {
        $('#loadingMessage').show();
    } else {
        $('#loadingMessage').hide();
    }
}

function mostrarError(mensaje) {
    $('#errorMessage').text(mensaje).show();
    setTimeout(() => $('#errorMessage').hide(), 5000);
}

function mostrarExito(mensaje) {
    $('#successMessage').text(mensaje).show();
    setTimeout(() => $('#successMessage').hide(), 3000);
}

function ocultarMensajes() {
    $('#errorMessage').hide();
    $('#successMessage').hide();
}

// Event listeners
$(document).ready(function() {
    init();
    
    // Buscar al presionar Enter
    $('#searchInput').keypress(function(e) {
        if (e.which === 13) {
            buscarProductos();
        }
    });
    
    // Filtros en tiempo real
    $('#categoryFilter,#materialFilter, #priceFilter, #sortFilter').change(function() {
        cargarProductos(1);
    });
});

/*funciones aux*/

// Nueva versión del carrito modal moderno
function verCarrito() {
    if (carrito.length === 0) {
        mostrarError('El carrito está vacío');
        return;
    }

    let total = 0;
    let carritoHTML = `
        <h2>Carrito de Compras</h2>
        <div class="cart-items">
        
    `;

    carrito.forEach(item => {
        const subtotal = item.precio * item.cantidad;
        total += subtotal;

        carritoHTML += `
            <div class="cart-item">
                <div class="cart-item-info">
                    <h4>${item.nombre}</h4>
                    <p>Precio: $${item.precio.toFixed(2)}</p>
                    <div class="quantity-controls">
                        <button type="button" class="btn btn-info" onclick="cambiarCantidad(${item.idarticulo}, -1)">-</button>
                        <span>${item.cantidad}</span>
                        <button type="button" class="btn btn-info" onclick="cambiarCantidad(${item.idarticulo}, 1)">+</button>
                    </div>
                </div>
                <div class="cart-item-total">
                    <p>Subtotal: $${subtotal.toFixed(2)}</p>
                    <button type="button" class="btn btn-danger remove-item" onclick="eliminarDelCarrito(${item.idarticulo})">Eliminar</button>
                </div>
            </div>
        `;
    });

    carritoHTML += `
        </div>
        <div class="cart-total">
            <h3>Total: $${total.toFixed(2)}</h3>
            <button type="button" class="btn btn-warning checkout-btn" onclick="procederAlPago()">Proceder al Pago</button>
            <button type="button" class="btn btn-danger clear-cart-btn" onclick="vaciarCarrito()">Vaciar Carrito</button>
        </div>
    `;

    document.getElementById('cartModal').innerHTML = carritoHTML;
    document.getElementById('cartModal').classList.add('show');
    document.getElementById('cartOverlay').classList.add('show');
}

function cerrarCarrito() {
    document.getElementById('cartModal').classList.remove('show');
    document.getElementById('cartOverlay').classList.remove('show');
}
