<div class="case-study">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title"> 
                        <h3 class="wow fadeInUp">Our Rewards</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Celebrating recognition with gratitude and joy</h2>
                    </div>
                    <!-- Section Title End -->  
                </div>

                <div class="col-lg-6">
                    <!-- Section Button Start -->
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.2s">
                        <a href="#" class="btn-default">Explore All Honor</a>
                    </div>
                    <!-- Section Button End -->
                </div>
            </div>

            <div class="row">
                <div class="swiper myawardSwiper">
                    <div class="swiper-wrapper">

                        <!-- Slide 1 -->
                        <?php foreach($rewards as $img): ?>
                            <div class="swiper-slide">
                                <div class="case-study-item wow fadeInUp">
                                    <div class="case-study-image">
                                    <figure class="image-anime">
                                        <img loading="lazy"  src="assets/rewards/<?php echo htmlspecialchars($img); ?>"  alt="" loading="lazy">
                                    </figure>
                                    <div class="case-study-btn">
                                        <a href="#"><img loading="lazy"  src="images/arrow-primary.svg" alt=""></a>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php if(empty($rewards)): ?>
                        <!-- Slide 2 -->
                        <div class="swiper-slide">
                            <div class="case-study-item wow fadeInUp">
                                <div class="case-study-image">
                                <figure class="image-anime">
                                    <img loading="lazy"  src="images/case-study-3.jpg" alt="">
                                </figure>
                                <div class="case-study-btn">
                                    <a href="#"><img loading="lazy"  src="images/arrow-primary.svg" alt=""></a>
                                </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="swiper-slide">
                            <div class="case-study-item wow fadeInUp">
                                <div class="case-study-image">
                                <figure class="image-anime">
                                    <img loading="lazy"  src="images/case-study-3.jpg" alt="">
                                </figure>
                                <div class="case-study-btn">
                                    <a href="#"><img loading="lazy"  src="images/arrow-primary.svg" alt=""></a>
                                </div>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="case-study-item wow fadeInUp">
                                <div class="case-study-image">
                                <figure class="image-anime">
                                    <img loading="lazy"  src="images/case-study-3.jpg" alt="">
                                </figure>
                                <div class="case-study-btn">
                                    <a href="#"><img loading="lazy"  src="images/arrow-primary.svg" alt=""></a>
                                </div>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="case-study-item wow fadeInUp">
                                <div class="case-study-image">
                                <figure class="image-anime">
                                    <img loading="lazy"  src="images/case-study-3.jpg" alt="">
                                </figure>
                                <div class="case-study-btn">
                                    <a href="#"><img loading="lazy"  src="images/arrow-primary.svg" alt=""></a>
                                </div>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="case-study-item wow fadeInUp">
                                <div class="case-study-image">
                                <figure class="image-anime">
                                    <img loading="lazy"  src="images/case-study-3.jpg" alt="">
                                </figure>
                                <div class="case-study-btn">
                                    <a href="#"><img loading="lazy"  src="images/arrow-primary.svg" alt=""></a>
                                </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>

                    <!-- Pagination + Navigation -->
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>


                
                
            </div>
        </div>
    </div>