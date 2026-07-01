<?php

function lerEntrada($mensagem)
{
    echo $mensagem;
    return trim(fgets(STDIN));
}

class Prato
{
    private $descricao;
    private $quantidade;
    private $valorTotal;

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao): self
    {
        $this->descricao = $descricao;
        return $this;
    }

    public function getQuantidade()
    {
        return $this->quantidade;
    }

    public function setQuantidade($quantidade): self
    {
        $this->quantidade = $quantidade;
        return $this;
    }

    public function getValorUnitario()
    {
        return $this->valorTotal;
    }

    public function setValorTotal($valorTotal): self
    {
        $this->valorTotal = $valorTotal;
        return $this;
    }

    public function getValorTotal()
    {
        return $this->quantidade * $this->valorTotal;
    }
}

$pratos = array();

for ($i = 1; $i <= 3; $i++) {
    $prato = new Prato();
    $prato->setDescricao(lerEntrada("Informe a descrição do prato {$i}: "));
    $prato->setQuantidade((int) lerEntrada("Informe a quantidade do prato {$i}: "));
    $prato->setValorTotal((float) lerEntrada("Informe o valor unitário do prato {$i}: "));

    $pratos[] = $prato;
}

echo "Dados dos pratos:\n";
$totalJanta = 0;

foreach ($pratos as $indice => $prato) {
    $valorPrato = $prato->getValorTotal();
    $totalJanta += $valorPrato;

    echo "Prato " . ($indice + 1) . ":\n";
    echo "Descrição: " . $prato->getDescricao() . "\n";
    echo "Quantidade: " . $prato->getQuantidade() . "\n";
    echo "Valor unitário: " . number_format($prato->getValorUnitario(), 2, ',', '.') . "\n";
    echo "Valor total do prato: " . number_format($valorPrato, 2, ',', '.') . "\n\n";
}

echo "Valor total gasto com a janta: " . number_format($totalJanta, 2, ',', '.') . "\n";