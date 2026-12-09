// Fichier pour tester SonarCloud - فيه مشاكل مقصودة

var password = "admin123"; // 1. Mot de passe en dur - Security Hotspot
var userInput = "test'; DROP TABLE users;--";

function checkUser(user) {
    // 2. Utilisation de == au lieu de ===
    if (user == null) {
        console.log("User null"); // 3. console.log - Code Smell
    }

    // 4. eval() - Vulnérabilité critique
    eval("var x = " + userInput);

    // 5. Variable inutilisée
    var unusedVariable = 123;

    // 6. Mot de passe en dur dans la condition
    if (password == "admin123") {
        return true;
    }

    // 7. Boucle infinie potentielle / Code dupliqué
    for (var i = 0; i < 10; i++) {
        console.log("test");
        console.log("test");
        console.log("test");
    }
    return false;
}

// 8. Fonction jamais utilisée
function oldFunction() {
    var x = 1;
    var x = 2; // Redéfinition de variable
    return x;
}