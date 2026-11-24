<?php
declare(strict_types=1);

class TecnicoController{
    public function index():void{
        $tecnicos = [
            ['id' => 1, 'nome' => 'Jorge Carneiro', 'email' => 'jorge@email.com'],
            ['id' => 2, 'nome' => 'Carlos Morato', 'email' => 'morato@email.com'],
            ['id' => 3, 'nome' => 'Luiz Platini', 'email' => 'platini@email.com']
        ];
        foreach($tecnicos as $tecnico){
            echo "ID: {$tecnico['id']}<br>";
            echo "Nome: {$tecnico['nome']}<br>";
            echo "E-mail: {$tecnico['email']}<br><br>";
        }
    }
    public function perfil(string $id): void{
    echo "<h1>Consulta de Técnicos.</h1>";
    echo "<p> Consultando o técnico <strong>ID: {$id}</strong></p>";
}
}
?>