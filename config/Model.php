<?php
/**
 * Created by PhpStorm.
 * User: Diallo
 * Date: 10/04/2019
 * Time: 11:52
 */
namespace config;

class  Model
{

    private static $_dbb;

    // Instancie la connexion
     private static function setBdd()
      {
        self::$_dbb = new \PDO(getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=ges_organisations;charset=utf8', getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '');
        self::$_dbb->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_WARNING);
      }

    // Récupere la connexion
    public static function getBdd() : \PDO
     {
     if(self::$_dbb == null){
        self::setBdd();
     }
     return self::$_dbb;
   }

    public static function getConnectionOracle()
    {
        $tns = " 
                (DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = ".getenv('ORACLE_HOST').")(PORT = ".(getenv('ORACLE_PORT') ?: '1521').")))
                (CONNECT_DATA = (SERVER = DEDICATED)(SID = ".getenv('ORACLE_SID').")))
            ";
            
        $db_username = getenv('ORACLE_USER');
        $db_password = getenv('ORACLE_PASSWORD');
        try{
            $conn = new \PDO("oci:dbname=".$tns,$db_username,$db_password);
           
            return $conn;
        }catch(\PDOException $e){
            echo ("Erreur d'accès à la base de données !");
        }
    }

    public static function getConnectionSQLServer()
    {
        //use any of these or check exact MSSQL ODBC drivername in "ODBC Data Source Administrator"
        $mssqldriver = '{SQL Server}';
        //$mssqldriver = '{SQL Server Native Client 11.0}';
        //$mssqldriver = '{ODBC Driver 11 for SQL Server}';

        $hostname=getenv('MSSQL_HOST');
        $dbname=getenv('MSSQL_DB');
        $username=getenv('MSSQL_USER');
        $password=getenv('MSSQL_PASSWORD');
        try {
            $dbDB = new \PDO("odbc:Driver=$mssqldriver;Server=$hostname;Database=$dbname", $username, $password);
            //var_dump($dbDB); die();
        }
        catch (\Exception $ex) {
            die("Erreur au serveur de la base de données ! ");
        }
        return $dbDB;
    }

   
}
