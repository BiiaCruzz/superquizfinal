<?php
use Application\core\Controller;

class Usuario extends Controller
{
   public function index()
  {
    $Usuarios = $this->model('Usuarios');
    $data = $Usuarios::listarTudo();

    $this->view('usuario/index', [
      'usuarios' => $data
    ]);
  }

  public function salvar($fe=null)  
  {
    $nome = $_POST['nome'];
    $turma = $_POST['turma'];
    $senha = $_POST['senha'];

    $Usuarios = $this->model('Usuarios');
    $Usuarios::salvar($nome, $turma, $senha);

    if ($fe) {
      $this->redirect('/usuario/login');
      return;
    } else {
      $this->redirect('usuario/index');
    }
  }

  public function excluir($id)
  {
    $Usuarios = $this->model('Usuarios');
    $Usuarios::excluir($id);
    $this->redirect('usuario/index');
  }


public function login()  
  { 
    if(!isset($_POST['nome']) || !isset($_POST['senha'])) {
      $this->view('usuario/login');
      return;
    }

    $nome = $_POST['nome'];
    $senha = $_POST['senha'];

    $Usuarios = $this->model('Usuarios');
    $Usuarios::login($nome, $senha);

    $this->redirect('usuario/index');
  }

public function cadastro()  
  { 
    if(!isset($_POST['nome']) || !isset($_POST['turma']) || !isset($_POST['senha'])) {
      $this->view('usuario/cadastro');
      return;
    }

    $nome = $_POST['nome'];
    $turma = $_POST['turma'];
    $senha = $_POST['senha'];

    $Usuarios = $this->model('Usuarios');
    $Usuarios::cadastro($nome, $turma, $senha);

    $this->redirect('usuario/index');
  }

  

}