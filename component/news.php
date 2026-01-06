<div class="our-blog">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Latest News</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Updates, recognition, and milestones in our journey</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Button Start -->
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.2s">
                        <a href="news.php" class="btn-default">view all news</a>
                    </div>
                    <!-- Section Button End -->
                </div>
            </div>

            <div class="row">
            <!-- News Carousel Start -->
                <div class="swiper news-swiper">
                <div class="swiper-wrapper">

                    <!-- News Slide Start -->
                    <?php foreach ($news as $img):?>
                    <div class="swiper-slide">
                        <div class="post-item wow fadeInUp">
                            <div class="post-featured-image">
                            <a href="#" data-cursor-text="View">
                                <figure class="image-anime">
                                <img loading="lazy"  src="assets/news/<?php echo htmlspecialchars($img);?>" alt="news" loading="lazy">
                                </figure>    
                            </a>                            
                            </div>
                            <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="#">Dr. Shivam Khare Receives National Recognition for Biotech Innovation</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="#" class="readmore-btn">read more</a>
                            </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach;?>
                    <!-- News Slide End -->
                    <?php if(empty($news)):?>
                    <!-- News Slide Start -->
                    <div class="swiper-slide">
                    <div class="post-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="post-featured-image">
                        <a href="news-single.php" data-cursor-text="View">
                            <figure class="image-anime">
                            <img loading="lazy"  src="images/news-2.jpg" alt="">
                            </figure>    
                        </a>                            
                        </div>
                        <div class="post-item-body">
                        <div class="post-item-content">
                            <h2><a href="news-single.php">Breakthrough Research by Dr. Khare’s Team Featured in Global Science Journal</a></h2>
                        </div>
                        <div class="post-item-btn">
                            <a href="news-single.php" class="readmore-btn">read more</a>
                        </div>
                        </div>
                    </div>
                    </div>
                    <!-- News Slide End -->

                    <!-- News Slide Start -->
                    <div class="swiper-slide">
                        <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="post-featured-image">
                            <a href="news-single.php" data-cursor-text="View">
                                <figure class="image-anime">
                                <img loading="lazy"  src="images/news-3.jpg" alt="">
                                </figure>    
                            </a>                            
                            </div>
                            <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="news-single.php">Awarded for Excellence in Environmental Diagnostics and Testing</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="news-single.php" class="readmore-btn">read more</a>
                            </div>
                            </div>
                        </div>
                    </div>
                    <!-- News Slide End -->

                    <!-- News Slide Start -->
                    <div class="swiper-slide">
                        <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="post-featured-image">
                            <a href="news-single.php" data-cursor-text="View">
                                <figure class="image-anime">
                                <img loading="lazy"  src="images/news-3.jpg" alt="">
                                </figure>    
                            </a>                            
                            </div>
                            <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="news-single.php">Awarded for Excellence in Environmental Diagnostics and Testing</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="news-single.php" class="readmore-btn">read more</a>
                            </div>
                            </div>
                        </div>
                    </div>
                    <!-- News Slide End -->

                    <!-- News Slide Start -->
                    <div class="swiper-slide">
                        <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="post-featured-image">
                            <a href="news-single.php" data-cursor-text="View">
                                <figure class="image-anime">
                                <img loading="lazy"  src="images/news-3.jpg" alt="">
                                </figure>    
                            </a>                            
                            </div>
                            <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="news-single.php">Awarded for Excellence in Environmental Diagnostics and Testing</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="news-single.php" class="readmore-btn">read more</a>
                            </div>
                            </div>
                        </div>
                    </div>
                    <!-- News Slide End -->

                    <!-- News Slide Start -->
                    <div class="swiper-slide">
                        <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="post-featured-image">
                            <a href="news-single.php" data-cursor-text="View">
                                <figure class="image-anime">
                                <img loading="lazy"  src="images/news-3.jpg" alt="">
                                </figure>    
                            </a>                            
                            </div>
                            <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="news-single.php">Awarded for Excellence in Environmental Diagnostics and Testing</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="news-single.php" class="readmore-btn">read more</a>
                            </div>
                            </div>
                        </div>
                    </div>
                    <!-- News Slide End -->
                    <?php endif; ?>

                </div>

                <!-- Swiper Pagination -->
                <div class="swiper-pagination"></div>

                <!-- Swiper Navigation -->
            
                </div>
                <!-- News Carousel End -->

            </div>
        </div>
    </div>