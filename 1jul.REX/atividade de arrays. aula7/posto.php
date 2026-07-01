<?php

class Posto {
    private $estoque;
    private $abastecimentos;

    public function __construct() {
        $this->estoque = 0;
        $this->abastecimentos = [];
    }

    public function abastecer(int $litros): bool {
        if ($litros <= 0) {
            return false;
        }

        if ($litros <= $this->estoque) {
            $this->estoque -= $litros;
            $this->abastecimentos[] = $litros;
            return true;
        }

        return false;
    }

    public function reporEstoque(int $litros): void {
        if ($litros > 0) {
            $this->estoque += $litros;
        }
    }

    public function listarAbastecimentos(): array {
        return $this->abastecimentos;
    }

    public function getEstoque(): int {
        return $this->estoque;
    }
}

function lerInteiro(string $mensagem): int {
    echo $mensagem;
    $entrada = trim(fgets(STDIN));
    if ($entrada === false || $entrada === '') {
        return 0;
    }
    return intval($entrada);
}

$posto = new Posto();

while (true) {
    echo "\nMenu:\n";
    echo "1) Abastecer\n";
    echo "2) Repor estoque\n";
    echo "3) Listar abastecimentos\n";
    echo "0) Sair\n";
    echo "Escolha uma opcao: ";

    $opcao = trim(fgets(STDIN));
    if ($opcao === false) {
        break;
    }

    switch ($opcao) {
        case '1':
            $litros = lerInteiro("Quantidade de litros para abastecer: ");
            if ($posto->abastecer($litros)) {
                echo "Abastecimento realizado: $litros litros.\n";
                echo "Estoque restante: " . $posto->getEstoque() . " litros.\n";
            } else {
                echo "Nao foi possivel abastecer. Verifique o estoque ou informe uma quantidade valida.\n";
            }
            break;

        case '2':
            $litros = lerInteiro("Quantidade de litros para repor no estoque: ");
            $posto->reporEstoque($litros);
            echo "Estoque atualizado: " . $posto->getEstoque() . " litros.\n";
            break;

        case '3':
            $abastecimentos = $posto->listarAbastecimentos();
            if (empty($abastecimentos)) {
                echo "Nenhum abastecimento registrado.\n";
            } else {
                foreach ($abastecimentos as $indice => $quantidade) {
                    $numero = $indice + 1;
                    echo "Abastecimento $numero: $quantidade litros\n";
                }
            }
            break;

        case '0':
            echo "Saindo do programa.\n";
            exit(0);

        default:
            echo "Opcao invalida. Tente novamente.\n";
            break;
    }
}
