<?php
// Run after WordPress loads with the plugin active, on a disposable installation.
if (!shortcode_exists('posts-list')) throw new Exception('Plugin shortcode missing');
$term = wp_insert_term('Fixture ' . wp_generate_uuid4(), 'category');
if (is_wp_error($term)) throw new Exception($term->get_error_message());
$tid = (int) $term['term_id']; $ids = [];
try {
    foreach ([['Fixture Alpha', 'publish'], ['Fixture Hidden', 'draft']] as $row) {
        $id = wp_insert_post(['post_title' => $row[0], 'post_status' => $row[1], 'post_type' => 'post', 'post_category' => [$tid]], true);
        if (is_wp_error($id)) throw new Exception($id->get_error_message());
        $ids[] = $id;
    }
    $output = do_shortcode('[posts-list category="' . $tid . '" date_format="false" style="ol" expiration="1"]');
    if (strpos($output, '<ol') === false || strpos($output, 'Fixture Alpha') === false || strpos($output, 'Fixture Hidden') !== false || strpos($output, get_permalink($ids[0])) === false) throw new Exception('Unexpected rendered list: ' . $output);
    echo "PASS: shortcode displays linked published post and excludes draft\n";
} finally {
    foreach ($ids as $id) wp_delete_post($id, true);
    wp_delete_term($tid, 'category');
}
