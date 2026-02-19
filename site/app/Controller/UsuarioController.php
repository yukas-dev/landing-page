<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Usuario;
use App\Adapter\DatabaseAdapter;

class UsuarioController extends AbstractController
{
    public function add(): void
    {
        if (empty($_POST)) {
            $this->view('usuarios/add');
            return;
        }

        // 🔥 Injeção do Adapter no Usuario
        $usuario = new Usuario(new DatabaseAdapter());

        $usuario->nome = $_POST['nome'];
        $usuario->email = $_POST['email'];
        $usuario->senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

        $usuario->insert();

        echo "Novo usuario cadastrado com sucesso!";
    }

    public function edit(): void
    {
        $this->view('usuarios/edit');
    }

    public function list(): void
    {
        $usuarios = Usuario::all();

        $this->view('usuarios/list', [
            'usuarios' => $usuarios,
        ]);
    }

    public function getAll(): void
    {
        // Buscando dados do banco
        $usuarios = Usuario::all();

        header('Content-type: application/json');

        echo json_encode($usuarios);

        exit;
    }
}
