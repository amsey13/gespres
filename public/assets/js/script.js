document.getElementById('login-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Animation d'envoi
    document.querySelector('.card').style.opacity = '0.5';
    
    setTimeout(function() {
        alert("Connexion réussie !");
        document.querySelector('.card').style.opacity = '1';
    }, 1500);
});
