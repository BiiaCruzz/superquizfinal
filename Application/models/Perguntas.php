<?php

namespace Application\models;

use Application\core\Database;
use PDO;
class Perguntas

{
  public static function salvar($id_categoria, $perguntas)
  {
    $conn = new Database();
    $result = $conn->executeQuery(
      'INSERT INTO tb_pergunta 
      (id_categoria, pergunta) 
      VALUES (:ID_CATEGORIA, :PERGUNTA)', 
      array(
        ':ID_CATEGORIA' => $id_categoria , 
        ':PERGUNTA' => $perguntas)
);      

    return $result->rowCount();
  }

 public static function excluir($id)
  {
    $conn = new Database();
    $result = $conn->executeQuery(
      'DELETE FROM tb_pergunta WHERE id =:ID', 
    array(':ID' => $id)
);
    return $result->rowCount();
  }

  public static function listarTudo()
  {
    $conn = new Database();
    $result = $conn->executeQuery(
      'SELECT p.id, 
      p.id_categoria, 
      p.pergunta, 
      c.nome 
      FROM tb_pergunta p 
      JOIN tb_categoria c ON p.id_categoria=c.id;');
    return $result->fetchAll(PDO::FETCH_ASSOC);
  }
  
}