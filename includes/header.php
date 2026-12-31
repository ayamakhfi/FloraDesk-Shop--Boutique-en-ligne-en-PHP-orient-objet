        <header class="flex flex-row items-center justify-between gap-5 px-2 py-2 mb-5" >
       
        <!-- ------------------------logo----------------- -->
        
        <img src="./images/Logo FloraDesk – Pépinière digitale.png" alt="logo" class="h-25 w-45">
        
        <!-- -------------------------------recherche------------------------- -->
          <div class="relative w-full md:w-[46%]">
            <input type="text" id="search" placeholder="Rechercher une Plante" 
            class="w-full rounded-full border border-[#EDE4D6] bg-white/70 py-4 pl-14 pr-5 text-base shadow-sm outline-none focus:border-[#899B68]">
            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-2xl">⌕</span>
            <p id="erreur" class="text-red-600 text-sm"></p>
           </div>

        <!-- -------------------------maps------------------------------- -->
         <div class="flex flex-row gap-2">
         <img src="images/localisation.png" alt="localisation" class="h-8 w-8 object-contain">
         <select id="ville" class="bg-transparent outline-none cursor-pointer font-medium">
             <option value="">Sélectionner une ville</option>
             <option value="Casablanca">Casablanca</option>
             <option value="Rabat">Rabat</option>
            <option value="Marrakech">Marrakech</option>
            <option value="Fès">Fès</option>
            <option value="Tanger">Tanger</option>
              <option value="Meknès">Meknès</option>
              <option value="Oujda">Oujda</option>
              <option value="Safi">Safi</option>
              <option value="Kénitra">Kénitra</option>
              <option value="Tétouan">Tétouan</option>
             <option value="Salé">Salé</option>
              <option value="El Jadida">El Jadida</option>
             <option value="Mohammedia">Mohammedia</option>
             <option value="Béni Mellal">Béni Mellal</option>
             <option value="Nador">Nador</option>
            <option value="Khouribga">Khouribga</option>
             <option value="Essaouira">Essaouira</option>
             <option value="Laâyoune">Laâyoune</option>
             <option value="Ouarzazate">Ouarzazate</option>
             <option value="Errachidia">Errachidia</option>
           <option value="Taza">Taza</option>
         <option value="Settat">Settat</option>
               <option value="Taroudant">Taroudant</option>
                <option value="Dakhla">Dakhla</option>
             <option value="Guelmim">Guelmim</option>
             <option value="Ifrane">Ifrane</option>
              <option value="Tiznit">Tiznit</option>

</select>

         </select>

         </div>

         <!-- --------------------ajoueter-------------- -->
         <a href="ajout.php" class="rounded-full bg-[#80502F] px-8 py-3 text-white hover:bg-[#5F3820] transition">
               Ajouter une plante
            </a>

        

        
        </header>