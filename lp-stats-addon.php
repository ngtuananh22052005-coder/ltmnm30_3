<?php
/*
Plugin Name: LearnPress Stats Dashboard
Description: Thống kê tổng khóa học, học viên và số khóa học đã hoàn thành.
Version: 1.0
Author: Sinh Vien
Text Domain: lp-stats-addon
*/

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Hàm lấy dữ liệu thống kê từ database
 * Trả về mảng gồm: courses, students, completed
 */
function get_lp_total_stats() {
    global $wpdb;
    $prefix = $wpdb->prefix;

    // 1. Tổng số khóa học đang publish
    $courses = $wpdb->get_var(
        "SELECT COUNT(*) FROM {$prefix}posts 
         WHERE post_type = 'lp_course' AND post_status = 'publish'"
    );

    // 2. Tổng số học viên đã đăng ký (dựa trên bảng learnpress_user_items)
    $students = $wpdb->get_var(
        "SELECT COUNT(DISTINCT user_id) FROM {$prefix}learnpress_user_items"
    );

    // 3. Số lượng khóa học đã hoàn thành (status = 'completed')
    $completed = $wpdb->get_var(
        "SELECT COUNT(*) FROM {$prefix}learnpress_user_items 
         WHERE status = 'completed' AND item_type = 'lp_course'"
    );

    return array(
        'courses'   => intval( $courses ),
        'students'  => intval( $students ),
        'completed' => intval( $completed ),
    );
}

/**
 * ADMIN DASHBOARD WIDGET
 * Hiển thị thống kê trong trang quản trị WordPress
 */
add_action( 'wp_dashboard_setup', function() {
    wp_add_dashboard_widget(
        'lp_stats_dashboard_widget',
        '📊 Thống kê LearnPress',
        'lp_render_dashboard_widget'
    );
});

function lp_render_dashboard_widget() {
    $stats = get_lp_total_stats();
    ?>
    <style>
        .lp-stats-grid {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }
        .lp-stat-box {
            flex: 1;
            background: #f8f9fa;
            border-left: 4px solid #2271b1;
            padding: 12px 14px;
            border-radius: 4px;
        }
        .lp-stat-box.green  { border-color: #00a32a; }
        .lp-stat-box.orange { border-color: #dba617; }
        .lp-stat-label { font-size: 12px; color: #666; margin-bottom: 4px; }
        .lp-stat-value { font-size: 26px; font-weight: 700; color: #1d2327; }
    </style>
    <div class="lp-stats-grid">
        <div class="lp-stat-box">
            <div class="lp-stat-label">📚 Tổng khóa học</div>
            <div class="lp-stat-value"><?php echo $stats['courses']; ?></div>
        </div>
        <div class="lp-stat-box green">
            <div class="lp-stat-label">👨‍🎓 Tổng học viên</div>
            <div class="lp-stat-value"><?php echo $stats['students']; ?></div>
        </div>
        <div class="lp-stat-box orange">
            <div class="lp-stat-label">✅ Hoàn thành</div>
            <div class="lp-stat-value"><?php echo $stats['completed']; ?></div>
        </div>
    </div>
    <?php
}

/**
 * SHORTCODE [lp_total_stats]
 * Hiển thị thống kê ra ngoài trang chủ / bất kỳ trang nào
 */
add_shortcode( 'lp_total_stats', 'lp_render_shortcode' );

function lp_render_shortcode() {
    $stats = get_lp_total_stats();
    ob_start();
    ?>
    <div style="display:flex; gap:16px; flex-wrap:wrap; font-family:sans-serif; margin:20px 0;">
        <div style="flex:1; min-width:140px; background:#eef4fb; border-left:4px solid #2271b1;
                    padding:16px 20px; border-radius:6px; text-align:center;">
            <div style="font-size:13px; color:#555;">📚 Tổng khóa học</div>
            <div style="font-size:32px; font-weight:700; color:#2271b1;">
                <?php echo $stats['courses']; ?>
            </div>
        </div>
        <div style="flex:1; min-width:140px; background:#eafbee; border-left:4px solid #00a32a;
                    padding:16px 20px; border-radius:6px; text-align:center;">
            <div style="font-size:13px; color:#555;">👨‍🎓 Tổng học viên</div>
            <div style="font-size:32px; font-weight:700; color:#00a32a;">
                <?php echo $stats['students']; ?>
            </div>
        </div>
        <div style="flex:1; min-width:140px; background:#fef8e7; border-left:4px solid #dba617;
                    padding:16px 20px; border-radius:6px; text-align:center;">
            <div style="font-size:13px; color:#555;">✅ Khóa học hoàn thành</div>
            <div style="font-size:32px; font-weight:700; color:#dba617;">
                <?php echo $stats['completed']; ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
