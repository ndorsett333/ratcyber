<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="ratcyber-dashboard-widget">
  <div class="ratcyber-card">
    <div class="ratcyber-card-header">
      <span class="ratcyber-prompt">root@admin:~#</span>
      <span><?php esc_html_e( 'System Status', 'ratcyber-admin-overhaul' ); ?></span>
    </div>
    <div class="ratcyber-card-body">
      <p><?php esc_html_e( 'All systems operational.', 'ratcyber-admin-overhaul' ); ?></p>
      <p class="ratcyber-stats">
        <?php esc_html_e( 'Memory:', 'ratcyber-admin-overhaul' ); ?> <span id="ratcyber-footer-stats">Loading...</span>
      </p>
    </div>
  </div>
</div>
