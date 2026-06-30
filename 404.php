<?php
require_once __DIR__.'/includes/db.php';
$pageTitle='404 Not Found';
http_response_code(404);
require_once __DIR__.'/includes/header.php';
?>
<div class="container">
  <div class="empty-state" style="padding:6rem 1rem">
    
    <h2 style="margin-bottom:.5rem">Page Not Found</h2>
    <p>The page you are looking for doesn't exist.</p>
    <a href="/lankashare/index.php" class="btn btn-primary mt-3">Go Back Home</a>
  </div>
</div>
<?php renderFooter();?>
