<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying the success, info and error messages
 */
?>
<script>
    setMessage('<?= $data['message']['type'] ?>', '<?= $data['message']['content'] ?>');
</script>