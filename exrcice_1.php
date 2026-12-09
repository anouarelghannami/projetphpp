<?php
// $conn doit être créé avant, avec :
// $conn = new PDO("mysql:host=localhost;dbname=ma_base;charset=utf8mb4", "user", "pass", [
//     PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
//     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//     PDO::ATTR_EMULATE_PREPARES   => false,
// ]);

$result = [];

if (isset($_POST["critere"], $_POST["valeur_recherche"])) {

    $critere = $_POST["critere"];
    $text    = trim($_POST["valeur_recherche"]);

    // Liste blanche : seuls ces critères sont autorisés
    $criteresAutorises = ["Ref", "quantite"];

    if (!in_array($critere, $criteresAutorises, true)) {
        echo "Critère de recherche invalide.<br>";
    } else {
        try {
            if ($text === "") {
                // Pas de valeur : on affiche tous les produits
                $stmt = $conn->query("SELECT * FROM Produit");
            } else {
                if ($critere === "quantite") {
                    // La quantité doit être un entier
                    if (filter_var($text, FILTER_VALIDATE_INT) === false) {
                        throw new InvalidArgumentException("La quantité doit être un nombre entier.");
                    }
                    $stmt = $conn->prepare("SELECT * FROM Produit WHERE quantite = :valeur");
                    $stmt->execute([":valeur" => (int) $text]);
                } else { // Ref
                    $stmt = $conn->prepare("SELECT * FROM Produit WHERE Ref = :valeur");
                    $stmt->execute([":valeur" => $text]);
                }
            }

            $result = $stmt->fetchAll();

            if (empty($result)) {
                echo "Ce produit n'existe pas !<br>";
            }

        } catch (InvalidArgumentException $e) {
            echo htmlspecialchars($e->getMessage()) . "<br>";
        } catch (PDOException $e) {
            // Ne jamais afficher le message SQL à l'utilisateur : on le log
            error_log($e->getMessage());
            echo "Une erreur est survenue lors de la recherche.<br>";
        }
    }
}

// Affichage sécurisé des résultats
foreach ($result as $row) {
    echo htmlspecialchars($row["Ref"]) . " - " . htmlspecialchars($row["quantite"]) . "<br>";
}