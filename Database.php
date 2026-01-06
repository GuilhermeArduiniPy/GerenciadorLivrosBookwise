<?php



class Database
{
    private $pdo;

    public function __construct($config)
    {
        $this->pdo = new PDO($this->getDsn($config));
    }

    private function getDsn($config)
    {
        $driver = $config['driver'];
        unset($config['driver']);

        $dsn = $driver . ":" . http_build_query($config, '', ';');

        if ($driver == 'sqlite') {
            $dsn =  $driver . ':' . $config['database'];
        }

        return $dsn;
    }

    public function query($query, $class = null, $params = [])
    {
        $prepare = $this->pdo->prepare($query);
        if ($class) {
            $prepare->setFetchMode(PDO::FETCH_CLASS, $class);
        }
        $prepare->execute($params);

        return $prepare;
    }
}

$database = new Database(config()['dbsql']);
