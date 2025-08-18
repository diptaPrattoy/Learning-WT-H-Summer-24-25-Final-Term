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
        }

        // Store transaction directly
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

        } else  {
            $this->balance -= $amount;
            echo "Withdrawal of $" . number_format($amount, 2) . " successful. New balance: $" . number_format($this->balance, 2) . "<br>";
            $success = true;
        }

        // Store transaction directly
        $this->transactionHistory[] = [
            "type" => "Withdrawal",
            "amount" => $amount,
            "balance_after" => $this->balance,
            "timestamp" => date("Y-m-d H:i:s"),
            "success" => $success
        ];
    }

    // Check Balance
    public function checkBalance() {
        echo "Current Balance: $" . number_format($this->balance, 2) . "<br>";
        return $this->balance;
    }

    // Get Account Info
    public function getAccountInfo() {
        echo "<br> Account Information <br>";
        echo "Account Number: $this->accountNumber<br>";
        echo "Account Holder: $this->accountHolderName<br>";
        echo "Account Type: $this->accountType<br>";
        echo "Current Balance: $" . number_format($this->balance, 2) . "<br>";
    }

    // Get Transaction History
    public function getTransactionHistory() {
        echo "<br> Transaction History <br>";
        if (empty($this->transactionHistory)) {
            echo "No transactions yet.<br>";
            return;
        }
        else{

            // foreach($this->transactionHistory as $key=>$value){

            //     echo "deposit : $value[amount] <br>";
            //     echo "withdrawer: $"


            // }

            // //second one

             foreach ($this->transactionHistory as $index => $transaction) {
            $num = $index + 1;
            $status = $transaction['success'] ? "" : " (Failed)";
            echo "{$num}. {$transaction['type']}: " .
                 ($transaction['type'] == "Deposit" ? "+" : "-") .
                 "$" . number_format($transaction['amount'], 2) .
                 " (Balance: $" . number_format($transaction['balance_after'], 2) . ") - " .
                 $transaction['timestamp'] . $status . "<br>";
        }

        }

    }
}




//testing
echo "=== Personal Banking System ===<br><br>";


// Account1
echo "<br><br>Account 1<br><br>";
$account1 = new BankAccount("ACC001", "Alice Johnson", 1500.75, "Savings");

$account1->deposit(200.50);
$account1->deposit(-50);
$account1->withdraw(100.00);
$account1->withdraw(5000);

$account1->getAccountInfo();
$account1->getTransactionHistory();

echo "<br><br>ACcount 2 <br><br>";


// Account 2
$account2 = new BankAccount("ACC002", "Bob Wilson", 800.00, "Checking");


$account2->deposit(150.00);
$account2->withdraw(50.00);
$account2->withdraw(300.00);

$account2->getAccountInfo();
$account2->getTransactionHistory();
?>