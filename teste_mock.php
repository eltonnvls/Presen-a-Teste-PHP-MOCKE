<?php
// 1) "Contrato" do mensageiro
interface Mensageiro {
    public function enviar(string $para, string $texto): void;
}

class Notificador {
    private $mensageiro;

    public function __construct(Mensageiro $mensageiro) {
        $this->mensageiro = $mensageiro;
    }

    public function avisar(string $email, string $mensagem): void {
        $this->mensageiro->enviar($email, $mensagem);
    }
}

class MensageiroMock implements Mensageiro {
    public bool $foiChamado = false;
    public ?string $paraRecebido = null;
    public ?string $textoRecebido = null;

    public function enviar(string $para, string $texto): void {
        $this->foiChamado   = true;
        $this->paraRecebido = $para;
        $this->textoRecebido = $texto;
    }
}

$mock = new MensageiroMock();
$servico = new Notificador($mock);

$servico->avisar("ana@exemplo.com", "Olá, Ana!");

if ($mock->foiChamado !== true) {
    echo "FALHOU: Notificador não chamou o mensageiro.\n";
    exit(1);
}
if ($mock->paraRecebido !== "ana@exemplo.com") {
    echo "FALHOU: 'para' diferente. Recebi: {$mock->paraRecebido}\n";
    exit(1);
}
if ($mock->textoRecebido !== "Olá, Ana!") {
    echo "FALHOU: 'mensagem' diferente. Recebi: {$mock->textoRecebido}\n";
    exit(1);
}

echo "OK: Notificador chamou o mensageiro com os dados corretos.\n";
