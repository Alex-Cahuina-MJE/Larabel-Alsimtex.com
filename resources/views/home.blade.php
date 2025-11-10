@extends('layouts.app')

@section('title', 'Inicio - Alsimtex')

@section('content')
<div class="home-page">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Bienvenido a ALSIMTEX</h1>
            <p class="hero-subtitle">La mejor selección de productos textiles para tu negocio</p>
            <a href="{{ route('productos.index') }}" class="btn btn-primary btn-large">Ver Productos</a>
        </div>
    </section>

    <!-- Productos Destacados -->
    <section class="featured-products">
        <div class="container">
            <h2 class="section-title">Productos Destacados</h2>
            
            <div class="products-grid">
                @forelse($productos as $producto)
                    <div class="product-card">
                        <div class="product-image">
                            @if($producto->imagen_url)
                                <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}">
                            @else
                                <div class="no-image">Sin imagen</div>
                            @endif
                            
                            @if(!$producto->estado)
                                <span class="badge badge-secondary">No disponible</span>
                            @elseif($producto->stock <= 0)
                                <span class="badge badge-danger">Agotado</span>
                            @endif
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-name">{{ $producto->nombre }}</h3>
                            <p class="product-category">{{ $producto->categoria }}</p>
                            <p class="product-price">S/ {{ number_format($producto->precio, 2) }}</p>
                            
                            <div class="product-actions">
                                <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-secondary btn-small">Ver Detalle</a>
                                
                                @if($producto->disponible)
                                    <button class="btn btn-primary btn-small add-to-cart" data-id="{{ $producto->id }}">
                                        Agregar al Carrito
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="no-products">No hay productos disponibles en este momento.</p>
                @endforelse
            </div>
            
            @if($productos->count() > 0)
                <div class="text-center mt-4">
                    <a href="{{ route('productos.index') }}" class="btn btn-outline">Ver Todos los Productos</a>
                </div>
            @endif
        </div>
    </section>

    <!-- Sección de Categorías -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Nuestras Categorías</h2>
            <div class="categories-grid">
                @foreach($categorias as $categoria)
                    <a href="{{ route('productos.index', ['categoria' => $categoria]) }}" class="category-card">
                        <h3>{{ $categoria }}</h3>
                        <span>Ver productos →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    // Agregar al carrito
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productoId = this.dataset.id;
            
            // Por ahora solo mostrar alerta, luego implementaremos el carrito completo
            alert('Producto agregado al carrito (ID: ' + productoId + ')');
            
            // TODO: Implementar lógica de carrito con localStorage o sesión
        });
    });
</script>
@endpush
