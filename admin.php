<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pati On Koté - Dashboard Administrateur</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="loading2.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 theme-transition">
    <!-- Loading Screen --> 
    <div class="loader-container" id="loader">
        <img src="logo2.gif" alt="Chargement…" class="globe">
        <div class="loading-text">Chargement</div>
    </div>

    <!-- Dashboard Layout -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="sidebar bg-white shadow-lg dark:bg-gray-800 dark:text-white theme-transition" id="sidebar">
            <div class="p-4 flex flex-col h-full">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white mr-3">
                            <i class='bx bxs-plane-alt text-xl'></i>
                        </div>
                        <h1 class="sidebar-logo text-xl font-bold">Pati On Koté</h1>
                    </div>
                    <button id="sidebarToggle" class="lg:hidden">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>

                <nav class="flex-1">
                    <ul class="space-y-2">
                        <li>
                            <button data-tab="dashboard" class="tab-button flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700 text-blue-600 font-medium">
                                <i class='bx bxs-dashboard text-xl mr-3'></i>
                                <span>Tableau de bord</span>
                            </button>
                        </li>
                        <li>
                            <button data-tab="promos" class="tab-button flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700">
                                <i class='bx bxs-discount text-xl mr-3'></i>
                                <span>Codes promo</span>
                            </button>
                        </li>
                        <li>
                            <button data-tab="prices" class="tab-button flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700">
                                <i class='bx bx-euro text-xl mr-3'></i>
                                <span>Gestion des prix</span>
                            </button>
                        </li>
                        <li>
                            <button data-tab="images" class="tab-button flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700">
                                <i class='bx bx-images text-xl mr-3'></i>
                                <span>Galerie d'images</span>
                            </button>
                        </li>
                        <li>
                            <button data-tab="bookings" class="tab-button flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700">
                                <i class='bx bx-calendar-check text-xl mr-3'></i>
                                <span>Réservations</span>
                            </button>
                        </li>
                        <li>
                            <button data-tab="users" class="tab-button flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700">
                                <i class='bx bx-user text-xl mr-3'></i>
                                <span>Utilisateurs</span>
                            </button>
                        </li>
                        <li>
                            <button data-tab="settings" class="tab-button flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700">
                                <i class='bx bx-cog text-xl mr-3'></i>
                                <span>Paramètres</span>
                            </button>
                        </li>
                    </ul>
                </nav>

                <div class="mt-auto pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button id="themeToggle" class="flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700">
                        <i class='bx bx-moon text-xl mr-3'></i>
                        <span>Mode sombre</span>
                    </button>
                    <a href="#" class="flex items-center w-full p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700 mt-2">
                        <i class='bx bx-log-out text-xl mr-3'></i>
                        <span>Déconnexion</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile sidebar overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Content -->
        <div class="main-content flex-1 p-4 lg:p-6">
            <!-- Topbar -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center">
                    <button id="menuToggle" class="p-2 mr-2 lg:hidden">
                        <i class='bx bx-menu text-2xl'></i>
                    </button>
                    <h1 class="text-2xl font-bold">Espace Modérateur</h1>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <input type="text" placeholder="Rechercher..." class="px-4 py-2 rounded-full bg-gray-100 dark:bg-gray-700 pr-10 focus:outline-none">
                        <i class='bx bx-search absolute right-3 top-2.5 text-gray-500'></i>
                    </div>
                    
                    <div class="relative">
                        <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 relative">
                            <i class='bx bx-bell text-xl'></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white">
                            <i class='bx bxs-user'></i>
                        </div>
                        <div class="hidden md:block">
                            <p class="font-medium">Admin</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Administrateur</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Content -->
            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content active">
                <div class="mb-6 fade-in">
                    <h2 class="text-xl font-semibold mb-4">Aperçu général</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 stat-grid">
                        <div class="stat-card bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm slide-in">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-gray-500 dark:text-gray-400">Destinations</h3>
                                <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-500 dark:text-blue-300">
                                    <i class='bx bxs-map text-xl'></i>
                                </div>
                            </div>
                            <p class="text-3xl font-bold">16</p>
                            <p class="text-sm text-green-500 mt-2 flex items-center">
                                <i class='bx bx-up-arrow-alt'></i> +2 ce mois-ci
                            </p>
                        </div>
                        
                        <div class="stat-card bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm slide-in" style="animation-delay: 0.1s">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-gray-500 dark:text-gray-400">Réservations</h3>
                                <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center text-purple-500 dark:text-purple-300">
                                    <i class='bx bxs-calendar-check text-xl'></i>
                                </div>
                            </div>
                            <p class="text-3xl font-bold">253</p>
                            <p class="text-sm text-green-500 mt-2 flex items-center">
                                <i class='bx bx-up-arrow-alt'></i> +18% par rapport au mois dernier
                            </p>
                        </div>
                        
                        <div class="stat-card bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm slide-in" style="animation-delay: 0.2s">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-gray-500 dark:text-gray-400">Chiffre d'affaires</h3>
                                <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center text-green-500 dark:text-green-300">
                                    <i class='bx bx-euro text-xl'></i>
                                </div>
                            </div>
                            <p class="text-3xl font-bold">128 750 €</p>
                            <p class="text-sm text-green-500 mt-2 flex items-center">
                                <i class='bx bx-up-arrow-alt'></i> +11% ce trimestre
                            </p>
                        </div>
                        
                        <div class="stat-card bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm slide-in" style="animation-delay: 0.3s">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-gray-500 dark:text-gray-400">Utilisateurs</h3>
                                <div class="w-10 h-10 rounded-full bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center text-yellow-500 dark:text-yellow-300">
                                    <i class='bx bxs-user text-xl'></i>
                                </div>
                            </div>
                            <p class="text-3xl font-bold">1 872</p>
                            <p class="text-sm text-green-500 mt-2 flex items-center">
                                <i class='bx bx-up-arrow-alt'></i> +64 nouveaux utilisateurs
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6 fade-in" style="animation-delay: 0.2s">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                        <h3 class="text-lg font-semibold mb-4">Statistiques de réservation</h3>
                        <canvas id="bookingsChart" height="250"></canvas>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                        <h3 class="text-lg font-semibold mb-4">Destinations populaires</h3>
                        <canvas id="destinationsChart" height="250"></canvas>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm mb-6 fade-in" style="animation-delay: 0.3s">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Dernières réservations</h3>
                        <button class="text-blue-500 flex items-center">
                            Voir tout <i class='bx bx-right-arrow-alt ml-1'></i>
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Destination</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#42587</td>
                                    <td>Sophie Martin</td>
                                    <td>Martinique</td>
                                    <td>18/04/2023</td>
                                    <td>1 450 €</td>
                                    <td><span class="badge bg-green-100 text-green-600">Confirmée</span></td>
                                    <td>
                                        <div class="flex space-x-2">
                                            <button class="p-1 text-blue-500"><i class='bx bx-show'></i></button>
                                            <button class="p-1 text-yellow-500"><i class='bx bx-edit'></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#42586</td>
                                    <td>Jean Dupont</td>
                                    <td>Guadeloupe</td>
                                    <td>17/04/2023</td>
                                    <td>2 150 €</td>
                                    <td><span class="badge bg-blue-100 text-blue-600">En attente</span></td>
                                    <td>
                                        <div class="flex space-x-2">
                                            <button class="p-1 text-blue-500"><i class='bx bx-show'></i></button>
                                            <button class="p-1 text-yellow-500"><i class='bx bx-edit'></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#42585</td>
                                    <td>Marie Leroy</td>
                                    <td>Guadeloupe</td>
                                    <td>16/04/2023</td>
                                    <td>1 980 €</td>
                                    <td><span class="badge bg-green-100 text-green-600">Confirmée</span></td>
                                    <td>
                                        <div class="flex space-x-2">
                                            <button class="p-1 text-blue-500"><i class='bx bx-show'></i></button>
                                            <button class="p-1 text-yellow-500"><i class='bx bx-edit'></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#42584</td>
                                    <td>Thomas Bernard</td>
                                    <td>Martinique</td>
                                    <td>15/04/2023</td>
                                    <td>2 450 €</td>
                                    <td><span class="badge bg-red-100 text-red-600">Annulée</span></td>
                                    <td>
                                        <div class="flex space-x-2">
                                            <button class="p-1 text-blue-500"><i class='bx bx-show'></i></button>
                                            <button class="p-1 text-yellow-500"><i class='bx bx-edit'></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#42583</td>
                                    <td>Claire Petit</td>
                                    <td>Guadeloupe</td>
                                    <td>14/04/2023</td>
                                    <td>1 785 €</td>
                                    <td><span class="badge bg-green-100 text-green-600">Confirmée</span></td>
                                    <td>
                                        <div class="flex space-x-2">
                                            <button class="p-1 text-blue-500"><i class='bx bx-show'></i></button>
                                            <button class="p-1 text-yellow-500"><i class='bx bx-edit'></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Codes Promo Tab -->
            <div id="promos" class="tab-content">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-4">Gestion des codes promo</h2>
                    
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                        <div class="flex flex-wrap gap-4 mb-6">
                            <div class="flex-1 min-w-[300px]">
                                <div class="relative">
                                    <input type="text" placeholder="Rechercher un code..." class="w-full px-4 py-2 pl-10 border border-gray-300 dark:border-gray-600 rounded-lg">
                                    <i class='bx bx-search absolute left-3 top-2.5 text-gray-500'></i>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800">
                                    <option>Tous les statuts</option>
                                    <option>Actif</option>
                                    <option>Inactif</option>
                                    <option>Expiré</option>
                                </select>
                                <button class="btn bg-blue-500 hover:bg-blue-600 text-white">
                                    <i class='bx bx-plus'></i> Nouveau code
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Réduction</th>
                                        <th>Validité</th>
                                        <th>Description</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-medium">ETE2023</td>
                                        <td>15%</td>
                                        <td>01/06/2023 - 31/08/2023</td>
                                        <td>Offre spéciale été</td>
                                        <td><span class="badge bg-green-100 text-green-600">Actif</span></td>
                                        <td>
                                            <div class="flex space-x-2">
                                                <button class="p-1 text-yellow-500" title="Modifier"><i class='bx bx-edit'></i></button>
                                                <button class="p-1 text-blue-500" title="Désactiver"><i class='bx bx-power-off'></i></button>
                                                <button class="p-1 text-red-500" title="Supprimer"><i class='bx bx-trash'></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-medium">WELCOME10</td>
                                        <td>10%</td>
                                        <td>01/01/2023 - 31/12/2023</td>
                                        <td>Code de bienvenue</td>
                                        <td><span class="badge bg-green-100 text-green-600">Actif</span></td>
                                        <td>
                                            <div class="flex space-x-2">
                                                <button class="p-1 text-yellow-500" title="Modifier"><i class='bx bx-edit'></i></button>
                                                <button class="p-1 text-blue-500" title="Désactiver"><i class='bx bx-power-off'></i></button>
                                                <button class="p-1 text-red-500" title="Supprimer"><i class='bx bx-trash'></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-medium">NOEL2022</td>
                                        <td>20%</td>
                                        <td>01/12/2022 - 31/12/2022</td>
                                        <td>Offre spéciale Noël</td>
                                        <td><span class="badge bg-red-100 text-red-600">Expiré</span></td>
                                        <td>
                                            <div class="flex space-x-2">
                                                <button class="p-1 text-yellow-500" title="Modifier"><i class='bx bx-edit'></i></button>
                                                <button class="p-1 text-blue-500" title="Désactiver"><i class='bx bx-power-off'></i></button>
                                                <button class="p-1 text-red-500" title="Supprimer"><i class='bx bx-trash'></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-medium">FLASH25</td>
                                        <td>25%</td>
                                        <td>15/04/2023 - 17/04/2023</td>
                                        <td>Vente flash week-end</td>
                                        <td><span class="badge bg-red-100 text-red-600">Expiré</span></td>
                                        <td>
                                            <div class="flex space-x-2">
                                                <button class="p-1 text-yellow-500" title="Modifier"><i class='bx bx-edit'></i></button>
                                                <button class="p-1 text-blue-500" title="Désactiver"><i class='bx bx-power-off'></i></button>
                                                <button class="p-1 text-red-500" title="Supprimer"><i class='bx bx-trash'></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-medium">HIVER2023</td>
                                        <td>15%</td>
                                        <td>01/11/2023 - 28/02/2024</td>
                                        <td>Offre spéciale hiver</td>
                                        <td><span class="badge bg-yellow-100 text-yellow-600">À venir</span></td>
                                        <td>
                                            <div class="flex space-x-2">
                                                <button class="p-1 text-yellow-500" title="Modifier"><i class='bx bx-edit'></i></button>
                                                <button class="p-1 text-blue-500" title="Désactiver"><i class='bx bx-power-off'></i></button>
                                                <button class="p-1 text-red-500" title="Supprimer"><i class='bx bx-trash'></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Formulaire d'ajout/modification de code promo -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                    <h3 class="text-lg font-semibold mb-4">Ajouter un nouveau code promo</h3>
                    
                    <form>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="block mb-2">Code promo</label>
                                <input type="text" class="form-control" placeholder="ex: SUMMER25">
                            </div>
                            
                            <div class="form-group">
                                <label class="block mb-2">Réduction (%)</label>
                                <input type="number" class="form-control" placeholder="ex: 15" min="1" max="100">
                            </div>
                            
                            <div class="form-group">
                                <label class="block mb-2">Date de début</label>
                                <input type="date" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label class="block mb-2">Date de fin</label>
                                <input type="date" class="form-control">
                            </div>
                            
                            <div class="form-group md:col-span-2">
                                <label class="block mb-2">Description</label>
                                <textarea class="form-control" rows="3" placeholder="Description du code promo"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2" checked>
                                    <span>Actif</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="flex gap-3 mt-4">
                            <button type="submit" class="btn bg-blue-500 hover:bg-blue-600 text-white">
                                <i class='bx bx-plus'></i> Ajouter
                            </button>
                            <button type="reset" class="btn bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Prices Tab -->
            <div id="prices" class="tab-content">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-4">Gestion des prix</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                            <h3 class="text-lg font-semibold mb-4">Mise à jour des prix</h3>
                            
                            <form>
                                <div class="mb-6">
                                    <label class="block mb-2">Filtrer par destination</label>
                                    <select class="form-control">
                                        <option>Toutes les destinations</option>
                                        <option>Martinique</option>
                                        <option>Guadeloupe</option>
                                        <option>Réunion</option>
                                        <option>République dominicaine</option>
                                        <option>Cuba</option>
                                    </select>
                                </div>
                                
                                <div class="overflow-y-auto max-h-[400px]">
                                    <table class="min-w-full">
                                        <thead class="sticky top-0 bg-white dark:bg-gray-800">
                                            <tr>
                                                <th>Destination</th>
                                                <th>Prix actuel (€)</th>
                                                <th>Nouveau prix</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Martinique</td>
                                                <td>1 450</td>
                                                <td>
                                                    <input type="number" class="form-control" value="1450" min="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Guadeloupe</td>
                                                <td>1 380</td>
                                                <td>
                                                    <input type="number" class="form-control" value="1380" min="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Réunion</td>
                                                <td>1 750</td>
                                                <td>
                                                    <input type="number" class="form-control" value="1750" min="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>République dominicaine</td>
                                                <td>1 550</td>
                                                <td>
                                                    <input type="number" class="form-control" value="1550" min="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Cuba</td>
                                                <td>1 680</td>
                                                <td>
                                                    <input type="number" class="form-control" value="1680" min="0">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-6">
                                    <button type="submit" class="btn bg-blue-500 hover:bg-blue-600 text-white">
                                        <i class='bx bx-save'></i> Mettre à jour les prix
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                            <h3 class="text-lg font-semibold mb-4">Analyse des prix</h3>
                            
                            <div class="mb-6">
                                <canvas id="priceComparisonChart" height="250"></canvas>
                            </div>
                            
                            <div class="mt-6">
                                <h4 class="font-medium mb-3">Comparatif de prix par destination</h4>
                                
                                <div class="mb-4">
                                    <div class="flex justify-between mb-1">
                                        <span>Martinique</span>
                                        <span>1 450 €</span>
                                    </div>
                                    <div class="bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: 85%;"></div>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="flex justify-between mb-1">
                                        <span>Guadeloupe</span>
                                        <span>1 380 €</span>
                                    </div>
                                    <div class="bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: 80%;"></div>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="flex justify-between mb-1">
                                        <span>Réunion</span>
                                        <span>1 750 €</span>
                                    </div>
                                    <div class="bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: 100%;"></div>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="flex justify-between mb-1">
                                        <span>République dominicaine</span>
                                        <span>1 550 €</span>
                                    </div>
                                    <div class="bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: 90%;"></div>
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span>Cuba</span>
                                        <span>1 680 €</span>
                                    </div>
                                    <div class="bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: 95%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Images Tab -->
            <div id="images" class="tab-content">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-4">Gestion de la galerie d'images</h2>
                    
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                        <div class="dropzone mb-6" id="uploadDropzone">
                            <i class='bx bx-upload text-4xl text-gray-400 mb-2'></i>
                            <h4 class="font-medium mb-1">Déposez vos images ici</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">ou cliquez pour sélectionner des fichiers</p>
                            <input type="file" class="hidden" id="fileInput" multiple accept="image/*">
                        </div>
                        
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold">Galerie d'images</h3>
                                <div class="flex gap-2">
                                    <select class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800">
                                        <option>Toutes les destinations</option>
                                        <option>Martinique</option>
                                        <option>Guadeloupe</option>
                                        <option>Réunion</option>
                                        <option>République dominicaine</option>
                                        <option>Cuba</option>
                                    </select>
                                    <button class="btn bg-blue-500 hover:bg-blue-600 text-white">
                                        <i class='bx bx-filter'></i> Filtrer
                                    </button>
                                </div>
                            </div>
                            
                            <div class="image-gallery">
                                <!-- Simulated images for demonstration -->
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1515238152791-8216bfdf89a7?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="Martinique">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1533760881669-80db4d7b4c15?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="Guadeloupe">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="Réunion">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="Cuba">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1584552966182-c726f9dea789?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="République dominicaine">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1580655653885-65763b2597d0?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="Martinique">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1589519160732-576f71dede5d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="Guadeloupe">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                                <div class="image-item">
                                    <img src="https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=300&q=80" alt="Plage">
                                    <button class="delete-btn text-red-500"><i class='bx bx-x'></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Placeholder tabs (simplified for brevity) -->
            <div id="bookings" class="tab-content">
                <h2 class="text-xl font-semibold mb-4">Gestion des réservations</h2>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                    <p>Contenu de la section "Réservations" à venir...</p>
                </div>
            </div>

            <div id="users" class="tab-content">
                <h2 class="text-xl font-semibold mb-4">Gestion des utilisateurs</h2>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                    <p>Contenu de la section "Utilisateurs" à venir...</p>
                </div>
            </div>

            <div id="settings" class="tab-content">
                <h2 class="text-xl font-semibold mb-4">Paramètres</h2>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                    <p>Contenu de la section "Paramètres" à venir...</p>
                </div>
            </div>

            <!-- Footer -->
            <footer class="mt-6 text-center text-gray-500 dark:text-gray-400 text-sm">
                <p>&copy; 2023 Pati On Koté. Tous droits réservés.</p>
            </footer>
        </div>
    </div>

    <script>
        // Loading screen handler
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const loader = document.getElementById('loader');
                loader.style.opacity = '0';
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }, 1500);
        });

        // Sidebar toggle for mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');
        const sidebarToggle = document.getElementById('sidebarToggle');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.add('open');
            sidebarOverlay.classList.add('active');
        });

        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.remove('active');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.remove('active');
        });

        // Theme toggle
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        const isDarkMode = localStorage.getItem('darkMode') === 'true';

        // Set initial theme
        if (isDarkMode) {
            body.classList.add('dark-mode', 'bg-gray-900', 'text-white');
            themeToggle.innerHTML = '<i class="bx bx-sun text-xl mr-3"></i><span>Mode clair</span>';
        }

        themeToggle.addEventListener('click', function() {
            body.classList.toggle('dark-mode');
            body.classList.toggle('bg-gray-900');
            body.classList.toggle('text-white');
            body.classList.toggle('bg-gray-50');
            
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('darkMode', isDark);
            
            if (isDark) {
                themeToggle.innerHTML = '<i class="bx bx-sun text-xl mr-3"></i><span>Mode clair</span>';
            } else {
                themeToggle.innerHTML = '<i class="bx bx-moon text-xl mr-3"></i><span>Mode sombre</span>';
            }
        });

        // Tab navigation
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabId = button.getAttribute('data-tab');
                
                // Hide all tab contents
                tabContents.forEach(content => {
                    content.classList.remove('active');
                });
                
                // Remove active class from all buttons
                tabButtons.forEach(btn => {
                    btn.classList.remove('text-blue-600', 'font-medium');
                    btn.classList.add('hover:bg-blue-50', 'dark:hover:bg-gray-700');
                });
                
                // Show the selected tab content
                document.getElementById(tabId).classList.add('active');
                
                // Add active class to clicked button
                button.classList.add('text-blue-600', 'font-medium');
                
                // Close sidebar on mobile when tab is selected
                if (window.innerWidth < 1024) {
                    sidebar.classList.remove('open');
                    sidebarOverlay.classList.remove('active');
                }
            });
        });

        // Image upload handling
        const dropzone = document.getElementById('uploadDropzone');
        const fileInput = document.getElementById('fileInput');

        dropzone.addEventListener('click', () => {
            fileInput.click();
        });

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('dragover');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                // Handle file upload (simplified for this example)
                alert(`${e.dataTransfer.files.length} fichier(s) sélectionné(s)`);
            }
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length) {
                // Handle file upload (simplified for this example)
                alert(`${fileInput.files.length} fichier(s) sélectionné(s)`);
            }
        });

        // Initialize charts
        const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
        const bookingsChart = new Chart(bookingsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil'],
                datasets: [{
                    label: 'Réservations',
                    data: [65, 59, 80, 81, 56, 55, 72],
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderColor: '#3498db',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const destinationsCtx = document.getElementById('destinationsChart').getContext('2d');
        const destinationsChart = new Chart(destinationsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Martinique', 'Guadeloupe', 'Réunion', 'République dominicaine', 'Cuba'],
                datasets: [{
                    data: [30, 25, 15, 15, 15],
                    backgroundColor: [
                        '#3498db',
                        '#9b59b6',
                        '#2ecc71',
                        '#f1c40f',
                        '#e74c3c'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const priceCtx = document.getElementById('priceComparisonChart').getContext('2d');
        const priceChart = new Chart(priceCtx, {
            type: 'bar',
            data: {
                labels: ['Martinique', 'Guadeloupe', 'Réunion', 'Rép. dom.', 'Cuba'],
                datasets: [{
                    label: 'Prix actuel',
                    data: [1450, 1380, 1750, 1550, 1680],
                    backgroundColor: '#3498db'
                }, {
                    label: 'Prix moyen du marché',
                    data: [1500, 1450, 1800, 1600, 1750],
                    backgroundColor: '#9b59b6'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
