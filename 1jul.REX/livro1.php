<?php

class Livro
{
    private $titulo;
    private $autor;
    private $quantidade;
    private $valorPago;
    private $genero;


    /**
     * Get the value of titulo
     */
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set the value of titulo
     */
    public function setTitulo($titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    /**
     * Get the value of autor
     */
    public function getAutor()
    {
        return $this->autor;
    }

    /**
     * Set the value of autor
     */
    public function setAutor($autor): self
    {
        $this->autor = $autor;

        return $this;
    }

    /**
     * Get the value of quantidade
     */
    public function getQuantidade()
    {
        return $this->quantidade;
    }

    /**
     * Set the value of quantidade
     */
    public function setQuantidade($quantidade): self
    {
        $this->quantidade = $quantidade;

        return $this;
    }

    /**
     * Get the value of valorPago
     */
    public function getValorPago()
    {
        return $this->valorPago;
    }

    /**
     * Set the value of valorPago
     */
    public function setValorPago($valorPago): self
    {
        $this->valorPago = $valorPago;

        return $this;
    }

    /**
     * Get the value of genero
     */
    public function getGenero()
    {
        return $this->genero;
    }

    /**
     * Set the value of genero
     */
    public function setGenero($genero): self
    {
        $this->genero = $genero;

        return $this;
    }
}

//programa principal

$livros = array();

for ($i = 1; $i <= 3; $i++) {
    $livro = new Livro();
    $livro->setTitulo(readline("Insira o livro: "));
   

    $livros[] = $livro;
    
}

echo "Dados dos livros:\n";
$totalGastos = 0;


$livros = [];
$opcao = 0;
do {
    echo "\n-----------MENU-----------\n";
    echo "1- Inserir Livro\n";
    echo "2- listar livro\n";
    echo "3- buscar livro\n";
    echo "0- SAIR\n";
    $opcao = (int)readline("Escolha a opção: ");
    switch ($opcao) {
        case 0:
            echo "Programa encerrado!\n";
            break;
        case 1:
            echo "Inserindo....\n";
            break;
        case 2:
            echo "Listando....\n";
            break;
        case 3:
            echo "buscando....\n";
            break;
        default:
            echo "Opção INVÁLIDA!\n";
    }
} while ($opcao != 0);
