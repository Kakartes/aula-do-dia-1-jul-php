<?php

class Livro {
    private $titulo;
    private $autor;
    private $quantidade;
    private $valorPago;

    public function __construct(string $titulo = '', string $autor = '', int $quantidade = 0, float $valorPago = 0.0)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->quantidade = $quantidade;
        $this->valorPago = $valorPago;
    }

    public function IncerirLivro(): void
    {
        $this->titulo = $this->lerEntrada('Título: ');
        $this->autor = $this->lerEntrada('Autor: ');
        $this->quantidade = (int) $this->lerEntrada('Quantidade: ');
        $this->valorPago = (float) str_replace(',', '.', $this->lerEntrada('Valor pago: '));
    }

    public function ListarLivro(): void
    {
        echo "Título: {$this->titulo}\n";
        echo "Autor: {$this->autor}\n";
        echo "Quantidade: {$this->quantidade}\n";
        echo "Valor pago: R$ " . number_format($this->valorPago, 2, '.', '') . "\n";
    }

    public function BuscarLivro(): void
    {
        $this->ListarLivro();
    }

    public function TotalGasto(): float
    {
        return $this->valorPago * $this->quantidade;
    }

    private function lerEntrada(string $texto): string
    {
        echo $texto;
        $entrada = fgets(STDIN);
        return trim($entrada !== false ? $entrada : '');
    }
}

function lerOpcao(): string
{
    echo "\n Menu: \n";
    echo "1 - Inserir livro\n";
    echo "2 - Listar livros\n";
    echo "3 - Buscar livro\n";
    echo "4 - Total gasto\n";
    echo "0 - Sair do programa\n";
    echo "Escolha uma opção: ";

    $entrada = fgets(STDIN);
    return trim($entrada !== false ? $entrada : '');
}

$livros = [];

while (true) {
    $opcao = lerOpcao();

    switch ($opcao) {
        case '1':
            $livro = new Livro();
            $livro->IncerirLivro();
            $livros[] = $livro;
            echo "Livro inserido com sucesso.\n";
            break;

        case '2':
            if (empty($livros)) {
                echo "Nenhum livro cadastrado.\n";
                break;
            }

            foreach ($livros as $indice => $livro) {
                echo "\nÍndice: {$indice}\n";
                $livro->ListarLivro();
            }
            break;

        case '3':
            echo "Digite o índice do livro: ";
            $entrada = fgets(STDIN);
            $indice = trim($entrada !== false ? $entrada : '');

            if ($indice === '' || !ctype_digit($indice) || !array_key_exists((int) $indice, $livros)) {
                echo "Livro não encontrado.\n";
                break;
            }

            $livros[(int) $indice]->BuscarLivro();
            break;

        case '4':
            $total = 0.0;
            foreach ($livros as $livro) {
                $total += $livro->TotalGasto();
            }
            echo "Valor gasto com livros: R$ " . number_format($total, 2, '.', '') . "\n";
            break;

        case '0':
            echo "Encerrando o programa.\n";
            exit(0);

        default:
            echo "Opção inválida. Tente novamente.\n";
            break;
    }
}
