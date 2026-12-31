<?php
require 'config.php';
require 'src/plantes.php';


$plantes=getplante($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>FloraDesk</title>
        <link rel="stylesheet" href="./dist/output.css">
    </head>
    <body class="bg-[#F8F5EF] text-[#30291F] p-4 md:p-[18px]">
   
       <?php include 'includes/header.php';?>   

        <main class="grid grid-cols-1 lg:grid-cols-[minmax(0,2.5fr)_minmax(280px,0.95fr)]  gap-6">

         <p id="notification" class=" hidden fixed top-5 left-1/2 -translate-x-1/2 z-50 bg-green-200 shadow-lg rounded-full px-5 py-3 border-2 border-green-200">Plante supprimé avec succès!</p>

            <!-- COLONNE gauche -->
    <div class="flex flex-col gap-5">

        <!-- ------------------------------bienvenu------------------- -->
         <section class="relative flex min-h-[235px] flex-col justify-center overflow-hidden rounded-[22px] bg-cover bg-center px-7 md:px-10"
                style="background-image: url('./images/image2.png');">

           <div class="absolute inset-0 bg-gradient-to-r from-[#F8F5EF]/95 via-[#F8F5EF]/60 to-transparent"></div>

           <div class="relative z-10">
         <h1 class="text-4xl md:text-5xl font-bold text-[#34452A] mb-2">Bonjour !</h1>
         <h2 class="text-xl md:text-3xl font-medium text-[#34452A]">Bienvenue sur FloraDesk</h2>  
          <div class="mt-5 flex items-center gap-2">
                    <span class="w-24 h-[2px] bg-[#718B4E]"></span>
                    <img src="./images/Emblème circulaire de feuille aquarelle.png"
                         alt=""
                         class="w-11 h-11 object-cover">
                </div>
            </div>
         </section>


         <!-- ------------------pkis----------------------- -->
           <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <article class="flex items-center gap-4 rounded-[20px] border border-[#E8E3D8] bg-[#F5F4EA] p-4 md:p-5 shadow-sm">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#DDE5C8]">
                <img src="./images/Emblème circulaire de feuille aquarelle.png"  alt="Références"
                class="h-10 w-10 object-contain">
            </div>
            <div>
                 <span class=" reference text-3xl font-bold">0</span>
                  <p class="text-base md:text-lg">Références</p> 

            </div>
            </article>

             <article class="flex items-center gap-4 rounded-[20px] border border-[#E8E3D8] bg-[#F5F4EA] p-4 md:p-5 shadow-sm">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#DDE5C8]">

                <img src="./images/package1.png"  alt="Quantité"
                class="h-10 w-10 object-contain">
                </div>
                <div>
                 <span class="stock text-3xl font-bold">0</span>
                  <p class="text-base md:text-lg">Quantité Totale</p> 
                </div>
            </article>


             <article class="flex items-center gap-4 rounded-[20px] border border-[#E8E3D8] bg-[#F5F4EA] p-4 md:p-5 shadow-sm">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#DDE5C8]">
                <img src="./images/prix1.png"  alt="Valeur-financiere"
                class="h-10 w-10 object-contain">
                </div>
                <div>
                 <span class="totale text-2xl md:text-3xl font-bold whitespace-nowrap">0</span>
                  <p class="text-base md:text-lg">Valeur Financière</p>
                  </div> 
            </article>
           </section>

          <!-- ------------------plantes---------------- -->
            <section class="rounded-[22px] border border-[#E9E2D9] bg-white/50 p-4 md:p-5 shadow-sm">

           <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-5">
            <div class="flex items-center gap-3">
                <img src="./images/Emblème circulaire de feuille aquarelle.png" alt="leaf"
                class="w-11 h-11 object-contain">
                <h2 class="text-xl md:text-2xl font-bold">Inventaire des Plantes</h2>
            </div>

                <div >
             <input    id="recherche"
                            type="text"
                            id="search-inventaire"
                            placeholder="Rechercher..."
                            class="min-w-0 w-full sm:w-44 rounded-full border border-[#E8E1D8] bg-white/70 px-4 py-3 outline-none focus:border-[#899B68]"
                        >

                </div>
          <!-- -------------------------Filter--------------- -->
           <select  id="filter"
                            class="rounded-full border border-[#E8E1D8] bg-[#F8F5EF] px-4 py-3 outline-none cursor-pointer">
                    <option value="tous">catégorie</option>
                <option value="Plante d'intérieur">Plante d'intérieur</option>
                <option value="Aromatique">Aromatique</option>
                <option value="Arbre fruitier">Arbre fruitier</option>
                <option value="Plante ornementale">Plante ornementale</option>
                <option value="Succulente">Succulente</option>


               


                </select>
        <!-- -----------------------Trier---------------------- -->
                <select  id="tri"
                            class="rounded-full border border-[#E8E1D8] bg-[#F8F5EF] px-4 py-3 outline-none cursor-pointer">
                    <option value="">tri</option>
                    <option value="name-asc">A-Z</option>
                    <option value="name-desc">Z-A</option>
                    <option value="price-asc">PRIX de moins cher </option>
                    <option value="price-desc">PRIX de plus cher </option>
                    <option value="quantity-asc">Quantité de moins  </option>
                    <option value="quantity-desc">Quantité de plus  </option>



                </select>
           
          </div>
   <!-- -----------------------------LES CARTES---------------------- -->
    <p id="etat" class="hidden">chargement...</p>
    <p id="empty" class="hidden text-red-500"> Aucune plante disponible.</p>
     <p id="error" class="hidden text-red-500">Une erreur est survenue.</p>
      

      <section id="grid-plantes"
                     class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        
        <?php foreach ($plantes as $plante) : ?>

        <article class="overflow-hidden rounded-[18px] border border-[#EAE3DC] bg-white/70 shadow-md transition hover:-translate-y-1 hover:shadow-lg">
            <div class="flex flex-row items-center justify-between p-4">
            <span>x</span>
            <span>...</span>
            </div>
            <img src="" alt="" class="relatif rounded-xl h-[150px] w-full object-cover">
                <?php if ($plante['stock']<=$plante['seuil_alerte']): ?>
                    <span class="  text-red-500 rounded-full bg-white outline-2 outline-red-700 px-2 py-1 text-xm font-bold">Stock critique </span>
                <?php endif ; ?>

          <div class="p-4">
             <div class="flex items-center justify-between gap-2">
            <h3 class="text-xl font-bold mb-2">
                <?= htmlspecialchars($plante['nom']) ?>
            </h3>
            <span class="rounded-full bg-[#82966A] px-3 py-1 text-sm font-bold text-ink">
                 <?= htmlspecialchars($plante['categorie']) ?>
            </span>
           </div>
             <div class="grid grid-cols-2 justify-between text-xl font-semibold">
            <p class="flex items-center gap-2 mb-3">Stock</p>
            <span>
                 <?= htmlspecialchars((string)$plante['stock']) ?>
            </span>

            <p class="flex items-center gap-1 mb-3">prix</p>
            <span>
              <?= htmlspecialchars ((string)$plante['prix_vente'])?>DH
            </span>
        </div>
            <button class="w-full sm:w-auto mx-auto block rounded-full bg-[#80502F] px-7 py-3 text-white transition hover:bg-[#5F3820]">Voir détails</button>
        </div>
        </article> 
     <?php endforeach; ?>
        
      </section>

        <!-- ------------------------------pagination------------------- -->
             <div id="pagination"></div>
       </section>
     </div>

          <!-- COLONNE DROITE -->
        <aside class="flex flex-col gap-7">
    
    <!-- ----------------------météo--------------------- -->
     <section class="overflow-hidden rounded-[22px] border border-[#E8E3DC] bg-cover bg-center shadow-sm"
    style="background-image: url('./images/meteo.png');">
        <div class="flex min-h-[270px] flex-col justify-between p-6">
        
             <div>
            <span class="text-6xl text-[#F5BE3E]">☀</span>
        <p class="temperature text-5xl font-bold mt-2">C</p>
        <p class="texte text-xl mt-1"></p>
        <p id="pluie"class="text-xl mt-1">%</p>
        <p class="lieux flex items-center gap-2 mt-4">Ville</p>
         <p id="erreurmeteo" class="hidden mt-3 rounded-xl bg-red-100 p-3 text-sm text-red-700"></p>
        </div>
        </div>

        <div class="grid grid-cols-2 border-t border-[#DDD8CC] bg-[#EEEAE0]/90 p-5">
            <div class="flex items-center gap-3 border-r border-[#DCD5C9]">
                <span class="text-3xl text-blue-400">💧</span>
                  <div>
                <span class="humidété text-xl font-semibold">%</span>
                <p class="text-sm text-[#777166]">Humidété</p>
                  </div>
            </div>

         <div class="flex items-center justify-center gap-2">
                        <span class="text-3xl text-[#79A9A0]">≋</span>
               <div>
                <span class=" vent text-xl font-semibold">Km/h</span>
                <p class="text-sm text-[#777166]">Vent</p>
                </div>
            </div>
        </div>
     </section>


     <!-- ------------------------------alerte--------------------- -->

     <section class="relative min-h-[300px] overflow-hidden rounded-[25px] bg-cover bg-center p-7"
                style="background-image: url('./images/alert.png');">
       <div class="relative z-10">

                    <div class="flex items-center gap-4 mb-7">
                        <span class="text-4xl text-[#80502F]">⚠</span>

                        <h2 class="text-2xl font-bold">
                            Alerte Stock
                        </h2>
                    </div>
                    <div id="groupe">
                    <!-- <p id="alert" class="text-xl text-[#80502F] mb-1">
                        
                    </p>

                    <p id="unites" class="text-lg text-[#80502F]"> -->
                       
                    <!-- </p> -->
                    </div>
        <a href="#">Voir l'Inventaire</a>
        </div>

     </section>
     </aside>

  </main>
     <!-- --------------------------formulaire--------------------- -->
     
    
    
    
    
    <?php include 'includes/footer.php'; ?>
    
 

    </body>
</html>