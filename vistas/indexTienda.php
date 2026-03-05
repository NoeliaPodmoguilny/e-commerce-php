<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda USHIO</title>
    <!-- Estilos -->
    <link rel="stylesheet" href="../public/css/styles.css">



    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

 
</head>
<body class="index-tienda">

<!-- ESTILOS EN LINEA PARA ADAPTAR EL TAMAÑO DE LAS IMAGENES -->
    <style>
        .product-image img,
        .product-detail-image img {
          max-width: 100%;
          height: auto;
          max-height: 250px;
          object-fit: cover;
          border-radius: 8px;
        }

       /* ======== CARRUSEL ======== */
.index-tienda .carousel {
  max-width: 86%;             
  margin: 20px auto;             
  border-radius: 10px;          
  overflow: hidden;
  box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
}

.index-tienda .carousel-item img {
  width: 100%;
  height: 240px;                 
  object-fit: cover;            
  border-radius: 10px;
}

/* Versión más compacta en pantallas pequeñas */
@media (max-width: 768px) {
  .index-tienda .carousel-item img {
    height: 160px;
  }
}

      .tamanioLogo{
        max-width: 100%;
          height: auto;
          max-height: 100px;          
      }
    </style>
<!-- ---------------------------FIN------------------------ -->


<!-- CARRUSEL OFERTAS -->

<div id="carousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../files/articulos/cuotasinint.png" class="d-block" alt="Cuotas sin interés">
    </div>
    <div class="carousel-item">
      <img src="../files/articulos/cyberdays.png" class="d-block" alt="Cyber Days">
    </div>
    <div class="carousel-item">
      <img src="../files/articulos/enviogratis.png" class="d-block" alt="Envío gratis">
    </div>
    <div class="carousel-item">
      <img src="../files/articulos/transferencia.png" class="d-block" alt="Envío gratis">
    </div>
  </div>
</div>
<!-- ---------------------------FIN------------------------ -->


    <div class="container">
        <header>
            <div class="header-content">
                <div class="logo"> <img src="../reportes/logou.png" class="tamanioLogo"></div>
                <div class="search-bar">
                    <input type="text" id="searchInput" class="search-input" placeholder="Buscar productos...">
                    <button onclick="searchProducts()" class="btn">Buscar</button>
                </div>
            </div>
        </header>

        <div class="filters">
            <h3>Filtros</h3>
            <div class="filter-group">
                <select id="categoryFilter" class="filter-select" onchange="loadProducts()">
                    <option value="">Categorías</option>
                    <!-- Las categorías se cargan dinámicamente -->
                </select>
                <select id="materialFilter" class="filter-select" onchange="loadProducts()">
                    <option value="">Material</option>
                    <!-- Filtro de material -->
                </select>
               
                <select id="priceFilter" class="filter-select" onchange="loadProducts()">
                    <option value="">Precios</option>
                    <option value="1-30000">$0 - $30000</option>
                    <option value="30000-60000">$30000 - $60000</option>
                    <option value="60000-90000">$60000 - $90000</option>
                    <option value="90000-999999999999999">$90000 +</option>
                </select>
                <select id="sortFilter" class="filter-select" onchange="loadProducts()">
                    <option value="">Ordenar por</option>
                    <option value="name_asc">Nombre A-Z</option>
                    <option value="name_desc">Nombre Z-A</option>
                    <option value="price_asc">Precio menor a mayor</option>
                    <option value="price_desc">Precio mayor a menor</option>
                </select>
                <button onclick="clearFilters()" class="btn">Limpiar filtros</button>
            </div>
        </div>

        <!-- Mensajes de estado -->
        <div id="loadingMessage" class="loading" style="display: none;">
            Cargando productos... ⏳
        </div>

        <div id="errorMessage" class="error-message" style="display: none;"></div>
        <div id="successMessage" class="success-message" style="display: none;"></div>

        <!-- Contenedor de productos - se llena dinámicamente -->
        <div id="productsContainer" class="products-grid">
            <!-- Los productos se cargan aquí dinámicamente -->
        </div>

        <!-- Paginación -->
        <div id="pagination" class="pagination">
            <!-- La paginación se genera dinámicamente -->
        </div>
    </div>

    <!-- Icono del carrito -->
    <div class="cart-icon" onclick="viewCart()">
        🛒 Carrito <span id="cartCount" class="cart-count">0</span>
    </div>
    <div id="cartOverlay" class="cart-overlay" onclick="closeCart()"></div>
    <div id="cartModal" class="cart-modal">
      <!-- contenido del carrito -->
    </div>


    <!-- Scripts -->
    <script type="text/javascript" src="scripts/tienda.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>