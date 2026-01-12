<?php
/**
 * Plugin Name:       AwesomeTools - Independent Suite Pro
 * Description:       11 Tabs, Independent Functions, Unique Buttons, Toast Notifications, Defaults Enabled.
 * Version:           20.0.0
 * Author:            Abdullah Nahian
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. SETTINGS & DEFAULTS
 */
add_action( 'admin_init', function() {
    register_setting( 'atew_group', 'atew_settings' );
    if ( false === get_option( 'atew_settings' ) ) {
        update_option( 'atew_settings', [
            'mod_delivery'=>'1', 'mod_package'=>'1', 'mod_whatsapp'=>'1', 'mod_media'=>'1', 
            'mod_cart'=>'1', 'mod_checkout'=>'1', 'mod_shop'=>'1', 'mod_products'=>'1', 
            'mod_seq'=>'1', 'mod_sys'=>'1'
        ]);
    }
});

add_action( 'admin_menu', function() {
    add_menu_page( 'AwesomeTools', 'AwesomeTools', 'manage_options', 'atew', 'atew_router', 'dashicons-superhero', 58 );
});

function atew_get_val() {
    return array_merge([
        'mod_delivery'=>'1', 'mod_package'=>'1', 'mod_whatsapp'=>'1', 'mod_media'=>'1', 
        'mod_cart'=>'1', 'mod_checkout'=>'1', 'mod_shop'=>'1', 'mod_products'=>'1', 
        'mod_seq'=>'1', 'mod_sys'=>'1'
    ], (array)get_option('atew_settings', []));
}

/**
 * 2. MAIN ROUTER & UI
 */
function atew_router() {
    $tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'dashboard';
    $opt = atew_get_val();
    $raw = get_option('atew_settings', []);

    // 1. TOASTER LOGIC
    if ( isset( $_GET['settings-updated'] ) ) {
        echo '<div id="atew-toaster" class="atew-toast-wrap">
                <div class="atew-toast">
                    <span class="dashicons dashicons-saved"></span>
                    <div class="atew-toast-txt">
                        <strong>Settings Saved</strong>
                        <span>Successfully updated the '.esc_html($tab).' module.</span>
                    </div>
                </div>
              </div>
              <script>
                setTimeout(() => {
                    const t = document.getElementById("atew-toaster");
                    if(t) { t.style.opacity = "0"; t.style.transform = "translateY(-20px)"; t.style.transition = "0.5s";
                    setTimeout(() => t.remove(), 500); }
                }, 4000);
              </script>';
    }

    // 2. STYLES
    echo '<style>
        :root { --p: #2563eb; --bg: #f8fafc; --txt: #0f172a; --mut: #64748b; --brd: #e2e8f0; --ok: #10b981; --no: #ef4444; }
        .atew-wrap { margin: 40px 20px 0 0; font-family: "Inter", sans-serif; max-width: 1100px; display: flex; background: #fff; border: 1px solid var(--brd); border-radius: 12px; overflow: hidden; min-height: 700px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .atew-aside { width: 250px; background: #fdfdfe; border-right: 1px solid var(--brd); }
        .atew-logo { padding: 30px 20px; font-weight: 800; font-size: 20px; color: var(--p); border-bottom: 1px solid var(--brd); }
        .atew-nav a { display: flex; align-items: center; padding: 14px 20px; text-decoration: none; color: var(--mut); font-weight: 500; font-size: 14px; border-bottom: 1px solid #f9fafb; transition: 0.2s; }
        .atew-nav a .dashicons { margin-right: 12px; font-size: 18px; width: 18px; height: 18px; }
        .atew-nav a.active { background: #eff6ff; color: var(--p); font-weight: 700; border-right: 4px solid var(--p); }
        .atew-nav a.active .dashicons { color: var(--p); }
        .atew-content { flex: 1; display: flex; flex-direction: column; }
        .atew-inner { padding: 40px; flex-grow: 1; }
        .atew-row { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #f1f5f9; }
        
        /* Switch UI */
        .atew-sw { position: relative; width: 44px; height: 22px; }
        .atew-sw input { opacity: 0; width: 0; height: 0; }
        .atew-sl { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: var(--no); transition: .4s; border-radius: 20px; }
        .atew-sl:before { position: absolute; content: ""; height: 16px; width: 16px; left: 4px; bottom: 3px; background: white; transition: .4s; border-radius: 50%; }
        input:checked + .atew-sl { background: var(--ok); }
        input:checked + .atew-sl:before { transform: translateX(20px); }

        /* Toaster CSS */
        .atew-toast-wrap { position: fixed; top: 50px; right: 30px; z-index: 99999; }
        .atew-toast { background: #fff; padding: 15px 25px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.12); border-left: 6px solid var(--ok); display: flex; align-items: center; gap: 15px; }
        .atew-toast .dashicons { color: var(--ok); font-size: 28px; width: 28px; height: 28px; }
        .atew-toast-txt { display: flex; flex-direction: column; }
        .atew-toast-txt strong { color: var(--txt); font-size: 15px; }
        .atew-toast-txt span { color: var(--mut); font-size: 13px; }

        .atew-foot { padding: 25px 40px; background: #fdfdfe; border-top: 1px solid var(--brd); text-align: right; }
        .btn-save { background: var(--p); color: #fff; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .btn-save:hover { background: #1d4ed8; }
        input[type="text"], input[type="number"] { padding: 10px; border: 1px solid var(--brd); border-radius: 8px; width: 260px; }
    </style>';

    echo '<div class="atew-wrap"><aside class="atew-aside"><div class="atew-logo">AwesomeTools</div><nav class="atew-nav">';
    
    $nav = [
        'dashboard' => ['Dashboard', 'dashicons-dashboard'],
        'delivery'  => ['Delivery', 'dashicons-car'],
        'package'   => ['Package', 'dashicons-archive'],
        'whatsapp'  => ['WhatsApp', 'dashicons-whatsapp'],
        'media'     => ['Media', 'dashicons-images-alt2'],
        'cart'      => ['Cart', 'dashicons-cart'],
        'checkout'  => ['Checkout', 'dashicons-money-alt'],
        'shop'      => ['Shop', 'dashicons-store'],
        'products'  => ['Products', 'dashicons-tag'],
        'seq'       => ['Sequential', 'dashicons-list-view'],
        'sys'       => ['System', 'dashicons-info']
    ];

    foreach ($nav as $s => $d) {
        if ($s === 'dashboard' || !empty($opt['mod_'.$s])) {
            $active = ($tab === $s) ? 'active' : '';
            echo "<a href='?page=atew&tab=$s' class='$active'><span class='dashicons {$d[1]}'></span>{$d[0]}</a>";
        }
    }
    echo '</nav></aside><main class="atew-content"><form method="post" action="options.php">';
    settings_fields('atew_group');
    echo '<div class="atew-inner">';

    // INDEPENDENT TAB ROUTING
    switch($tab) {
        case 'delivery':  atew_render_delivery($opt);  $btn = "Save Delivery Settings"; break;
        case 'package':   atew_render_package($opt);   $btn = "Save Shipping Meta"; break;
        case 'whatsapp':  atew_render_whatsapp($opt);  $btn = "Update WhatsApp Link"; break;
        case 'media':     atew_render_media($opt);     $btn = "Save Media Settings"; break;
        case 'cart':      atew_render_cart($opt);      $btn = "Save Cart Options"; break;
        case 'checkout':  atew_render_checkout($opt);  $btn = "Update Checkout Page"; break;
        case 'shop':      atew_render_shop($opt);      $btn = "Apply Shop Layout"; break;
        case 'products':  atew_render_products($opt);  $btn = "Save Product Display"; break;
        case 'seq':       atew_render_seq($opt);       $btn = "Save Sequence Prefixes"; break;
        case 'sys':       atew_render_sys($opt);       $btn = "Refresh System Info"; break;
        default:          atew_render_dashboard($opt); $btn = "Save Dashboard Modules"; break;
    }

    // Preservation Loop
    foreach ($raw as $k => $v) { echo '<input type="hidden" name="atew_settings['.esc_attr($k).']" value="'.esc_attr($v).'">'; }

    echo '</div><div class="atew-foot"><button type="submit" class="btn-save">'.$btn.'</button></div></form></main></div>';
}

/**
 * 3. INDEPENDENT FUNCTIONS
 */
function atew_render_dashboard($opt) {
    echo '<h2>Main Dashboard</h2><p>Toggle modules to show them in the sidebar.</p>';
    $mods = ['delivery'=>'Delivery Scheduler','package'=>'Package Meta','whatsapp'=>'WhatsApp Support','media'=>'Media Tools','cart'=>'Cart Module','checkout'=>'Checkout Module','shop'=>'Shop Layout','products'=>'Product Meta','seq'=>'Order Sequence','sys'=>'System Health'];
    foreach($mods as $id => $label) {
        $v = isset($opt['mod_'.$id]) ? $opt['mod_'.$id] : 0;
        echo '<div class="atew-row"><div><strong>'.$label.'</strong></div>';
        echo '<label class="atew-sw"><input type="checkbox" name="atew_settings[mod_'.$id.']" value="1" '.checked(1,$v,false).'><span class="atew-sl"></span></label></div>';
    }
}

function atew_render_delivery($opt) {
    echo '<h2>Delivery Scheduler</h2>';
    $v = isset($opt['dl_days']) ? $opt['dl_days'] : '';
    echo '<div class="atew-row"><div>Processing Lead Time (Days)</div><input type="number" name="atew_settings[dl_days]" value="'.esc_attr($v).'"></div>';
}

function atew_render_package($opt) {
    echo '<h2>Shipping Package Meta</h2>';
    $v = isset($opt['pkg_dim']) ? $opt['pkg_dim'] : 0;
    echo '<div class="atew-row"><div>Display Dimensions on Product Page</div><label class="atew-sw"><input type="checkbox" name="atew_settings[pkg_dim]" value="1" '.checked(1,$v,false).'><span class="atew-sl"></span></label></div>';
}

function atew_render_whatsapp($opt) {
    echo '<h2>WhatsApp Button</h2>';
    $v = isset($opt['wa_phone']) ? $opt['wa_phone'] : '';
    echo '<div class="atew-row"><div>WhatsApp Number (Intl Format)</div><input type="text" name="atew_settings[wa_phone]" value="'.esc_attr($v).'"></div>';
}

function atew_render_media($opt) {
    echo '<h2>Media & Image Tools</h2>';
    $v = isset($opt['m_strip']) ? $opt['m_strip'] : 0;
    echo '<div class="atew-row"><div>Auto-Strip EXIF Data on Upload</div><label class="atew-sw"><input type="checkbox" name="atew_settings[m_strip]" value="1" '.checked(1,$v,false).'><span class="atew-sl"></span></label></div>';
}

function atew_render_cart($opt) {
    echo '<h2>Cart Enhancements</h2>';
    $v = isset($opt['c_ajax']) ? $opt['c_ajax'] : 0;
    echo '<div class="atew-row"><div>Enable AJAX Add to Cart</div><label class="atew-sw"><input type="checkbox" name="atew_settings[c_ajax]" value="1" '.checked(1,$v,false).'><span class="atew-sl"></span></label></div>';
}

function atew_render_checkout($opt) {
    echo '<h2>Checkout Experience</h2>';
    $v = isset($opt['chk_coupon']) ? $opt['chk_coupon'] : 0;
    echo '<div class="atew-row"><div>Hide Coupon Input Field</div><label class="atew-sw"><input type="checkbox" name="atew_settings[chk_coupon]" value="1" '.checked(1,$v,false).'><span class="atew-sl"></span></label></div>';
}

function atew_render_shop($opt) {
    echo '<h2>Shop Grid Settings</h2>';
    $v = isset($opt['s_cols']) ? $opt['s_cols'] : '4';
    echo '<div class="atew-row"><div>Shop Desktop Columns</div><input type="number" name="atew_settings[s_cols]" value="'.esc_attr($v).'"></div>';
}

function atew_render_products($opt) {
    echo '<h2>Single Product Meta</h2>';
    $v = isset($opt['p_sku']) ? $opt['p_sku'] : 0;
    echo '<div class="atew-row"><div>Hide SKU in Product Page</div><label class="atew-sw"><input type="checkbox" name="atew_settings[p_sku]" value="1" '.checked(1,$v,false).'><span class="atew-sl"></span></label></div>';
}

function atew_render_seq($opt) {
    echo '<h2>Sequential Orders</h2>';
    $v = isset($opt['q_pre']) ? $opt['q_pre'] : '';
    echo '<div class="atew-row"><div>Order ID Prefix</div><input type="text" name="atew_settings[q_pre]" value="'.esc_attr($v).'"></div>';
}

function atew_render_sys($opt) {
    echo '<h2>System Status</h2>';
    echo '<div class="atew-row"><div>PHP Version</div><strong>'.phpversion().'</strong></div>';
    echo '<div class="atew-row"><div>Memory Limit</div><strong>'.ini_get('memory_limit').'</strong></div>';
}