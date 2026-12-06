<?php
if (!defined('ABSPATH')) {
	exit;
}
?>

<script>
if (document.location.protocol === "http:") {
    document.location = document.URL.replace(/^http:/i, "https:");
}
</script>
