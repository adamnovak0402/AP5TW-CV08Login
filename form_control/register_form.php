<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if($_POST["password"] !== $_POST["password_again"]){
        echo "hesla nejsou shodná";
        exit();
    }

    //echo "<br>Heslo:";
    //echo $_POST["password"];

    $hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

    //echo "<br>Hash:";
    //echo $hash;

    $servername = "localhost";
    $username = "a_novak";
    $password = "";
    $dbname = "a_novak";
    $port = 3307;

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname;port=$port", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "INSERT INTO users (firstname, lastname, email, password) VALUES (:jmeno, :prijmeni, :email, :heslo)";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':jmeno', $_POST["firstname"], PDO::PARAM_STR);
        $stmt->bindValue(':prijmeni', $_POST["lastname"], PDO::PARAM_STR);
        $stmt->bindValue(':email', $_POST["email"], PDO::PARAM_STR);
        $stmt->bindValue(':heslo', $hash, PDO::PARAM_STR);
        $stmt->execute();
        echo "Uživatel vytvořen";
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }

}