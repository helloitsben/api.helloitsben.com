<?php
namespace App\DatabaseUtil;

class StoredProcGateways {

    private  $dbConnection;

    public function __construct($dbConnection) {
        $this->dbConnection = $dbConnection;
    }

    public function callProcedure($name, $params = []) {
        // Prepare the SQL statement
        $sql = "CALL $name(" . implode(',', array_fill(0, count($params), '?')) . ")";
        $stmt = $this->dbConnection->prepare($sql);

        // Bind parameters
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param);
        }

        // Execute the statement
        $stmt->execute();

        // Return the result
        return $stmt->fetchAll();
    }
}

?>