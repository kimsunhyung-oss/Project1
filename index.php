<?php

$name = htmlspecialchars(filter_input(INPUT_POST, "name"));
$income = filter_input(INPUT_POST, "income");
$deductions = filter_input(INPUT_POST, "deductions");

$error = "";
$show_results = false;

$agi = 0;

$tax10 = 0;
$tax12 = 0;
$tax22 = 0;
$tax24 = 0;
$tax32 = 0;
$tax35 = 0;
$tax37 = 0;

$total_tax = 0;
$gross_percent = 0;
$agi_percent = 0;

if ($income != "" || $deductions != "")
{
    if (!is_numeric($income) || !is_numeric($deductions))
    {
        $error = "Income and deductions must be numeric values.";
    }
    else
    {
        if ($deductions < 15000)
        {
            $deductions = 15000;
        }

        $agi = $income - $deductions;

        if ($agi < 0)
        {
            $agi = 0;
        }

        if ($agi > 0)
        {
            $taxable = min($agi, 12400);
            $tax10 = $taxable * .10;
        }

        if ($agi > 12400)
        {
            $taxable = min($agi - 12400, 50400 - 12400);
            $tax12 = $taxable * .12;
        }

        if ($agi > 50400)
        {
            $taxable = min($agi - 50400, 105700 - 50400);
            $tax22 = $taxable * .22;
        }

        if ($agi > 105700)
        {
            $taxable = min($agi - 105700, 201775 - 105700);
            $tax24 = $taxable * .24;
        }

        if ($agi > 201775)
        {
            $taxable = min($agi - 201775, 256225 - 201775);
            $tax32 = $taxable * .32;
        }

        if ($agi > 256225)
        {
            $taxable = min($agi - 256225, 640600 - 256225);
            $tax35 = $taxable * .35;
        }

        if ($agi > 640600)
        {
            $taxable = $agi - 640600;
            $tax37 = $taxable * .37;
        }

        $total_tax = $tax10 + $tax12 + $tax22 + $tax24 + $tax32 + $tax35 + $tax37;

        if ($income > 0)
        {
            $gross_percent = ($total_tax / $income) * 100;
        }

        if ($agi > 0)
        {
            $agi_percent = ($total_tax / $agi) * 100;
        }

        $show_results = true;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tax Calculator</title>
</head>
<body>

<h1>Federal Tax Calculator</h1>

<form method="post" action="index.php">

    Name:
    <input type="text" name="name">
    <br><br>

    Gross Income:
    <input type="text" name="income">
    <br><br>

    Total Deductions:
    <input type="text" name="deductions">
    <br><br>

    <input type="submit" value="Calculate Taxes">

</form>

<?php

if ($error != "")
{
    echo "<p>" . $error . "</p>";
}

if ($show_results == true)
{
    echo "<h2>Tax Calculator Results for " . $name . "</h2>";

    echo "Gross Income: $" . number_format($income, 2) . "<br>";
    echo "Total Deductions: $" . number_format($deductions, 2) . "<br>";
    echo "Adjusted Gross Income: $" . number_format($agi, 2) . "<br><br>";

    echo "Taxes Owed at 10% bracket: $" . number_format($tax10, 2) . "<br>";
    echo "Taxes Owed at 12% bracket: $" . number_format($tax12, 2) . "<br>";
    echo "Taxes Owed at 22% bracket: $" . number_format($tax22, 2) . "<br>";
    echo "Taxes Owed at 24% bracket: $" . number_format($tax24, 2) . "<br>";
    echo "Taxes Owed at 32% bracket: $" . number_format($tax32, 2) . "<br>";
    echo "Taxes Owed at 35% bracket: $" . number_format($tax35, 2) . "<br>";
    echo "Taxes Owed at 37% bracket: $" . number_format($tax37, 2) . "<br><br>";

    echo "Total Taxes Owed: $" . number_format($total_tax, 2) . "<br>";
    echo "Taxes Owed as percentage of gross income: " . number_format($gross_percent, 2) . "%<br>";
    echo "Taxes Owed as percentage of adjusted gross income: " . number_format($agi_percent, 2) . "%<br>";
}

?>

</body>
</html>