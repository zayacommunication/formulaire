<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">

        <!-- ETAPE 1 : EMAIL -->
        <div id="step1">
            <h4>Email</h4>
            <input type="email" id="email" class="form-control mb-3" placeholder="Entrez votre email">
            <button class="btn btn-primary" onclick="sendCode()">Suivant</button>
        </div>

        <!-- ETAPE 2 : CODE -->
        <div id="step2" style="display:none;">
            <h4>Code reçu</h4>
            <input type="text" id="code" class="form-control mb-3" placeholder="Entrez le code">
            <button class="btn btn-success" onclick="verifyCode()">Vérifier</button>
        </div>

        <!-- ETAPE 3 : MOT DE PASSE -->
        <div id="step3" style="display:none;">
            <h4>Mot de passe</h4>
            <input type="password" id="password" class="form-control mb-3" placeholder="Mot de passe">
            <button class="btn btn-dark">Créer le compte</button>
        </div>

        <div id="message" class="mt-3 text-danger"></div>

    </div>
</div>

<script>
function sendCode() {
    let email = document.getElementById("email").value;

    fetch("send_code.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: "email=" + email
    })
    .then(res => res.text())
    .then(data => {
        if(data === "success"){
            document.getElementById("step1").style.display = "none";
            document.getElementById("step2").style.display = "block";
        } else {
            document.getElementById("message").innerText = data;
        }
    });
}

function verifyCode() {
    let code = document.getElementById("code").value;

    fetch("verify_code.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: "code=" + code
    })
    .then(res => res.text())
    .then(data => {
        if(data === "success"){
            document.getElementById("step2").style.display = "none";
            document.getElementById("step3").style.display = "block";
        } else {
            document.getElementById("message").innerText = "Code incorrect";
        }
    });
}
</script>

</body>
</html>