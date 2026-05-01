<section class="hero">
  <div class="hero__overlay"></div>

  <img class="hero__cloud-left"
       src="<?php echo get_template_directory_uri(); ?>/assets/img/cloud-left.png"
       alt="">
  <img class="hero__cloud-right"
       src="<?php echo get_template_directory_uri(); ?>/assets/img/cloud-right.png"
       alt="">

  <header class="hero__header">
    <div class="hero__logo">LOGO</div>
    <nav class="hero__nav">
      <a href="#">OUR SERVICES</a>
      <a href="#">BELIEFS</a>
      <a href="#">CASE STUDIES</a>
      <a href="#">ABOUT US</a>
      <a href="#">JOIN US</a>
    </nav>
  </header>

  <div class="hero__content">

    <?php 
    $hero_img = get_field('hero_image', get_queried_object_id());
    ?>

    <?php if ($hero_img): ?>
      <img class="hero__title-img"
           src="<?php echo $hero_img['url']; ?>"
           alt="Take Off">
    <?php else: ?>
      <img class="hero__title-img"
           src="<?php echo get_template_directory_uri(); ?>/assets/img/takeoff-text.png"
           alt="Take Off">
    <?php endif; ?>

    <p class="hero__text">
     <?php 
    $hero_subtitle = get_field('hero_subtitle', get_queried_object_id());
    echo $hero_subtitle ?: 'Avoid turbulence. Arrive at your destination sooner. And enjoy the ascent';
    ?>
    </p>

    <a href="#" class="hero__btn">FLY WITH US →</a>

  </div>

  <div class="hero__b2b">
    <h2 class="b2b__title">B2B SUCCESS IS IN THE AIR</h2>
    <p class="b2b__lead">JumpSeat exists for the sole purpose to help you create momentum.</p>
    <p class="b2b__body">Momentum is the unmistakable energy on a winning B2B revenue team. It gives everyone the confidence to push themselves further, faster and to greater heights.</p>
    <a href="#" class="b2b__btn">FLY WITH US →</a>
  </div>

  <div class="hero__airplane">
    <h3 class="airplane__heading">
      <span class="airplane__icon">✈</span> AIRPLANE
    </h3>
    <div class="airplane__table">

      <div class="airplane__row airplane__row--header">
        <span>Time</span>
        <span>Destination</span>
        <span>Gate</span>
      </div>

      <div class="airplane__row">
        <div class="airplane__time">
          <span>1</span><span>4</span><span>:</span><span>1</span><span>0</span>
        </div>
        <div class="airplane__dest">
          <span>C</span><span>R</span><span>E</span><span>A</span><span>T</span><span>E</span>
          <span class="gap"></span>
          <span>M</span><span>O</span><span>M</span><span>E</span><span>N</span><span>T</span><span>U</span><span>M</span>
        </div>
        <div class="airplane__gate"><span>G</span><span>0</span><span>4</span></div>
      </div>

      <div class="airplane__row">
        <div class="airplane__time">
          <span>1</span><span>4</span><span>:</span><span>1</span><span>5</span>
        </div>
        <div class="airplane__dest">
          <span>F</span><span>U</span><span>L</span><span>L</span>
          <span class="gap"></span>
          <span>S</span><span>E</span><span>R</span><span>V</span><span>I</span><span>C</span><span>E</span>
        </div>
        <div class="airplane__gate"><span>D</span><span>1</span><span>2</span></div>
      </div>

      <div class="airplane__row">
        <div class="airplane__time">
          <span>1</span><span>4</span><span>:</span><span>1</span><span>8</span>
        </div>
        <div class="airplane__dest">
          <span>G</span><span>L</span><span>O</span><span>B</span><span>A</span><span>L</span>
          <span class="gap"></span>
          <span>A</span><span>G</span><span>E</span><span>N</span><span>C</span><span>Y</span>
        </div>
        <div class="airplane__gate"><span>C</span><span>0</span><span>9</span></div>
      </div>

      <div class="airplane__row">
        <div class="airplane__time">
          <span>1</span><span>4</span><span>:</span><span>2</span><span>4</span>
        </div>
        <div class="airplane__dest">
          <span>F</span><span>O</span><span>R</span>
          <span class="gap"></span>
          <span>B</span><span>2</span><span>B</span>
          <span class="gap"></span>
          <span>T</span><span>E</span><span>A</span><span>M</span><span>S</span>
        </div>
        <div class="airplane__gate"><span>A</span><span>0</span><span>6</span></div>
      </div>

    </div>
  </div>

</section>