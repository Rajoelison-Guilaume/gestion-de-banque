<?php
include '../database/connection.php';

class AccountController {
   
public static function searchAccounts($search) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM ACCOUNT WHERE id LIKE :search OR client_id LIKE :search");
    $stmt->execute(['search' => '%' . $search . '%']);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public static function getAllAccounts() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM ACCOUNT");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAccountById($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM ACCOUNT WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function createAccount($client_id, $balance) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO ACCOUNT (client_id, balance) VALUES (:client_id, :balance)");
        $stmt->execute(['client_id' => $client_id, 'balance' => $balance]);
    }

    public static function updateAccount($id, $balance) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE ACCOUNT SET balance = :balance WHERE id = :id");
        $stmt->execute(['id' => $id, 'balance' => $balance]);
    }

    public static function deleteAccount($id) {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM ACCOUNT WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}