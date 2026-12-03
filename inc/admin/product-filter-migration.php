<?php

defined('ABSPATH') || exit;

/**
 * Chỉ quản trị viên được kích hoạt migration catalog một lần.
 * Attribute cần được tạo trước khi WooCommerce đăng ký taxonomy tương ứng.
 */
function product_filter_prepare_attributes()
{
    $config = product_filter_get_config();
    $version = (string) ($config['version'] ?? '1.0.0');

    if (!is_admin()
        || !current_user_can('manage_woocommerce')
        || get_option('product_filter_migration_version') === $version
        || !function_exists('wc_create_attribute')
    ) {
        return;
    }

    foreach ((array) ($config['attribute_setup'] ?? array()) as $definition) {
        $slug = sanitize_title($definition['attribute_slug'] ?? '');

        if (!$slug || wc_attribute_taxonomy_id_by_name($slug)) {
            continue;
        }

        $created = wc_create_attribute(array(
            'name' => (string) ($definition['attribute_name'] ?? $slug),
            'slug' => $slug,
            'type' => 'select',
            'order_by' => 'menu_order',
            'has_archives' => false,
        ));

        if (is_wp_error($created)) {
            return;
        }
    }

    delete_transient('wc_attribute_taxonomies');
}
add_action('init', 'product_filter_prepare_attributes', 4);

/**
 * Chuẩn hóa tên sản phẩm để dò từ khóa tiếng Việt ổn định.
 *
 * @param string $title Tên sản phẩm.
 * @return string
 */
function product_filter_normalize_title($title)
{
    $title = remove_accents(wp_strip_all_tags((string) $title));
    $title = function_exists('mb_strtolower')
        ? mb_strtolower($title, 'UTF-8')
        : strtolower($title);

    return preg_replace('/\s+/u', ' ', trim($title));
}

/**
 * Suy luận term attribute đã thống nhất từ tên sản phẩm.
 *
 * @param string $title Tên sản phẩm.
 * @return array Taxonomy => danh sách term slug.
 */
function product_filter_classify_title($title)
{
    $title = product_filter_normalize_title($title);
    $condition_terms = array();
    $has_rental = strpos($title, 'cho thue') !== false || strpos($title, 'cho-thue') !== false;
    $has_display = strpos($title, 'trung bay') !== false || strpos($title, 'trung-bay') !== false;
    $has_renew = strpos($title, 'renew') !== false;
    $has_new = (bool) preg_match('/\bmoi\b/u', $title);

    if ($has_rental) {
        $condition_terms[] = 'may-cho-thue';
    }

    if ($has_renew) {
        $condition_terms[] = 'may-renew';
    }

    if ($has_new && !$has_renew) {
        $condition_terms[] = 'may-moi';
    }

    if (!$has_rental && !$has_display && !$has_renew && !$has_new) {
        $condition_terms[] = 'may-kho';
    }

    return array(
        'pa_tinh-trang-may' => array_values(array_unique($condition_terms)),
    );
}

function product_filter_extract_print_speed($product)
{
    $technical_specs = get_post_meta($product->get_id(), 'thong_so', true);
    $text = product_filter_normalize_title(
        (string) $technical_specs . ' ' .
        $product->get_description() . ' ' .
        $product->get_short_description()
    );

    foreach (array(
        '/\btoc do sao chup\s*\/\s*in\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do sao chup\s*\/\s*in\s*(?:kho\s*)?a4\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do in\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do in kho a4\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do kho a4\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do in a4\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do a4\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do in kho a3\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do kho a3\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do in a3\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
        '/\btoc do a3\s*:\s*([0-9]+(?:[.,][0-9]+)?)/u',
    ) as $pattern) {
        if (preg_match($pattern, $text, $match)) {
            return trim($match[1]) . ' bản/phút';
        }
    }

    return '';
}

/**
 * Xóa dữ liệu attribute cũ trước khi tạo lại bộ attribute do migration quản lý.
 *
 * @return bool
 */
function product_filter_cleanup_old_attributes()
{
    if (function_exists('wc_delete_attribute')) {
        $purchase_type_id = wc_attribute_taxonomy_id_by_name('hinh-thuc-mua-thue');

        if ($purchase_type_id && !wc_delete_attribute($purchase_type_id)) {
            return false;
        }
    }

    if (taxonomy_exists('pa_tinh-trang-may')) {
        $display_term = get_term_by('slug', 'may-trung-bay', 'pa_tinh-trang-may');

        if ($display_term && !is_wp_error($display_term)) {
            $deleted = wp_delete_term($display_term->term_id, 'pa_tinh-trang-may');

            if (!$deleted || is_wp_error($deleted)) {
                return false;
            }
        }
    }

    return true;
}

/**
 * Tạo term còn thiếu trong cấu hình và trả về term đó.
 *
 * @param string $taxonomy   Tên taxonomy.
 * @param array  $definition Tên và slug của term.
 * @return WP_Term|WP_Error|null
 */
function product_filter_ensure_term($taxonomy, $definition)
{
    $slug = sanitize_title($definition['slug'] ?? '');
    $term = $slug ? get_term_by('slug', $slug, $taxonomy) : false;

    if ($term && !is_wp_error($term)) {
        return $term;
    }

    $created = wp_insert_term(
        (string) ($definition['name'] ?? $slug),
        $taxonomy,
        array('slug' => $slug)
    );

    if (is_wp_error($created)) {
        return $created;
    }

    return get_term((int) $created['term_id'], $taxonomy);
}

/**
 * Thêm global attribute suy luận được mà không xóa giá trị đã gán thủ công.
 *
 * @param WC_Product $product          Đối tượng sản phẩm.
 * @param array      $classified_terms Taxonomy => danh sách term slug.
 */
function product_filter_assign_product_attributes($product, $classified_terms)
{
    $attributes = $product->get_attributes();
    $changed = false;

    foreach ($classified_terms as $taxonomy => $term_slugs) {
        if (!$term_slugs || !taxonomy_exists($taxonomy)) {
            continue;
        }

        $term_ids = array();

        foreach ($term_slugs as $term_slug) {
            $term = get_term_by('slug', sanitize_title($term_slug), $taxonomy);

            if ($term && !is_wp_error($term)) {
                $term_ids[] = (int) $term->term_id;
            }
        }

        if (!$term_ids) {
            continue;
        }

        if (isset($attributes[$taxonomy]) && $attributes[$taxonomy] instanceof WC_Product_Attribute) {
            $attribute = clone $attributes[$taxonomy];
            $options = array_values(array_unique(array_merge(
                array_map('absint', $attribute->get_options()),
                $term_ids
            )));

            if ($options !== array_map('absint', $attribute->get_options())) {
                $attribute->set_options($options);
                $attributes[$taxonomy] = $attribute;
                $changed = true;
            }
        } else {
            $attribute_id = wc_attribute_taxonomy_id_by_name($taxonomy);

            if (!$attribute_id) {
                continue;
            }

            $attribute = new WC_Product_Attribute();
            $attribute->set_id($attribute_id);
            $attribute->set_name($taxonomy);
            $attribute->set_options($term_ids);
            $attribute->set_position(count($attributes));
            $attribute->set_visible(false);
            $attribute->set_variation(false);
            $attributes[$taxonomy] = $attribute;
            $changed = true;
        }
    }

    if ($changed) {
        $product->set_attributes($attributes);
        $product->save();
    }
}

/**
 * Gỡ một term sai khỏi attribute nhưng giữ nguyên mọi term còn lại.
 *
 * @param WC_Product $product   Đối tượng sản phẩm.
 * @param string     $taxonomy  Tên taxonomy attribute.
 * @param string     $term_slug Slug term cần gỡ.
 */
function product_filter_remove_product_attribute_term($product, $taxonomy, $term_slug)
{
    $attributes = $product->get_attributes();

    if (!isset($attributes[$taxonomy]) || !$attributes[$taxonomy] instanceof WC_Product_Attribute) {
        return;
    }

    $term = get_term_by('slug', sanitize_title($term_slug), $taxonomy);

    if (!$term || is_wp_error($term)) {
        return;
    }

    $attribute = clone $attributes[$taxonomy];
    $old_options = array_map('absint', $attribute->get_options());
    $new_options = array_values(array_diff($old_options, array((int) $term->term_id)));

    if ($new_options === $old_options) {
        return;
    }

    if ($new_options) {
        $attribute->set_options($new_options);
        $attributes[$taxonomy] = $attribute;
    } else {
        unset($attributes[$taxonomy]);
    }

    $product->set_attributes($attributes);
    $product->save();
}

function product_filter_cleanup_and_assign_attributes($product, $classified_terms)
{
    $attributes = $product->get_attributes();

    if (isset($attributes['pa_hinh-thuc-mua-thue'])) {
        unset($attributes['pa_hinh-thuc-mua-thue']);
        $product->set_attributes($attributes);
        $product->save();
    }

    product_filter_assign_product_attributes($product, $classified_terms);
}

/**
 * Tạo term và gán sản phẩm một lần sau khi WooCommerce đăng ký taxonomy.
 */
function product_filter_run_catalog_migration()
{
    $config = product_filter_get_config();
    $version = (string) ($config['version'] ?? '1.0.0');

    if (!is_admin()
        || !current_user_can('manage_woocommerce')
        || get_option('product_filter_migration_version') === $version
        || !function_exists('wc_get_products')
    ) {
        return;
    }

    if (!product_filter_cleanup_old_attributes()) {
        return;
    }

    foreach ((array) ($config['attribute_setup'] ?? array()) as $definition) {
        $taxonomy = sanitize_key($definition['taxonomy'] ?? '');

        if (!$taxonomy || !taxonomy_exists($taxonomy)) {
            return;
        }

        foreach ((array) ($definition['terms'] ?? array()) as $term_definition) {
            if (is_wp_error(product_filter_ensure_term($taxonomy, $term_definition))) {
                return;
            }
        }
    }

    $product_ids = wc_get_products(array(
        'status' => array('publish', 'private', 'draft', 'pending'),
        'limit' => -1,
        'return' => 'ids',
        'orderby' => 'ID',
        'order' => 'ASC',
    ));

    foreach ($product_ids as $product_id) {
        $product = wc_get_product($product_id);

        if (!$product) {
            continue;
        }

        $classified = product_filter_classify_title($product->get_name() . ' ' . $product->get_slug());
        $speed = product_filter_extract_print_speed($product);

        if (in_array('may-renew', (array) ($classified['pa_tinh-trang-may'] ?? array()), true)) {
            product_filter_remove_product_attribute_term($product, 'pa_tinh-trang-may', 'may-moi');
        }

        if ($speed) {
            $term = product_filter_ensure_term('pa_toc-do-in', array('name' => $speed, 'slug' => sanitize_title($speed)));

            if (!is_wp_error($term)) {
                $classified['pa_toc-do-in'] = array($term->slug);
            }
        }

        product_filter_cleanup_and_assign_attributes($product, $classified);
    }

    update_option('product_filter_migration_version', $version, false);
    product_filter_bump_cache_version();
}
add_action('init', 'product_filter_run_catalog_migration', 20);
