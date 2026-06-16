<?php
class Tabela{
  public $name;
  public $pdo;

  public function __construct($name, $host, $port, $dbname, $user, $password){
    $this->name = $name;
    try{
      $this->pdo = new PDO("pgsql:host=$host; port=$port;dbname=$dbname", $user, $password);
      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO ::ERRMODE_EXCEPTION);
      echo "Conexão executada com sucesso!";
    }catch(PDOException $e){
      die("Erro na conexão: " . $e->getMessage() . "\n");
    }
  }

  public function listarAlunos(){
    try{
    $sql = "SELECT * FROM $this->name";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }catch(PDOException $e){
        die("Erro na conexão: " . $e->getMessage() . "\n");
      }
  }
}

$alunos = new Tabela("alunos", "aws-1-sa-east-1.pooler.supabase.com", "6543", "postgres", "postgres.rliivehjbkyuhajxvdrc", "pyliGDLj07l7zIAA");
print_r($alunos->listarAlunos());
?>