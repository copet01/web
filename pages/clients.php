<?php
/**
 * Clients Page Content
 * 
 * This file contains the main content section for the clients page,
 * displaying company clients and container repair services.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */
?>

<!-- Main Content Section -->
<section class="content-section" role="main">
    <div class="container">
        
        <!-- Section Title -->
        <div class="section-title">
            <h2><?php echo htmlspecialchars($lang['clients_title'] ?? 'Company Clients'); ?></h2>
            <p><?php echo htmlspecialchars($lang['clients_subtitle'] ?? 'Companies that have trusted us'); ?></p>
        </div>
        
        <!-- Clients Grid -->
        <div class="clients-container">
            
            <!-- Client Card 1 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">MPR RI</h3>
                </div>
            </article>
            
            <!-- Client Card 2 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">DPD RI</h3>
                </div>
            </article>
            
            <!-- Client Card 3 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">SUDIN WALIKOTA JAKARTA BARAT</h3>
                </div>
            </article>
            
            <!-- Client Card 4 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">PT. Pangan Boga Makmur (Retail)</h3>
                </div>
            </article>
            
            <!-- Client Card 5 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">Rotiboy Indonesia</h3>
                </div>
            </article>
            
            <!-- Client Card 6 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">PT. IEV Pabuaran KSO (Joint Pertamina EP)</h3>
                </div>
            </article>
            
            <!-- Client Card 7 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">PT. Nusa Raya Energi Utama (Pelumas Pertamina)</h3>
                </div>
            </article>
            
            <!-- Client Card 8 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">PT. Romano Putra Serasi (EMKL)</h3>
                </div>
            </article>
            
            <!-- Client Card 9 -->
            <article class="client-card" role="article">
                <div class="client-content">
                    <h3 class="client-name">PT. Barah Tangguh International (Trading Batubara)</h3>
                </div>
            </article>
            
        </div>
        
        <!-- Repair Container Section -->
        <div class="repair-container">
            <h3><?php echo htmlspecialchars($lang['clients_repair_title'] ?? 'Modification and Repairing Container'); ?></h3>
            <p><?php echo htmlspecialchars($lang['clients_repair_desc'] ?? 'Providing Container Repair Services with quality standards that have been determined internationally (IICL-5 Standard). Our experience so far is as follows:'); ?></p>
            <ol class="repair-companies-list">
                <li class="repair-company-item">
                    <span class="company-name">PT. MASAJI Tatanan Container (MTCon) di Makasar</span>
                </li>
                <li class="repair-company-item">
                    <span class="company-name">PT. Sima Bintang Niaga (SBN) Di Jakarta</span>
                </li>
                <li class="repair-company-item">
                    <span class="company-name">PT. Caravan Devo Container (CRV) Di Jakarta</span>
                </li>
                <li class="repair-company-item">
                    <span class="company-name">PT. Global Terminal Marunda Jakarta</span>
                </li>
                <li class="repair-company-item">
                    <span class="company-name">PT. Intercon Terminal Container</span>
                </li>
            </ol>
        </div>
        
    </div>
</section>