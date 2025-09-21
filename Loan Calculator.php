<?php
// loan_calculator.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = trim($_POST['full_name']);
    $monthlySalary = floatval($_POST['monthly_salary']);

    // Business rules
    $loanMultiplier = 4.8; // Eligible loan = salary * 4.8
    $interestRate = 10;    // fixed 10%
    $repaymentYears = 3;   // fixed 3 years

    if ($monthlySalary >= 3000) {
        $eligibleLoan = $monthlySalary * $loanMultiplier;
    } else {
        $errorMessage = "Sorry, you are not eligible to apply for a loan. 
         Minimum monthly salary required is KSH 3,000.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Loan Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center mb-6">Loan Calculator</h1>
        <form method="post" class="space-y-4">
            <div>
                <label class="block font-medium">Full Name:</label>
                <input type="text" name="full_name" required class="w-full border px-3 py-2 rounded"
                    value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
            </div>
            <div>
                <label class="block font-medium">Monthly Salary (KES):</label>
                <input type="number" step="0.01" name="monthly_salary" required class="w-full border px-3 py-2 rounded"
                    value="<?= htmlspecialchars($_POST['monthly_salary'] ?? '') ?>">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Calculate Loan
            </button>
        </form>

        <?php if (isset($eligibleLoan)): ?>
            <div class="mt-6 p-4 bg-gray-50 rounded">
                <h2 class="text-lg font-semibold mb-2">LOAN DETAILS for: <?= htmlspecialchars($fullName) ?></h2>
                <p><strong>Eligible Loan Amount:</strong> KSH <?= number_format($eligibleLoan, 2) ?></p>
                <p><strong>Interest Rate:</strong> <?= $interestRate ?>%</p>
                <p><strong>Repayment Duration:</strong> <?= $repaymentYears ?> years</p>
            </div>
        <?php elseif (isset($errorMessage)): ?>
            <div class="mt-6 p-4 bg-red-100 text-red-700 rounded">
                <?= $errorMessage ?>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>