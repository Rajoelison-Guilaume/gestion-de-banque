<?php
include '../database/connection.php';

class ClientController {
    
public static function getAllClients() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM CLIENT");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
   
public static function searchClients($search) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM CLIENT WHERE name LIKE :search OR email LIKE :search");
    $stmt->execute(['search' => '%' . $search . '%']);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    

    public static function getClientById($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM CLIENT WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function createClient($name, $email, $phone) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO CLIENT (name, email, phone) VALUES (:name, :email, :phone)");
        $stmt->execute(['name' => $name, 'email' => $email, 'phone' => $phone]);
    }

    public static function updateClient($id, $name, $email, $phone) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE CLIENT SET name = :name, email = :email, phone = :phone WHERE id = :id");
        $stmt->execute(['id' => $id, 'name' => $name, 'email' => $email, 'phone' => $phone]);
    }

    public static function deleteClient($id) {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM CLIENT WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
    // public static function getClientCount() {
    //     global $pdo;
    //     $stmt = $pdo->query("SELECT COUNT(*) as count FROM CLIENT");
    //     return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    // }
}