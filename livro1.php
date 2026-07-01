<?php

class Livro
{
    private $titulo;
    private $autor;
    private $quantidade;
    private $valorPago;
    private $genero;


    public function __toString()
    {
        print "titulo: " . $this->getTitulo() . " | ";
        print "autor: " . $this->getAutor() . " | ";
        print "Quantidade: " . $this->getQuantidade() . " | ";
        print "Valor Pago: " . $this->getValorPago() . " | ";
        print "genero: " . $this->getGenero() . " | ";

    }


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
            $livro = new Livro();
            $livro->setTitulo(readline("Insira o livro: "));
            $livro->setAutor(readline("informe o autor do livro: \n"));
            $livro->setGenero(readline("Insira o genero do livro: "));
            $livro->setValorPago(readline("informe o valor do livro: \n"));
   
            $livros[] = $livro;

            break;
        case 2:
            echo "Dados dos livros:\n";
            echo $livro;
            
            break;
        case 3:
            echo "buscando....\n";
            break;

        case 4:
            echo "calculando gastos....\n";
            $totalGastos = 0;
            break;

        
        default:
            echo "Opção INVÁLIDA!\n";
    }
} while ($opcao != 0);
