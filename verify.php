<?php

function checkVotingAge() {

    $name = $_POST['full_name'];
    $birthYear = $_POST['birth_year'];

    $currentYear = 2026;

    $age = $currentYear - $birthYear;

    echo "<h2>Welcome, $name</h2>";

    if ($age >= 18) {
        echo "<p style='color:green; font-size:20px;'>Verification Successful ✔ You are eligible to vote.</p>";
    } else {
        echo "<p style='color:red; font-size:20px;'>Access Denied ❌ You are under 18.</p>";
    }
}

// Call function
checkVotingAge();

?>