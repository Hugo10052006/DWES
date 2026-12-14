<?php

// ===== Clases de la tienda =====

class Producto {
    public function __construct(
        public int $id,
        public string $nombre,
        public float $precio,
        public int $stock
    ) {}
}

class Cliente {
    public Carrito $carrito;

    public function __construct(
        public int $id,
        public string $nombre,
        public string $email,
        public string $direccion
    ) {
        $this->carrito = new Carrito();
    }
}

class Carrito {
    private array $items = []; // id del producto => ['producto' => Producto, 'cantidad' => int]

    public function agregar(Producto $producto, int $cantidad = 1): void {
        if ($producto->stock < $cantidad) {
            throw new Exception("No hay stock suficiente de {$producto->nombre}");
        }
        if (isset($this->items[$producto->id])) {
            $this->items[$producto->id]['cantidad'] += $cantidad;
        } else {
            $this->items[$producto->id] = ['producto' => $producto, 'cantidad' => $cantidad];
        }
    }

    public function quitar(int $idProducto): void {
        unset($this->items[$idProducto]);
    }

    public function getItems(): array {
        return $this->items;
    }

    public function total(): float {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['producto']->precio * $item['cantidad'];
        }
        return $total;
    }

    public function vaciar(): void {
        $this->items = [];
    }
}

class Pedido {
    private static int $contador = 1;
    public int $id;
    public array $items;
    public float $total;
    public string $estado = 'pendiente';

    public function __construct(public Cliente $cliente) {
        if (empty($cliente->carrito->getItems())) {
            throw new Exception("El carrito está vacío");
        }
        $this->id = self::$contador++;
        $this->items = $cliente->carrito->getItems();
        $this->total = $cliente->carrito->total();

        // Restar stock y vaciar carrito
        foreach ($this->items as $item) {
            $item['producto']->stock -= $item['cantidad'];
        }
        $cliente->carrito->vaciar();
    }

    public function pagar(): void {
        $this->estado = 'pagado';
    }

    public function mostrar(): void {
        echo "Pedido #{$this->id} de {$this->cliente->nombre} ({$this->estado})\n";
        foreach ($this->items as $item) {
            $p = $item['producto'];
            echo "  {$item['cantidad']} x {$p->nombre} - " . number_format($p->precio * $item['cantidad'], 2) . " €\n";
        }
        echo "  TOTAL: " . number_format($this->total, 2) . " €\n";
    }
}

// ===== Ejemplo de uso =====

$camiseta = new Producto(1, "Camiseta", 15.00, 10);
$pantalon = new Producto(2, "Pantalón", 30.00, 5);

$cliente = new Cliente(1, "Luis", "luis@correo.es", "C/ Mayor 1, Madrid");

$cliente->carrito->agregar($camiseta, 2);
$cliente->carrito->agregar($pantalon, 1);

$pedido = new Pedido($cliente);
$pedido->pagar();
$pedido->mostrar();

echo "Stock de camisetas: {$camiseta->stock}\n";
