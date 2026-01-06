<div class="case-study">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col">
                    <!-- Section Title Start -->
                    <div class="section-title"> 
                        <h3 class="wow fadeInUp">Our Latest Updates</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Stay connected with our latest news, patient stories, and medical insights</h2>
                    </div>
                    <!-- Section Title End -->  
                </div>

               
            </div>

            <div class="row">
                <div class="swiper mysocialSwiper">
                    <div class="swiper-wrapper">

                        <!-- Slide 1 -->
                        <?php foreach($videos as $video): ?>
                            <div class="swiper-slide">
                                <div class="case-study-item wow fadeInUp">
                                    <div class="video-wrapper">
                                        <iframe  src="<?php echo $video?>" loading="lazy" itle="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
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