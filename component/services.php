<?php
require_once 'admin/layouts/config.php'; // adjust path if needed

// Fetch top 6 services (ordered)
$items = [];
$result = $conn->query("SELECT title, description, link, image, icon 
                        FROM services 
                        ORDER BY order_position ASC, created_at DESC 
                        LIMIT 6");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}
?>

<div class="our-services bg-section">
    <div class="container">
        <div class="row section-row align-items-center">
            <div class="col-lg-6">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Our Services </h3>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Leading Progress in Gastro and Liver Health</h2>
                </div>
                <!-- Section Title End -->
            </div>

            <div class="col-lg-6">
                <!-- Section Title Content Start -->
                <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                    <p>Our services cover comprehensive gastrointestinal and liver care, from accurate diagnosis to advanced therapeutic procedures. We specialize in endoscopy, colonoscopy, ERCP, EUS, fibroscan, and liver biopsy, ensuring precise treatment, patient comfort, and long-term wellness.</p>
                </div>
                <!-- Section Content Button End -->
            </div>
        </div>

        <div class="row service-list">
            <div class="swiper mySwiper service-list">
                <div class="swiper-wrapper">

                    <?php foreach ($items as $item): ?>
                        <div class="swiper-slide">
                            <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="service-image">
                                    <img src="assets/services/<?php echo htmlspecialchars($item['image']); ?>" alt="">
                                </div>
                                <div class="service-body">
                                    <div class="service-body-header">
                                        <div class="icon-box">
                                            <img src="assets/services/<?php echo htmlspecialchars($item['icon']); ?>" alt="">
                                        </div>
                                        <div class="service-readmore-btn">
                                            <a href="<?php echo htmlspecialchars($item['link']); ?>">
                                                <img src="images/arrow-white.svg" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3>
                                            <a href="<?php echo htmlspecialchars($item['link']); ?>">
                                                <?php echo htmlspecialchars($item['title']); ?>
                                            </a>
                                        </h3>
                                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>

                <!-- Pagination + Navigation -->
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>

    </div>
</div>
