<?php



$connexionReussie = false;
$message = "";

function login($email, $password)
{
    $utilisateurs = [
        [["email" => "sambeauprak@gmail.com", "password" => "zsA7j#jK"]],
        [["email" => "sambeau@gmail.com", "password" => "jsA7j#jK"]],
        [["email" => "sambeau.prak@gmail.com", "password" => "vsA7j#jK"]],
        [["email" => "sambeaup@gmail.com", "password" => "fsA7j#jK"]],
        [["email" => "jeanprak@gmail.com", "password"=>"hsA7j#jK"]],
    ];

    for ($j = 0; $j < count($utilisateurs); $j++) {
        $utilisateurEmail = $utilisateurs[$j][0]['email'];
        $utilisateurMdp = $utilisateurs[$j][0]['password'];

        if ($email == $utilisateurEmail && $password == $utilisateurMdp) {
            return true;
        }
    }

    return false;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    if (strlen($password) < 8) {
        $message = "La longueur du mot de passe est inférieur à 8";
    } else {
        $isUppercase = false;
        $isLowercase = false;
        $isNumeric = false;
        $isPunct = false;

        for ($i = 0; $i < strlen($password); $i++) {
            $lettre = $password[$i];

            if (ctype_upper($lettre)) {
                $isUppercase = true;
            }

            if (ctype_lower($lettre)) {
                $isLowercase = true;
            }

            if (is_numeric($lettre)) {
                $isNumeric = true;
            }

            if (ctype_punct($lettre)) {
                $isPunct = true;
            }
        }

        if (!$isUppercase) {
            $message = "Vous n'avez pas mis de majuscule";
        } elseif (!$isLowercase) {
            $message = "Vous n'avez pas mis de minuscule.";
        } elseif (!$isNumeric) {
            $message = "Vous n'avez pas mis de chiffre.";
        } elseif (!$isPunct) {
            $message = "Vous n'avez pas mis de caractère spécial.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>
    <h2>Connexion</h2>
    <form method="post">
        <label>Email :</label><br>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Se connecter</button>
    </form>

    <p style="color:red;">
        <?php echo $message; ?>
    </p>
</body>
</html>
