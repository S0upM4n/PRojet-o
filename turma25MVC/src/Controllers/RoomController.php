<?php
namespace Morainstein\Mvc\Controllers;

use Morainstein\Mvc\Models\Entities\User;
use Morainstein\Mvc\Models\Entities\EntityException;
use Morainstein\Mvc\Models\Repositories\UserRepository;
use Morainstein\Mvc\Controllers\UserController;
use Morainstein\Mvc\Models\Entities\Entity;
use Morainstein\Mvc\Models\Entities\Room;
use Morainstein\Mvc\Models\Entities\Room as RoomEntity;
use Morainstein\Mvc\Models\Repositories\RoomRepository;
use Morainstein\Mvc\Utils\Util;
use PDO;
use Ramsey\Uuid\Uuid;

class RoomController extends Controller
{
    private RoomRepository $repository;

    public function __construct() {
         $this->repository = new RoomRepository();
    }
    public function createSala()
    {
        session_start();
        try {
            $nome = $_POST['nome'];
            $criador = $_SESSION['nome'] ?? 'N/A';

            $room = new Room($nome, null, $criador);
            $this->repository->addSala($room);
                        
            redirectTo('/ProjetãoAlfa/turma25MVC/public/index.php/dashboard');

        } catch (EntityException $e) {
            // Pass error message and submitted data back to home view
            $users = (new UserRepository())->all();
            view('dashboard', [
                'users' => $users,
                'error' => $e->getMessage(),
                'errorType' => 'criarSala',
                'nome' => $_POST['nome'] ?? '',
            ]);
        }
        
    }

    public function findSala()
    {
        session_start();
        $salaId = $_POST['ID'] ?? '';
        if(strlen($salaId) !== 32){
            $users = (new UserRepository())->all();
            view('dashboard', [
                'users' => $users,
                'error' => "ID de sala inválido.",
                'errorType' => 'entrarSala',
                'nome' => $_POST['ID'] ?? '',
            ]);
            return;
        }
        $sala = $this->repository->findSalaById($salaId);
        if(!$sala){ 
            $users = (new UserRepository())->all();
            view('dashboard', [
                'users' => $users,
                'error' => "Sala não encontrada.",
                'errorType' => 'entrarSala',
                'nome' => $_POST['ID'] ?? '',
            ]);
            return;
        } else {
            $_SESSION['idsala'] = $salaId;
            redirectTo('/ProjetãoAlfa/turma25MVC/public/index.php/sala');
        }

    }

    public function sala()
    {
        session_start();

        $salaId = $_SESSION['idsala'];
        $sala = $this->repository->findSalaById($salaId);
        if (!$sala) {
            redirectTo('/ProjetãoAlfa/turma25MVC/public/index.php/dashboard');
            return;
        }
        view('sala', ['sala' => $sala]);
    }
}