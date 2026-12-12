<?php
// Both initial loads and submissions can contain newly generated passwords.
header('Cache-Control: no-store');
const MAX_PASSWORDS = 1000;
const PASSWORD_SYMBOLS = '@#$%^&*-_=+:.?()<>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Generator</title>
    <link rel="stylesheet" href="style.css?v=6">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:wght@500&family=Fira+Code&family=Gabarito:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
    <h1>Password Generator</h1>
    <p>Please fill out the following form to generate a random password.</p>
    <p>The generated password(s) will meet the following criteria:</p>
    <ul>
        <li>At least one numeric digit</li>
        <li>At least one capital letter</li>
        <li>At least one lowercase letter</li>
        <li>At least one symbol from the following set:
            <ul>
                <li><code><?= htmlspecialchars(implode(' ', str_split(PASSWORD_SYMBOLS)), ENT_QUOTES, 'UTF-8') ?></code></li>
            </ul>
        </li>
        <li>Excludes characters that can be easily confused:
            <ul>
                <li><code>i ! I l | 1 0 O 8 B v u [ ] { }</code></li>
            </ul>
        </li>
    </ul>

    <br>

    <?php
    $allowLetterFirst = ($_POST['allow_letter_first'] ?? '') === '1';
    $allowSpaces = ($_POST['allow_spaces'] ?? '') === '1';
    ?>
    <form method="post">
        <div class="formgroup">
            <label for="length">Password Length <span class="range">(6–32):</span></label>
            <input type="number" id="length" name="length" min="6" max="32" required value="16">
        </div>
        <div class="formgroup">
            <label for="count">Number of Passwords <span class="range">(1–<?= MAX_PASSWORDS ?>):</span></label>
            <input type="number" id="count" name="count" min="1" max="<?= MAX_PASSWORDS ?>" required value="10">
        </div>
        <div class="formgroup options">
            <label for="allow_letter_first">Allow letter for first character</label>
            <input type="checkbox" id="allow_letter_first" name="allow_letter_first" value="1"
                   autocomplete="off"<?= $allowLetterFirst ? ' checked' : '' ?>>
            <label for="allow_spaces">Allow spaces in password</label>
            <input type="checkbox" id="allow_spaces" name="allow_spaces" value="1"
                   autocomplete="off"<?= $allowSpaces ? ' checked' : '' ?>>
        </div>
        <div class="formgroup">
            <button type="submit">Generate Passwords</button>
            <button type="button" onclick="window.location.href=window.location.href">Reset / Reload</button>
        </div>
    </form>

<?php

function hasValidSpacePlacement($password) {
    return $password[0] !== ' '
        && $password[strlen($password) - 1] !== ' '
        && strpos($password, '  ') === false;
}

function generatePassword($length = 16, $count = 10, $allowLetterFirst = false, $allowSpaces = false) {
    if (!is_int($length) || $length < 6 || $length > 32) {
        throw new InvalidArgumentException('Password length must be an integer between 6 and 32.');
    }
    if (!is_int($count) || $count < 1 || $count > MAX_PASSWORDS) {
        throw new InvalidArgumentException('Password count is outside the allowed range.');
    }

    $passwords = [];

    $lowerCase = "abcdefghjkmnpqrstwxyz";
    $upperCase = "ACDEFGHJKLMNPQRSTWXYZ";
    $numbers = "2345679";
    $symbols = PASSWORD_SYMBOLS;
    $visible = $lowerCase . $upperCase . $numbers . $symbols;

    $pools = array_fill(0, $length, $allowSpaces ? $visible . ' ' : $visible);
    $pools[0] = $allowLetterFirst ? $visible : $numbers . $symbols;
    $pools[$length - 1] = $visible;

    while (count($passwords) < $count) {
        $password = '';
        foreach ($pools as $pool) {
            $password .= $pool[random_int(0, strlen($pool) - 1)];
        }

        // Reject the whole draw so every valid password remains equally likely.
        if (strpbrk($password, $lowerCase) === false ||
            strpbrk($password, $upperCase) === false ||
            strpbrk($password, $numbers) === false ||
            strpbrk($password, $symbols) === false ||
            !hasValidSpacePlacement($password)) {
            continue;
        }
        $passwords[] = $password;
    }

    return $passwords;
}

$passwords = [];
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $length = filter_var($_POST['length'] ?? null, FILTER_VALIDATE_INT);
        $count = filter_var($_POST['count'] ?? null, FILTER_VALIDATE_INT);
        $passwords = generatePassword($length, $count, $allowLetterFirst, $allowSpaces);
    } else {
        $passwords = generatePassword();
    }
} catch (InvalidArgumentException $e) {
    echo '<p role="alert">Invalid input. Use whole numbers from 6 to 32 for length and 1 to ' . MAX_PASSWORDS . ' for count.</p>';
} catch (Throwable $e) {
    // A failure anywhere in the batch must never trigger default or partial results.
    echo '<p role="alert">Unable to generate passwords securely. Please try again later.</p>';
}

if (!empty($passwords)) {
    $characters = strlen($passwords[0]);
    echo "<h2>Generated Passwords:</h2><pre id='passwords' style='--characters: $characters'>";
    foreach ($passwords as $password) {
        $escapedPassword = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');
        // Keep the actual ASCII space in the text. CSS draws the marker.
        $displayPassword = str_replace(' ', '<span class="password-space"> </span>', $escapedPassword);
        echo "<span class='password-row'><span class='password'>" . $displayPassword . "</span>";
        echo "<button class='button-fixed-width' aria-live='polite' onclick='copyToClipboard(this)'>Copy</button>";
        echo "<span class='copy-feedback' role='status'></span></span>";
    }
    echo "</pre>";
}

?>

<script>
// Browsers can copy styled selections as HTML as well as plain text.
document.addEventListener('copy', function(event) {
    const selection = window.getSelection();
    const results = document.getElementById('passwords');
    if (!results || !selection || selection.isCollapsed || !event.clipboardData ||
        event.target instanceof HTMLInputElement || !selection.containsNode(results, true)) {
        return;
    }

    event.clipboardData.setData('text/plain', selection.toString());
    event.preventDefault();
});

async function writePassword(text) {
    try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(text);
            return true;
        }
    } catch {
        // Some browsers restrict the async API but allow a user-initiated copy.
    }

    const input = document.createElement('input');
    input.readOnly = true;
    input.style.cssText = 'position: fixed; left: -1000px; top: 0';
    input.value = text;
    document.body.appendChild(input);
    try {
        input.select();
        return document.execCommand('copy');
    } catch {
        return false;
    } finally {
        input.remove();
    }
}

async function copyToClipboard(btn) {
    if (btn.hasAttribute('aria-busy')) return;

    const password = btn.previousElementSibling;
    const feedback = btn.nextElementSibling;
    clearTimeout(btn.resetTimer);
    btn.textContent = 'Copy';
    btn.classList.remove('green-button');
    feedback.textContent = '';
    btn.setAttribute('aria-busy', 'true');
    const copied = await writePassword(password.textContent.trim());
    btn.removeAttribute('aria-busy');
    if (document.activeElement === document.body) btn.focus({preventScroll: true});

    if (!copied) {
        window.getSelection().selectAllChildren(password);
        feedback.textContent = 'Copy failed. Select the password and copy it manually.';
        return;
    }

    btn.textContent = 'Copied!';
    btn.classList.add('green-button');
    btn.resetTimer = setTimeout(function() {
        btn.textContent = 'Copy';
        btn.classList.remove('green-button');
    }, 2500);
}
</script>

</body>
</html>
