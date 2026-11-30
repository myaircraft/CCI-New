<?php
/**
 * Definitions of the site's inner pages (products, services and company pages), used to create them and
 * to give each its starting content. The content itself is stored per page in the "_cc_content" post meta
 * and edited in the page's "Page content" box; this file only seeds pages that have nothing saved yet.
 *
 * Product and service pages ("category" template) share the trust, process and inquiry blocks below.
 * Company pages ("info" template) carry their own blocks. The data lives in inc/pages-data/*.php.
 */

if (!defined('ABSPATH')) exit;

/** All page definitions keyed by slug. */
function cc_pages_data() {
    static $pages = null;
    if ($pages === null) {
        $pages = array_merge(
            require __DIR__ . '/pages-data/products.php',
            require __DIR__ . '/pages-data/chemical-supplies.php',
            require __DIR__ . '/pages-data/supplies-systems.php',
            require __DIR__ . '/pages-data/services.php',
            require __DIR__ . '/pages-data/industries.php',
            require __DIR__ . '/pages-data/about.php',
            require __DIR__ . '/pages-data/menu-pages.php',
            require __DIR__ . '/pages-data/info.php'
        );
    }
    return $pages;
}

/** Blocks every product or service page shows after its own content. */
function cc_page_shared($group) {
    $stats = [['2003', 'Serving buyers since'], ['50', 'states reached nationwide'], ['WOSB', 'Certified woman-owned business'], ['4', 'Levels of certification: national, state, local and federal']];
    $points = ['GSA MAS, TIPS, BuyBoard, Good Buy, Choice Partners and AbilityOne contract vehicles', 'SBA WOSB / EDWOSB, DBE, MBE, SBE and WBE certified', 'Centrally located Houston warehouse', 'Hands-on team that knows your account'];
    if ($group === 'service') {
        $trust_paragraphs = [
            'Since 2003, Competitive Choice has grown from a small Houston business selling specialty chemicals into a trusted partner for government, healthcare, education, utility and commercial organizations. We still work the way we started: with a hands-on team that listens first, answers the phone and treats your facility like our own.',
            'Our services are backed by credentials your procurement office can verify. We are a certified woman-owned business with national, state, local and federal certification, and we hold cooperative and federal contract vehicles including GSA MAS, TIPS, BuyBoard, Good Buy, Choice Partners and AbilityOne. Our co-op contracts can simplify your procurement.',
            'Every service is backed by a centrally located Houston warehouse, an extensive vendor network and a team with 23 years of earning repeat business one reliable delivery at a time.',
        ];
    } else {
        $trust_paragraphs = [
            'Since 2003, Competitive Choice has grown from a small Houston business selling specialty chemicals into a supplier serving government, healthcare, education, utility and commercial buyers. We still run the business the way we started: with a team that answers the phone, knows your account and gets the details right.',
            'That reliability is backed by credentials your procurement office can verify. We are a certified woman-owned business with national, state, local and federal certification, and we hold contract vehicles including GSA MAS, TIPS, BuyBoard, Good Buy, Choice Partners and AbilityOne. Our co-op contracts can simplify your procurement.',
            'Every order is backed by a centrally located Houston warehouse, vendor channels that reach all 50 states and a team that treats your deadline as its own.',
        ];
    }
    $trust = [
        'title'        => $group === 'service' ? 'Why organizations choose to work with Competitive Choice' : 'Why buyers source through Competitive Choice',
        'paragraphs'   => $trust_paragraphs,
        'stats'        => $stats,
        'points'       => $points,
        'button_label' => 'CO-OPS & SCHEDULES',
    ];
    if ($group === 'service') {
        $process = [
            'title' => 'How working with Competitive Choice works', 'description' => 'A simple path from requirement to ongoing support.',
            'items' => [
                ['title' => 'Tell us your requirement', 'description' => 'Share the facility, the problem or goal and the details listed below.'],
                ['title' => 'We scope the service', 'description' => 'Our team reviews your needs and shapes a plan that fits your site and workflow.'],
                ['title' => 'Review the proposal', 'description' => 'You receive a clear proposal, with scope, schedule and pricing confirmed.'],
                ['title' => 'Service begins', 'description' => 'Once you approve, we start the service and stay on hand for ongoing support.'],
            ],
        ];
        $inquiry = [
            'title' => 'Let’s scope your service requirement',
            'paragraphs' => ['Tell us about your facility and what you need. Our team can discuss the right approach and the next steps.', 'Include the details below where available. Scope, schedule and pricing are confirmed during your inquiry.'],
            'checklist_title' => 'Details to include with your inquiry',
            'items' => [
                ['title' => 'Scope of work', 'description' => 'What you need done, the areas or systems involved and any problems you are seeing today.'],
                ['title' => 'Site & access', 'description' => 'Facility type, locations, site access rules and any safety or compliance requirements.'],
                ['title' => 'Schedule & frequency', 'description' => 'Whether the work is one-time or recurring, and your preferred start date and service windows.'],
                ['title' => 'Contract & compliance', 'description' => 'Purchasing vehicle, approvals, reporting needs and any documentation your organization requires.'],
            ],
            'button_label' => 'DISCUSS YOUR REQUIREMENT',
        ];
    } else {
        $process = [
            'title' => 'How sourcing works with Competitive Choice', 'description' => 'A simple path from requirement to delivery.',
            'items' => [
                ['title' => 'Send your requirement', 'description' => 'Share your specification, equipment schedule or bill of materials.'],
                ['title' => 'We review and source', 'description' => 'Our team checks your ratings, standards and timing, then looks for suitable equipment.'],
                ['title' => 'Receive your quote', 'description' => 'You get a clear quotation, with availability and delivery timing confirmed.'],
                ['title' => 'Order and delivery', 'description' => 'Once you approve, we support the purchase and coordinate delivery to your location.'],
            ],
        ];
    }
    $process['button_label'] = 'REQUEST A QUOTE';
    $shared = ['trust' => $trust, 'process' => $process];
    if ($group === 'service') $shared['inquiry'] = $inquiry; // product pages have no inquiry checklist
    return $shared;
}

/** Final content for a definition: its own content plus the shared blocks and defaults. */
function cc_page_build($def, $slug = '') {
    $c = $def['content'];
    if (($def['template'] ?? 'category') === 'category') {
        $group = $def['group'] ?? 'product';
        static $steps = null;
        if ($steps === null) $steps = require __DIR__ . '/pages-data/process.php';
        if ($group !== 'service' && !isset($c['process']) && isset($steps[$slug])) $c['process'] = $steps[$slug];
        foreach (cc_page_shared($group) as $key => $shared_block) {
            // Page values win; shared values fill whatever the page leaves out.
            $c[$key] = isset($c[$key]) && is_array($c[$key]) ? $c[$key] + $shared_block : ($c[$key] ?? $shared_block);
        }
        $c['banner'] = ($c['banner'] ?? []) + ['kicker' => ['service' => 'SERVICES', 'industry' => 'INDUSTRIES'][$group] ?? 'PRODUCTS & SUPPLIES', 'quote_label' => 'REQUEST A QUOTE', 'call_label' => 'CALL'];
        $c['breadcrumb'] = ($c['breadcrumb'] ?? []) + ['home' => 'Home', 'parent' => ['service' => 'Services', 'industry' => 'Industries'][$group] ?? 'Products & Supplies', 'parent_link' => ['service' => 'link:services', 'industry' => 'link:industries'][$group] ?? 'link:products', 'current' => $def['title']];
        $c['related'] = $c['related'] ?? ['title' => 'Related supply requirements', 'links' => [['label' => 'All Products & Supplies', 'link' => 'link:products']]];
        $c['faq'] = ($c['faq'] ?? []) + ['title' => $def['title'] . ' FAQs', 'description' => 'Answers to common selection, specification and sourcing questions.'];
    } else {
        $c['breadcrumb'] = ($c['breadcrumb'] ?? []) + ['home' => 'Home', 'current' => $def['title']];
    }
    return $c;
}

/**
 * Creates every defined page (parents first) with its template and starting content. Pages that already
 * have saved content are left alone unless $force is true. Pass a list of slugs in $only to limit the run.
 * Returns a log of what was done.
 */
function cc_install_pages($force = false, $only = null) {
    $log = [];
    $defs = cc_pages_data();
    uasort($defs, fn($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));
    foreach ($defs as $slug => $def) {
        if ($only !== null && !in_array($slug, $only, true)) continue;
        $parent_id = 0;
        $path = $slug;
        if (!empty($def['parent'])) {
            $parent = get_page_by_path($def['parent']);
            if (!$parent) { $log[] = "skip {$slug}: parent missing"; continue; }
            $parent_id = $parent->ID;
            $path = $def['parent'] . '/' . $slug;
        }
        $page = get_page_by_path($path);
        $id = $page ? $page->ID : wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $def['title'], 'post_name' => $slug, 'post_parent' => $parent_id, 'menu_order' => (int) ($def['order'] ?? 0)]);
        if (is_wp_error($id) || !$id) { $log[] = "fail {$slug}"; continue; }
        update_post_meta($id, '_wp_page_template', ['info' => CC_INFO_TEMPLATE, 'enzyme' => CC_ENZYME_TEMPLATE, 'who' => CC_WHO_TEMPLATE, 'leadership' => CC_LEAD_TEMPLATE, 'fcl' => CC_FCL_TEMPLATE][$def['template'] ?? 'category'] ?? CC_CATEGORY_TEMPLATE);
        $existing = get_post_meta($id, '_cc_content', true);
        if ($force || !is_array($existing) || !$existing) {
            update_post_meta($id, '_cc_content', wp_slash(cc_page_build($def, $slug)));
            $log[] = ($page ? 'updated ' : 'created ') . $path;
        } else {
            $log[] = 'kept ' . $path;
        }
    }
    return $log;
}
