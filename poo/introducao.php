<?php

/**
 * Introdução ao POO usando analogia em carros
 * 
 * carro -> rodas, portas, motor, cor, modelo, marca etc....
 * O carro é um objeto, e suas características (propriedades) são atributos, e suas ações são métodos.
 * ---------------------------------------------------------------------------------------------------
 * (classe) carro
 * 
 *  propriedades: rodas, portas, motor, cor, modelo, marca
 *  métodos: ligar, desligar, acelerar, frear, buzinar
 */

class Carro 
{
    // Propriedades
    public $rodas = 4;
    public $portas = 2;
    public $cor = "preto";
    public $motor = false;
    public $velocidade = 0;

    // Métodos
    public function ligar()
    {
        $this->motor = true; //
    }

    public function desligar()
    {
        $this->motor = false;
    }

    public function verificarPainel()
    {
        // echo "Motor: {$this->motor}\n"; // verificando se o motor está ligado ou desligado}"
        if ($this->motor) {
            echo "O carro está ligado.\n"; // mensagem caso o motor esteja ligado
        } else {
            echo "O carro está desligado.\n"; // mensagem caso o motor esteja desligado
        }

        echo "Velocidade: {$this->velocidade} km/h\n"; // verificando a velocidade do carro
    }

    public function acelerar()
    {
        if ($this->motor) { // verificando se o motor esta ligado
            $this->velocidade += 10; // aumentando a velocidade em 10 km/h
        } else {
            echo "O carro está desligado, ligue o motor para acelerar.\n"; // mensagem de erro caso o motor esteja desligado
        }
    }
}

// Instanciando a classe Carro new Classe()
$bmw = new Carro(); // criando um carro da marca BMW, que é um objeto da classe Carro

$bmw->ligar(); // ligando o carro BMW chamando o método ligar() do objeto $bmw
$bmw->acelerar(); // acelerando o carro BMW chamando o método acelerar() do objeto $bmw
$bmw->acelerar(); // acelerando o carro BMW chamando o método acelerar() do objeto $bmw
$bmw->acelerar(); // acelerando o carro BMW chamando o método acelerar() do objeto $bmw
$bmw->acelerar(); // acelerando o carro BMW chamando o método acelerar() do objeto $bmw

$bmw->verificarPainel(); // verificando o painel do carro BMW chamando o método verificarPainel() do objeto $bmw




// $bmw->ligar(); // Chamando o método ligar() do objeto $bmw
// $bmw->desligar();

// echo "O carro tem {$bmw->rodas} rodas e {$bmw->portas} portas, e a cor dele é {$bmw->cor}";