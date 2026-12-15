<?php

class Libro
{
    private string $titulo;
    private string $autor;
    private DateTimeInmutable $fechaEmision;
    private int $precio;

    public function __construct(
        string $titulo,
        string $autor,
        DateTimeImmutable $fechaEmision,
        int $precio
    ) {
        parent::__construct(
            $titulo,
            $autor,
            $fechaEmision,
            $precio
        );

        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->fechaEmision = $curso;
        $this->precio = $precio;
    }

    // Destructor
    public function __destruct()
    {
        echo "Se destruye el libro con titulo " . $this->titulo . PHP_EOL;
        parent::__destruct();
    }

    // Getters
    public function getTitulo(): string {
        return $this->titulo;
    }
    public function getAutor(): string {
        return $this->autor;
    }
    public function getFechaEmision(): DateTimeInmutable {
        return $this->fechaEmision;
    }
    public function getPrecio(): int {
        return $this->precio;
    }

    // Setters
    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }
    public function setAutor(string $autor): void {
        $this->autor = $autor;
    }
public function setFechaEmision(DateTimeInmutable $fechaEmision): void{
        $this->fechaEmision = $fechaEmision;
}

    public function setPrecio(int $precio): void {
        $this->precio = $precio;
    }

    
}
