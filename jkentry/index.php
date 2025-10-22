<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission Control</title>
    <style>
        /* CSS to style the buttons */
        .enabled {
            background-color: green;
            color: white;
        }
        .disabled {
            background-color: gray;
            color: white;
        }
    </style>
</head>
<body>

<?php
    // Variables to track which buttons should be enabled
    $isForm1Submitted = false;
    $isForm2Submitted = false;
    $isForm3Submitted = false;

    // PHP logic to handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['form1'])) {
            echo "<p>Form 1 submitted successfully!</p>";
            $isForm1Submitted = true;
        } elseif (isset($_POST['form2'])) {
            echo "<p>Form 2 submitted successfully!</p>";
            $isForm1Submitted = true;
            $isForm2Submitted = true;
        } elseif (isset($_POST['form3'])) {
            echo "<p>Form 3 submitted successfully!</p>";
            //$isForm1Submitted = true;
            $isForm2Submitted = true;
            $isForm3Submitted = true;
        }
    }
?>

<!-- Form 1 -->
<form method="post" action="">
    <input type="hidden" name="form1" value="1">
    <button type="submit" id="submit1" class="<?= $isForm1Submitted ? 'disabled' : 'enabled' ?>" <?= $isForm1Submitted ? 'disabled' : '' ?>>Submit Form 1</button>
</form>

<!-- Form 2 -->
<form method="post" action="">
    <input type="hidden" name="form2" value="1">
    <button type="submit" id="submit2" class="<?= $isForm2Submitted ? 'disabled' : ($isForm1Submitted ? 'enabled' : 'disabled') ?>" <?= $isForm1Submitted && !$isForm2Submitted ? '' : 'disabled' ?>>Submit Form 2</button>
</form>

<!-- Form 3 -->
<form method="post" action="">
    <input type="hidden" name="form3" value="1">
    <button type="submit" id="submit3" class="<?= $isForm3Submitted ? 'disabled' : ($isForm2Submitted ? 'enabled' : 'disabled') ?>" <?= $isForm2Submitted && !$isForm3Submitted ? '' : 'disabled' ?>>Submit Form 3</button>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // JavaScript to dynamically enable/disable buttons based on PHP state
        function enableButton(buttonId) {
            var button = document.getElementById(buttonId);
            button.disabled = false;
            button.classList.remove('disabled');
            button.classList.add('enabled');
        }

        function disableButton(buttonId) {
            var button = document.getElementById(buttonId);
            button.disabled = true;
            button.classList.remove('enabled');
            button.classList.add('disabled');
        }

        // Checking the state of each button to maintain consistency
        <?php if ($isForm1Submitted): ?>
            disableButton('submit1');
        <?php endif; ?>

        <?php if ($isForm1Submitted && !$isForm2Submitted): ?>
            enableButton('submit2');
        <?php endif; ?>

        <?php if ($isForm2Submitted && !$isForm3Submitted): ?>
            enableButton('submit3');
        <?php endif; ?>
    });
</script>

</body>
</html>
