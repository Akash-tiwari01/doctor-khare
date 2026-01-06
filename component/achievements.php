<div class="what-we-do bg-section dark-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- What We Content Start -->
                    <div class="what-we-contant">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Our Achievements</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">
                                A moment of pride and honor
                            </h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                    <!-- What We Content End -->
                </div>

                <div class="col-lg-6">
                            <div class="section-btn wow fadeInUp" data-wow-delay="0.2s">
                                <a href="achievement.php" class="btn-default">Explore All Achievements</a>
                            </div>
                            <!-- Section Button End -->
                </div>

                <div class="col">
                    <!-- What We Item List Start -->
                    <div class="swiper myRewardSwiper">
                        <div class="swiper-wrapper">

                            <!-- Slide 1 -->
                            <?php foreach ($achievements as $img): ?>
                                <div class="swiper-slide">
                                <img loading="lazy"  src="assets/achievement/<?php echo htmlspecialchars($img); ?>" alt="Achievement" />
                                </div>
                            <?php endforeach; ?>

                            <?php if(empty($achievements)):?>

                             <!-- Slide 1 -->
                             <div class="swiper-slide">
                                <img loading="lazy"  src="images/reward/r1.jpg" alt="">
                            </div>

                             <!-- Slide 1 -->
                             <div class="swiper-slide">
                                <img loading="lazy"  src="images/reward/r2.jpg" alt="">
                            </div>

                             <!-- Slide 1 -->
                             <div class="swiper-slide">
                                <img loading="lazy"  src="images/reward/r3.jpg" alt="">
                            </div>

                             <!-- Slide 1 -->
                             <div class="swiper-slide">
                                <img loading="lazy"  src="images/reward/r4.jpg" alt="">
                            </div>

                             <!-- Slide 1 -->
                             <div class="swiper-slide">
                                <img loading="lazy"  src="images/reward/r5.jpg" alt="">
                            </div>

                        <?php endif; ?>

                        </div>
                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>
                        <!-- Navigation -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        </div>
                        <!-- Swiper Carousel End -->
                    </div>
                    <!-- What We Item List End -->
                </div>
            </div>
        </div>
    </div>