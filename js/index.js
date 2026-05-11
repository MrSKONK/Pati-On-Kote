document.addEventListener("DOMContentLoaded", function() 
{
    // Assurer que le menu utilisateur est caché au départ
    document.getElementById("user-menu").style.display = "none";

    fetch("session.php")
    .then(response => response.json())
    .then(data => 
    {
        console.log("Données reçues :", data); // Debug

        if (data.connected) 
        {
            document.getElementById("guest-buttons").style.display = "none"; // Masque les boutons
            document.getElementById("user-menu").style.display = "flex"; // ✅ Affiche le menu utilisateur
            document.getElementById("user_nom").textContent = data.user_nom || "Utilisateur";
        }
    })
    .catch(error => console.error("Erreur lors de la récupération des données :", error));
});


