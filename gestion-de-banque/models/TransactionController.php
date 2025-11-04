<?php
include '../database/connection.php';

class TransactionController {
    
public static function searchTransactions($search) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM TRANSACTION WHERE id LIKE :search OR account_id LIKE :search OR type LIKE :search");
    $stmt->execute(['search' => '%' . $search . '%']);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public static function getAllTransactions() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM TRANSACTION");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function createTransaction($account_id, $amount, $type) {
        global $pdo;

        // Vérification du type de transaction
        if (!in_array($type, ['credit', 'debit', 'transfer'])) {
            throw new Exception("Type de transaction invalide.");
        }

        // Mise à jour du solde du compte
        $stmt = $pdo->prepare("SELECT balance FROM ACCOUNT WHERE id = :account_id");
        $stmt->execute(['account_id' => $account_id]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account) {
            throw new Exception("Compte introuvable.");
        }

        $newBalance = $type === 'credit' ? $account['balance'] + $amount : $account['balance'] - $amount;

        if ($newBalance < 0) {
            throw new Exception("Solde insuffisant pour effectuer cette transaction.");
        }

        $pdo->beginTransaction();

        // Insérer la transaction
        $stmt = $pdo->prepare("INSERT INTO TRANSACTION (account_id, amount, type) VALUES (:account_id, :amount, :type)");
        $stmt->execute(['account_id' => $account_id, 'amount' => $amount, 'type' => $type]);

        // Mettre à jour le solde du compte
        $stmt = $pdo->prepare("UPDATE ACCOUNT SET balance = :balance WHERE id = :account_id");
        $stmt->execute(['balance' => $newBalance, 'account_id' => $account_id]);

        $pdo->commit();
    }

    public static function deleteTransaction($id) {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM TRANSACTION WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public static function getTransactionById($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM TRANSACTION WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function updateTransaction($id, $amount, $type) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE TRANSACTION SET amount = :amount, type = :type WHERE id = :id");
        $stmt->execute(['id' => $id, 'amount' => $amount, 'type' => $type]);
    }

}