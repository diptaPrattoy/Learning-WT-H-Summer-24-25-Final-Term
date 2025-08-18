<?php
class BankAccount {
    private $accountNumber;
    private $accountHolderName;
    private $balance;
    private $accountType;
    private $transactionHistory;

    public function __construct($accountNumber, $accountHolderName, $initialBalance, $accountType) {
        $this->accountNumber = $accountNumber;
        $this->accountHolderName = $accountHolderName;
        $this->balance = $initialBalance;
        $this->accountType = $accountType;
        $this->transactionHistory = [];

        echo "Account Created: $this->accountNumber - $this->accountHolderName<br>";
        echo "Initial Balance: $" . number_format($this->balance, 2) . "<br><br>";
    }

    // Deposit
    public function deposit($amount) {
        $success = false;
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Deposit of $" . number_format($amount, 2) . " successful. New balance: $" . number_format($this->balance, 2) . "<br>";
            $success = true;
        } else {
            echo "Deposit of \${$amount} failed. Invalid amount.<br>";
        }

        //updatating transation
        $this->transactionHistory[] = [
            "type" => "Deposit",
            "amount" => $amount,
            "balance_after" => $this->balance,
            "timestamp" => date("Y-m-d H:i:s"),
            "success" => $success
        ];
    }

    // Withdraw
    public function withdraw($amount) {
        $success = false;
        if ($amount <= 0) {
            echo "Withdrawal of \${$amount} failed. Invalid amount.<br>";
        } elseif ($amount > $this->balance) {
            echo "Withdrawal of $" . number_format($amount, 2) . " failed. Insufficient funds.<br>";
        } else {
            $this->balance -= $amount;
            echo "Withdrawal of $" . number_format($amount, 2) . " successful. New balance: $" . number_format($this->balance, 2) . "<br>";
            $success = true;
        }

        $this->transactionHistory[] = [
            "type" => "Withdrawal",
            "amount" => $amount,
            "balance_after" => $this->balance,
            "timestamp" => date("Y-m-d H:i:s"),
            "success" => $success
        ];
    }
