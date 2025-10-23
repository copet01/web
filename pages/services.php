<?php
/**
 * Services Page Content
 * 
 * This file contains the main content section for the services page,
 * displaying all company services in a detailed card layout.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */
?>

<!-- Main Content Section -->
<section class="content-section" role="main">
    <div class="container">
        
        <!-- Services Grid -->
        <div class="services-container">
            
            <!-- Service Card 1 - Custom Application Development -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-code" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service1_title'] ?? 'Custom Application Development'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service1_desc'] ?? 'This is the development of applications according to the specific needs of the company. This service is generally provided when the required application tends to be unique or special, so that existing products on the market cannot or are difficult to modify to meet these needs.'); ?></p>
                </div>
            </article>
            
            <!-- Service Card 2 - Network Design & Development -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-network-wired" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service2_title'] ?? 'Network Design & Development'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service2_desc'] ?? 'This service is one part of IS/IT development where we provide all the needs for development or construction of infrastructure and communication networks for Local Area Network & Weight Area Network. This service is to design your computer network, starting from cabling design, hub/switching, servers, to installation, and currently we also support network installation using Wireless, starting from device preparation, towers and wireless connections.'); ?></p>
                </div>
            </article>
            
            <!-- Service Card 3 - Service Center & Maintenance -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-tools" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service3_title'] ?? 'Service Center & Maintenance'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service3_desc'] ?? 'Serving computer repair and maintenance, We offer quality solutions to problems that occur on servers, computers, notebooks and printers. Supported by experienced technicians and a customer satisfaction program gives you a sense of security and satisfaction with our service.'); ?></p>
                </div>
            </article>
            
            <!-- Service Card 4 - Hardware & POS Peripheral Supplies -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-server" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service4_title'] ?? 'Hardware & POS Peripheral Supplies'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service4_desc'] ?? 'Serving the procurement of hardware and infrastructure such as servers, computers, printers, Routers, Switches and POS (Point of Sale) devices.'); ?></p>
                </div>
            </article>
            
            <!-- Service Card 5 - Repair Container -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-ship" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service5_title'] ?? 'Repair Container'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service5_desc'] ?? 'In increasing our business, we entered the Container Repair Service. In this case we can 🔨🔧 containers that are damaged or unfit for use or are experiencing problems. Both major and minor damage. We can also repair damaged containers for shipping lanes and IICL standards (Institute of International Container Lessor).'); ?></p>
                </div>
            </article>
            
        </div>
        
    </div>
</section>