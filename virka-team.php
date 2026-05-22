<?php
/**
 * Plugin Name: VIRKA Team
 * Description: Interaktiv teamsektion til VIRKA.
 * Version: 1.0
 * Author: Ingibjørg
 */

if (!defined('ABSPATH')) {
    exit;
}

function virka_team_load_assets() {
    wp_enqueue_style(
        'virka-team-style',
        plugin_dir_url(__FILE__) . 'css/style.css'
    );

    wp_enqueue_script(
        'virka-team-script',
        plugin_dir_url(__FILE__) . 'js/script.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'virka_team_load_assets');

function virka_team_show_shortcode() {
    $img = plugin_dir_url(__FILE__) . 'img/';

    ob_start();
    ?>

    <section class="virka-team-section">

        <div class="virka-team-main">

            <div class="virka-team-image-wrap">
                <img id="mainImage" src="<?php echo esc_url($img . 'rokur.png'); ?>" alt="Rókur J. Jakobsen">
            </div>

            <div class="virka-team-info">
                <h2 id="mainName">Rókur J. Jakobsen</h2>
                <p id="mainRole">Stjóri</p>
                <p id="mainPhone">Tel. (+298) 78 10 20</p>
                <a id="mainEmail" href="mailto:rjj@virka.fo">rjj@virka.fo</a>
            </div>

        </div>

        <div class="virka-team-thumbs">

            <?php
            $team = array(
                array('bardur.png', 'Bárður Mikkelsen', 'Sniðgevi', 'Tel. (+298) 78 10 13', 'bm@virka.fo'),
                array('benjamin.png', 'Benjamin Hansen', 'Sniðgevi', 'Tel. (+298) 78 10 29', 'bh@virka.fo'),
                array('hans.png', 'Hans Ravnsfjall', 'Talgildar loysnir', 'Tel. (+298) 78 10 11', 'hr@virka.fo'),
                array('janus.png', 'Janus Kampmann', 'Sniðgevi', 'Tel. (+298) 78 10 15', 'jk@virka.fo'),
                array('johanna.png', 'Jóhanna Langgaard', 'Talgild konseptmenning', 'Tel. (+298) 78 10 22', 'jl@virka.fo'),
                array('mary.png', 'Mary Jensen', 'Sniðgevi (lærlingur)', 'Tel. (+298) 78 10 16', 'mj@virka.fo'),
                array('rokur.png', 'Rókur J. Jakobsen', 'Stjóri', 'Tel. (+298) 78 10 20', 'rjj@virka.fo'),
                array('sarah.png', 'Sarah Vejbæk', 'Sniðgevi (lærlingur)', 'Tel. (+298) 78 10 14', 'sv@virka.fo'),
                array('torkil.png', 'Torkil Johannesen', 'Ráðgevi', 'Tel. (+298) 78 10 10', 'tj@virka.fo')
            );

            foreach ($team as $person) {
                $active = ($person[0] === 'rokur.png') ? ' active' : '';
                ?>

                <img class="team-thumb<?php echo esc_attr($active); ?>"
                    src="<?php echo esc_url($img . $person[0]); ?>"
                    alt="<?php echo esc_attr($person[1]); ?>"
                    data-image="<?php echo esc_url($img . $person[0]); ?>"
                    data-name="<?php echo esc_attr($person[1]); ?>"
                    data-role="<?php echo esc_attr($person[2]); ?>"
                    data-phone="<?php echo esc_attr($person[3]); ?>"
                    data-email="<?php echo esc_attr($person[4]); ?>">

                <?php
            }
            ?>

        </div>

    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('virka_team', 'virka_team_show_shortcode');