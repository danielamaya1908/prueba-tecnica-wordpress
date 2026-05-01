<?php

$contact_title           = get_field('contact_title')           ?: 'GET IN TOUCH WITH';
$contact_title_highlight = get_field('contact_title_highlight') ?: 'OUR TEAM';
$field_name              = get_field('contact_field_name')      ?: 'Name';
$field_lastname          = get_field('contact_field_lastname')  ?: 'Last Name';
$field_title             = get_field('contact_field_title')     ?: 'Title';
$field_company           = get_field('contact_field_company')   ?: 'Company';
$field_message           = get_field('contact_field_message')   ?: 'Message';
$btn_send                = get_field('contact_btn_send')        ?: 'SEND';
$ceo_email               = get_field('contact_ceo_email')       ?: 'dan@domain.co';
$ceo_email_label         = get_field('contact_ceo_email_label') ?: 'Email our CEO directly,';
$ceo_or_text             = get_field('contact_ceo_or_text')     ?: 'or drop a line to our team.';
$tagline_pilots          = get_field('contact_tagline_pilots')  ?: 'PILOTS PREVIOUSLY.';
$tagline_takeof          = get_field('contact_tagline_takeof')  ?: 'TAKEOF';
$tagline_today           = get_field('contact_tagline_today')   ?: 'TODAY.';
$btn_meet                = get_field('contact_btn_meet')        ?: 'MEET THE TEAM';
$btn_meet_url            = get_field('contact_btn_meet_url')    ?: '#';

$ceo_photo_field = get_field('contact_ceo_photo');
$ceo_photo_url   = is_array($ceo_photo_field)
    ? esc_url($ceo_photo_field['url'])
    : get_template_directory_uri() . '/assets/img/ceo-photo.png';
$ceo_photo_alt   = is_array($ceo_photo_field)
    ? esc_attr($ceo_photo_field['alt'])
    : 'CEO';

$plane_image_field = get_field('contact_plane_image');
$plane_image_url   = is_array($plane_image_field)
    ? esc_url($plane_image_field['url'])
    : '';
$plane_image_alt   = is_array($plane_image_field)
    ? esc_attr($plane_image_field['alt'])
    : '';
?>

<section class="contact">

  <?php if ( $plane_image_url ) : ?>
    <img
      src="<?php echo $plane_image_url; ?>"
      alt="<?php echo $plane_image_alt; ?>"
      class="contact__plane"
    >
  <?php endif; ?>

  <div class="contact__card">

    <h2 class="contact__title">
      <?php echo esc_html( $contact_title ); ?>
      <span><?php echo esc_html( $contact_title_highlight ); ?></span>
    </h2>

    <form id="contactForm" class="contact__form" novalidate>

      <div class="contact__row">
        <div class="contact__field">
          <input
            type="text"
            name="name"
            placeholder="<?php echo esc_attr( $field_name ); ?>"
            required
          >
        </div>
        <div class="contact__field">
          <input
            type="text"
            name="lastname"
            placeholder="<?php echo esc_attr( $field_lastname ); ?>"
            required
          >
        </div>
      </div>

      <div class="contact__field contact__field--full">
        <input
          type="text"
          name="job_title"
          placeholder="<?php echo esc_attr( $field_title ); ?>"
        >
      </div>

      <div class="contact__field contact__field--full">
        <input
          type="text"
          name="company"
          placeholder="<?php echo esc_attr( $field_company ); ?>"
        >
      </div>

      <div class="contact__field contact__field--full">
        <textarea
          name="message"
          placeholder="<?php echo esc_attr( $field_message ); ?>"
          rows="5"
        ></textarea>
      </div>

      <div class="contact__send">
        <button type="submit" class="contact__send-btn">
          <?php echo esc_html( $btn_send ); ?> →
        </button>
      </div>

    </form>

    <hr class="contact__divider">

    <div class="contact__ceo">

      <div class="contact__ceo-photo">
        <img
          src="<?php echo $ceo_photo_url; ?>"
          alt="<?php echo $ceo_photo_alt; ?>"
          loading="lazy"
        >
      </div>

      <div class="contact__ceo-text">
        <p>
          <?php echo esc_html( $ceo_email_label ); ?>
          <a href="mailto:<?php echo antispambot( $ceo_email ); ?>">
            <?php echo antispambot( $ceo_email ); ?>
          </a>
          <?php echo esc_html( $ceo_or_text ); ?>
        </p>

        <p class="contact__tagline">
          <span class="tag-pilots"><?php echo esc_html( $tagline_pilots ); ?></span>
          <span class="tag-takeof"><?php echo esc_html( $tagline_takeof ); ?></span>
          <span class="tag-today"><?php echo esc_html( $tagline_today ); ?></span>
        </p>
      </div>

    </div>

    <div class="contact__meet">
      <a href="<?php echo esc_url( $btn_meet_url ); ?>" class="contact__meet-btn">
        <?php echo esc_html( $btn_meet ); ?> →
      </a>
    </div>

  </div>

</section>