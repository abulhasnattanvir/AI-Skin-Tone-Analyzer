<div class="scm-results">

    <h2>
        Your Skin Tone Analysis Results
    </h2>

    <div class="scm-recommended-colors">
        <h3>Recommended Colors</h3>
        <ul>
            <?php foreach ($colors as $color) : ?>
            <li>
                <?php echo esc_html(ucfirst($color)); ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="scm-matching-products">
        <h3>Matching Products</h3>
        <div class="scm-products">

            <?php foreach ($products as $product_post) : ?>

            <?php
                $product = wc_get_product($product_post->ID);
                ?>

            <div class="scm-product">

                <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>">

                    <?php echo wp_kses_post($product->get_image()); ?>

                    <h3 class="scm-product-title">
                        <?php echo esc_html($product->get_name()); ?>
                    </h3>

                    <?php if ($product->is_on_sale()) : ?>
                    <span class="scm-sale-price">
                        <?php echo wp_kses_post($product->get_price_html()); ?>
                    </span>
                    <?php else : ?>
                    <p class="scm-product-price">
                        <?php echo wp_kses_post($product->get_price_html()); ?>
                    </p>
                    <?php endif; ?>

                    <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="scm-product-link">
                        View Product
                    </a>

                </a>

            </div>

            <?php endforeach; ?>

        </div>
    </div>

    <?php if (empty($products)) : ?>
    <div class="scm-message">
        No matching products found. Try adjusting your preferences or check back later.
    </div>
    <?php endif; ?>

</div>