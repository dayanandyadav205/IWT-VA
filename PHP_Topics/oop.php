<?php
class BankAccount
{
    public function __construct(public $balance = 1000) {}

    public function deposit(float $amount)
    {
        if ($amount <= 0) {
            return "Invalid amount";
        }
        $this->balance += $amount;
        return "Deposited ₹$amount";
    }

    public function withdraw(float $amount)
    {
        if ($amount <= 0 || $amount > $this->balance) {
            return "Insufficient balance";
        }
        $this->balance -= $amount;
        return "Withdrew ₹$amount";
    }
}

$account = new BankAccount((float) ($_POST['balance'] ?? 1000));
$msg = "";

if ($_POST) {
    $amt = (float) $_POST['amount'];
    if (isset($_POST['deposit'])) $msg = $account->deposit($amt);
    if (isset($_POST['withdraw'])) $msg = $account->withdraw($amt);
    if (isset($_POST['reset'])) $account->balance = 1000;
}
?>
<!DOCTYPE html>
<html>

<body>
    <?php include '../include/header.php'; ?>

    <h1>OOP With PHP</h1>
    <h2>Balance: &#8377;<?= $account->balance ?></h2>

    <form method="POST">
        <input type="hidden" name="balance" value="<?= $account->balance ?>">
        <input type="number" name="amount" placeholder="Amount">
        <button name="deposit">Deposit</button>
        <button name="withdraw">Withdraw</button>
        <button name="reset">Reset</button>
    </form>

    <p><?= $msg ?></p>
</body>

</html>