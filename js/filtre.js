function toggleFilter() {
    let filterPanel = document.getElementById("filterPanel");
    filterPanel.style.display = (filterPanel.style.display === "none" || filterPanel.style.display === "") ? "block" : "none";
}

function applyFilters() {
    let searchQuery = document.getElementById("searchQuery").value;
    let date = document.getElementById("date").value;
    let weather = document.getElementById("weather").value;
    let price = document.getElementById("price").value;
    
    console.log("Recherche:", searchQuery);
    console.log("Date:", date);
    console.log("Météo:", weather);
    console.log("Prix max:", price);
}