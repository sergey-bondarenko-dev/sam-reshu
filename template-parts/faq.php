<?php

$items = tb457_get_faq_items();

?>

<section class="section" aria-labelledby="faqTitle">
    <div class="section__inner container">
        <h2 class="section__title" id="faqTitle">FAQ</h2>
        <div class="faq-accordion accordion accordion-flush" id="faqAccordion">
			<?php foreach ( $items as $index => $item ):
				$id = "faqAccordionCollapse" . $index;
				?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#<?php echo esc_attr( $id ); ?>" aria-expanded="false"
                                aria-controls="<?php echo esc_attr( $id ); ?>">
							<?php echo esc_html( $item['question'] ); ?>
                        </button>
                    </h2>
                    <div id="<?php echo esc_attr( $id ); ?>" class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
							<?php echo wp_kses_post( $item['answer'] ); ?>
                        </div>
                    </div>
                </div>
			<?php endforeach; ?>
        </div>
    </div>
</section>